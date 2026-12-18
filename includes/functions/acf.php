<?php
if (function_exists('acf_add_options_page')) {
    acf_add_options_page(array(
        'page_title'    => 'Fale Conosco',
        'menu_title'    => 'Meu Contato',
        'menu_slug'     => 'configuracoes-de-contato',
        'capability'    => 'edit_posts',
        'redirect'      => false
    ));
}

if( function_exists('acf_add_local_field_group') ) {

    acf_add_local_field_group(array(
        'key' => 'group_redes_sociais',
        'title' => 'Configurações de Contato',
        'fields' => array(

            array(
                'key' => 'tab_redes_sociais',
                'label' => 'Redes Sociais',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0,
            ),

            array(
                'key' => 'field_facebook',
                'label' => 'Facebook',
                'name' => 'facebook',
                'type' => 'url',
                'instructions' => 'Link da página do Facebook',
                'wrapper' => array('width' => '50'),
            ),
            array(
                'key' => 'field_instagram',
                'label' => 'Instagram',
                'name' => 'instagram',
                'type' => 'url',
                'instructions' => 'Link do perfil do Instagram',
                'wrapper' => array('width' => '50'),
            ),
            array(
                'key' => 'field_linkedin',
                'label' => 'LinkedIn',
                'name' => 'linkedin',
                'type' => 'url',
                'instructions' => 'Link do perfil no LinkedIn',
                'wrapper' => array('width' => '50'),
            ),
            array(
                'key' => 'field_youtube',
                'label' => 'YouTube',
                'name' => 'youtube',
                'type' => 'url',
                'instructions' => 'Link do canal no YouTube',
                'wrapper' => array('width' => '50'),
            ),

            array(
                'key' => 'tab_contato',
                'label' => 'Contato',
                'type' => 'tab',
                'placement' => 'top',
                'endpoint' => 0,
            ),

            array(
                'key' => 'field_whatsapp',
                'label' => 'WhatsApp',
                'name' => 'whatsapp',
                'type' => 'text',
                'placeholder' => 'Ex: 5511999999999',
                'instructions' => 'Somente números (ex: 5511999999999)',
                'wrapper' => array('width' => '50'),
            ),
            array(
                'key' => 'field_telefone',
                'label' => 'Telefone',
                'name' => 'telefone',
                'type' => 'text',
                'placeholder' => '(11) 99999-9999',
                'instructions' => 'Telefone fixo ou celular',
                'wrapper' => array('width' => '50'),
            ),
            array(
                'key' => 'field_email',
                'label' => 'E-mail',
                'name' => 'email',
                'type' => 'email',
                'placeholder' => 'contato@empresa.com.br',
                'instructions' => 'Endereço de e-mail principal',
                'wrapper' => array('width' => '100'),
            ),
            array(
                'key' => 'field_calltoaction',
                'label' => 'Link dos Botões de Ação',
                'name' => 'calltoaction',
                'type' => 'url',
                'wrapper' => array('width' => '100'),
            ),
        ),

        'location' => array(
            array(
                array(
                    'param' => 'options_page',
                    'operator' => '==',
                    'value' => 'configuracoes-de-contato',
                ),
            ),
        ),
    ));
}
