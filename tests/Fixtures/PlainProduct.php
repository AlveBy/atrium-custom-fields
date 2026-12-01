<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\CustomFields\Tests\Fixtures;

use Atrium\Catalog\Models\Product;
use Illuminate\Database\Eloquent\Model;

/**
 * The products' table behind a model that is no module: it has no form, so a
 * formula reads only its custom fields.
 */
final class PlainProduct extends Model
{
    protected $table = 'catalog_products';

    public function getMorphClass(): string
    {
        return Product::class;
    }
}
