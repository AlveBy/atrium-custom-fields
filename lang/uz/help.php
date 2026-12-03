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
        'custom_fields' => 'Istalgan modulga paneldan, kodsiz qoʻshiladigan maydonlar va forma yorliqlari.',
    ],

    'pages' => [
        'custom_fields' => [
            'summary' => 'Modullarga kodsiz qoʻshilgan maydonlar. Ular modul formasi, roʻyxati, filtrlari va API da paydo boʻladi.',
            'about' => 'Maydon bitta modulga tegishli, uning nomi, kodi va turi bor; yaratilgandan keyin bu uchtasi oʻzgarmaydi. «Filtrlanadigan» tashrif buyuruvchilarga saytda shu maydon boʻyicha filtrlash imkonini beradi, «Saralanadigan» roʻyxatni u boʻyicha saralash imkonini beradi. «Yorliq» maydonni forma yorligʻiga qoʻyadi: modulning oʻz yorligʻiga yoki «Oʻz yorliqlari»da qoʻshilganiga.',
            'steps' => [
                'Modul roʻyxatida «Maydonlar»ni yoki shu yerda «Maydon qo\'shish»ni bosing va «Modul»ni tanlang.',
                'Maydonga nom, kod va tur bering; roʻyxat uchun variantlarni har qatorga bittadan yozing.',
                'Kerakli joyda «Ro\'yxatda ko\'rsatish», «Filtrlanadigan» yoki «Saralanadigan»ni belgilang.',
                'Modul yozuvini oching: maydon uning formasida turibdi.',
            ],
            'empty' => 'Modullarga qoʻshilgan maydonlar shu yerda koʻrinadi. Modulga maydon qoʻshish uchun uning roʻyxatida «Maydonlar»ni bosing.',
            'related' => ['custom_field_tabs'],
        ],
        'custom_field_tabs' => [
            'summary' => 'Qoʻshimcha maydonlarni guruhlash uchun modul formasiga qoʻshilgan yorliqlar.',
            'about' => 'Yorliq modul formasida faqat unda maydonlar boʻlganda koʻrinadi: uni maydonning «Yorliq» qismida tanlang. «Saralash» uni formaning oʻz yorliqlari orasiga joylashtiradi. Yorliq oʻchirilsa, uning maydonlari standart yorliqqa oʻtadi, qiymatlari esa saqlanib qoladi.',
            'steps' => [
                'Modul roʻyxatida «Yorliqlar»ni yoki shu yerda «Yorliq qoʻshish»ni bosing va «Modul»ni tanlang.',
                'Yorliqqa nom, kod va joyini belgilaydigan «Saralash» bering.',
                '«Qo\'shimcha maydonlar»ni oching va har bir maydonning «Yorliq» qismida yorliqni tanlang.',
            ],
            'empty' => 'Modul formalariga qoʻshilgan yorliqlar shu yerda koʻrinadi. Yorliq unga maydon qoʻyilganda formada koʻrinadi.',
            'related' => ['custom_fields'],
        ],
    ],
];
