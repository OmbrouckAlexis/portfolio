<?php

/**
 * Theme filters.
 */

namespace App;

/**
 * Add "… Continued" to the excerpt.
 *
 * @return string
 */
add_filter('excerpt_more', function () {
    return sprintf(' &hellip; <a href="%s">%s</a>', get_permalink(), __('Continued', 'sage'));
});

/**
 * Ajouter la classe "menu" au menu WordPress pour DaisyUI.
 */
add_filter('nav_menu_css_class', function ($classes, $item, $args) {
    if (isset($args->theme_location) && $args->theme_location === 'primary_navigation') {
        $classes[] = 'menu';
    }
    return $classes;
}, 10, 3);

/**
 * Adapter le menu WordPress pour DaisyUI format.
 */
add_filter('wp_nav_menu_items', function ($items, $args) {
    if (isset($args->theme_location) && $args->theme_location === 'primary_navigation') {
        // Wraper les items dans des <li>
        return $items;
    }
    return $items;
}, 10, 2);
