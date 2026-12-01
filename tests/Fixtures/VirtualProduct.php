<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\CustomFields\Tests\Fixtures;

use Atrium\Admin\Fields\TextField;
use Atrium\Catalog\Models\Product;

/**
 * A product whose form has what a formula must be careful with: a field with no
 * column, one read by an accessor, a secret and a field of the SEO tab.
 */
final class VirtualProduct extends Product
{
    public static function getAdministrationFields(): array
    {
        return [
            ...parent::getAdministrationFields(),
            TextField::make('virtual'),
            TextField::make('shout'),
            TextField::make('api_token'),
            TextField::make('summary')->tab('seo'),
        ];
    }

    public function getMorphClass(): string
    {
        return Product::class;
    }

    protected function getShoutAttribute(): string
    {
        return mb_strtoupper((string) $this->name);
    }
}
