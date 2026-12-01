<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\CustomFields\Tests\Feature;

use Atrium\Admin\Hooks\Hooks;
use Atrium\Brands\Models\Brand;
use Atrium\Catalog\Models\Product;
use Atrium\CustomFields\Admin\CustomFieldsExtension;
use Atrium\CustomFields\Models\CustomField;
use Atrium\CustomFields\Tests\TestCase;
use Atrium\Theme\Data\Condition;
use Atrium\Theme\Data\DataField;
use Atrium\Theme\Data\Item;
use Atrium\Theme\Data\Selection;
use Atrium\Theme\Data\Source;
use Atrium\Theme\Data\Sources;

/**
 * Custom fields in the theme's data blocks: what the site may filter and sort
 * by, and what a card shows of them.
 */
final class SiteDataTest extends TestCase
{
    private function source(): Source
    {
        $source = $this->app->make(Sources::class)->get('catalog_products');
        $this->assertNotNull($source);

        return $source;
    }

    /**
     * @param  array<int,Condition>  $conditions
     * @return array<int,string>
     */
    private function titles(array $conditions = [], string $sort = Selection::MODULE_ORDER, bool $descending = false): array
    {
        return array_map(
            static fn (Item $item): string => $item->title,
            $this->source()->items(new Selection($conditions, $sort, $descending))->items(),
        );
    }

    /**
     * @param  array<string,mixed>  $attributes
     */
    private function usable(string $code, string $type, array $attributes = []): CustomField
    {
        return $this->field($code, $type, ['filterable' => true, 'sortable' => true, ...$attributes]);
    }

    public function test_the_data_blocks_filter_and_sort_by_what_the_definition_allows(): void
    {
        $this->usable('weight', 'decimal');
        $this->field('plain', 'number');
        $this->field('only_sorted', 'number', ['sortable' => true]);
        $this->field('only_filtered', 'number', ['filterable' => true]);
        // A text has no index: nothing to filter or sort by.
        $this->usable('story', 'text');
        $this->field('cost', 'decimal', ['filterable' => true])->forceFill(['column' => 'price'])->save();
        $this->field('motto', 'string')->forceFill(['column' => 'article'])->save();

        $flags = array_map(
            static fn (array $field): array => [$field['filter'], $field['sort']],
            $this->app->make(CustomFieldsExtension::class)->dataFields(Product::class),
        );
        ksort($flags);

        $this->assertSame([
            'cost' => [true, true],
            'motto' => [false, true],
            'only_filtered' => [true, false],
            'only_sorted' => [false, true],
            'plain' => [false, false],
            'story' => [false, false],
            'weight' => [true, true],
        ], $flags);
        // The definitions have no custom fields, whatever the table says.
        $this->field('note', 'number', ['module' => (new CustomField)->getMorphClass()]);
        $this->assertSame([], $this->app->make(CustomFieldsExtension::class)->dataFields(CustomField::class));

        // What another package told the data blocks stays.
        $other = ['filter' => false, 'sort' => false, 'value' => static fn (): null => null];
        $told = $this->app->make(Hooks::class)->apply(Sources::FIELDS, ['other' => $other], Product::class);

        $this->assertSame($other, $told['other']);
        $this->assertTrue($told['weight']['filter']);

        $fields = array_map(static fn (DataField $field): array => [$field->filterable, $field->sortable], $this->source()->fields());

        $this->assertSame([true, true], $fields['weight']);
        $this->assertSame([false, false], $fields['plain']);
        $this->assertSame([true, false], $fields['only_filtered']);
        // The module's own fields are still its own.
        $this->assertArrayHasKey('price', $fields);
    }

    public function test_the_records_are_narrowed_and_ordered_by_custom_fields(): void
    {
        $this->usable('weight', 'decimal');
        $this->usable('made', 'date');
        $this->usable('boxed', 'boolean');
        $this->usable('size', 'select', ['options' => ['en' => "s = Small\nl = Large"]]);
        $this->usable('uses', 'multiselect', ['options' => ['en' => "home = Home\nwork = Work"]]);
        $this->usable('maker', 'link', ['link_module' => Brand::class]);
        $acme = Brand::query()->create(['name' => 'Acme', 'code' => 'acme', 'active' => true]);
        $this->product('Anvil', ['weight' => 50, 'made' => '2026-01-10', 'boxed' => true, 'size' => 'l', 'uses' => ['work'], 'maker' => $acme->id]);
        $this->product('Brush', ['weight' => 0.5, 'made' => '2026-03-10', 'boxed' => false, 'size' => 's', 'uses' => ['home', 'work']]);
        $this->product('Cup', ['size' => 's', 'uses' => ['home']]);

        $this->assertEqualsCanonicalizing(['Anvil'], $this->titles([new Condition('weight', [], '1', null)]));
        $this->assertEqualsCanonicalizing(['Brush'], $this->titles([new Condition('weight', [], null, '1')]));
        $this->assertEqualsCanonicalizing(['Brush'], $this->titles([new Condition('made', [], '2026-02-01', '2026-04-01')]));
        $this->assertEqualsCanonicalizing(['Anvil'], $this->titles([new Condition('boxed', ['1'])]));
        $this->assertEqualsCanonicalizing(['Brush'], $this->titles([new Condition('boxed', ['0'])]));
        $this->assertEqualsCanonicalizing(['Brush', 'Cup'], $this->titles([new Condition('size', ['s'])]));
        $this->assertEqualsCanonicalizing(['Anvil', 'Brush', 'Cup'], $this->titles([new Condition('size', ['s', 'l'])]));
        $this->assertEqualsCanonicalizing(['Brush', 'Cup'], $this->titles([new Condition('uses', ['home'])]));
        $this->assertEqualsCanonicalizing(['Anvil'], $this->titles([new Condition('maker', [(string) $acme->id])]));

        $this->assertSame(['Brush', 'Anvil', 'Cup'], $this->titles(sort: 'weight'));
        $this->assertSame(['Anvil', 'Brush', 'Cup'], $this->titles(sort: 'weight', descending: true));
        $this->assertSame(['Anvil'], $this->titles([new Condition('weight', [], '1', null)], 'made'));
    }

    public function test_the_data_blocks_show_filter_and_sort_by_a_computed_field(): void
    {
        $this->field('total', 'formula', ['formula' => 'price * 2', 'filterable' => true, 'sortable' => true]);
        $this->field('pitch', 'formula', ['formula' => 'name & "!"', 'sort' => 600]);

        foreach (['Anvil' => 30, 'Brush' => 2, 'Cup' => 5] as $name => $price) {
            $this->product($name)->update(['price' => $price]);
        }

        $this->assertSame(['Cup', 'Anvil'], $this->titles([new Condition('total', [], '6', null)], 'total'));
        $this->assertSame(['Anvil', 'Cup', 'Brush'], $this->titles(sort: 'total', descending: true));

        $fields = $this->source()->fields();
        $this->assertSame([true, true], [$fields['total']->filterable, $fields['total']->sortable]);
        $this->assertSame([false, false], [$fields['pitch']->filterable, $fields['pitch']->sortable]);

        $first = $this->source()->items(new Selection(sort: Selection::BY_TITLE, show: ['total', 'pitch']))->items()[0];
        $lines = array_column($first->lines, 'value', 'label');
        $this->assertSame(60.0, (float) $lines['Total']);
        $this->assertSame('Anvil!', $lines['Pitch']);
    }

    public function test_a_card_shows_the_custom_values_by_their_names(): void
    {
        $this->field('weight', 'decimal', ['sort' => 1]);
        $this->field('made', 'date', ['sort' => 2]);
        $this->field('size', 'select', ['sort' => 3, 'options' => ['en' => "s = Small\nl = Large"]]);
        $this->field('uses', 'multiselect', ['sort' => 4, 'options' => ['en' => "home = Home\nwork = Work"]]);
        $this->field('maker', 'link', ['sort' => 5, 'link_module' => Brand::class]);
        $this->field('motto', 'string', ['sort' => 6, 'translatable' => true]);
        $this->field('boxed', 'boolean', ['sort' => 7]);
        $acme = Brand::query()->create(['name' => 'Acme', 'code' => 'acme', 'active' => true]);
        $gone = Brand::query()->create(['name' => 'Gone', 'code' => 'gone', 'active' => false]);
        $this->product('Anvil', ['weight' => 50, 'made' => '2026-01-10', 'size' => 'l', 'uses' => ['home', 'work'], 'maker' => $acme->id, 'motto' => 'Heavy', 'boxed' => true]);
        $this->product('Brush', ['maker' => $gone->id, 'uses' => []]);
        $this->product('Cup');
        $show = ['weight', 'made', 'size', 'uses', 'maker', 'motto', 'boxed'];

        $lines = [];

        foreach ($this->source()->items(new Selection(sort: Selection::BY_TITLE, show: $show))->items() as $item) {
            $lines[$item->title] = array_column($item->lines, 'value', 'label');
        }

        $this->assertSame(
            ['Made' => 'January 10, 2026', 'Size' => 'Large', 'Uses' => 'Home, Work', 'Maker' => 'Acme', 'Motto' => 'Heavy'],
            array_diff_key($lines['Anvil'], ['Weight' => 0]),
        );
        $this->assertSame(50.0, (float) $lines['Anvil']['Weight']);
        $this->assertSame([], $lines['Brush']);
        $this->assertSame([], $lines['Cup']);
        $this->assertSame([$acme->id => 'Acme'], $this->source()->options('maker'));
        $this->assertSame(['s' => 'Small', 'l' => 'Large'], $this->source()->options('size'));
    }
}
