<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class Accueil extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'page-accueil',
    ];

    /**
     * Data to be passed to view before rendering.
     *
     * @return array
     */
    public function with()
    {
        return [
            'realisations' => $this->getRealisations(),
            'skills' => $this->getSkills(),
            'experiences' => $this->getExperiences(),
        ];
    }

    /**
     * Get realisations posts.
     *
     * @return array
     */
    protected function getRealisations()
    {
        $posts = get_posts([
            'post_type' => 'realisations',
            'posts_per_page' => 6,
            'orderby' => 'date',
            'order' => 'DESC',
        ]);

        return $posts ?: [];
    }

    /**
     * Get skills array.
     *
     * @return array
     */
    protected function getSkills()
    {
        return [
            ['icon' => get_field('skill_1_icon'), 'name' => get_field('skill_1_name'), 'desc' => get_field('skill_1_description')],
            ['icon' => get_field('skill_2_icon'), 'name' => get_field('skill_2_name'), 'desc' => get_field('skill_2_description')],
            ['icon' => get_field('skill_3_icon'), 'name' => get_field('skill_3_name'), 'desc' => get_field('skill_3_description')],
            ['icon' => get_field('skill_4_icon'), 'name' => get_field('skill_4_name'), 'desc' => get_field('skill_4_description')],
            ['icon' => get_field('skill_5_icon'), 'name' => get_field('skill_5_name'), 'desc' => get_field('skill_5_description')],
            ['icon' => get_field('skill_6_icon'), 'name' => get_field('skill_6_name'), 'desc' => get_field('skill_6_description')],
        ];
    }

    /**
     * Get experiences posts.
     *
     * @return array
     */
    protected function getExperiences()
    {
        $posts = get_posts([
            'post_type' => 'experiences',
            'posts_per_page' => -1,
            'orderby' => 'date',
            'order' => 'DESC',
        ]);

        return $posts ?: [];
    }
}

