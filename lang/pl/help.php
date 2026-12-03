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
        'custom_fields' => 'Pola i zakładki formularza dodawane do dowolnego modułu z panelu, bez kodu.',
    ],

    'pages' => [
        'custom_fields' => [
            'summary' => 'Pola dodane do modułów bez kodu. Pojawiają się w formularzu, liście, filtrach i API modułu.',
            'about' => 'Pole należy do jednego modułu i ma nazwę, kod i typ; tych trzech rzeczy nie można zmienić po jego utworzeniu. „Filtrowalne” pozwala odwiedzającym filtrować według niego w witrynie, „Sortowalne” pozwala sortować według niego listę. „Zakładka” umieszcza je na zakładce formularza, własnej zakładce modułu lub dodanej w „Własne zakładki”.',
            'steps' => [
                'Naciśnij „Pola” na liście modułu albo „Dodaj pole” tutaj i wybierz „Moduł”.',
                'Nadaj polu nazwę, kod i typ; dla listy wpisz opcje, po jednej w wierszu.',
                'Zaznacz „Pokaż na liście”, „Filtrowalne” lub „Sortowalne” tam, gdzie są potrzebne.',
                'Otwórz rekord modułu: pole jest w jego formularzu.',
            ],
            'empty' => 'Tutaj pojawiają się pola dodane do modułów. Naciśnij „Pola” na liście modułu, aby dodać do niego pole.',
            'related' => ['custom_field_tabs'],
        ],
        'custom_field_tabs' => [
            'summary' => 'Zakładki dodane do formularza modułu, aby grupować jego dodatkowe pola.',
            'about' => 'Zakładka jest widoczna w formularzu modułu tylko wtedy, gdy ma pola: wybierz ją w „Zakładka” pola. „Sortowanie” ustawia ją wśród zakładek samego formularza. Usunięcie zakładki przenosi jej pola na zakładkę domyślną, a ich wartości zostają.',
            'steps' => [
                'Naciśnij „Zakładki” na liście modułu albo „Dodaj zakładkę” tutaj i wybierz „Moduł”.',
                'Nadaj zakładce nazwę i kod oraz „Sortowanie”, aby ją ustawić.',
                'Otwórz „Pola dodatkowe” i wybierz zakładkę w „Zakładka” każdego pola.',
            ],
            'empty' => 'Tutaj pojawiają się zakładki dodane do formularzy modułów. Zakładka jest widoczna w formularzu, gdy umieści się na niej pole.',
            'related' => ['custom_fields'],
        ],
    ],
];
