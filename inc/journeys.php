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

function mindshows_journey_packages($post_id) {
    $packages = array();
    for ($i = 1; $i <= 3; $i++) {
        $grp     = mindshows_field('package_' . $i, $post_id);
        $persons = !empty($grp['persons']) ? (int) $grp['persons'] : $i;
        $packages[] = array(
            'id'       => $i,
            'persons'  => $persons,
            'label'    => $persons . ' ' . ($persons === 1 ? 'PERSOANA' : 'PERSOANE'),
            'benefits' => !empty($grp['benefits']) ? $grp['benefits'] : '',
            'price'    => !empty($grp['price']) ? $grp['price'] : ($i * 1000) + 500,
            'bg_image' => !empty($grp['bg_image']) ? mindshows_acf_image_url($grp['bg_image']) : '',
        );
    }
    return $packages;
}

function mindshows_journey_toggle($post_id, $name) {
    $value = mindshows_field($name, $post_id);
    return $value === null ? true : (bool) $value;
}

function mindshows_journey_form_open($post_id) {
    return mindshows_journey_toggle($post_id, 'show_contact') || mindshows_journey_toggle($post_id, 'show_contact2');
}

function mindshows_register_journey_enrollment_cpt() {
    register_post_type('journey_enrollment', array(
        'public'       => false,
        'show_ui'      => true,
        'label'        => 'Journey Enrollments',
        'menu_icon'    => 'dashicons-palmtree',
        'supports'     => array('title'),
        'show_in_rest' => false,
    ));
}
add_action('init', 'mindshows_register_journey_enrollment_cpt', 5);

define('MINDSHOWS_APPLICANTS', "Cadru didactic\nParticipant\nParinte");

function mindshows_journey_applicants() {
    $front = (int) get_option('page_on_front');
    $forms = $front ? mindshows_field('forms', $front) : null;
    $lines = is_array($forms) && !empty($forms['applicants']) ? mindshows_irl_lines(html_entity_decode($forms['applicants'], ENT_QUOTES, 'UTF-8')) : array();
    return $lines ?: mindshows_irl_lines(MINDSHOWS_APPLICANTS);
}

function mindshows_journey_submit_enrollment_handler() {
    $field = function ($key) {
        return isset($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : '';
    };
    $fail = function ($message) {
        wp_send_json_error(array('message' => $message));
    };

    $guard = mindshows_booking_guard('journey_submit_enrollment');
    if ($guard === 'spam') {
        wp_send_json_success(array('message' => 'Înscrierea a fost trimisă cu succes!'));
    }
    if ($guard) {
        $fail($guard);
    }

    $post_id = isset($_POST['post_id']) ? absint($_POST['post_id']) : 0;
    if (!$post_id || get_post_type($post_id) !== 'journey' || get_post_status($post_id) !== 'publish' || !mindshows_journey_form_open($post_id)) {
        $fail('Tabăra selectată nu mai este disponibilă.');
    }

    $name    = $field('name');
    $phone   = $field('phone');
    $email   = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $city    = $field('city');
    $package = $field('package');
    $applicant = isset($_POST['applicant']) ? $field('applicant') : null;
    $series  = isset($_POST['series']) && is_string($_POST['series']) ? array_unique(array_filter(array_map('trim', preg_split('/\R/', wp_unslash($_POST['series']))), 'strlen')) : array();

    if (!mindshows_booking_contact_valid($name, $phone, $email, $city) || mb_strlen($city) < 2
        || ($package !== '' && !in_array($package, wp_list_pluck(mindshows_journey_packages($post_id), 'label'), true))) {
        $fail('Te rugăm să completezi corect toate câmpurile obligatorii.');
    }

    if ($applicant !== null && !in_array($applicant, mindshows_journey_applicants(), true)) {
        $fail('Te rugăm să alegi o opțiune din lista „Completez ca”. Dacă lista s-a schimbat între timp, reîncarcă pagina.');
    }

    $all_series = mindshows_parse_camp_series(mindshows_field('camp_series_list', $post_id));
    $picked     = array_intersect_key(array_column($all_series, null, 'line'), array_flip($series));
    if ($all_series && !$series) {
        $fail('Te rugăm să alegi cel puțin o serie.');
    }
    if ($all_series && count($picked) !== count($series)) {
        $fail('O serie aleasă nu mai este disponibilă. Reîncarcă pagina și alege din nou.');
    }
    foreach ($picked as $row) {
        if ($row['percent'] >= 100) {
            $fail('Seria ' . $row['name'] . ' este completă. Te rugăm să alegi altă serie.');
        }
    }
    $series_names = implode(', ', array_column($picked, 'name')) ?: '—';
    if (!mindshows_booking_terms_ok()) {
        $fail('Te rugăm să accepți termenii și condițiile.');
    }

    $journey = html_entity_decode(get_the_title($post_id), ENT_QUOTES, 'UTF-8');
    $enrollment_id = wp_insert_post(array(
        'post_type'   => 'journey_enrollment',
        'post_title'  => $name . ' – ' . $journey . ' (' . $series_names . ')',
        'post_status' => 'publish',
    ));
    if (is_wp_error($enrollment_id) || !$enrollment_id) {
        $fail('A apărut o eroare la salvarea înscrierii. Te rugăm să încerci din nou.');
    }

    $meta = array(
        'name'           => $name,
        'phone'          => $phone,
        'email'          => $email,
        'city'           => $city,
        'applicant'      => $applicant ?? '—',
        'package'        => $package ?: '—',
        'series'         => $series_names,
        'journey'        => $journey,
        'journey_id'     => $post_id,
        'terms_accepted' => current_time('mysql'),
        'created'        => current_time('mysql'),
    );
    foreach ($meta as $key => $value) {
        update_post_meta($enrollment_id, 'jr_enr_' . $key, $value);
    }

    $rows = array(
        'Tabără' => $journey,
        'Serie'  => $series_names,
        'Pachet' => $package ?: '—',
    );

    mindshows_booking_respond(
        array('message' => 'Înscrierea a fost trimisă cu succes!'),
        array(
            array(
                mindshows_notify_email(),
                'Înscriere nouă ' . $journey . ' (' . $series_names . ') - ' . $name,
                'Înscriere nouă Journeys',
                'Trimis automat din platforma Mind Shows la ' . current_time('d.m.Y H:i') . '.',
                array_merge($rows, array('Nume' => $name, 'Completat de' => $applicant ?? '—', 'Telefon' => $phone, 'Email' => $email, 'Oraș' => $city)),
                '<a href="' . esc_url(admin_url('post.php?post=' . $enrollment_id . '&action=edit')) . '">Vezi în WordPress</a>',
            ),
            array(
                $email,
                'Am primit înscrierea ta - ' . $journey,
                'Am primit înscrierea ta',
                'Salut ' . $name . ', îți mulțumim! Te contactăm în cel mai scurt timp pentru confirmare și detalii de plată.',
                $rows,
            ),
        )
    );
}
add_action('wp_ajax_journey_submit_enrollment', 'mindshows_journey_submit_enrollment_handler');
add_action('wp_ajax_nopriv_journey_submit_enrollment', 'mindshows_journey_submit_enrollment_handler');

function mindshows_journey_enrollment_columns($columns) {
    return array(
        'cb'          => '<input type="checkbox" />',
        'title'       => 'Inscriere',
        'jr_name'     => 'Nume',
        'jr_applicant' => 'Completat de',
        'jr_phone'    => 'Telefon',
        'jr_email'    => 'Email',
        'jr_journey'  => 'Tabără',
        'jr_package'  => 'Pachet',
        'jr_series'   => 'Serie',
        'jr_city'     => 'Oraș',
        'jr_terms'    => 'Termeni',
        'date'        => 'Data Trimisă',
    );
}
add_filter('manage_journey_enrollment_posts_columns', 'mindshows_journey_enrollment_columns');

function mindshows_journey_enrollment_column_data($column, $post_id) {
    $value = (string) get_post_meta($post_id, 'jr_enr_' . substr($column, 3), true);
    switch ($column) {
        case 'jr_phone':
            echo $value ? '<a href="tel:' . esc_attr($value) . '">' . esc_html($value) . '</a>' : '—';
            break;
        case 'jr_email':
            echo $value ? '<a href="mailto:' . esc_attr($value) . '">' . esc_html($value) . '</a>' : '—';
            break;
        case 'jr_terms':
            echo esc_html(mindshows_terms_column(get_post_meta($post_id, 'jr_enr_terms_accepted', true)));
            break;
        case 'jr_name':
        case 'jr_applicant':
        case 'jr_journey':
        case 'jr_package':
        case 'jr_series':
        case 'jr_city':
            echo esc_html($value ?: '—');
            break;
    }
}
add_action('manage_journey_enrollment_posts_custom_column', 'mindshows_journey_enrollment_column_data', 10, 2);
