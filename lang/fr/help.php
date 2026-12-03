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
        'custom_fields' => 'Des champs et des onglets de formulaire ajoutés à n’importe quel module depuis le panneau, sans code.',
    ],

    'pages' => [
        'custom_fields' => [
            'summary' => 'Des champs ajoutés aux modules sans code. Ils apparaissent dans le formulaire, la liste, les filtres et l’API du module.',
            'about' => 'Un champ appartient à un module et a un nom, un code et un type ; ces trois éléments ne peuvent plus changer une fois le champ créé. « Filtrable » permet aux visiteurs de filtrer selon ce champ sur le site, « Triable » permet de trier la liste selon lui. « Onglet » le place sur un onglet du formulaire, un onglet propre au module ou un onglet ajouté dans « Onglets personnalisés ».',
            'steps' => [
                'Cliquez sur « Champs » dans la liste d’un module, ou sur « Ajouter un champ » ici, et choisissez le « Module ».',
                'Donnez au champ un nom, un code et un type ; pour une liste, saisissez les options, une par ligne.',
                'Cochez « Afficher dans la liste », « Filtrable » ou « Triable » là où vous en avez besoin.',
                'Ouvrez un enregistrement du module : le champ est dans son formulaire.',
            ],
            'empty' => 'Les champs ajoutés aux modules apparaissent ici. Cliquez sur « Champs » dans la liste d’un module pour lui en ajouter un.',
            'related' => ['custom_field_tabs'],
        ],
        'custom_field_tabs' => [
            'summary' => 'Des onglets ajoutés au formulaire d’un module, pour regrouper ses champs personnalisés.',
            'about' => 'Un onglet n’apparaît dans le formulaire du module que tant qu’il contient des champs : choisissez-le dans l’« Onglet » d’un champ. « Tri » le place parmi les onglets propres au formulaire. Supprimer un onglet déplace ses champs vers l’onglet par défaut, et leurs valeurs sont conservées.',
            'steps' => [
                'Cliquez sur « Onglets » dans la liste d’un module, ou sur « Ajouter un onglet » ici, et choisissez le « Module ».',
                'Donnez à l’onglet un nom, un code et un « Tri » pour le placer.',
                'Ouvrez « Champs personnalisés » et choisissez l’onglet dans l’« Onglet » de chaque champ.',
            ],
            'empty' => 'Les onglets ajoutés aux formulaires des modules apparaissent ici. Un onglet s’affiche dans un formulaire dès qu’un champ y est placé.',
            'related' => ['custom_fields'],
        ],
    ],
];
