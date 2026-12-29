<?php

if (!defined('ABSPATH')) {
    exit;
}

function mindshows_service_route_ids() {
    return array('school', 'team', 'brand', 'project', 'other');
}

function mindshows_service_channels() {
    return array('WhatsApp', 'Telefon', 'E-mail');
}

function mindshows_service_defaults() {
    return array(
        'service_hero_title'          => 'Hai să construim împreună',
        'service_hero_description'    => 'Jocuri, traininguri, tabere și experiențe gamificate pentru copii, echipe, branduri și proiecte proprii. Spune-ne ce ai în minte și îți pregătim o propunere.',
        'service_hero_button_text'    => 'Începe proiectul',
        'service_about_title'         => 'Cine suntem',
        'service_about_text'          => '<p>Mind Shows creează experiențe educaționale, jocuri imersive și concepte gamificate pentru adolescenți, tineri, școli, tabere și organizații.</p><p>Pornim de la ce vrei să obții și alegem împreună formatul potrivit: un atelier de câteva ore, un training pentru echipă, un joc la evenimentul tău sau o tabără întreagă.</p>',
        'service_galerie_title'       => 'Galerie',
        'service_galerie_description' => 'Momente din jocurile, trainingurile și taberele noastre.',
        'service_form_title'          => 'Spune-ne despre proiectul tău',
        'service_form_intro'          => 'Răspunzi la șase întrebări scurte, în aproximativ două minute.',
        'service_q1_title'            => 'Ce ai vrea să construim împreună?',
        'service_q1_hint'             => 'Spune-ne ce ai în minte, iar noi te ajutăm să descoperi soluția potrivită.',
        'service_q2_title'            => 'Ce ți-ai dori să obții?',
        'service_q2_hint'             => 'Poți selecta mai multe obiective.',
        'service_q3_title'            => 'Cum ți-ai imagina proiectul?',
        'service_q3_hint'             => 'Poți selecta mai multe variante.',
        'service_q3_note'             => 'Putem combina mai multe formate, crea concepte originale și coordona proiecte complete, inclusiv în colaborare cu traineri și specialiști externi.',
        'service_q4_title'            => 'Câte persoane estimezi că vor fi implicate în proiect?',
        'service_q4_note'             => 'Putem organiza atât experiențe pentru întregul grup, cât și programe desfășurate în grupe mai mici sau în sesiuni succesive.',
        'service_counts'              => "Până la 15 persoane\n16–30 de persoane\n31–50 de persoane\n51–100 de persoane\n101–250 de persoane\nPeste 250 de persoane\nNu este stabilit încă\nNu se aplică proiectului meu",
        'service_q5_title'            => 'Unde ai vrea să se desfășoare proiectul?',
        'service_q6_title'            => 'Hai să discutăm despre proiectul tău!',
        'service_q6_hint'             => 'Lasă-ne datele tale de contact pentru a explora împreună soluțiile potrivite.',
        'service_q6_note'             => 'Trimiterea solicitării nu presupune niciun angajament comercial.',
        'service_submit_text'         => 'Solicită propunerea personalizată',
        'service_done_title'          => 'Mulțumim pentru interes!',
        'service_done_msg'            => 'Echipa Mind Shows va lua legătura cu tine pentru a discuta despre proiect și a explora posibilitățile de colaborare.',

        'service_school_title'        => 'Pentru un grup de copii sau adolescenți',
        'service_school_desc'         => 'Activități educaționale, jocuri, traininguri și tabere.',
        'service_school_goals'        => "Divertisment și recreere\nCoeziunea și dezvoltarea colectivului\nDezvoltarea abilităților socio-emoționale\nÎnvățarea prin joc și experiențe interactive\nMarcarea unei ocazii sau a unui eveniment special\nOrientare în carieră/vocațională/școlară\nAutocunoaștere, dezvoltare personală, psihoeducație\nAș dori să concretizăm împreună obiectivele",
        'service_school_formats'      => "Ateliere de joacă și jocuri imersive\nWorkshopuri și traininguri educaționale\nEvenimente interactive pentru mai multe clase\nPrograme de dezvoltare pe termen lung\nExcursii și tabere tematice\nAș prefera să îmi recomandați voi",

        'service_team_title'          => 'Pentru echipa sau compania mea',
        'service_team_desc'           => 'Team building, traininguri și dezvoltarea echipei.',
        'service_team_goals'          => "Consolidarea relațiilor din echipă\nÎmbunătățirea comunicării și colaborării\nDezvoltarea abilităților leadership, team work și comunicare\nDezvoltarea unor abilități (soft skills) specifice, precum - time management, public speaking, comunicare non-agresivă, construirea și oferirea unui feedback, gândire strategică etc\nCreșterea implicării și motivației\nIntegrarea noilor membri ai echipei\nDistracție și reconectare în afara contextului profesional (aka team building)\nAș dori să concretizăm împreună nevoile echipei",
        'service_team_formats'        => "Jocuri de team building\nJocuri imersive, de strategie, competiționale sau mister\nWorkshopuri și traininguri interactive\nTraininguri combinate cu jocuri și simulări\nPrograme pentru dezvoltare cu sesiuni multiple\nRetreaturi și experiențe de mai multe zile\nAș prefera să îmi recomandați voi",

        'service_brand_title'         => 'Pentru un brand sau un eveniment',
        'service_brand_desc'          => 'Activări de brand și experiențe interactive.',
        'service_brand_goals'         => "Atragerea atenției și a participanților la eveniment\nCreșterea interacțiunii publicului cu brandul\nCrearea unei experiențe memorabile\nPromovarea unui produs, serviciu sau mesaj/informație\nCreșterea implicării și retenției participanților\nGenerarea de lead-uri sau stimularea vânzărilor\nTestarea unui nou produs sau serviciu\nAș dori să concretizăm împreună nevoile echipei",
        'service_brand_formats'       => "Jocuri interactive la stand sau la eveniment\nCompetiții și provocări pentru public\nExperiențe imersive construite în jurul brandului\nCampanii și activări gamificate\nConcept personalizat de la zero\nAș prefera să îmi recomandați voi",

        'service_project_title'       => 'Pentru un proiect sau un sistem pe care vreau să-l dezvolt',
        'service_project_desc'        => 'Consultanță, game design și gamificare.',
        'service_project_goals'       => "Creșterea motivației și implicării utilizatorilor\nStimularea unor comportamente sau obiceiuri\nTransformarea unui program într-o experiență interactivă\nDezvoltarea unui sistem de recompense, progres sau competiție\nCrearea unui joc sau concept original\nÎmbunătățirea unui proiect deja existent\nAș dori să concretizăm împreună nevoile echipei",
        'service_project_formats'     => "Consultanță și dezvoltarea conceptului\nCrearea unui joc sau sistem gamificat\nDesignul unui program interactiv de învățare\nÎmbunătățirea unui concept existent\nDezvoltarea și implementarea completă a proiectului\nAș prefera să îmi recomandați voi",

        'service_other_title'         => 'Am o altă idee / Încă explorez posibilitățile',
        'service_other_desc'          => 'Descoperim împreună ce ți se potrivește.',
        'service_other_goals'         => "Divertisment și recreere\nDezvoltare personală și soft skills\nEducație și învățare experiențială\nSocializare și dezvoltarea unei echipe\nDezvoltarea unui concept original\nAș dori să concretizăm împreună obiectivele",
        'service_other_formats'       => "Jocuri și experiențe interactive\nTraininguri și programe de dezvoltare\nTabere și călătorii\nConsultanță și gamificare\nUn proiect complex\nNu știu încă",
    );
}

function mindshows_service_texts($post_id) {
    $texts = array();
    foreach (mindshows_service_defaults() as $name => $default) {
        $value = mindshows_field($name, $post_id);
        $optional = (bool) preg_match('/_(hint|note|intro|desc|description|text)$/', $name) && !preg_match('/_(button|submit)_text$/', $name);
        $texts[$name] = $optional ? trim((string) ($value ?? $default)) : ($value ?: $default);
    }
    return $texts;
}

function mindshows_service_toggle($post_id, $slug) {
    $value = mindshows_field("service_show_{$slug}", $post_id);
    return $value === null ? true : (bool) $value;
}

function mindshows_service_form_data($texts) {
    $defaults = mindshows_service_defaults();
    $lines = function ($name) use ($texts, $defaults) {
        return mindshows_irl_lines($texts[$name]) ?: mindshows_irl_lines($defaults[$name]);
    };
    $routes = array();
    foreach (mindshows_service_route_ids() as $id) {
        $routes[$id] = array(
            'title'   => $texts["service_{$id}_title"],
            'desc'    => $texts["service_{$id}_desc"],
            'goals'   => $lines("service_{$id}_goals"),
            'formats' => $lines("service_{$id}_formats"),
        );
    }
    return array('routes' => $routes, 'counts' => $lines('service_counts'));
}

function mindshows_service_hero_url($post_id = 0) {
    $post_id = $post_id ?: get_queried_object_id();
    return mindshows_acf_image_url(mindshows_field('service_hero_bg_image', $post_id), get_template_directory_uri() . '/assets/images/bg-team.webp');
}

function mindshows_service_directions() {
    $directions = array(
        array('Development', 'development.php', 'development', '#00FFBB'),
        array('IRL Gaming', 'page-irl-gaming.php', 'irl-gaming', '#F53893'),
        array('Journeys', 'journeys.php', 'journeys', '#8A38F5'),
        array('Laser Tag', 'page-lasertag.php', 'lasertag', '#ED1B68'),
    );
    $out = array();
    foreach ($directions as $dir) {
        $id = mindshows_page_id_by_template($dir[1], $dir[2]);
        if ($id && get_post_status($id) === 'publish') {
            $out[] = array('label' => $dir[0], 'url' => get_permalink($id), 'color' => $dir[3]);
        }
    }
    return $out;
}

function mindshows_service_data($post_id) {
    $t    = mindshows_service_texts($post_id);
    $form = mindshows_service_toggle($post_id, 'form');
    $dirs = mindshows_field('service_about_directions', $post_id);
    return array(
        'hero' => array(
            'bg'       => mindshows_service_hero_url($post_id),
            'title'    => $t['service_hero_title'],
            'desc'     => $t['service_hero_description'],
            'btn_href' => $form ? '#service-form' : '',
            'btn_text' => $t['service_hero_button_text'],
        ),
        'about' => array(
            'title'      => $t['service_about_title'],
            'text'       => $t['service_about_text'],
            'directions' => ($dirs === null || $dirs) ? mindshows_service_directions() : array(),
        ),
        'galerie' => array(
            'title'  => $t['service_galerie_title'],
            'desc'   => $t['service_galerie_description'],
            'images' => mindshows_galerie_images(
                mindshows_field('service_galerie_images', $post_id),
                array('bg-irlGaming.webp', 'bg-development.webp', 'bg-journeys.webp', 'bg-development1.webp', 'Hero.webp')
            ),
        ),
        'form' => array('t' => $t, 'post_id' => $post_id) + mindshows_service_form_data($t),
        'show' => array(
            'description' => mindshows_service_toggle($post_id, 'description'),
            'galerie'     => mindshows_service_toggle($post_id, 'galerie'),
            'form'        => $form,
        ),
    );
}

function mindshows_register_service_acf_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    $location = array(array(array('param' => 'page_template', 'operator' => '==', 'value' => 'page-service.php')));
    $defaults = mindshows_service_defaults();
    $field = function ($name, $label, $type = 'text', $extra = array()) use ($defaults) {
        return $extra + array(
            'key'           => "field_{$name}",
            'label'         => $label,
            'name'          => $name,
            'type'          => $type,
            'default_value' => $defaults[$name] ?? '',
        );
    };
    $area = function ($name, $label, $rows = 3, $instructions = '') use ($field) {
        return $field($name, $label, 'textarea', array('rows' => $rows, 'new_lines' => '', 'instructions' => $instructions));
    };
    $group = function ($order, $title, $fields) use ($location) {
        acf_add_local_field_group(array(
            'key'        => "group_service_{$order}",
            'title'      => sprintf('Service Page: %02d %s', $order, $title),
            'fields'     => $fields,
            'location'   => $location,
            'menu_order' => $order,
        ));
    };

    $toggles = array();
    foreach (array('description' => 'Descriere', 'galerie' => 'Galerie', 'form' => 'Formular') as $slug => $label) {
        $toggles[] = $field("service_show_{$slug}", "Show {$label}?", 'true_false', array('default_value' => 1, 'ui' => 0));
    }
    $group(0, 'Section Visibility', $toggles);

    $group(1, 'Hero', array(
        $field('service_hero_title', 'Title'),
        $area('service_hero_description', 'Description'),
        $field('service_hero_button_text', 'Button Text', 'text', array('instructions' => 'Butonul duce la formular. Este ascuns daca formularul este oprit.')),
        $field('service_hero_bg_image', 'Background Image', 'image', array('return_format' => 'array', 'preview_size' => 'medium')),
    ));

    $group(2, 'Descriere', array(
        $field('service_about_title', 'Section Title'),
        $field('service_about_text', 'Text', 'wysiwyg', array('media_upload' => 0, 'toolbar' => 'basic')),
        $field('service_about_directions', 'Show links to Development, IRL Gaming, Journeys, Laser Tag?', 'true_false', array('default_value' => 1, 'ui' => 0)),
    ));

    $group(3, 'Galerie', array(
        $field('service_galerie_title', 'Section Title'),
        $area('service_galerie_description', 'Section Description'),
        $field('service_galerie_images', 'Carousel Images (5 Images Recommended)', 'gallery', array('return_format' => 'array', 'insert' => 'append', 'library' => 'all')),
    ));

    $group(4, 'Formular: Texte', array(
        $field('service_form_title', 'Section Title'),
        $area('service_form_intro', 'Section Description', 2),
        $field('service_q1_title', 'Pasul 1: Intrebare'),
        $area('service_q1_hint', 'Pasul 1: Text ajutator', 2),
        $field('service_q2_title', 'Pasul 2: Intrebare'),
        $area('service_q2_hint', 'Pasul 2: Text ajutator', 2),
        $field('service_q3_title', 'Pasul 3: Intrebare'),
        $area('service_q3_hint', 'Pasul 3: Text ajutator', 2),
        $area('service_q3_note', 'Pasul 3: Nota', 2),
        $field('service_q4_title', 'Pasul 4: Intrebare'),
        $area('service_counts', 'Pasul 4: Variante', 8, 'Cate o varianta pe rand.'),
        $area('service_q4_note', 'Pasul 4: Nota', 2),
        $field('service_q5_title', 'Pasul 5: Intrebare'),
        $field('service_q6_title', 'Pasul 6: Titlu'),
        $area('service_q6_hint', 'Pasul 6: Text ajutator', 2),
        $area('service_q6_note', 'Pasul 6: Nota', 2),
        $field('service_submit_text', 'Buton de trimitere'),
        $field('service_done_title', 'Dupa trimitere: Titlu'),
        $area('service_done_msg', 'Dupa trimitere: Mesaj'),
    ));

    $last = 'Cate o varianta pe rand. Ultimul rand este varianta exclusiva (de ex. "Aș prefera să îmi recomandați voi"): cand e aleasa, le debifeaza pe celelalte.';
    $routes = array();
    foreach (mindshows_service_route_ids() as $i => $id) {
        $routes[] = array('key' => "field_service_{$id}_tab", 'label' => 'Directia ' . ($i + 1), 'name' => '', 'type' => 'tab');
        $routes[] = $field("service_{$id}_title", 'Titlu');
        $routes[] = $field("service_{$id}_desc", 'Descriere');
        $routes[] = $area("service_{$id}_goals", 'Pasul 2: Obiective', 8, $last);
        $routes[] = $area("service_{$id}_formats", 'Pasul 3: Formate', 8, $last);
    }
    $group(5, 'Formular: Directii', $routes);
}
add_action('acf/init', 'mindshows_register_service_acf_fields');

function mindshows_register_service_request_cpt() {
    register_post_type('service_request', array(
        'public'       => false,
        'show_ui'      => true,
        'label'        => 'Service Requests',
        'menu_icon'    => 'dashicons-email-alt',
        'supports'     => array('title'),
        'show_in_rest' => false,
    ));
}
add_action('init', 'mindshows_register_service_request_cpt', 5);

function mindshows_service_submit_request_handler() {
    $text = function ($key, $max = 200) {
        $value = isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : '';
        return trim(mb_substr(str_replace("\r\n", "\n", $value), 0, $max));
    };
    $fail = function ($message) {
        wp_send_json_error(array('message' => $message));
    };

    $guard = mindshows_booking_guard('service_submit_request');
    if ($guard === 'spam') {
        wp_send_json_success(array('message' => 'Solicitarea a fost trimisă cu succes!'));
    }
    if ($guard) {
        $fail($guard);
    }

    $post_id = isset($_POST['post_id']) ? absint($_POST['post_id']) : 0;
    if (!$post_id || get_page_template_slug($post_id) !== 'page-service.php' || get_post_status($post_id) !== 'publish' || !mindshows_service_toggle($post_id, 'form')) {
        $fail('Formularul nu mai este disponibil.');
    }

    $form  = mindshows_service_form_data(mindshows_service_texts($post_id));
    $route = $form['routes'][$text('route')] ?? null;
    $pick  = function ($key) use ($route) {
        $sent   = isset($_POST[$key]) && is_array($_POST[$key]) ? array_filter(wp_unslash($_POST[$key]), 'is_string') : array();
        $chosen = array_values(array_intersect($route[$key], array_map('sanitize_text_field', $sent)));
        $last   = end($route[$key]);
        return in_array($last, $chosen, true) ? array($last) : $chosen;
    };
    $goals   = $route ? $pick('goals') : array();
    $formats = $route ? $pick('formats') : array();
    $count   = sanitize_text_field($text('count'));
    if (!$goals || !$formats || !in_array($count, $form['counts'], true)) {
        $fail('Unele răspunsuri lipsesc sau variantele s-au schimbat între timp. Reîncarcă pagina și completează din nou formularul.');
    }

    $name    = sanitize_text_field($text('name', 80));
    $channel = $text('channel');
    $by_mail = $channel === 'E-mail';
    $contact = $by_mail ? sanitize_email($text('email', 100)) : sanitize_text_field($text('phone', 30));
    if (mb_strlen($name) < 2 || !in_array($channel, mindshows_service_channels(), true)
        || !($by_mail ? is_email($contact) && $contact === $text('email') : mindshows_phone_valid($contact))) {
        $fail('Te rugăm să completezi corect toate câmpurile obligatorii.');
    }
    if (!mindshows_booking_terms_ok()) {
        $fail('Te rugăm să accepți termenii și condițiile.');
    }

    $place = isset($_POST['place_unknown']) && $_POST['place_unknown'] === '1' ? 'Nu este stabilită / nu se aplică' : sanitize_text_field($text('place'));
    $meta  = array(
        'name'           => $name,
        'channel'        => $channel,
        'contact'        => $contact,
        'company'        => sanitize_text_field($text('company', 120)),
        'route'          => $route['title'],
        'idea'           => $text('route') === 'other' ? $text('idea', 2000) : '',
        'goals'          => implode("\n", $goals),
        'formats'        => implode("\n", $formats),
        'count'          => $count,
        'place'          => $place,
        'details'        => $text('details', 2000),
        'terms_accepted' => current_time('mysql'),
    );

    $request_id = wp_insert_post(array(
        'post_type'   => 'service_request',
        'post_title'  => $name . ' – ' . $route['title'],
        'post_status' => 'publish',
    ));
    if (is_wp_error($request_id) || !$request_id) {
        $fail('A apărut o eroare la salvarea solicitării. Te rugăm să încerci din nou.');
    }
    foreach ($meta as $key => $value) {
        update_post_meta($request_id, 'sv_req_' . $key, wp_slash($value));
    }

    $rows    = mindshows_service_request_rows($meta, '; ');
    $project = array_diff_key($rows, array_flip(array('Nume', 'Companie', 'Canal preferat', 'Contact', 'Ideea', 'Locație', 'Alte detalii')));
    $emails  = array(array(
        mindshows_notify_email(),
        'Solicitare nouă de proiect - ' . $name,
        'Solicitare nouă de proiect',
        'Trimis automat din platforma Mind Shows la ' . current_time('d.m.Y H:i') . '.',
        $rows,
        '<a href="' . esc_url(admin_url('post.php?post=' . $request_id . '&action=edit')) . '">Vezi în WordPress</a>',
    ));
    if ($by_mail) {
        $emails[] = array(
            $contact,
            'Am primit solicitarea ta - Mind Shows',
            'Am primit solicitarea ta',
            'Salut ' . $name . ', îți mulțumim! Te contactăm pentru a discuta despre proiect și a explora posibilitățile de colaborare.',
            $project,
        );
    }
    mindshows_booking_respond(array('message' => 'Solicitarea a fost trimisă cu succes!'), $emails);
}
add_action('wp_ajax_service_submit_request', 'mindshows_service_submit_request_handler');
add_action('wp_ajax_nopriv_service_submit_request', 'mindshows_service_submit_request_handler');

function mindshows_service_request_rows($meta, $glue = "\n") {
    $list = function ($value) use ($glue) {
        return str_replace("\n", $glue, (string) $value);
    };
    return array(
        'Nume'           => $meta['name'],
        'Companie'       => $meta['company'],
        'Canal preferat' => $meta['channel'],
        'Contact'        => $meta['contact'],
        'Direcție'       => $meta['route'],
        'Ideea'          => $meta['idea'],
        'Obiective'      => $list($meta['goals']),
        'Format'         => $list($meta['formats']),
        'Participanți'   => $meta['count'],
        'Locație'        => $meta['place'],
        'Alte detalii'   => $meta['details'],
    );
}

function mindshows_service_request_meta($post_id) {
    $meta = array();
    foreach (array('name', 'channel', 'contact', 'company', 'route', 'idea', 'goals', 'formats', 'count', 'place', 'details', 'terms_accepted') as $key) {
        $meta[$key] = (string) get_post_meta($post_id, 'sv_req_' . $key, true);
    }
    return $meta;
}

function mindshows_service_contact_link($channel, $contact) {
    if ($contact === '') {
        return '—';
    }
    if ($channel === 'E-mail') {
        $url = 'mailto:' . $contact;
    } elseif ($channel === 'WhatsApp') {
        $digits = preg_replace('/^0(?=7)/', '40', preg_replace('/^00/', '', preg_replace('/\D/', '', $contact)));
        $url    = 'https://wa.me/' . $digits;
    } else {
        $url = 'tel:' . preg_replace('/[^+\d]/', '', $contact);
    }
    return '<a href="' . esc_url($url) . '">' . esc_html($contact) . '</a>';
}

function mindshows_service_request_columns() {
    return array(
        'cb'         => '<input type="checkbox" />',
        'title'      => 'Solicitare',
        'sv_name'    => 'Nume',
        'sv_channel' => 'Canal',
        'sv_contact' => 'Contact',
        'sv_route'   => 'Direcție',
        'sv_count'   => 'Participanți',
        'sv_place'   => 'Locație',
        'sv_terms'   => 'Termeni',
        'date'       => 'Data Trimisă',
    );
}
add_filter('manage_service_request_posts_columns', 'mindshows_service_request_columns');

function mindshows_service_request_column_data($column, $post_id) {
    if (strpos($column, 'sv_') !== 0) {
        return;
    }
    $meta = mindshows_service_request_meta($post_id);
    if ($column === 'sv_contact') {
        echo mindshows_service_contact_link($meta['channel'], $meta['contact']);
    } elseif ($column === 'sv_terms') {
        echo esc_html(mindshows_terms_column($meta['terms_accepted']));
    } else {
        echo esc_html(($meta[substr($column, 3)] ?? '') ?: '—');
    }
}
add_action('manage_service_request_posts_custom_column', 'mindshows_service_request_column_data', 10, 2);

function mindshows_service_request_meta_box() {
    add_meta_box('service_request_details', 'Detalii solicitare', 'mindshows_render_service_request', 'service_request', 'normal', 'high');
}
add_action('add_meta_boxes_service_request', 'mindshows_service_request_meta_box');

function mindshows_render_service_request($post) {
    $meta = mindshows_service_request_meta($post->ID);
    echo '<table class="widefat striped"><tbody>';
    foreach (mindshows_service_request_rows($meta) + array('Termeni acceptați' => mindshows_terms_column($meta['terms_accepted'])) as $label => $value) {
        $html = $label === 'Contact' ? mindshows_service_contact_link($meta['channel'], $value) : nl2br(esc_html($value !== '' ? $value : '—'));
        echo '<tr><th scope="row">' . esc_html($label) . '</th><td>' . $html . '</td></tr>';
    }
    echo '</tbody></table>';
}
