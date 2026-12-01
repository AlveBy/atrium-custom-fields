<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

return [
    'module' => 'Campos personalizados',
    'create' => 'Adicionar campo',
    'button' => 'Campos (:count)',
    'all_sites' => 'Todos os sites',
    'computed' => 'Calculado por uma fórmula ao salvar o registro.',
    'types' => [
        'string' => 'Linha',
        'text' => 'Texto',
        'number' => 'Número inteiro',
        'decimal' => 'Número decimal',
        'boolean' => 'Sim / não',
        'date' => 'Data',
        'select' => 'Lista',
        'multiselect' => 'Múltipla escolha',
        'link' => 'Vínculo com um registro',
        'file' => 'Arquivo',
        'image' => 'Imagem',
        'formula' => 'Fórmula',
    ],
    'fields' => [
        'module' => 'Módulo',
        'label' => 'Nome',
        'code' => 'Código',
        'type' => 'Tipo',
        'options' => 'Opções',
        'formula' => 'Fórmula',
        'link_module' => 'Módulo vinculado',
        'hint' => 'Dica',
        'tab' => 'Aba',
        'required' => 'Obrigatório',
        'show_in_list' => 'Mostrar na lista',
        'filterable' => 'Filtrável',
        'sortable' => 'Ordenável',
        'searchable' => 'Pesquisável',
        'translatable' => 'Traduzível',
        'per_site' => 'Por site',
        'site' => 'Site',
    ],
    'hints' => [
        'fixed' => 'Não pode mudar depois que o campo existe.',
        'code' => 'Letras latinas, dígitos e _, começando com letra: o nome do campo na API, nos filtros e nos templates.',
        'options' => 'Uma opção por linha: valor = Rótulo, ou só o rótulo.',
        'formula' => 'Para uma fórmula: calculada a partir dos outros campos do registro pelos códigos, por exemplo price * quantity. Ela não lê outra fórmula nem um campo diferente em cada site.',
        'link_module' => 'Para um vínculo: o módulo cujos registros ele aponta.',
        'tab' => 'A aba do formulário do módulo, própria ou adicionada em «Abas»; se não existir, o campo vai para a primeira.',
        'filterable' => 'Filtros e contagens de um painel de loja: os valores são copiados para um índice rápido.',
        'sortable' => 'A lista e a API podem ser ordenadas por ele.',
        'searchable' => 'A busca da lista também olha aqui.',
        'translatable' => 'Um valor por idioma de conteúdo.',
        'per_site' => 'Um valor por site.',
        'site' => 'Mostrar o campo em um só site.',
    ],
    'errors' => [
        'fixed' => 'Não pode mudar: os registros guardam os valores sob este código e tipo.',
        'code_taken' => 'O módulo já tem um campo com este código.',
        'code_column' => 'O módulo já usa este nome.',
        'translatable' => 'Só uma linha ou um texto podem ser traduzíveis.',
        'filterable' => 'Não dá para filtrar por texto, arquivo ou imagem.',
        'sortable' => 'Só dá para ordenar por um valor único.',
        'searchable' => 'Só se pesquisa em linha ou texto, não por site.',
        'options' => 'Informe as opções, uma por linha.',
        'link_module' => 'Escolha o módulo para o qual o vínculo aponta.',
        'promoted' => 'O campo está na coluna :column: um valor para todos os idiomas e sites.',
        'formula_required' => 'Escreva a fórmula.',
        'formula_result' => 'A fórmula precisa resultar em número, texto, data ou sim / não.',
        'formula_value' => 'Um campo calculado é um único valor dado pela fórmula: não pode ser obrigatório nem diferente em cada site.',
    ],
    'tabs' => [
        'module' => 'Abas próprias',
        'create' => 'Adicionar uma aba',
        'button' => 'Abas (:count)',
        'hints' => [
            'code' => 'Letras latinas, dígitos e _, começando por uma letra. O campo indica sua aba por este código.',
            'sort' => 'O lugar da aba entre as do formulário: quanto menor o número, mais perto do início. As abas do módulo são numeradas 0, 10, 20 …; uma nova fica por último (500).',
            'site' => 'Mostrar a aba em um site apenas.',
        ],
        'errors' => [
            'code_taken' => 'O formulário do módulo já tem uma aba com este código.',
        ],
    ],
];
