<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the custom fields' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/custom-fields',

    'groups' => [
        'custom_fields' => 'Fields and form tabs added to any module from the panel, without code.',
    ],

    'pages' => [
        'custom_fields' => [
            'summary' => 'Fields added to modules without code. They appear in the module\'s form, list, filters and API.',
            'about' => 'A field belongs to one module and has a name, a code and a type; these three cannot be changed once it exists. Filterable lets visitors filter by it on the site, Sortable lets the list be sorted by it. Tab puts it on a tab of the form, the module\'s own or one added under Custom tabs.',
            'steps' => [
                'Press Fields in the list of a module, or Add a field here and choose the Module.',
                'Give the field a name, a code and a type; for a list, type the options, one per line.',
                'Tick Show in the list, Filterable or Sortable where you need them.',
                'Open a record of the module: the field is on its form.',
            ],
            'empty' => 'Fields added to modules appear here. Press Fields in the list of a module to add one to it.',
            'related' => ['custom_field_tabs'],
        ],
        'custom_field_tabs' => [
            'summary' => 'Tabs added to the form of a module, to group its custom fields.',
            'about' => 'A tab shows on the module\'s form only while it has fields: choose it in the Tab of a field. Sort places it among the form\'s own tabs. Deleting a tab moves its fields to the default tab, and their values stay.',
            'steps' => [
                'Press Tabs in the list of a module, or Add a tab here and choose the Module.',
                'Give the tab a name and a code, and a Sort to place it.',
                'Open Custom fields and choose the tab in the Tab of each field.',
            ],
            'empty' => 'Tabs added to the forms of modules appear here. A tab shows on a form once a field is put on it.',
            'related' => ['custom_fields'],
        ],
    ],
];
