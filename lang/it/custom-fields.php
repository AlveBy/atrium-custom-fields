<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'module' => 'Campi personalizzati',
    'create' => 'Aggiungi un campo',
    'button' => 'Campi (:count)',
    'all_sites' => 'Tutti i siti',
    'computed' => 'Calcolato da una formula al salvataggio del record.',
    'types' => [
        'string' => 'Riga',
        'text' => 'Testo',
        'number' => 'Numero intero',
        'decimal' => 'Numero decimale',
        'boolean' => 'Sì / no',
        'date' => 'Data',
        'select' => 'Elenco',
        'multiselect' => 'Scelta multipla',
        'link' => 'Collegamento a un record',
        'file' => 'File',
        'image' => 'Immagine',
        'formula' => 'Formula',
    ],
    'fields' => [
        'module' => 'Modulo',
        'label' => 'Nome',
        'code' => 'Codice',
        'type' => 'Tipo',
        'options' => 'Opzioni',
        'formula' => 'Formula',
        'link_module' => 'Modulo collegato',
        'hint' => 'Suggerimento',
        'tab' => 'Scheda',
        'required' => 'Obbligatorio',
        'show_in_list' => 'Mostra nell\'elenco',
        'filterable' => 'Filtrabile',
        'sortable' => 'Ordinabile',
        'searchable' => 'Ricercabile',
        'translatable' => 'Traducibile',
        'per_site' => 'Per sito',
        'site' => 'Sito',
    ],
    'hints' => [
        'fixed' => 'Non si può cambiare dopo la creazione del campo.',
        'code' => 'Lettere latine, cifre e _, iniziando con una lettera: il nome del campo nell\'API, nei filtri e nei template.',
        'options' => 'Un\'opzione per riga: valore = Etichetta, o solo l\'etichetta.',
        'formula' => 'Per una formula: calcolata dagli altri campi del record tramite i loro codici, per esempio price * quantity. Non legge un\'altra formula né un campo diverso per ogni sito.',
        'link_module' => 'Per un collegamento: il modulo ai cui record punta.',
        'tab' => 'La scheda del modulo, propria o aggiunta sotto «Schede»; se manca, il campo va sulla prima.',
        'filterable' => 'Filtri e conteggi di un pannello negozio: i valori vengono copiati in un indice veloce.',
        'sortable' => 'Elenco e API si possono ordinare per questo campo.',
        'searchable' => 'La ricerca dell\'elenco guarda anche qui.',
        'translatable' => 'Un valore per ogni lingua dei contenuti.',
        'per_site' => 'Un valore per ogni sito.',
        'site' => 'Mostra il campo su un solo sito.',
    ],
    'errors' => [
        'fixed' => 'Non si può cambiare: i record tengono i valori con questo codice e tipo.',
        'code_taken' => 'Il modulo ha già un campo con questo codice.',
        'code_column' => 'Il modulo usa già questo nome.',
        'translatable' => 'Solo una riga o un testo possono essere traducibili.',
        'filterable' => 'Non si può filtrare per testo, file o immagine.',
        'sortable' => 'Si può ordinare solo per un valore singolo.',
        'searchable' => 'Si cerca solo in una riga o un testo, non per sito.',
        'options' => 'Indica le opzioni, una per riga.',
        'link_module' => 'Scegli il modulo a cui punta il collegamento.',
        'promoted' => 'Il campo è nella colonna :column: un valore per tutte le lingue e i siti.',
        'formula_required' => 'Scrivi la formula.',
        'formula_result' => 'La formula deve dare un numero, un testo, una data o sì / no.',
        'formula_value' => 'Un campo calcolato è un solo valore dato dalla sua formula: non può essere obbligatorio né diverso per ogni sito.',
    ],
    'tabs' => [
        'module' => 'Schede proprie',
        'create' => 'Aggiungi una scheda',
        'button' => 'Schede (:count)',
        'hints' => [
            'code' => 'Lettere latine, cifre e _, a partire da una lettera. Il campo indica la sua scheda con questo codice.',
            'sort' => 'Il posto della scheda tra quelle del modulo: più piccolo è il numero, più vicina all’inizio. Le schede del modulo sono numerate 0, 10, 20 …; una nuova è l’ultima (500).',
            'site' => 'Mostra la scheda su un solo sito.',
        ],
        'errors' => [
            'code_taken' => 'Il modulo ha già una scheda con questo codice.',
        ],
    ],
];
