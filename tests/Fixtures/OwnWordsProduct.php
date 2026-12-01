<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\CustomFields\Tests\Fixtures;

use Atrium\Catalog\Models\Product;

/**
 * A product with a getTranslation() that has nothing to do with translatable
 * attributes: it has none.
 */
final class OwnWordsProduct extends Product
{
    public function getTranslation(string $column, string $locale): string
    {
        return 'other';
    }

    public function getMorphClass(): string
    {
        return Product::class;
    }
}
