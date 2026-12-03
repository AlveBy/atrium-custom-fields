<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the custom fields' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/custom-fields',

    'groups' => [
        'custom_fields' => '无需编写代码，从面板为任意模块添加的字段和表单标签页。',
    ],

    'pages' => [
        'custom_fields' => [
            'summary' => '无需代码添加到模块的字段，会出现在模块的表单、列表、筛选和 API 中。',
            'about' => '字段属于一个模块，有名称、代码和类型；创建后这三项不能更改。“可筛选”让访客在网站上按它筛选，“可排序”让列表可以按它排序。“标签页”决定它在表单的哪个标签页上，可以是模块自带的，也可以是在“自定义标签页”中添加的。',
            'steps' => [
                '在模块的列表中点击“字段”，或在这里点击“添加字段”并选择“模块”。',
                '为字段填写名称、代码和类型；如果是列表，请输入选项，每行一个。',
                '按需勾选“在列表中显示”“可筛选”或“可排序”。',
                '打开该模块的一条记录：字段就在它的表单上。',
            ],
            'empty' => '添加到模块的字段会显示在这里。在模块的列表中点击“字段”即可为它添加字段。',
            'related' => ['custom_field_tabs'],
        ],
        'custom_field_tabs' => [
            'summary' => '添加到模块表单中的标签页，用于归类自定义字段。',
            'about' => '标签页只有在包含字段时才会出现在模块的表单上：请在字段的“标签页”中选择它。“排序”决定它在表单自带标签页中的位置。删除标签页后，其中的字段会移到默认标签页，字段的值保持不变。',
            'steps' => [
                '在模块的列表中点击“标签页”，或在这里点击“添加标签页”并选择“模块”。',
                '为标签页填写名称和代码，并用“排序”确定位置。',
                '打开“自定义字段”，在每个字段的“标签页”中选择该标签页。',
            ],
            'empty' => '添加到模块表单的标签页会显示在这里。标签页放入字段后才会出现在表单上。',
            'related' => ['custom_fields'],
        ],
    ],
];
