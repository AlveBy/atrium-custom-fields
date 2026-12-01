<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Atrium\CustomFields;

use Atrium\Admin\Cache\RecordCache;
use Atrium\Admin\Contracts\Administrable;
use Atrium\Admin\Fields\CheckboxField;
use Atrium\Admin\Fields\Field;
use Atrium\Admin\History\ActivityLog;
use Atrium\CustomFields\Models\CustomField;
use Atrium\Language\Context;
use Atrium\Language\Formula;
use Atrium\Language\FormulaError;
use Atrium\Language\LazyValues;
use Atrium\Language\RecordFields;
use Atrium\Language\Schema;
use Atrium\Language\Types\Kind;
use Atrium\Language\Types\Type;
use Atrium\Language\Values\Date;
use Brick\Math\BigDecimal;
use Closure;
use Illuminate\Database\Eloquent\Model;
use UnexpectedValueException;

/**
 * The computed fields: a formula over the other fields of a record, worked out
 * when the record is saved and kept with its other custom values, so a list is
 * filtered and sorted by it like by any other.
 *
 * A formula names the module's own fields and the custom ones by their codes.
 * It does not read another formula, a per-site field (there is one result for
 * every site) or what looks like a secret; a translated text is the one in the
 * default language.
 */
final class Formulas
{
    /** Numbers from here on do not fit the filter index. */
    private const LIMIT = 1.0E+14;

    /** A computed text is a line. */
    private const LINE = 255;

    private const CHUNK = 500;

    /** @var array<class-string,array<int,Field>> the modules' own fields: of their code, so read once */
    private array $own = [];

    public function __construct(
        private readonly CustomFields $fields,
        private readonly RecordCache $cache,
    ) {}

    /**
     * What a formula over a module's records comes to; null for a list, a
     * record or what cannot be told before it runs.
     *
     * @param  class-string<Model&Administrable>  $model
     *
     * @throws FormulaError with the line and column of what is wrong
     */
    public function type(string $model, string $source): ?FieldType
    {
        $check = Formula::parse($source)->check($this->context(new $model));

        if (! $check->passes()) {
            throw new FormulaError($check->problems);
        }

        return match ($check->type->kind) {
            Kind::Number => FieldType::Decimal,
            Kind::Text => FieldType::String,
            Kind::Boolean => FieldType::Boolean,
            Kind::Date => FieldType::Date,
            default => null,
        };
    }

    /**
     * Write the computed values onto a record that is being saved. A record
     * that was read in part is left as it is: what was not read would count as
     * empty.
     */
    public function compute(Model $record): void
    {
        $formulas = array_filter($this->fields->all($record), static fn (CustomField $field): bool => $field->type === FieldType::Formula);

        if ($formulas === [] || $this->isUnread($record, $this->fields->column())) {
            return;
        }

        $context = $this->context($record);

        foreach ($formulas as $field) {
            $this->apply($record, $field, $context);
        }
    }

    /**
     * Work one field out again in every record of its module. Only the values
     * change: no events, no new "updated at".
     *
     * @param  class-string<Model>  $model
     */
    public function recompute(string $model, CustomField $field): void
    {
        $instance = new $model;
        $column = $this->fields->column();

        $instance->newQueryWithoutScopes()->chunkById(self::CHUNK, function ($records) use ($instance, $field, $column): void {
            foreach ($records as $record) {
                $this->apply($record, $field, $this->context($record));

                if ($record->isDirty($column)) {
                    $instance->newQueryWithoutScopes()->whereKey($record->getKey())->toBase()
                        ->update([$column => $record->getAttributes()[$column]]);
                }
            }
        });

        $this->cache->flushClass($model);
    }

    /**
     * Write one result onto a record. A formula that names what the record
     * came without leaves the value as it was.
     */
    private function apply(Model $record, CustomField $field, Context $context): void
    {
        try {
            $value = $this->value($field, $context);
        } catch (UnexpectedValueException) {
            return;
        }

        $this->fields->write($record, $field, $value);
    }

    /**
     * A field's result in a context; null when the formula cannot be worked
     * out, or comes to something else than the field holds.
     */
    private function value(CustomField $field, Context $context): float|string|bool|null
    {
        try {
            $value = Formula::parse((string) $field->formula)->evaluate($context)->value;
        } catch (FormulaError) {
            return null;
        }

        $type = FieldType::tryFrom((string) $field->result);

        return match (true) {
            // Compared as the float that is kept: rounding may reach the limit.
            $type === FieldType::Decimal && $value instanceof BigDecimal => abs($value->toFloat()) < self::LIMIT ? $value->toFloat() : null,
            $type === FieldType::String && is_string($value) => mb_substr($value, 0, self::LINE),
            $type === FieldType::Boolean && is_bool($value) => $value,
            $type === FieldType::Date && $value instanceof Date => (string) $value,
            default => null,
        };
    }

    /** The fields a formula may name, each read only when it is named. */
    private function context(Model $record): Context
    {
        $schema = Schema::make();
        $read = [];
        $locale = $this->fields->defaultLocale();
        $add = static function (string $name, Type $type, Closure $stored, ?string $checked = null) use ($schema, &$read): void {
            if ($schema->find($name) === null) {
                $schema->field($name, $type);
                $read[$name] = static fn (): mixed => RecordFields::value($type, $stored(), $checked);
            }
        };

        foreach ($this->own($record) as $field) {
            $type = RecordFields::type($field->getType());

            // The SEO fields are not on the record; a secret stays where it is.
            if ($type !== null && $field->getTab() !== 'seo' && ! ActivityLog::isSecretName($field->getColumn(), $record)) {
                $checked = $field instanceof CheckboxField ? $field->getCheckedValue() : null;
                $add($field->getName(), $type, fn (): mixed => $this->attribute($record, $field->getColumn(), $locale), $checked);
            }
        }

        foreach ($this->fields->all($record) as $definition) {
            $type = $definition->per_site ? null : self::reads($definition->type);

            if ($type !== null) {
                $add($definition->code, $type, fn (): mixed => $definition->column === null
                    ? $this->fields->value($record, $definition, $locale)
                    : $this->attribute($record, $definition->column, $locale));
            }
        }

        return Context::make($schema, new LazyValues($read));
    }

    /** @return array<int,Field> */
    private function own(Model $record): array
    {
        return $this->own[$record::class] ??= $record instanceof Administrable ? $record::getAdministrationFields() : [];
    }

    /** How a formula reads a custom field; null for a formula, which it does not. */
    private static function reads(FieldType $type): ?Type
    {
        return match ($type) {
            FieldType::String, FieldType::Text, FieldType::Select, FieldType::File, FieldType::Image => Type::text(),
            FieldType::Number, FieldType::Decimal, FieldType::Link => Type::number(),
            FieldType::Boolean => Type::boolean(),
            FieldType::Date => Type::date(),
            FieldType::MultiSelect => Type::listOf(Type::text()),
            FieldType::Formula => null,
        };
    }

    /**
     * @throws UnexpectedValueException when the record was read without this column
     */
    private function attribute(Model $record, string $column, string $locale): mixed
    {
        if ($this->isUnread($record, $column)) {
            throw new UnexpectedValueException("The record was read without [{$column}].");
        }

        return method_exists($record, 'isTranslatableAttribute') && method_exists($record, 'getTranslation') && $record->isTranslatableAttribute($column)
            ? $record->getTranslation($column, $locale)
            : $record->getAttribute($column);
    }

    /**
     * Whether a stored record came without this column. A new one, or one just
     * created, has no more than it was given.
     */
    private function isUnread(Model $record, string $column): bool
    {
        return $record->exists && ! $record->wasRecentlyCreated
            && ! array_key_exists($column, $record->getAttributes()) && ! $record->hasAnyGetMutator($column);
    }
}
