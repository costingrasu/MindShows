<?php

if (!defined('ABSPATH')) {
  exit;
}

function journey_theme_register_cpt() {
  $args = array(
    'public'       => true,
    'label'        => 'Journeys',
    'supports'     => array('title', 'editor', 'thumbnail'),
    'menu_icon'    => 'dashicons-airplane',
    'rewrite'      => array('slug' => 'journey'),
    'show_in_rest' => true,
  );
  register_post_type('journey', $args);
}
add_action('init', 'journey_theme_register_cpt');

function journey_theme_setup() {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');

  register_nav_menus(array(
    'header-menu'  => 'Header Menu',
    'footer-menu'  => 'Footer Menu',
    'footer_pages' => 'Footer - Meniu Pages',
    'footer_legal' => 'Footer - Meniu Legal'
  ));
}
add_action('after_setup_theme', 'journey_theme_setup');

function journey_theme_scripts() {
  wp_enqueue_style('mindshows-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Outfit:wght@400;500;600;700;900&display=swap', array(), null);
  wp_enqueue_style('mindshows-style', get_stylesheet_uri(), array('mindshows-fonts'), '2.2.0');
  wp_register_script('mindshows-core', get_template_directory_uri() . '/assets/js/core.js', array(), '1.2.1', true);

  if (mindshows_is_home_view()) {
      wp_enqueue_style('theme-front-page', get_template_directory_uri() . '/assets/css/front-page.css', array('mindshows-style'), '2.1.0');
  } 
  elseif (is_page_template('page-lasertag.php')) {
      wp_enqueue_style('theme-lasertag', get_template_directory_uri() . '/assets/css/page-lasertag.css', array('mindshows-style'), '2.1.0');
  } 
  elseif (is_page_template('journeys.php') || is_post_type_archive('journey')) {
      wp_enqueue_style('theme-journeys', get_template_directory_uri() . '/assets/css/journeys.css', array('mindshows-style'), '2.1.0');
  } 
  elseif (is_singular('journey')) {
      wp_enqueue_style('theme-single-journey', get_template_directory_uri() . '/assets/css/single-journey.css', array('mindshows-style'), '2.5.1');
  } 
  elseif (is_singular('development')) {
      wp_enqueue_style('theme-single-development', get_template_directory_uri() . '/assets/css/single-development.css', array('mindshows-style'), '2.10.0');
      wp_enqueue_style('theme-booking', get_template_directory_uri() . '/assets/css/booking.css', array('theme-single-development'), '1.1.0');
      wp_enqueue_script('development-js', get_template_directory_uri() . '/assets/js/development.js', array('mindshows-core'), '2.11.0', true);
      wp_localize_script('development-js', 'devAjax', array(
          'url' => admin_url('admin-ajax.php'),
      ));
  }
  elseif (is_page_template('development.php')) {
      wp_enqueue_style('theme-development-page', get_template_directory_uri() . '/assets/css/development.css', array('mindshows-style'), '2.10.0');
      wp_enqueue_script('development-js', get_template_directory_uri() . '/assets/js/development.js', array('mindshows-core'), '2.11.0', true);
  }
  elseif (is_page_template('page-irl-gaming.php')) {
      wp_enqueue_style('theme-development-page', get_template_directory_uri() . '/assets/css/development.css', array('mindshows-style'), '2.10.0');
      wp_enqueue_style('theme-booking', get_template_directory_uri() . '/assets/css/booking.css', array('theme-development-page'), '1.1.0');
      wp_enqueue_style('theme-irl-gaming-page', get_template_directory_uri() . '/assets/css/page-irl-gaming.css', array('theme-development-page', 'theme-booking'), '1.2.0');
      wp_enqueue_script('development-js', get_template_directory_uri() . '/assets/js/development.js', array('mindshows-core'), '2.11.0', true);
      wp_localize_script('development-js', 'irlAjax', array(
          'url' => admin_url('admin-ajax.php'),
      ));
  }
  elseif (is_singular('irl_gaming')) {
      wp_enqueue_style('theme-single-development', get_template_directory_uri() . '/assets/css/single-development.css', array('mindshows-style'), '2.10.0');
      wp_enqueue_style('theme-booking', get_template_directory_uri() . '/assets/css/booking.css', array('theme-single-development'), '1.1.0');
      wp_enqueue_style('theme-single-irl-gaming', get_template_directory_uri() . '/assets/css/single-irl-gaming.css', array('theme-booking'), '1.3.0');
      wp_enqueue_script('development-js', get_template_directory_uri() . '/assets/js/development.js', array('mindshows-core'), '2.11.0', true);
      wp_localize_script('development-js', 'irlAjax', array(
          'url' => admin_url('admin-ajax.php'),
      ));
  }
  elseif (is_page_template('page-service.php')) {
      wp_enqueue_style('theme-single-development', get_template_directory_uri() . '/assets/css/single-development.css', array('mindshows-style'), '2.10.0');
      wp_enqueue_style('theme-booking', get_template_directory_uri() . '/assets/css/booking.css', array('theme-single-development'), '1.1.0');
      wp_enqueue_style('theme-service', get_template_directory_uri() . '/assets/css/page-service.css', array('theme-booking'), '1.0.0');
      wp_enqueue_script('development-js', get_template_directory_uri() . '/assets/js/development.js', array('mindshows-core'), '2.11.0', true);
      wp_enqueue_script('service-js', get_template_directory_uri() . '/assets/js/service.js', array('mindshows-core'), '1.0.0', true);
      wp_localize_script('service-js', 'serviceAjax', array(
          'url' => admin_url('admin-ajax.php'),
      ));
  }
  elseif (is_page()) {
      wp_enqueue_style('theme-page', get_template_directory_uri() . '/assets/css/page.css', array('mindshows-style'), '2.1.0');
  }

  wp_enqueue_script('journey-main-js', get_template_directory_uri() . '/assets/js/main.js', array('mindshows-core'), '1.4.1', true);

  wp_localize_script('journey-main-js', 'ltAjax', array(
      'url'        => admin_url('admin-ajax.php'),
      'minPlayers' => LT_MIN_PLAYERS,
      'maxPlayers' => LT_MAX_PLAYERS,
  ));
}
add_action('wp_enqueue_scripts', 'journey_theme_scripts');

function lt_register_booking_cpt() {
    $args = array(
        'public'       => false,
        'show_ui'      => true,
        'label'        => 'LT Bookings',
        'menu_icon'    => 'dashicons-tickets-alt',
        'supports'     => array('title'),
        'show_in_rest' => false,
    );
    register_post_type('lasertag_booking', $args);
}
add_action('init', 'lt_register_booking_cpt');

if (function_exists('acf_add_options_page')) {
    acf_add_options_page(array(
        'page_title' => 'Lasertag Settings',
        'menu_title' => 'Lasertag Settings',
        'menu_slug'  => 'lasertag-settings',
        'capability' => 'edit_posts',
        'icon_url'   => 'dashicons-superhero',
        'redirect'   => false,
    ));
}

require_once get_template_directory() . '/inc/acf-field-registration.php';
add_action('acf/init', 'mindshows_register_acf_fields');

require_once get_template_directory() . '/inc/acf-development-fields.php';
require_once get_template_directory() . '/inc/development-sessions.php';
require_once get_template_directory() . '/inc/development-tree.php';
require_once get_template_directory() . '/inc/development-schedule.php';
require_once get_template_directory() . '/inc/single-sections.php';
require_once get_template_directory() . '/inc/listing-sections.php';
require_once get_template_directory() . '/inc/irl-gaming.php';
require_once get_template_directory() . '/inc/lasertag.php';
require_once get_template_directory() . '/inc/journeys.php';
require_once get_template_directory() . '/inc/service.php';
require_once get_template_directory() . '/inc/seo.php';

add_filter('wp_mail_from_name', function($original_from_name) {
    return 'MindShows';
});
add_filter('wp_mail_from', function($original_from_email) {
    $domain = wp_parse_url(home_url(), PHP_URL_HOST);
    if ($domain) {
        $clean_domain = preg_replace('/^www\./', '', $domain);
        return 'no-reply@' . $clean_domain;
    }
    return $original_from_email;
});

function lt_add_visual_calendar_submenu() {
    add_submenu_page(
        'edit.php?post_type=lasertag_booking',
        'Visual Calendar',
        'Visual Calendar',
        'edit_posts',
        'lt-visual-calendar',
        'lt_render_visual_calendar_page'
    );
}
add_action('admin_menu', 'lt_add_visual_calendar_submenu');

function lt_render_visual_calendar_page() {
    ?>
    <div class="wrap">
        <h1>Laser Tag Booking Calendar</h1>
        <div id="lt-admin-calendar" style="max-width: 1000px; margin: 20px 0; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);"></div>
    </div>
    <?php
}

function lt_enqueue_admin_calendar_assets($hook) {
    if (strpos($hook, 'lt-visual-calendar') === false) {
        return;
    }
    
    wp_enqueue_script('fullcalendar-js', 'https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js', array(), '6.1.15', true);
    
    wp_enqueue_script('lt-admin-calendar-js', get_stylesheet_directory_uri() . '/assets/js/admin-calendar.js', array('fullcalendar-js'), '1.1.0', true);
    
    wp_localize_script('lt-admin-calendar-js', 'ltAdminCalendar', array(
        'ajax_url' => admin_url('admin-ajax.php'),
    ));
}
add_action('admin_enqueue_scripts', 'lt_enqueue_admin_calendar_assets');

add_filter('acf/settings/save_json', function( $path ) {
    return get_stylesheet_directory() . '/acf-json';
});

add_filter('acf/settings/load_json', function( $paths ) {
    unset($paths[0]);
    $paths[] = get_stylesheet_directory() . '/acf-json';
    return $paths;
});

function mindshows_defer_scripts($tag, $handle, $src) {
    $defer_handles = array('mindshows-core', 'journey-main-js', 'development-js', 'service-js');
    if (in_array($handle, $defer_handles)) {
        return str_replace(' src', ' defer src', $tag);
    }
    return $tag;
}
add_filter('script_loader_tag', 'mindshows_defer_scripts', 10, 3);

function mindshows_seo_fallback() {
    if (defined('WPSEO_VERSION') || class_exists('RankMath')) return;
    if (is_404()) return;

    $description = '';
    if (is_front_page()) {
        $value_sec = mindshows_field('value_section');
        $description = !empty($value_sec['value_text']) ? wp_strip_all_tags($value_sec['value_text']) : get_bloginfo('description');
    } elseif (is_page_template('page-lasertag.php')) {
        $hero_sec = mindshows_field('lt_hero_section');
        $description = !empty($hero_sec['subtitle']) ? wp_strip_all_tags($hero_sec['subtitle']) : '';
    } elseif (is_page_template('journeys.php') || is_post_type_archive('journey')) {
        $description = mindshows_field('journeys_hero_description') ?: '';
    } elseif (is_page_template(array('development.php', 'page-irl-gaming.php', 'page-service.php'))) {
        $description = mindshows_dev_seo_description();
    } elseif (is_singular('journey')) {
        $description = mindshows_field('hero_description') ?: get_the_excerpt();
    } elseif (is_singular(array('development', 'irl_gaming'))) {
        $description = mindshows_dev_seo_description();
    } else {
        $description = get_the_excerpt() ?: get_bloginfo('description');
    }

    if ($description) {
        $description = mb_substr(wp_strip_all_tags($description), 0, 160);
        echo '<meta name="description" content="' . esc_attr($description) . '" />' . "\n";
    }

    echo '<meta property="og:type" content="website" />' . "\n";
    echo '<meta property="og:title" content="' . esc_attr(wp_get_document_title()) . '" />' . "\n";
    echo '<meta property="og:url" content="' . esc_url(get_permalink()) . '" />' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr(get_bloginfo('name')) . '" />' . "\n";
    if ($description) {
        echo '<meta property="og:description" content="' . esc_attr($description) . '" />' . "\n";
    }
    $og_image = mindshows_field('hero_background_image');
    if (is_singular(array('development', 'irl_gaming')) || is_page_template('page-service.php')) {
        echo '<meta property="og:image" content="' . esc_url(mindshows_dev_seo_image()) . '" />' . "\n";
    } elseif (is_array($og_image) && !empty($og_image['url'])) {
        echo '<meta property="og:image" content="' . esc_url($og_image['url']) . '" />' . "\n";
    } elseif (has_post_thumbnail()) {
        echo '<meta property="og:image" content="' . esc_url(get_the_post_thumbnail_url(null, 'large')) . '" />' . "\n";
    }

    echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
}
add_action('wp_head', 'mindshows_seo_fallback', 1);

function mindshows_structured_data() {
    if (is_front_page() && !class_exists('RankMath')) {
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'Mind Shows',
            'url' => home_url('/'),
            'logo' => get_template_directory_uri() . '/assets/images/brandLogo.webp',
            'description' => 'Experiențe educaționale, jocuri imersive și concepte gamificate pentru adolescenți, tineri, școli, tabere și organizații.',
            'sameAs' => array(
                'https://www.instagram.com/mindshows/',
                'https://www.facebook.com/mindshows/',
            ),
        );
        echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . '</script>' . "\n";
    }

    if (is_page_template('page-lasertag.php')) {
        $pkg_sec = mindshows_field('lt_packages_section');
        $prices = array();
        foreach (array('pkg1', 'pkg2', 'pkg3') as $key) {
            if (!empty($pkg_sec[$key]['price'])) {
                $prices[] = array(
                    '@type' => 'Offer',
                    'price' => $pkg_sec[$key]['price'],
                    'priceCurrency' => 'RON',
                    'availability' => 'https://schema.org/InStock',
                    'name' => $pkg_sec[$key]['rounds'] . ' ' . ($pkg_sec[$key]['rounds'] == 1 ? 'Round' : 'Rounds'),
                );
            }
        }
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'EntertainmentBusiness',
            'name' => 'Mind Shows Laser Tag',
            'description' => 'Outdoor laser tag arena in Costinești, located in LUN.R Camping.',
            'url' => get_permalink(),
            'address' => array(
                '@type' => 'PostalAddress',
                'streetAddress' => 'Strada Emil Costinescu 67',
                'addressLocality' => 'Costinești',
                'addressCountry' => 'RO',
            ),
            'geo' => array(
                '@type' => 'GeoCoordinates',
                'latitude' => '43.9481',
                'longitude' => '28.6394',
            ),
            'hasOfferCatalog' => array(
                '@type' => 'OfferCatalog',
                'name' => 'Laser Tag Packages',
                'itemListElement' => $prices,
            ),
        );
        echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . '</script>' . "\n";
    }

    if (is_singular('journey')) {
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => html_entity_decode(get_the_title(), ENT_QUOTES, 'UTF-8'),
            'description' => wp_strip_all_tags(mindshows_field('hero_description') ?: get_the_excerpt()),
            'url' => get_permalink(),
            'brand' => array('@type' => 'Brand', 'name' => 'Mind Shows'),
        );
        if (has_post_thumbnail()) {
            $schema['image'] = get_the_post_thumbnail_url(null, 'large');
        }
        $offers = array();
        for ($i = 1; $i <= 3; $i++) {
            $pkg = mindshows_field('package_' . $i);
            if (!empty($pkg['price'])) {
                $offers[] = array(
                    '@type' => 'Offer',
                    'price' => $pkg['price'],
                    'priceCurrency' => 'RON',
                    'availability' => 'https://schema.org/InStock',
                );
            }
        }
        if (!empty($offers)) {
            $schema['offers'] = $offers;
        }
        echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . '</script>' . "\n";
    }
}
add_action('wp_head', 'mindshows_structured_data', 5);

function mindshows_robots_txt($output, $public) {
    if ('0' === $public || class_exists('RankMath')) return $output;
    $output .= "\nSitemap: " . home_url('/wp-sitemap.xml') . "\n";
    return $output;
}
add_filter('robots_txt', 'mindshows_robots_txt', 10, 2);