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
        'custom_fields' => 'Campos y pestañas de formulario que se añaden a cualquier módulo desde el panel, sin código.',
    ],

    'pages' => [
        'custom_fields' => [
            'summary' => 'Campos añadidos a los módulos sin código. Aparecen en el formulario, la lista, los filtros y la API del módulo.',
            'about' => 'Un campo pertenece a un módulo y tiene un nombre, un código y un tipo; estos tres no se pueden cambiar una vez creado. «Filtrable» permite a los visitantes filtrar por él en el sitio, «Ordenable» permite ordenar la lista por él. «Pestaña» lo coloca en una pestaña del formulario, propia del módulo o añadida en «Pestañas propias».',
            'steps' => [
                'Pulse «Campos» en la lista de un módulo, o «Añadir un campo» aquí, y elija el «Módulo».',
                'Dé al campo un nombre, un código y un tipo; para una lista, escriba las opciones, una por línea.',
                'Marque «Mostrar en la lista», «Filtrable» u «Ordenable» donde lo necesite.',
                'Abra un registro del módulo: el campo está en su formulario.',
            ],
            'empty' => 'Aquí aparecen los campos añadidos a los módulos. Pulse «Campos» en la lista de un módulo para añadirle uno.',
            'related' => ['custom_field_tabs'],
        ],
        'custom_field_tabs' => [
            'summary' => 'Pestañas añadidas al formulario de un módulo para agrupar sus campos personalizados.',
            'about' => 'Una pestaña solo se muestra en el formulario del módulo mientras tiene campos: elíjala en la «Pestaña» de un campo. «Orden» la sitúa entre las pestañas propias del formulario. Al eliminar una pestaña, sus campos pasan a la pestaña por defecto y sus valores se conservan.',
            'steps' => [
                'Pulse «Pestañas» en la lista de un módulo, o «Añadir una pestaña» aquí, y elija el «Módulo».',
                'Dé a la pestaña un nombre, un código y un «Orden» para situarla.',
                'Abra «Campos personalizados» y elija la pestaña en la «Pestaña» de cada campo.',
            ],
            'empty' => 'Aquí aparecen las pestañas añadidas a los formularios de los módulos. Una pestaña se muestra en un formulario en cuanto se coloca un campo en ella.',
            'related' => ['custom_fields'],
        ],
    ],
];
