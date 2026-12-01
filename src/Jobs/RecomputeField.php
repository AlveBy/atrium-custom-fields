<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\CustomFields\Jobs;

use Atrium\CustomFields\CustomFields;
use Atrium\CustomFields\Formulas;
use Atrium\CustomFields\Index\Indexer;
use Atrium\CustomFields\Models\CustomField;
use Atrium\CustomFields\Support\ModuleList;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;

/**
 * Work a computed field out again in every record after its formula was
 * written or changed, and rebuild its index rows. Like ReindexField, it runs
 * at once on the sync queue and in the background on a real one.
 */
final class RecomputeField implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public function __construct(public readonly int $fieldId) {}

    public function handle(Formulas $formulas, CustomFields $fields, Indexer $indexer, ModuleList $modules): void
    {
        // A worker that runs for long may hold older definitions.
        $fields->flush();
        $field = CustomField::query()->find($this->fieldId);
        $model = $field !== null ? $modules->modelClass($field->module) : null;

        if ($field === null || $model === null) {
            return;
        }

        $formulas->recompute($model, $field);
        $indexer->reindex($model, $field);
    }
}
