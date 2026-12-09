<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Rules
    |--------------------------------------------------------------------------
    |
    | Regras obrigatórias para o funcionamento do laravel-blind.
    |
    */

    // TODO: Fazer o verify_password_change e verify_email_change

    'verify_email_on_login' => true, // Exige email verificado para acessar as páginas
    'verify_password_change' => false, // Exige código para recuperar a senha.
    'verify_email_change' => false, // Exige verificação ao alterar o email.

    'table_reset_password' => 'password_reset_tokens',
    'table_change_email' => 'email_change_tokens',

    /*
    |--------------------------------------------------------------------------
    | User Interface
    |--------------------------------------------------------------------------
    |
    | descrição
    |
    */
    'ui' => [
        'card' => 'bg-zinc-800 group rounded-xl border border-white/5 p-5 transition-all duration-200 hover:border-white/10',

        'dark_bg_color' => 'bg-zinc-900',
        'dark_sidebar_color' => 'bg-black/30',
        'dark_card_color' => 'bg-zinc-800',
        'dark_modal_color' => 'bg-zinc-900',

        // Text
        'dark_text_color' => 'text-zinc-100',
        'dark_text_secondary_color' => 'text-zinc-400',
        'dark_text_muted_color' => 'text-zinc-500',

        // Borders
        'dark_border_color' => 'border-zinc-700',
        'dark_divider_color' => 'border-zinc-800',

        // Inputs
        'dark_input_color' => 'bg-zinc-800',
        'dark_input_border_color' => 'border-zinc-700',
        'dark_input_text_color' => 'text-zinc-100',
        'dark_placeholder_color' => 'placeholder-zinc-500',
        'dark_input_focus_color' => 'focus:border-zinc-500 focus:ring-zinc-500',

        // Buttons
        'dark_button_color' => 'bg-zinc-100',
        'dark_button_text_color' => 'text-zinc-950',
        'dark_button_hover_color' => 'hover:bg-zinc-300',

        // Interactive elements
        'dark_hover_color' => 'hover:bg-zinc-800',
        'dark_active_color' => 'bg-zinc-700',
        'dark_selected_color' => 'bg-zinc-800',
        'dark_selected_text_color' => 'text-white',

        // Links
        'dark_link_color' => 'text-zinc-300',
        'dark_link_hover_color' => 'hover:text-white',

        // Tables
        'dark_table_header_color' => 'bg-zinc-800',
        'dark_table_row_color' => 'bg-zinc-900',
        'dark_table_row_hover_color' => 'hover:bg-zinc-800',

        // Feedback
        'dark_success_color' => 'text-green-400',
        'dark_warning_color' => 'text-yellow-400',
        'dark_danger_color' => 'text-red-400',
        'dark_info_color' => 'text-blue-400',

        // Scrollbar
        'dark_scrollbar_color' => 'bg-zinc-700',
    ]

];