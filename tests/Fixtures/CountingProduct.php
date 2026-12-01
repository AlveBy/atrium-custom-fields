<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\CustomFields\Tests\Fixtures;

use Atrium\Catalog\Models\Product;

/**
 * A product that counts how often it is asked for the fields of its form.
 */
final class CountingProduct extends Product
{
    public static int $asked = 0;

    public static function getAdministrationFields(): array
    {
        self::$asked++;

        return parent::getAdministrationFields();
    }

    public function getMorphClass(): string
    {
        return Product::class;
    }
}
