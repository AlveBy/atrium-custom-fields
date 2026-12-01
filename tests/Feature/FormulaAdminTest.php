<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\CustomFields\Tests\Feature;

use Atrium\Brands\Models\Brand;
use Atrium\Catalog\Models\Product;
use Atrium\CustomFields\Admin\CustomFieldsExtension;
use Atrium\CustomFields\CustomFacets;
use Atrium\CustomFields\Models\CustomField;
use Atrium\CustomFields\Tests\TestCase;
use Illuminate\Validation\ValidationException;
use Inertia\Testing\AssertableInertia;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * A computed field in the admin: the definition and what is said about a wrong
 * one, the module's form and list, filters and facets.
 */
final class FormulaAdminTest extends TestCase
{
    /**
     * @param  array<string,mixed>  $data
     * @return array<string,mixed>
     */
    private function submission(array $data): array
    {
        return [
            'module' => (new Product)->getMorphClass(), 'label' => ['en' => 'Total'], 'code' => 'total',
            'type' => 'formula', 'tab' => 'params', 'sort' => 500, ...$data,
        ];
    }

    private function message(string $key): string
    {
        return __('atrium-custom-fields::custom-fields.errors.'.$key);
    }

    /**
     * @return array<string,array{array<string,mixed>,string,string}>
     */
    public static function refused(): array
    {
        return [
            'no formula' => [[], 'formula', 'formula_required'],
            'only spaces' => [['formula' => '   '], 'formula', 'formula_required'],
            'a list' => [['formula' => 'colors'], 'formula', 'formula_result'],
            'required' => [['formula' => 'price', 'required' => true], 'required', 'formula_value'],
            'per site' => [['formula' => 'price', 'per_site' => true], 'per_site', 'formula_value'],
            'translatable' => [['formula' => 'name', 'translatable' => true], 'translatable', 'translatable'],
            'searchable' => [['formula' => 'name', 'searchable' => true], 'searchable', 'searchable'],
        ];
    }

    /**
     * @param  array<string,mixed>  $data
     */
    #[DataProvider('refused')]
    public function test_a_definition_that_cannot_work_is_refused(array $data, string $field, string $error): void
    {
        $this->actingAs($this->admin(), 'admin');

        $this->post(route('admin.custom_fields.store'), $this->submission($data))
            ->assertSessionHasErrors([$field => $this->message($error)]);

        $this->assertSame(0, CustomField::query()->count());
    }

    /**
     * @return array<string,array{string,string}>
     */
    public static function wrong(): array
    {
        return [
            'cut short' => ['price *', 'Line 1, column 8: The formula ends too early.'],
            'no such field' => ["price +\n nothing", 'Line 2, column 2: There is no field “nothing”.'],
        ];
    }

    #[DataProvider('wrong')]
    public function test_a_wrong_formula_is_told_with_its_line_and_column(string $formula, string $message): void
    {
        $this->actingAs($this->admin(), 'admin');

        $this->post(route('admin.custom_fields.store'), $this->submission(['formula' => $formula]))
            ->assertSessionHasErrors(['formula' => $message]);

        $this->assertSame(0, CustomField::query()->count());
    }

    public function test_a_formula_has_a_length_and_a_module(): void
    {
        $this->actingAs($this->admin(), 'admin');

        $this->post(route('admin.custom_fields.store'), $this->submission(['formula' => '1'.str_repeat(' + 1', 600)]))
            ->assertSessionHasErrors('formula');
        // Without the module there is nothing to check the names against.
        $this->post(route('admin.custom_fields.store'), $this->submission(['module' => 'nope', 'formula' => 'nothing']))
            ->assertSessionHasErrors('module')
            ->assertSessionDoesntHaveErrors('formula');

        $this->assertSame(0, CustomField::query()->count());
    }

    public function test_an_editor_writes_and_changes_a_formula(): void
    {
        $this->actingAs($this->admin(), 'admin');

        $this->get(route('admin.custom_fields.create'))->assertInertia(function (AssertableInertia $page): void {
            $fields = collect($page->toArray()['props']['fields'])->keyBy('name');
            $this->assertSame('textarea', $fields['formula']['type']);
            $this->assertSame([3, 2000], [$fields['formula']['rows'], $fields['formula']['maxLength']]);
            $this->assertSame('Formula', $fields['formula']['label']);
            $this->assertStringContainsString('"formula"', (string) json_encode($fields['type']));
        });

        $this->post(route('admin.custom_fields.store'), $this->submission(['formula' => 'price * 2', 'filterable' => true, 'sortable' => true]))
            ->assertSessionDoesntHaveErrors();

        $field = CustomField::query()->sole();
        $this->assertSame(['price * 2', 'decimal', true, true], [$field->formula, $field->result, $field->filterable, $field->sortable]);

        $this->put(route('admin.custom_fields.update', $field), $this->submission(['formula' => 'name']))
            ->assertSessionDoesntHaveErrors();
        $this->assertSame(['name', 'string'], [$field->fresh()?->formula, $field->fresh()?->result]);

        $this->put(route('admin.custom_fields.update', $field), $this->submission(['formula' => '']))
            ->assertSessionHasErrors(['formula' => $this->message('formula_required')]);
        $this->assertSame('name', $field->fresh()?->formula);
    }

    public function test_what_is_not_submitted_is_checked_as_it_is_stored(): void
    {
        $field = $this->field('total', 'formula', ['formula' => 'price']);

        $this->assertSame(['sort' => 1], $field->transformAdminData(['sort' => 1]));

        // Spaces are no formula, whoever sends them.
        try {
            $field->transformAdminData(['formula' => "  \n "]);
            $this->fail('A formula of spaces was taken.');
        } catch (ValidationException $error) {
            $this->assertSame(['formula' => [$this->message('formula_required')]], $error->errors());
        }

        // Another module cannot be chosen; what is sent is still read against it.
        try {
            $field->transformAdminData(['module' => (new Brand)->getMorphClass(), 'formula' => 'price']);
            $this->fail('The module of a field was changed.');
        } catch (ValidationException $error) {
            $this->assertSame(['module', 'formula'], array_keys($error->errors()));
        }

        CustomField::query()->whereKey($field->id)->update(['formula' => 'nothing']);

        try {
            $field->refresh()->transformAdminData(['sort' => 1]);
            $this->fail('The stored formula was not checked.');
        } catch (ValidationException $error) {
            $this->assertSame(['formula'], array_keys($error->errors()));
        }
    }

    public function test_the_modules_form_shows_the_value_and_takes_none(): void
    {
        $this->field('total', 'formula', ['formula' => 'price * 2', 'sort' => 1, 'show_in_list' => true, 'sortable' => true, 'hint' => ['en' => 'Twice the price.']]);
        $this->field('note', 'string', ['sort' => 2]);
        $this->field('cheap', 'formula', ['formula' => 'price < 10', 'sort' => 3, 'show_in_list' => true]);
        $this->field('day', 'formula', ['formula' => 'DATE(2026; 1; 2)', 'sort' => 4, 'show_in_list' => true]);
        $this->field('unknown', 'formula', ['formula' => 'price +', 'sort' => 5]);
        $this->actingAs($this->admin(), 'admin');
        $computed = __('atrium-custom-fields::custom-fields.computed');

        $this->get(route('admin.catalog_products.create'))->assertInertia(function (AssertableInertia $page) use ($computed): void {
            $fields = collect($page->toArray()['props']['fields'])->keyBy('name');

            $this->assertSame(
                ['total' => 'number', 'note' => 'text', 'cheap' => 'checkbox', 'day' => 'date', 'unknown' => 'text'],
                $fields->only(['total', 'note', 'cheap', 'day', 'unknown'])->map(static fn (array $field): string => $field['type'])->all(),
            );
            $this->assertTrue($fields['total']['disabled']);
            $this->assertTrue($fields['cheap']['disabled']);
            $this->assertFalse($fields['note']['disabled'] ?? false);
            $this->assertSame('Twice the price. '.$computed, $fields['total']['hint']);
            $this->assertSame($computed, $fields['cheap']['hint']);
            $this->assertNull($fields['note']['hint'] ?? null);
        });

        $this->post(route('admin.catalog_products.store'), ['name' => 'Apple', 'active' => true, 'sort' => 500, 'price' => 3, 'total' => 999, 'note' => 'fresh', 'cheap' => false])
            ->assertSessionDoesntHaveErrors();
        $apple = Product::query()->sole();
        $this->assertEquals(['total' => 6, 'note' => 'fresh', 'cheap' => true, 'day' => '2026-01-02'], $this->fields()->stored($apple));

        $this->put(route('admin.catalog_products.update', $apple), ['name' => 'Apple', 'active' => true, 'sort' => 500, 'price' => 20, 'total' => 999, 'note' => 'ripe'])
            ->assertSessionDoesntHaveErrors();
        $this->assertEquals(['total' => 40, 'note' => 'ripe', 'cheap' => false, 'day' => '2026-01-02'], $this->fields()->stored($apple->refresh()));

        $this->get(route('admin.catalog_products.edit', $apple))->assertInertia(fn (AssertableInertia $page) => $page
            ->where('item.total', 40)
            ->where('item.cheap', false));

        $this->post(route('admin.catalog_products.store'), ['name' => 'Plum', 'active' => true, 'sort' => 500, 'price' => 1])->assertSessionDoesntHaveErrors();

        $this->get(route('admin.catalog_products.index', ['sort' => 'total', 'direction' => 'asc']))
            ->assertInertia(function (AssertableInertia $page): void {
                $props = $page->toArray()['props'];
                $columns = collect($props['columns'])->keyBy('name');
                $this->assertSame(['boolean', 'date'], [$columns['cheap']['type'], $columns['day']['type']]);
                $this->assertTrue($columns['total']['sortable']);
                $this->assertSame(['Plum', 'Apple'], array_column($props['items']['data'], 'name'));
                $this->assertEquals([2, 40], array_column($props['items']['data'], 'total'));
            });
    }

    public function test_a_submitted_value_of_a_computed_field_is_dropped_before_the_record_is_filled(): void
    {
        $this->field('total', 'formula', ['formula' => 'price', 'sort' => 1]);
        $this->field('note', 'string', ['sort' => 2]);
        $product = new Product;

        $data = $this->app->make(CustomFieldsExtension::class)->fill($product, ['name' => 'Apple', 'total' => 999, 'note' => 'fresh']);

        $this->assertSame(['name' => 'Apple'], $data);
        $this->assertSame(['note' => 'fresh'], $this->fields()->stored($product));
    }

    public function test_the_records_are_filtered_sorted_and_counted_by_a_formula(): void
    {
        $this->field('total', 'formula', ['formula' => 'price * 2', 'filterable' => true, 'sortable' => true]);
        $this->field('kind', 'formula', ['formula' => 'IF(price > 5; "dear"; "cheap")', 'filterable' => true]);
        $this->field('dear', 'formula', ['formula' => 'price > 5', 'filterable' => true]);

        foreach (['Apple' => 10, 'Plum' => 1, 'Cherry' => 7] as $name => $price) {
            (new Product(['name' => $name, 'active' => true, 'price' => $price]))->save();
        }

        $this->assertSame(['Apple', 'Cherry'], Product::query()->whereCustom('total', '>', 10)->orderByCustom('total', 'desc')->pluck('name')->all());
        $this->assertSame(['Plum', 'Cherry'], Product::query()->whereCustomBetween('total', 0, 14)->orderByCustom('total')->pluck('name')->all());
        $this->assertSame(['Plum'], Product::query()->whereCustom('kind', 'cheap')->pluck('name')->all());
        $this->assertSame(['Apple', 'Cherry'], Product::query()->whereCustom('dear', true)->orderBy('id')->pluck('name')->all());

        $facets = CustomFacets::for(Product::class);
        $this->assertSame(['total' => ['min' => 2.0, 'max' => 20.0]], $facets->ranges(['total']));
        $this->assertSame(['dear' => 2, 'cheap' => 1], $facets->counts(['kind'])['kind']);
        $this->assertSame([1 => 2, 0 => 1], $facets->counts(['dear'])['dear']);
    }
}
