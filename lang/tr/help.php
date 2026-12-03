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
        'custom_fields' => 'Panelden, kod yazmadan herhangi bir modüle eklenen alanlar ve form sekmeleri.',
    ],

    'pages' => [
        'custom_fields' => [
            'summary' => 'Modüllere kodsuz eklenen alanlar. Modülün formunda, listesinde, filtrelerinde ve API’sinde görünürler.',
            'about' => 'Bir alan tek bir modüle aittir ve bir adı, bir kodu ve bir türü vardır; bu üçü alan oluşturulduktan sonra değiştirilemez. “Filtrelenebilir”, ziyaretçilerin sitede ona göre filtrelemesini; “Sıralanabilir”, listenin ona göre sıralanmasını sağlar. “Sekme”, alanı formun bir sekmesine koyar: modülün kendi sekmesine ya da “Özel sekmeler” altında eklenmiş bir sekmeye.',
            'steps' => [
                'Bir modülün listesinde “Alanlar” düğmesine basın ya da burada “Alan ekle” düğmesine basıp “Modül” seçin.',
                'Alana bir ad, bir kod ve bir tür verin; liste türünde seçenekleri her satıra bir tane yazın.',
                'Gerektiğinde “Listede göster”, “Filtrelenebilir” veya “Sıralanabilir” seçeneğini işaretleyin.',
                'Modülün bir kaydını açın: alan, formunda yer alır.',
            ],
            'empty' => 'Modüllere eklenen alanlar burada görünür. Bir modüle alan eklemek için o modülün listesinde “Alanlar” düğmesine basın.',
            'related' => ['custom_field_tabs'],
        ],
        'custom_field_tabs' => [
            'summary' => 'Bir modülün formuna, özel alanlarını gruplamak için eklenen sekmeler.',
            'about' => 'Bir sekme, modülün formunda yalnızca içinde alan olduğu sürece görünür: onu bir alanın “Sekme” seçeneğinde seçin. “Sıralama”, onu formun kendi sekmeleri arasına yerleştirir. Bir sekme silindiğinde alanları varsayılan sekmeye taşınır ve değerleri korunur.',
            'steps' => [
                'Bir modülün listesinde “Sekmeler” düğmesine basın ya da burada “Sekme ekle” düğmesine basıp “Modül” seçin.',
                'Sekmeye bir ad ve bir kod verin, yerini belirlemek için de “Sıralama” girin.',
                '“Özel alanlar” bölümünü açın ve her alanın “Sekme” seçeneğinde sekmeyi seçin.',
            ],
            'empty' => 'Modüllerin formlarına eklenen sekmeler burada görünür. Bir sekme, içine bir alan konduğunda formda görünür.',
            'related' => ['custom_fields'],
        ],
    ],
];
