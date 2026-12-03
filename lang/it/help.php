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
        'custom_fields' => 'Campi e schede aggiunti a qualsiasi modulo dal pannello, senza codice.',
    ],

    'pages' => [
        'custom_fields' => [
            'summary' => 'Campi aggiunti ai moduli senza codice. Compaiono nel modulo di modifica, nell’elenco, nei filtri e nell’API.',
            'about' => 'Un campo appartiene a un modulo e ha un nome, un codice e un tipo; questi tre non si possono cambiare dopo la creazione. «Filtrabile» permette ai visitatori di filtrare per quel campo sul sito, «Ordinabile» permette di ordinare l’elenco in base a esso. «Scheda» lo mette in una scheda del modulo di modifica, una propria del modulo o una aggiunta in «Schede proprie».',
            'steps' => [
                'Premi «Campi» nell’elenco di un modulo, oppure «Aggiungi un campo» qui e scegli il «Modulo».',
                'Dai al campo un nome, un codice e un tipo; per un elenco, scrivi le opzioni, una per riga.',
                'Spunta «Mostra nell’elenco», «Filtrabile» o «Ordinabile» dove ti servono.',
                'Apri un record del modulo: il campo è nel suo modulo di modifica.',
            ],
            'empty' => 'Qui compaiono i campi aggiunti ai moduli. Premi «Campi» nell’elenco di un modulo per aggiungerne uno.',
            'related' => ['custom_field_tabs'],
        ],
        'custom_field_tabs' => [
            'summary' => 'Schede aggiunte al modulo di modifica di un modulo, per raggruppare i suoi campi personalizzati.',
            'about' => 'Una scheda appare nel modulo di modifica solo finché contiene dei campi: sceglila in «Scheda» di un campo. «Ordinamento» la colloca tra le schede proprie del modulo. Eliminare una scheda sposta i suoi campi nella scheda predefinita, e i loro valori restano.',
            'steps' => [
                'Premi «Schede» nell’elenco di un modulo, oppure «Aggiungi una scheda» qui e scegli il «Modulo».',
                'Dai alla scheda un nome e un codice, e un «Ordinamento» per collocarla.',
                'Apri «Campi personalizzati» e scegli la scheda in «Scheda» di ogni campo.',
            ],
            'empty' => 'Qui compaiono le schede aggiunte ai moduli di modifica. Una scheda appare quando le viene assegnato un campo.',
            'related' => ['custom_fields'],
        ],
    ],
];
