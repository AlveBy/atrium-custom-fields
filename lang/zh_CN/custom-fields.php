<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'module' => '自定义字段',
    'create' => '添加字段',
    'button' => '字段 (:count)',
    'all_sites' => '所有站点',
    'computed' => '保存记录时按公式计算。',
    'types' => [
        'string' => '单行文本',
        'text' => '文本',
        'number' => '整数',
        'decimal' => '小数',
        'boolean' => '是 / 否',
        'date' => '日期',
        'select' => '列表',
        'multiselect' => '多选',
        'link' => '关联记录',
        'file' => '文件',
        'image' => '图片',
        'formula' => '公式',
    ],
    'fields' => [
        'module' => '模块',
        'label' => '名称',
        'code' => '代码',
        'type' => '类型',
        'options' => '选项',
        'formula' => '公式',
        'link_module' => '关联模块',
        'hint' => '提示',
        'tab' => '标签页',
        'required' => '必填',
        'show_in_list' => '在列表中显示',
        'filterable' => '可筛选',
        'sortable' => '可排序',
        'searchable' => '可搜索',
        'translatable' => '可翻译',
        'per_site' => '按站点区分',
        'site' => '站点',
    ],
    'hints' => [
        'fixed' => '字段创建后不可更改。',
        'code' => '拉丁字母、数字和 _，以字母开头：字段在 API、筛选和模板中的名称。',
        'options' => '每行一个选项：值 = 标签，或仅写标签。',
        'formula' => '用于公式：按字段代码根据记录的其他字段计算，例如 price * quantity。它不读取其他公式字段，也不读取按站点区分的字段。',
        'link_module' => '用于关联：所指向记录的模块。',
        'tab' => '模块表单的标签页，可以是自带的，也可以是在“标签页”中添加的；若不存在，字段显示在第一个标签页。',
        'filterable' => '商店面板的筛选和计数：值会复制到快速索引中。',
        'sortable' => '列表和 API 可按此字段排序。',
        'searchable' => '列表搜索也会查找此字段。',
        'translatable' => '每种内容语言一个值。',
        'per_site' => '每个站点一个值。',
        'site' => '仅在一个站点显示此字段。',
    ],
    'errors' => [
        'fixed' => '不可更改：记录以此代码和类型保存值。',
        'code_taken' => '该模块已有此代码的字段。',
        'code_column' => '该模块已使用此名称。',
        'translatable' => '只有单行文本或文本可以翻译。',
        'filterable' => '无法按文本、文件或图片筛选。',
        'sortable' => '只能按单个值排序。',
        'searchable' => '只能搜索非按站点区分的单行文本或文本。',
        'options' => '请填写选项，每行一个。',
        'link_module' => '请选择关联指向的模块。',
        'promoted' => '该字段位于列 :column 中：所有语言和站点共用一个值。',
        'formula_required' => '请填写公式。',
        'formula_result' => '公式的结果必须是数字、文本、日期或是 / 否。',
        'formula_value' => '计算字段是由公式算出的单一值：不能设为必填，也不能按站点区分。',
    ],
    'tabs' => [
        'module' => '自定义标签页',
        'create' => '添加标签页',
        'button' => '标签页（:count）',
        'hints' => [
            'code' => '拉丁字母、数字和 _，以字母开头。字段通过此代码指定自己的标签页。',
            'sort' => '标签页在表单标签页中的位置：数字越小越靠前。模块自带的标签页编号为 0、10、20 …；新标签页排在最后（500）。',
            'site' => '仅在一个站点上显示该标签页。',
        ],
        'errors' => [
            'code_taken' => '该模块的表单已有使用此代码的标签页。',
        ],
    ],
];
