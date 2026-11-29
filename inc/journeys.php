<?php

if (!defined('ABSPATH')) {
    exit;
}

function mindshows_journey_fonts() {
    return array("'Brother 1816', 'Outfit', sans-serif", "'Outfit', sans-serif", "'Arial', sans-serif", "'Aerospace', sans-serif", "'Firlest', cursive", "'Carnevalee Freakshow', cursive", "'Park Lane NF', cursive");
}

function mindshows_journey_font($post_id = false) {
    $font = mindshows_field('hero_title_font', $post_id);
    return in_array($font, mindshows_journey_fonts(), true) ? $font : "'Aerospace', sans-serif";
}

function mindshows_parse_camp_series($text) {
    $out = array();
    foreach (explode("\n", (string) $text) as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $parts    = explode('|', $line);
        $occupied = 0;
        $total    = 0;
        if (count($parts) > 1) {
            $cap = explode('/', trim($parts[1]));
            if (count($cap) === 2) {
                $occupied = (int) trim($cap[0]);
                $total    = (int) trim($cap[1]);
            }
        }
        $percent = min(100, ($occupied / max(1, $total)) * 100);
        if ($percent < 50) {
            $color = '#90FB8A';
        } elseif ($percent < 85) {
            $color = '#FBE18A';
        } elseif ($percent < 100) {
            $color = '#FF4F4F';
        } else {
            $color = '#6F7482';
        }
        $out[] = array('line' => $line, 'name' => trim($parts[0]), 'total' => $total, 'percent' => $percent, 'color' => $color);
    }
    return $out;
}

function mindshows_journey_card_data($post_id) {
    $image = mindshows_field('card_image', $post_id) ?: mindshows_field('hero_background_image', $post_id);
    $kp2   = mindshows_field('kp_2', $post_id);
    $kp3   = mindshows_field('kp_3', $post_id);
    $kp2_t = !empty($kp2['title']) ? $kp2['title'] : '';
    $kp2_d = !empty($kp2['description']) ? $kp2['description'] : '';
    $total = 0;
    foreach (mindshows_parse_camp_series(mindshows_field('camp_series_list', $post_id)) as $serie) {
        if ($serie['total']) {
            $total = $serie['total'];
            break;
        }
    }
    return array(
        'title'       => get_the_title($post_id),
        'permalink'   => get_permalink($post_id),
        'image_url'   => mindshows_acf_image_url($image, get_template_directory_uri() . '/assets/images/bg-journeys.webp'),
        'subtitle'    => (string) mindshows_field('hero_top_subtitle', $post_id),
        'description' => wp_strip_all_tags((string) mindshows_field('hero_description', $post_id)),
        'location'    => trim($kp2_t . ($kp2_t && $kp2_d ? ', ' : '') . $kp2_d),
        'age'         => !empty($kp3['title']) ? $kp3['title'] : '',
        'capacity'    => $total ? $total . ' Locuri' : '',
        'font'        => mindshows_journey_font($post_id),
        'color'       => sanitize_hex_color((string) mindshows_field('custom_color_4', $post_id)) ?: '#FFFFFF',
    );
}
