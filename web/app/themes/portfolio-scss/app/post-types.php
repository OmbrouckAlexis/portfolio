<?php

/**
 * Register Custom Post Types.
 */

namespace App;

/**
 * Register Realisations Post Type.
 *
 * @return void
 */
add_action('init', function () {
    $labels = [
        'name'                  => _x('Réalisations', 'Post Type General Name', 'sage'),
        'singular_name'         => _x('Réalisation', 'Post Type Singular Name', 'sage'),
        'menu_name'             => __('Réalisations', 'sage'),
        'name_admin_bar'        => __('Réalisation', 'sage'),
        'archives'              => __('Archives des Réalisations', 'sage'),
        'attributes'            => __('Attributs de la Réalisation', 'sage'),
        'parent_item_colon'     => __('Parent:', 'sage'),
        'all_items'             => __('Toutes les Réalisations', 'sage'),
        'add_new_item'          => __('Ajouter une Nouvelle Réalisation', 'sage'),
        'add_new'               => __('Nouvelle Réalisation', 'sage'),
        'new_item'              => __('Nouvelle Réalisation', 'sage'),
        'edit_item'             => __('Modifier la Réalisation', 'sage'),
        'update_item'           => __('Mettre à jour la Réalisation', 'sage'),
        'view_item'             => __('Voir la Réalisation', 'sage'),
        'view_items'            => __('Voir les Réalisations', 'sage'),
        'search_items'          => __('Rechercher une Réalisation', 'sage'),
        'not_found'             => __('Aucune réalisation trouvée', 'sage'),
        'not_found_in_trash'    => __('Aucune réalisation dans la corbeille', 'sage'),
        'featured_image'        => __('Image mise en avant', 'sage'),
        'set_featured_image'    => __('Définir l\'image mise en avant', 'sage'),
        'remove_featured_image' => __('Retirer l\'image mise en avant', 'sage'),
        'use_featured_image'    => __('Utiliser comme image mise en avant', 'sage'),
        'insert_into_item'      => __('Insérer dans la réalisation', 'sage'),
        'uploaded_to_this_item' => __('Uploadé pour cette réalisation', 'sage'),
        'items_list'            => __('Liste des réalisations', 'sage'),
        'items_list_navigation' => __('Navigation de la liste', 'sage'),
        'filter_items_list'     => __('Filtrer la liste', 'sage'),
    ];

    $args = [
        'label'                 => __('Réalisation', 'sage'),
        'description'           => __('Réalisations et projets portfolio', 'sage'),
        'labels'                => $labels,
        'supports'              => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions'],
        'taxonomies'            => ['category', 'post_tag'],
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-portfolio',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
        'rewrite'               => [
            'slug' => 'realisations',
            'with_front' => false,
        ],
    ];

    register_post_type('realisations', $args);
}, 0);

/**
 * Register Experiences Post Type.
 *
 * @return void
 */
add_action('init', function () {
    $labels = [
        'name'                  => _x('Expériences', 'Post Type General Name', 'sage'),
        'singular_name'         => _x('Expérience', 'Post Type Singular Name', 'sage'),
        'menu_name'             => __('Expériences', 'sage'),
        'name_admin_bar'        => __('Expérience', 'sage'),
        'archives'              => __('Archives des Expériences', 'sage'),
        'attributes'            => __('Attributs de l\'Expérience', 'sage'),
        'parent_item_colon'     => __('Parent:', 'sage'),
        'all_items'             => __('Toutes les Expériences', 'sage'),
        'add_new_item'          => __('Ajouter une Nouvelle Expérience', 'sage'),
        'add_new'               => __('Nouvelle Expérience', 'sage'),
        'new_item'              => __('Nouvelle Expérience', 'sage'),
        'edit_item'             => __('Modifier l\'Expérience', 'sage'),
        'update_item'           => __('Mettre à jour l\'Expérience', 'sage'),
        'view_item'             => __('Voir l\'Expérience', 'sage'),
        'view_items'            => __('Voir les Expériences', 'sage'),
        'search_items'          => __('Rechercher une Expérience', 'sage'),
        'not_found'             => __('Aucune expérience trouvée', 'sage'),
        'not_found_in_trash'    => __('Aucune expérience dans la corbeille', 'sage'),
        'featured_image'        => __('Image mise en avant', 'sage'),
        'set_featured_image'    => __('Définir l\'image mise en avant', 'sage'),
        'remove_featured_image' => __('Retirer l\'image mise en avant', 'sage'),
        'use_featured_image'    => __('Utiliser comme image mise en avant', 'sage'),
        'insert_into_item'      => __('Insérer dans l\'expérience', 'sage'),
        'uploaded_to_this_item' => __('Uploadé pour cette expérience', 'sage'),
        'items_list'            => __('Liste des expériences', 'sage'),
        'items_list_navigation' => __('Navigation de la liste', 'sage'),
        'filter_items_list'     => __('Filtrer la liste', 'sage'),
    ];

    $args = [
        'label'                 => __('Expérience', 'sage'),
        'description'           => __('Expériences professionnelles', 'sage'),
        'labels'                => $labels,
        'supports'              => ['title', 'editor', 'excerpt', 'custom-fields', 'revisions'],
        'taxonomies'            => [],
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 6,
        'menu_icon'             => 'dashicons-businessman',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
        'rewrite'               => [
            'slug' => 'experiences',
            'with_front' => false,
        ],
    ];

    register_post_type('experiences', $args);
}, 0);

