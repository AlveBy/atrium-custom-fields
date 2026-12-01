<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\CustomFields\Tests\Fixtures;

use Atrium\Admin\Traits\Translatable;
use Atrium\Catalog\Models\Product;
use Spatie\Translatable\Attributes\Translatable as TranslatableColumns;

/**
 * A product whose name is written in every language.
 */
#[TranslatableColumns(['name'])]
final class TranslatedProduct extends Product
{
    use Translatable;

    public function getMorphClass(): string
    {
        return Product::class;
    }
}
