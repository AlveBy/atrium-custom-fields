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
        'custom_fields' => 'Felder und Formularreiter, die jedem Modul im Admin-Bereich ohne Code hinzugefügt werden.',
    ],

    'pages' => [
        'custom_fields' => [
            'summary' => 'Felder, die Modulen ohne Code hinzugefügt werden. Sie erscheinen im Formular, in der Liste, in den Filtern und in der API des Moduls.',
            'about' => 'Ein Feld gehört zu einem Modul und hat einen Namen, einen Code und einen Typ; diese drei lassen sich nach dem Anlegen nicht mehr ändern. „Filterbar“ lässt Besucher auf der Website danach filtern, „Sortierbar“ lässt die Liste danach sortieren. „Reiter“ setzt das Feld auf einen Reiter des Formulars, einen eigenen des Moduls oder einen unter „Eigene Reiter“ hinzugefügten.',
            'steps' => [
                'Klicken Sie in der Liste eines Moduls auf „Felder“ oder hier auf „Feld hinzufügen“ und wählen Sie das „Modul“.',
                'Geben Sie dem Feld einen Namen, einen Code und einen Typ; bei einer Auswahlliste tragen Sie die Optionen ein, eine pro Zeile.',
                'Haken Sie „In der Liste zeigen“, „Filterbar“ oder „Sortierbar“ an, wo Sie es brauchen.',
                'Öffnen Sie einen Eintrag des Moduls: Das Feld steht in seinem Formular.',
            ],
            'empty' => 'Hier erscheinen Felder, die Modulen hinzugefügt wurden. Klicken Sie in der Liste eines Moduls auf „Felder“, um ihm eines hinzuzufügen.',
            'related' => ['custom_field_tabs'],
        ],
        'custom_field_tabs' => [
            'summary' => 'Reiter, die dem Formular eines Moduls hinzugefügt werden, um seine Zusatzfelder zu gruppieren.',
            'about' => 'Ein Reiter erscheint im Formular des Moduls nur, solange er Felder hat: Wählen Sie ihn im „Reiter“ eines Feldes. „Sortierung“ ordnet ihn zwischen die eigenen Reiter des Formulars ein. Wird ein Reiter gelöscht, wandern seine Felder auf den Standardreiter, und ihre Werte bleiben erhalten.',
            'steps' => [
                'Klicken Sie in der Liste eines Moduls auf „Reiter“ oder hier auf „Reiter hinzufügen“ und wählen Sie das „Modul“.',
                'Geben Sie dem Reiter einen Namen, einen Code und eine „Sortierung“, um ihn einzuordnen.',
                'Öffnen Sie „Zusatzfelder“ und wählen Sie den Reiter im „Reiter“ jedes Feldes.',
            ],
            'empty' => 'Hier erscheinen Reiter, die den Formularen von Modulen hinzugefügt wurden. Ein Reiter erscheint im Formular, sobald ein Feld darauf liegt.',
            'related' => ['custom_fields'],
        ],
    ],
];
