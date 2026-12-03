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
        'custom_fields' => 'Campos e abas de formulário adicionados a qualquer módulo pelo painel, sem código.',
    ],

    'pages' => [
        'custom_fields' => [
            'summary' => 'Campos adicionados aos módulos sem código. Aparecem no formulário, na lista, nos filtros e na API do módulo.',
            'about' => 'Um campo pertence a um módulo e tem nome, código e tipo; esses três não podem ser alterados depois que ele existe. “Filtrável” permite que os visitantes filtrem por ele no site, “Ordenável” permite ordenar a lista por ele. “Aba” o coloca em uma aba do formulário, uma do próprio módulo ou uma adicionada em “Abas próprias”.',
            'steps' => [
                'Clique em “Campos” na lista de um módulo, ou em “Adicionar campo” aqui e escolha o “Módulo”.',
                'Dê ao campo um nome, um código e um tipo; para uma lista, digite as opções, uma por linha.',
                'Marque “Mostrar na lista”, “Filtrável” ou “Ordenável” onde precisar.',
                'Abra um registro do módulo: o campo está no formulário dele.',
            ],
            'empty' => 'Os campos adicionados aos módulos aparecem aqui. Clique em “Campos” na lista de um módulo para adicionar um a ele.',
            'related' => ['custom_field_tabs'],
        ],
        'custom_field_tabs' => [
            'summary' => 'Abas adicionadas ao formulário de um módulo, para agrupar seus campos personalizados.',
            'about' => 'Uma aba aparece no formulário do módulo só enquanto tiver campos: escolha-a em “Aba” de um campo. “Ordem” a posiciona entre as abas próprias do formulário. Excluir uma aba move seus campos para a aba padrão, e os valores deles permanecem.',
            'steps' => [
                'Clique em “Abas” na lista de um módulo, ou em “Adicionar uma aba” aqui e escolha o “Módulo”.',
                'Dê à aba um nome e um código, e uma “Ordem” para posicioná-la.',
                'Abra “Campos personalizados” e escolha a aba em “Aba” de cada campo.',
            ],
            'empty' => 'As abas adicionadas aos formulários dos módulos aparecem aqui. Uma aba aparece em um formulário quando um campo é colocado nela.',
            'related' => ['custom_fields'],
        ],
    ],
];
