<?php

if (!defined('ABSPATH')) {
    exit;
}

function mindshows_field($name, $post_id = false) {
    return function_exists('get_field') ? get_field($name, $post_id) : null;
}

function mindshows_page_id_by_template($template, $slug) {
    static $memo = array();
    if (isset($memo[$template])) {
        return $memo[$template];
    }
    $ids = get_transient('mindshows_template_pages');
    $ids = is_array($ids) ? $ids : array();
    if (!isset($ids[$template])) {
        $pages = get_pages(array('meta_key' => '_wp_page_template', 'meta_value' => $template, 'number' => 1));
        $id    = !empty($pages) ? (int) $pages[0]->ID : 0;
        if (!$id) {
            $page = get_page_by_path($slug);
            $id   = $page ? (int) $page->ID : 0;
        }
        $ids[$template] = $id;
        set_transient('mindshows_template_pages', $ids, DAY_IN_SECONDS);
    }
    return $memo[$template] = $ids[$template];
}

function mindshows_flush_template_pages() {
    delete_transient('mindshows_template_pages');
}
add_action('save_post_page', 'mindshows_flush_template_pages');
add_action('delete_post', 'mindshows_flush_template_pages');

function mindshows_acf_image_url($image, $fallback = '') {
    $url = '';
    if (is_array($image)) {
        $url = !empty($image['url']) ? $image['url'] : '';
    } elseif (is_numeric($image)) {
        $url = wp_get_attachment_image_url((int) $image, 'full');
    } elseif (is_string($image)) {
        $url = $image;
    }
    return $url ?: $fallback;
}

function mindshows_galerie_images($raw, $fallback_files) {
    if (empty($raw) || !is_array($raw)) {
        $raw = array();
        foreach ($fallback_files as $file) {
            $raw[] = get_template_directory_uri() . '/assets/images/' . $file;
        }
    }
    $images = array();
    foreach (array_values($raw) as $idx => $img) {
        $images[] = array(
            'url' => mindshows_acf_image_url($img),
            'alt' => (is_array($img) && !empty($img['alt'])) ? $img['alt'] : 'Galerie Slide ' . ($idx + 1),
        );
    }
    return $images;
}

function mindshows_single_sections_data($post_id, $type = 'development') {
    $img_dir = get_template_directory_uri() . '/assets/images/';
    $lorem = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque sapien libero, ultrices eget nunc mattis, finibus maximus enim. Suspendisse neque augue, rutrum eu sollicitudin cursus, maximus in velit.';
    $is_irl = $type === 'irl_gaming';

    $variant = $is_irl ? array(
        'galerie_title'  => 'POVESTE',
        'galerie_images' => array('bg-irlGaming.webp', 'bg-team.webp', 'bg-journeys.webp', 'bg-development.webp', 'bg-development1.webp'),
        'about_images'   => array('bg-irlGaming.webp', 'bg-team.webp'),
        'pt_title'       => 'EXPERIENTA ESTE PENTRU TINE',
        'detalii_wide'   => array(false, false, false),
        'btn_href'       => '#irl-booking',
    ) : array(
        'galerie_title'  => 'Galerie',
        'galerie_images' => array('bg-development.webp', 'bg-development1.webp', 'bg-irlGaming.webp', 'bg-journeys.webp', 'bg-team.webp'),
        'about_images'   => array('bg-development.webp', 'bg-development1.webp'),
        'pt_title'       => 'LOREM IPSUM DOLOR SIT AMET',
        'detalii_wide'   => array(false, false, true),
        'btn_href'       => '#dev-inscriere',
    );

    $hero = array(
        'title'    => mindshows_field('dev_hero_title', $post_id) ?: get_the_title($post_id),
        'badge'    => $is_irl ? '' : (mindshows_field('dev_hero_subtitle', $post_id) ?: 'Empty subtitle'),
        'desc'     => mindshows_field('dev_hero_description', $post_id) ?: $lorem,
        'btn_text' => mindshows_field('dev_hero_button_text', $post_id) ?: 'Inscriere',
        'btn_href' => $variant['btn_href'],
        'bg'       => ($is_irl && function_exists('mindshows_irl_hero_url')) ? mindshows_irl_hero_url($post_id) : '',
    );

    $galerie = array(
        'title'  => mindshows_field('dev_galerie_title', $post_id) ?: $variant['galerie_title'],
        'desc'   => mindshows_field('dev_galerie_description', $post_id) ?: $lorem,
        'images' => mindshows_galerie_images(mindshows_field('dev_galerie_images', $post_id), $variant['galerie_images']),
    );

    $about = array();
    foreach (array(1, 2) as $n) {
        $row = mindshows_field("dev_about_{$n}", $post_id);
        $about[] = array(
            'title' => !empty($row['title']) ? $row['title'] : 'Concept',
            'desc'  => !empty($row['description']) ? $row['description'] : $lorem,
            'image' => mindshows_acf_image_url($row['image'] ?? '', $img_dir . $variant['about_images'][$n - 1]),
        );
    }

    $pt_items = mindshows_field('dev_pt_items', $post_id);
    if (empty($pt_items) || !is_array($pt_items)) {
        $pt_items = array_fill(0, 4, 'Lorem ipsum dolor sit amet, consectetur adipiscing elit');
    }
    $pentru_tine = array(
        'title' => mindshows_field('dev_pt_title', $post_id) ?: $variant['pt_title'],
        'items' => array_map(function ($item) {
            return is_array($item) ? $item['item_text'] : $item;
        }, $pt_items),
    );

    $detalii = array();
    foreach (array(1, 2, 3) as $n) {
        $dt = mindshows_field("dev_detaliu_{$n}", $post_id);
        $detalii[] = array(
            'title' => !empty($dt['title']) ? $dt['title'] : 'Empty',
            'val'   => !empty($dt['value']) ? $dt['value'] : 'Empty',
            'wide'  => $variant['detalii_wide'][$n - 1],
        );
    }

    return array(
        'hero'        => $hero,
        'galerie'     => $galerie,
        'about'       => $about,
        'pentru_tine' => $pentru_tine,
        'detalii'     => $detalii,
    );
}
