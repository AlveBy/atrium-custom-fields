<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\CustomFields\Tests\Feature;

use Atrium\Admin\Cache\RecordCache;
use Atrium\Admin\Models\Language;
use Atrium\Admin\Support\ContentLanguages;
use Atrium\Brands\Models\Brand;
use Atrium\Catalog\Models\Product;
use Atrium\CustomFields\FieldType;
use Atrium\CustomFields\Formulas;
use Atrium\CustomFields\Index\Indexer;
use Atrium\CustomFields\Jobs\RecomputeField;
use Atrium\CustomFields\Jobs\ReindexField;
use Atrium\CustomFields\Models\CustomField;
use Atrium\CustomFields\Tests\Fixtures\CountingProduct;
use Atrium\CustomFields\Tests\Fixtures\OwnWordsProduct;
use Atrium\CustomFields\Tests\Fixtures\PlainProduct;
use Atrium\CustomFields\Tests\Fixtures\ProductWithFields;
use Atrium\CustomFields\Tests\Fixtures\TranslatedProduct;
use Atrium\CustomFields\Tests\Fixtures\VirtualProduct;
use Atrium\CustomFields\Tests\TestCase;
use Atrium\Language\FormulaError;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * A computed field: what its formula may read, what it comes to, and when it
 * is worked out.
 */
final class FormulaTest extends TestCase
{
    /**
     * @param  array<string,mixed>  $attributes
     */
    private function formula(string $code, string $formula, array $attributes = []): CustomField
    {
        return $this->field($code, 'formula', ['formula' => $formula, ...$attributes]);
    }

    /**
     * @param  array<string,mixed>  $attributes
     * @param  array<string,mixed>  $custom
     */
    private function record(array $attributes = [], array $custom = []): Product
    {
        $product = new Product(['name' => 'Apple', 'active' => true, ...$attributes]);

        foreach ($custom as $code => $value) {
            $this->fields()->set($product, $code, $value);
        }

        $product->save();

        return $product;
    }

    /**
     * The same values, whatever order the database gives them back in: MySQL
     * sorts the keys of a JSON object.
     *
     * @param  array<string,mixed>  $expected
     * @param  array<string,mixed>  $actual
     */
    private function assertValues(array $expected, array $actual): void
    {
        ksort($expected);
        ksort($actual);

        $this->assertSame($expected, $actual);
    }

    /**
     * What the database has of a record's custom values.
     *
     * @return array<string,mixed>
     */
    private function kept(Model $record): array
    {
        return $this->fields()->stored(Product::query()->findOrFail($record->getKey()));
    }

    /** Changes a definition behind the model's back: no check, no recompute. */
    private function rewrite(CustomField $field, string $formula, ?string $result): void
    {
        CustomField::query()->whereKey($field->id)->update(['formula' => $formula, 'result' => $result]);
        $this->fields()->flush();
    }

    public function test_the_value_is_worked_out_when_the_record_is_saved(): void
    {
        $this->field('quantity', 'number');
        $total = $this->formula('total', 'price * quantity');

        $this->assertSame('decimal', $total->result);
        $this->assertSame(FieldType::Decimal, $total->valueType());

        $product = $this->record(['price' => '10.50'], ['quantity' => 3]);
        $this->assertSame(31.5, $this->kept($product)['total']);

        $this->fields()->set($product, 'quantity', 4);
        $product->save();
        $this->assertSame(42.0, $this->kept($product)['total']);
        $this->assertSame(42.0, $this->fields()->get($product, 'total'));

        // What is typed over it is not kept.
        $this->fields()->set($product, 'total', 1);
        $product->save();
        $this->assertSame(42.0, $this->kept($product)['total']);
    }

    /**
     * @return array<string,array{string,string,mixed}>
     */
    public static function results(): array
    {
        return [
            'a decimal of the record' => ['price * 2', 'decimal', 21.0],
            'a whole number' => ['sort + 1', 'decimal', 4.0],
            'a text' => ['name & "!"', 'string', 'Apple!'],
            'in Russian' => ['ЕСЛИ(price > 10; "дорого"; "дёшево")', 'string', 'дорого'],
            'a select and a long text' => ['label & preview_text', 'string', 'newSweet'],
            'a flag' => ['active', 'boolean', true],
            'a flag kept as a letter' => ['in_stock', 'boolean', true],
            'a comparison that is not so' => ['price > 100', 'boolean', false],
            'a date' => ['released_on', 'date', '2026-01-10'],
            'the day of a moment' => ['active_from', 'date', '2026-03-05'],
            'a list' => ['COUNT(colors)', 'decimal', 2.0],
        ];
    }

    #[DataProvider('results')]
    public function test_a_formula_comes_to_a_value_of_its_type(string $formula, string $result, mixed $value): void
    {
        $field = $this->formula('computed', $formula);

        $product = $this->record([
            'price' => '10.50', 'sort' => 3, 'released_on' => '2026-01-10', 'active_from' => '2026-03-05 10:20:00',
            'colors' => ['black', 'blue'], 'in_stock' => 'Y', 'label' => 'new', 'preview_text' => 'Sweet',
        ]);

        $this->assertSame($result, $field->result);
        $this->assertSame($value, $this->kept($product)['computed']);
        // A record read back from the database comes to the same.
        $this->fields()->set($product, 'computed', null);
        Product::query()->findOrFail($product->id)->save();
        $this->assertSame($value, $this->kept($product)['computed']);
    }

    /**
     * @return array<string,array{string,array<string,mixed>,mixed,string,mixed}>
     */
    public static function read(): array
    {
        $options = ['options' => ['en' => "s = Small\nm = Middle"]];

        return [
            'a line' => ['string', [], 'a', 'f & "!"', 'a!'],
            'a long text' => ['text', [], 'long', 'f & "!"', 'long!'],
            'a select' => ['select', $options, 's', 'f & "!"', 's!'],
            'a file' => ['file', [], 'docs/a.pdf', 'f & "!"', 'docs/a.pdf!'],
            'a picture' => ['image', [], 'i/a.png', 'f & "!"', 'i/a.png!'],
            'a number' => ['number', [], 2, 'f * 3', 6.0],
            'a decimal' => ['decimal', [], 1.5, 'f * 2', 3.0],
            'a link, by its id' => ['link', ['link_module' => Brand::class], 7, 'f + 1', 8.0],
            'a flag' => ['boolean', [], true, 'NOT(f)', false],
            'a date' => ['date', [], '2026-01-10', 'f', '2026-01-10'],
            'a list' => ['multiselect', $options, ['s', 'm'], 'COUNT(f)', 2.0],
        ];
    }

    /**
     * @param  array<string,mixed>  $attributes
     */
    #[DataProvider('read')]
    public function test_a_formula_reads_every_kind_of_custom_field(string $type, array $attributes, mixed $value, string $formula, mixed $expected): void
    {
        $this->field('f', $type, $attributes);
        $this->formula('computed', $formula);

        $product = $this->record(custom: ['f' => $value]);

        $this->assertSame($expected, $this->kept($product)['computed']);
    }

    public function test_a_field_in_a_column_of_its_own_is_read_from_it(): void
    {
        $this->field('maker', 'string')->forceFill(['column' => 'article'])->save();
        $this->formula('computed', 'maker & "-1"');

        $this->assertSame('AB-1', $this->kept($this->record(['article' => 'AB']))['computed']);
    }

    public function test_a_translated_text_is_the_one_of_the_default_language(): void
    {
        Language::query()->create(['code' => 'de', 'name' => 'Deutsch', 'sort' => 200]);
        $this->app->make(ContentLanguages::class)->flush();
        $this->field('motto', 'string', ['translatable' => true]);
        $this->formula('computed', 'name & " " & motto');
        $this->formula('double', 'price * 2');
        $this->app->setLocale('de');

        $product = new TranslatedProduct(['active' => true, 'price' => 2]);
        $product->setTranslations('name', ['en' => 'Apple', 'de' => 'Apfel']);
        $this->fields()->set($product, 'motto', ['en' => 'Sweet', 'de' => 'Süß']);
        $product->save();

        $this->assertSame('Apple Sweet', $this->kept($product)['computed']);
        $this->assertSame(4.0, $this->kept($product)['double']);
    }

    /**
     * @return array<string,array{string}>
     */
    public static function unread(): array
    {
        return [
            'another formula' => ['other'],
            'a field that differs between sites' => ['local'],
            'a field of SEO' => ['summary'],
            'a secret' => ['api_token'],
            'a relation' => ['section_id'],
            'no such field' => ['nothing'],
        ];
    }

    #[DataProvider('unread')]
    public function test_a_formula_does_not_read_everything(string $name): void
    {
        $this->formula('other', 'price');
        $this->field('local', 'number', ['per_site' => true]);

        $this->expectException(FormulaError::class);
        $this->expectExceptionMessage("There is no field “{$name}”.");

        $this->app->make(Formulas::class)->type(VirtualProduct::class, "ISBLANK({$name})");
    }

    public function test_the_modules_own_field_comes_before_a_custom_one_of_its_name(): void
    {
        $this->field('virtual', 'number');
        $formulas = $this->app->make(Formulas::class);

        $this->assertSame(FieldType::String, $formulas->type(VirtualProduct::class, 'virtual'));
        $this->assertSame(FieldType::Decimal, $formulas->type(Product::class, 'virtual'));
    }

    public function test_a_result_that_is_not_one_value_has_no_type(): void
    {
        $this->assertNull($this->app->make(Formulas::class)->type(Product::class, 'colors'));
    }

    /**
     * @return array<string,array{string,float|null}>
     */
    public static function limits(): array
    {
        return [
            'divided by zero' => ['1 / (price - price)', null],
            'nothing' => ['IF(price > 100; 1)', null],
            'the largest' => ['99999999999999', 99999999999999.0],
            'too large' => ['100000000000000', null],
            'too large once rounded' => ['99999999999999.9999', null],
            'the smallest' => ['0 - 99999999999999', -99999999999999.0],
            'too small' => ['0 - 100000000000000', null],
        ];
    }

    #[DataProvider('limits')]
    public function test_a_number_that_cannot_be_kept_leaves_the_field_empty(string $formula, ?float $value): void
    {
        $this->formula('computed', $formula, ['filterable' => true]);

        $kept = $this->kept($this->record(['price' => 10]));

        $this->assertSame($value === null ? [] : ['computed' => $value], $kept);
    }

    public function test_a_value_that_can_no_longer_be_worked_out_is_taken_away(): void
    {
        $this->field('quantity', 'number');
        $this->formula('computed', '10 / quantity');
        $product = $this->record(custom: ['quantity' => 2]);
        $this->assertSame(5.0, $this->kept($product)['computed']);

        $this->fields()->set($product, 'quantity', 0);
        $product->save();

        $this->assertSame(['quantity' => 0], $this->kept($product));
    }

    public function test_a_computed_text_is_one_line_long(): void
    {
        $this->field('story', 'text');
        $this->formula('computed', 'story');

        $kept = $this->kept($this->record(custom: ['story' => str_repeat('ä', 300)]));

        $this->assertSame(str_repeat('ä', 255), $kept['computed']);
    }

    /**
     * @return array<string,array{string,string|null}>
     */
    public static function mismatched(): array
    {
        return [
            'a text for a number' => ['"5"', 'decimal'],
            'a number for a text' => ['5', 'string'],
            'a date for a text' => ['DATE(2026; 1; 1)', 'string'],
            'a flag for a text' => ['price > 1', 'string'],
            'a text for a flag' => ['"yes"', 'boolean'],
            'a text for a date' => ['"2026-01-01"', 'date'],
            'no known result' => ['5', null],
            'a formula that cannot be read' => ['price +', 'decimal'],
        ];
    }

    #[DataProvider('mismatched')]
    public function test_what_does_not_fit_the_result_leaves_the_field_empty(string $formula, ?string $result): void
    {
        $field = $this->formula('computed', 'price');
        $this->rewrite($field, $formula, $result);

        $this->assertSame([], $this->kept($this->record(['price' => 10])));
    }

    public function test_a_field_the_record_does_not_have_yet_is_empty(): void
    {
        $this->formula('priced', 'NOT(ISBLANK(price))');

        $product = new Product(['name' => 'Apple', 'active' => true]);
        $product->save();
        $this->assertFalse($this->kept($product)['priced']);

        // The same object, saved again: it still has no price of its own.
        $product->name = 'Pear';
        $this->fields()->set($product, 'priced', null);
        $product->save();
        $this->assertFalse($this->kept($product)['priced']);
    }

    public function test_a_record_read_in_part_is_not_worked_out_from_what_is_missing(): void
    {
        $this->field('note', 'string');
        $this->formula('double', 'price * 2');
        $this->formula('shout', 'name & "!"');
        $id = $this->record(['price' => 5], ['note' => 'keep'])->id;
        $before = ['note' => 'keep', 'double' => 10.0, 'shout' => 'Apple!'];

        // Without the custom values: they stay as they are.
        $part = Product::query()->select(['id', 'name', 'code'])->findOrFail($id);
        $part->name = 'Pear';
        $part->save();
        $this->assertValues($before, $this->kept($part));

        // With them, but without the price: only what can be told changes.
        $part = Product::query()->select(['id', 'name', 'code', 'custom'])->findOrFail($id);
        $part->name = 'Plum';
        $part->save();
        $this->assertValues([...$before, 'shout' => 'Plum!'], $this->kept($part));
    }

    public function test_a_promoted_field_that_was_not_read_leaves_the_value(): void
    {
        $this->field('maker', 'string')->forceFill(['column' => 'article'])->save();
        $this->formula('computed', 'maker');
        $id = $this->record(['article' => 'AB'])->id;

        $part = Product::query()->select(['id', 'name', 'code', 'custom'])->findOrFail($id);
        $part->save();

        $this->assertSame('AB', $this->kept($part)['computed']);
    }

    public function test_a_field_of_the_form_with_no_column_is_read_by_its_accessor_or_not_at_all(): void
    {
        $field = $this->formula('computed', 'name');
        $id = $this->record()->id;

        $this->rewrite($field, 'shout', 'string');
        VirtualProduct::query()->findOrFail($id)->save();
        $this->assertSame('APPLE', $this->kept(Product::query()->findOrFail($id))['computed']);

        // No column and no accessor: nothing to read, so the value stays.
        $this->rewrite($field, 'virtual', 'string');
        VirtualProduct::query()->findOrFail($id)->save();
        $this->assertSame('APPLE', $this->kept(Product::query()->findOrFail($id))['computed']);

        $this->app->make(Formulas::class)->recompute(VirtualProduct::class, $this->fields()->fieldOrFail(Product::class, 'computed'));
        $this->assertSame('APPLE', $this->kept(Product::query()->findOrFail($id))['computed']);
    }

    public function test_the_fields_of_a_module_are_asked_for_once(): void
    {
        $this->formula('computed', 'name');
        $formulas = $this->app->make(Formulas::class);
        $record = new CountingProduct(['name' => 'Apple']);
        CountingProduct::$asked = 0;

        $formulas->compute($record);
        $formulas->compute($record);

        $this->assertSame(1, CountingProduct::$asked);
        $this->assertSame('Apple', $this->fields()->stored($record)['computed']);
    }

    public function test_a_model_with_a_translation_of_its_own_is_read_as_it_is(): void
    {
        $this->formula('computed', 'name');
        $record = new OwnWordsProduct(['name' => 'Apple']);

        $this->app->make(Formulas::class)->compute($record);

        $this->assertSame('Apple', $this->fields()->stored($record)['computed']);
    }

    public function test_a_model_that_is_not_a_module_gives_only_its_custom_fields(): void
    {
        $this->field('quantity', 'number');
        $field = $this->formula('computed', 'quantity + 1');
        $id = $this->record(custom: ['quantity' => 2])->id;

        $this->rewrite($field, 'quantity + 10', 'decimal');
        $this->app->make(Formulas::class)->recompute(PlainProduct::class, $this->fields()->fieldOrFail(Product::class, 'computed'));
        $this->assertSame(12.0, $this->kept(Product::query()->findOrFail($id))['computed']);

        $this->rewrite($field, 'name', 'string');
        $this->app->make(Formulas::class)->recompute(PlainProduct::class, $this->fields()->fieldOrFail(Product::class, 'computed'));
        $this->assertArrayNotHasKey('computed', $this->kept(Product::query()->findOrFail($id)));
    }

    public function test_a_new_formula_is_worked_out_for_the_records_there_are(): void
    {
        $apple = $this->record(['price' => 5]);
        $plum = $this->record(['name' => 'Plum', 'price' => 1]);
        $then = Carbon::parse('2026-01-01 00:00:00');
        DB::table('catalog_products')->update(['updated_at' => $then]);
        $saved = 0;
        Event::listen('eloquent.saving: '.Product::class, static function () use (&$saved): void {
            $saved++;
        });
        $versions = $this->app->make(RecordCache::class)->versions();
        $before = $versions->stamp(['list:'.Product::class]);

        $field = $this->formula('double', 'price * 2', ['filterable' => true]);

        $this->assertSame(10.0, $this->kept($apple)['double']);
        $this->assertSame(2.0, $this->kept($plum)['double']);
        $this->assertSame(['Apple'], Product::query()->whereCustom('double', '>', 5)->pluck('name')->all());
        // Only the values changed, and the cached pages with them.
        $this->assertSame(0, $saved);
        $this->assertEquals($then, $apple->fresh()?->updated_at);
        $this->assertNotSame($before, $versions->stamp(['list:'.Product::class]));

        $field->update(['formula' => 'price * 3']);

        $this->assertSame(15.0, $this->kept($apple)['double']);
        $this->assertSame(['Apple'], Product::query()->whereCustom('double', 15)->pluck('name')->all());
        $this->assertSame([], Product::query()->whereCustom('double', 10)->pluck('name')->all());
    }

    public function test_records_are_worked_out_again_in_a_model_that_casts_the_values(): void
    {
        $field = $this->formula('computed', 'name');
        $id = $this->record()->id;

        $this->rewrite($field, 'name & "?"', 'string');
        $this->app->make(Formulas::class)->recompute(ProductWithFields::class, $this->fields()->fieldOrFail(Product::class, 'computed'));
        $this->assertSame('{"computed":"Apple?"}', str_replace(' ', '', (string) DB::table('catalog_products')->where('id', $id)->value('custom')));

        $this->rewrite($field, 'IF(price > 0; name)', 'string');
        $this->app->make(Formulas::class)->recompute(ProductWithFields::class, $this->fields()->fieldOrFail(Product::class, 'computed'));
        $this->assertNull(DB::table('catalog_products')->where('id', $id)->value('custom'));
    }

    public function test_the_records_are_worked_out_again_only_when_the_values_would_differ(): void
    {
        $quantity = $this->field('quantity', 'number');
        Queue::fake();

        $field = $this->formula('computed', 'quantity');
        Queue::assertPushed(RecomputeField::class, static fn (RecomputeField $job): bool => $job->fieldId === $field->id);
        Queue::assertNotPushed(ReindexField::class);

        // As a request has it: read again, not the object that was just made.
        $field = CustomField::query()->findOrFail($field->id);
        Queue::fake();
        $field->update(['label' => ['en' => 'Again']]);
        Queue::assertNothingPushed();

        // Only the index: the values are the same.
        $field->update(['filterable' => true]);
        Queue::assertPushed(ReindexField::class);
        Queue::assertNotPushed(RecomputeField::class);

        Queue::fake();
        $field->update(['formula' => 'quantity + 1']);
        Queue::assertPushed(RecomputeField::class);
        Queue::assertNotPushed(ReindexField::class);

        // The same formula comes to a date now: the field it reads changed.
        $field->update(['formula' => 'quantity']);
        $quantity->delete();
        $this->field('quantity', 'date');
        $field = CustomField::query()->findOrFail($field->id);
        Queue::fake();
        $field->update(['label' => ['en' => 'Day']]);
        $this->assertSame('date', $field->result);
        Queue::assertPushed(RecomputeField::class);

        // A field that is not computed is not.
        Queue::fake();
        $this->field('plain', 'number', ['filterable' => true])->update(['label' => ['en' => 'Plain']]);
        Queue::assertNotPushed(RecomputeField::class);
    }

    public function test_the_job_reads_the_definitions_afresh(): void
    {
        $field = $this->formula('computed', 'name');
        $id = $this->record()->id;
        $this->fields()->all(Product::class);

        // Another process added a field and changed the formula.
        DB::table('custom_fields')->insert([
            'module' => (new Product)->getMorphClass(), 'code' => 'added', 'type' => 'number', 'label' => '{"en":"Added"}',
        ]);
        DB::table('custom_fields')->where('id', $field->id)->update(['formula' => 'ISBLANK(added)', 'result' => 'boolean', 'filterable' => true]);

        RecomputeField::dispatchSync($field->id);

        $this->assertTrue($this->kept(Product::query()->findOrFail($id))['computed']);
        $this->assertSame(1, DB::table(Indexer::TABLE)->where('field_id', $field->id)->count());
    }

    public function test_the_job_of_a_field_that_is_gone_does_nothing(): void
    {
        $field = $this->formula('computed', 'name');
        $id = $this->record()->id;
        CustomField::query()->whereKey($field->id)->update(['formula' => '"new"', 'module' => 'gone']);

        RecomputeField::dispatchSync($field->id);
        RecomputeField::dispatchSync($field->id + 1000);

        $this->assertSame('{"computed":"Apple"}', str_replace(' ', '', (string) DB::table('catalog_products')->where('id', $id)->value('custom')));
    }

    public function test_the_reindex_command_works_the_formulas_out_again(): void
    {
        $this->field('quantity', 'number');
        $this->formula('double', 'price * 2', ['filterable' => true]);
        $this->formula('triple', 'price * 3');
        $id = $this->record(['price' => 5], ['quantity' => 1])->id;
        $kept = fn (): array => $this->kept(Product::query()->findOrFail($id));

        // Written past the model: nothing was told.
        DB::table('catalog_products')->update(['price' => 7]);
        $this->artisan('atrium:custom-fields:reindex', ['module' => Product::class, '--field' => 'quantity'])->assertSuccessful();
        $this->assertSame([10.0, 15.0], [$kept()['double'], $kept()['triple']]);

        $this->artisan('atrium:custom-fields:reindex', ['module' => Product::class, '--field' => 'double'])->assertSuccessful();
        $this->assertSame([14.0, 15.0], [$kept()['double'], $kept()['triple']]);
        $this->assertSame(['Apple'], Product::query()->whereCustom('double', 14)->pluck('name')->all());

        $this->artisan('atrium:custom-fields:reindex')->assertSuccessful();
        $this->assertSame([14.0, 21.0], [$kept()['double'], $kept()['triple']]);
    }

    public function test_a_computed_field_takes_no_flag_about_typing_a_value(): void
    {
        $field = $this->formula('computed', 'name', [
            'required' => true, 'per_site' => true, 'translatable' => true, 'searchable' => true,
            'filterable' => true, 'sortable' => true,
        ]);

        $this->assertSame(
            [false, false, false, false, true, true, 'string'],
            [$field->required, $field->per_site, $field->translatable, $field->searchable, $field->filterable, $field->sortable, $field->result],
        );
        $this->assertTrue($field->isIndexed());
        // The others keep theirs, and have no formula.
        $plain = $this->field('plain', 'string', ['required' => true, 'formula' => 'name', 'result' => 'string']);
        $this->assertSame([true, null, null], [$plain->required, $plain->formula, $plain->result]);
    }

    /**
     * @return array<string,array{array<string,mixed>}>
     */
    public static function untold(): array
    {
        return [
            'a module that is not installed' => [['module' => 'gone', 'formula' => 'price']],
            'no formula' => [[]],
            'a formula that cannot be read' => [['formula' => 'price +']],
            'a list' => [['formula' => 'colors']],
        ];
    }

    /**
     * @param  array<string,mixed>  $attributes
     */
    #[DataProvider('untold')]
    public function test_a_definition_whose_result_cannot_be_told_holds_a_line(array $attributes): void
    {
        $field = $this->field('computed', 'formula', $attributes);

        $this->assertNull($field->result);
        $this->assertSame(FieldType::String, $field->valueType());
        $this->assertSame([], $this->kept($this->record(['price' => 5])));
    }
}
