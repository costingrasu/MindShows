<?php

if (!defined('ABSPATH')) {
    exit;
}

const LT_MIN_PLAYERS = 4;
const LT_MAX_PLAYERS = 14;

function lt_game_modes() {
    return array('Battle Royale', 'Team vs Team', 'Last One Standing', 'Capture the Flag', 'VIP Escort');
}

function lt_page_id() {
    return mindshows_page_id_by_template('page-lasertag.php', 'laser-tag');
}

function lt_get_packages() {
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $page_id = lt_page_id();
    $sec     = $page_id ? mindshows_field('lt_packages_section', $page_id) : null;
    $slot    = !empty($sec['slot_duration_minutes']) ? max(5, (int) $sec['slot_duration_minutes']) : 30;

    $defaults = array(
        1 => array('rounds' => 1, 'tag' => 'A quick first mission.', 'price' => 39, 'unit' => 'LEI / player'),
        2 => array('rounds' => 2, 'tag' => 'More action. More strategy. More fun.', 'price' => 69, 'unit' => 'LEI / player', 'badge' => 'MOST POPULAR'),
        3 => array('rounds' => 3, 'tag' => 'The full mission experience.', 'price' => 99, 'unit' => 'LEI / player'),
    );

    $packages = array();
    for ($i = 1; $i <= 3; $i++) {
        $p      = (is_array($sec) && isset($sec['pkg' . $i]) && is_array($sec['pkg' . $i])) ? $sec['pkg' . $i] : array();
        $rounds = (isset($p['rounds']) && (int) $p['rounds'] > 0) ? (int) $p['rounds'] : $defaults[$i]['rounds'];
        $packages[$i] = array(
            'rounds'   => $rounds,
            'name'     => $rounds . ' ROUND' . ($rounds > 1 ? 'S' : ''),
            'tot_min'  => $rounds * $slot,
            'tag'      => !empty($p['tag']) ? $p['tag'] : $defaults[$i]['tag'],
            'price'    => (isset($p['price']) && $p['price'] !== '') ? $p['price'] : $defaults[$i]['price'],
            'unit'     => !empty($p['unit']) ? $p['unit'] : $defaults[$i]['unit'],
            'badge'    => !empty($p['badge']) ? $p['badge'] : ($defaults[$i]['badge'] ?? ''),
            'benefits' => !empty($p['benefits']) ? $p['benefits'] : null,
        );
    }

    return $cache = array('slot' => $slot, 'packages' => $packages);
}

function lt_get_slot_duration() {
    return lt_get_packages()['slot'];
}

function lt_package_for_rounds($rounds) {
    foreach (lt_get_packages()['packages'] as $pkg) {
        if ($pkg['rounds'] === (int) $rounds) {
            return $pkg;
        }
    }
    return null;
}

function lt_location_name() {
    $page_id = lt_page_id();
    $sec     = $page_id ? mindshows_field('lt_booking_section', $page_id) : null;
    return !empty($sec['location_name']) ? $sec['location_name'] : 'Costinești';
}

function lt_time_to_minutes($time_str) {
    $ts = strtotime($time_str);
    if ($ts === false) {
        return 0;
    }
    return intval(date('H', $ts)) * 60 + intval(date('i', $ts));
}

function lt_minutes_to_time($minutes) {
    return sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);
}

function lt_now() {
    $now = new DateTime('now', new DateTimeZone('Europe/Bucharest'));
    return array('date' => $now->format('Y-m-d'), 'min' => (int) $now->format('H') * 60 + (int) $now->format('i'));
}

function lt_valid_date($date) {
    if (!is_string($date) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m)) {
        return false;
    }
    return checkdate((int) $m[2], (int) $m[3], (int) $m[1]) && $date >= lt_now()['date'];
}

function lt_opening_hours() {
    static $hours = null;
    if ($hours === null) {
        $hours = array(
            'open'  => lt_time_to_minutes(mindshows_field('lt_opening_time', 'option') ?: '10:00'),
            'close' => lt_time_to_minutes(mindshows_field('lt_closing_time', 'option') ?: '21:00'),
        );
    }
    return $hours;
}

function lt_day_closure($date) {
    static $closed_dates = null, $closures = null;
    if ($closures === null) {
        $closed_dates = (array) (mindshows_field('lt_closed_dates', 'option') ?: array());
        $closures     = (array) (mindshows_field('lt_closures', 'option') ?: array());
    }
    foreach ($closed_dates as $row) {
        if (is_array($row) && ($row['lt_closed_date'] ?? '') === $date) {
            return array('closed' => true, 'intervals' => array());
        }
    }

    $weekday   = date('D', strtotime($date));
    $intervals = array();
    foreach ($closures as $row) {
        if (!is_array($row)) {
            continue;
        }
        $type  = $row['lt_closure_type'] ?? '';
        $match = ($type === 'specific' && ($row['lt_closed_date'] ?? '') === $date)
            || ($type === 'weekly' && !empty($row['lt_closed_weekdays']) && is_array($row['lt_closed_weekdays']) && in_array($weekday, $row['lt_closed_weekdays'], true));
        if (!$match) {
            continue;
        }
        if (!isset($row['lt_all_day']) || (bool) $row['lt_all_day']) {
            return array('closed' => true, 'intervals' => array());
        }
        foreach ((array) ($row['lt_closed_intervals'] ?? array()) as $interval) {
            if (!empty($interval['start_time']) && !empty($interval['end_time'])) {
                $intervals[] = array(lt_time_to_minutes($interval['start_time']), lt_time_to_minutes($interval['end_time']));
            }
        }
    }
    return array('closed' => false, 'intervals' => $intervals);
}

function lt_booking_date($id) {
    $date = (string) get_post_meta($id, 'lt_book_date', true);
    if (strlen($date) === 8 && ctype_digit($date)) {
        $date = substr($date, 0, 4) . '-' . substr($date, 4, 2) . '-' . substr($date, 6, 2);
    }
    return $date;
}

function lt_booking_ids($from, $to) {
    $query = new WP_Query(array(
        'post_type'      => 'lasertag_booking',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'no_found_rows'  => true,
        'meta_query'     => array(
            array(
                'key'     => 'lt_book_date',
                'value'   => array($from, $to),
                'compare' => 'BETWEEN',
                'type'    => 'DATE',
            ),
        ),
    ));
    return array_map('intval', $query->posts);
}

function lt_booked_intervals($from, $to) {
    $default = lt_get_slot_duration();
    $out     = array();
    foreach (lt_booking_ids($from, $to) as $id) {
        $date    = lt_booking_date($id);
        $minutes = (int) get_post_meta($id, 'lt_book_slot_minutes', true) ?: $default;
        foreach ((array) (mindshows_field('lt_book_slots', $id) ?: array()) as $row) {
            if (!empty($row['lt_slot_time'])) {
                $start = lt_time_to_minutes($row['lt_slot_time']);
                $out[$date][] = array($start, $start + $minutes);
            }
        }
    }
    return $out;
}

function lt_day_starts($date, $rounds, $booked) {
    $closure = lt_day_closure($date);
    if ($closure['closed']) {
        return array('slots' => array(), 'closed' => true);
    }

    $hours   = lt_opening_hours();
    $dur     = lt_get_slot_duration();
    $now     = lt_now();
    $blocked = array_merge($booked, $closure['intervals']);
    $grid    = array();
    for ($m = $hours['open']; $m < $hours['close']; $m += $dur) {
        $open = !($date === $now['date'] && $m <= $now['min']);
        foreach ($blocked as $range) {
            if ($open && $m < $range[1] && $m + $dur > $range[0]) {
                $open = false;
            }
        }
        $grid[] = array($m, $open);
    }

    $starts = array();
    for ($i = 0; $i + $rounds <= count($grid); $i++) {
        $ok = true;
        for ($k = 0; $k < $rounds; $k++) {
            $ok = $ok && $grid[$i + $k][1];
        }
        if ($ok) {
            $starts[] = lt_minutes_to_time($grid[$i][0]);
        }
    }
    return array('slots' => $starts, 'closed' => false);
}

function lt_calculate_slots($date, $rounds) {
    if (!lt_valid_date($date) || !lt_package_for_rounds($rounds)) {
        return array('slots' => array(), 'closed' => false);
    }
    $booked = lt_booked_intervals($date, $date);
    return lt_day_starts($date, (int) $rounds, $booked[$date] ?? array());
}

function lt_post_field($key) {
    return isset($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : '';
}

function lt_get_slots_handler() {
    wp_send_json(lt_calculate_slots(lt_post_field('date'), (int) lt_post_field('rounds')));
}
add_action('wp_ajax_lt_get_slots', 'lt_get_slots_handler');
add_action('wp_ajax_nopriv_lt_get_slots', 'lt_get_slots_handler');

function lt_get_month_availability_handler() {
    $year   = (int) lt_post_field('year');
    $month  = (int) lt_post_field('month');
    $rounds = (int) lt_post_field('rounds');
    if ($year < 2000 || $year > 2100 || $month < 1 || $month > 12 || !lt_package_for_rounds($rounds)) {
        wp_send_json(array());
    }

    $days   = (int) date('t', mktime(0, 0, 0, $month, 1, $year));
    $from   = sprintf('%04d-%02d-01', $year, $month);
    $to     = sprintf('%04d-%02d-%02d', $year, $month, $days);
    $booked = lt_booked_intervals($from, $to);
    $today  = lt_now()['date'];

    $results = array();
    for ($d = 1; $d <= $days; $d++) {
        $date = sprintf('%04d-%02d-%02d', $year, $month, $d);
        $results[$date] = $date < $today
            ? array('slots' => array(), 'closed' => false)
            : lt_day_starts($date, $rounds, $booked[$date] ?? array());
    }
    wp_send_json($results);
}
add_action('wp_ajax_lt_get_month_availability', 'lt_get_month_availability_handler');
add_action('wp_ajax_nopriv_lt_get_month_availability', 'lt_get_month_availability_handler');

function lt_submit_booking_handler() {
    $fail = function ($message) {
        wp_send_json(array('success' => false, 'message' => $message));
    };

    $guard = mindshows_booking_guard('lt_submit_booking');
    if ($guard === 'spam') {
        wp_send_json(array('success' => true));
    }
    if ($guard) {
        $fail($guard);
    }

    $name      = lt_post_field('name');
    $email     = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $phone     = lt_post_field('phone');
    $city      = lt_post_field('city');
    $players   = (int) lt_post_field('players');
    $game_mode = lt_post_field('gameMode');
    $date      = lt_post_field('date');
    $rounds    = (int) lt_post_field('rounds');
    $start     = lt_post_field('startTime');
    $pkg       = lt_package_for_rounds($rounds);

    if (!mindshows_booking_contact_valid($name, $phone, $email, $city)
        || $players < LT_MIN_PLAYERS || $players > LT_MAX_PLAYERS
        || !in_array($game_mode, lt_game_modes(), true)
        || !$pkg) {
        $fail('Please fill in all required fields correctly.');
    }
    if (!lt_valid_date($date) || !preg_match('/^\d{2}:\d{2}$/', $start)) {
        $fail('Please choose a valid date and time in the future.');
    }
    if (lt_post_field('terms') !== '1') {
        $fail('Please accept the terms and conditions to continue.');
    }

    $dur   = lt_get_slot_duration();
    $end   = lt_minutes_to_time(lt_time_to_minutes($start) + $rounds * $dur);
    $title = sprintf('%s - %s @ %s (%d players)', $name, $date, $start, $players);

    $result = mindshows_with_lock('lt_' . $date, function () use ($date, $rounds, $start, $dur, $title, $name, $email, $phone, $city, $players, $game_mode, $pkg) {
        $avail = lt_calculate_slots($date, $rounds);
        if ($avail['closed'] || !in_array($start, $avail['slots'], true)) {
            return 'taken';
        }
        $post_id = wp_insert_post(array(
            'post_title'  => $title,
            'post_status' => 'publish',
            'post_type'   => 'lasertag_booking',
        ));
        if (is_wp_error($post_id) || !$post_id) {
            return 'error';
        }
        $fields = array(
            'lt_book_name'       => $name,
            'lt_book_email'      => $email,
            'lt_book_phone'      => $phone,
            'lt_book_city'       => $city,
            'lt_book_players'    => $players,
            'lt_book_game_mode'  => $game_mode,
            'lt_book_date'       => $date,
            'lt_book_rounds'     => $rounds,
            'lt_book_start_time' => $start,
        );
        foreach ($fields as $key => $value) {
            update_field($key, $value, $post_id);
        }
        $slots = array();
        for ($k = 0; $k < $rounds; $k++) {
            $slots[] = array('lt_slot_time' => lt_minutes_to_time(lt_time_to_minutes($start) + $k * $dur));
        }
        update_field('lt_book_slots', $slots, $post_id);
        update_post_meta($post_id, 'lt_book_slot_minutes', $dur);
        update_post_meta($post_id, 'lt_book_package_name', $pkg['name']);
        update_post_meta($post_id, 'lt_book_price', $pkg['price'] . ' ' . $pkg['unit']);
        update_post_meta($post_id, 'lt_book_terms_accepted', current_time('mysql'));
        return (int) $post_id;
    });

    if ($result === 'taken') {
        $fail('Selected time slot is no longer available. Please choose another date or time.');
    }
    if (!is_int($result)) {
        $fail('We could not save your booking. Please try again.');
    }

    $location = lt_location_name();
    $rows = array(
        'Pachet / Package'      => $pkg['name'],
        'Data / Date'           => $date,
        'Ora / Time'            => $start . ' - ' . $end,
        'Jucători / Players'    => (string) $players,
        'Mod de joc / Game mode' => $game_mode,
        'Preț / Price'          => $pkg['price'] . ' ' . $pkg['unit'],
        'Locație / Location'    => $location,
    );
    $contact = array(
        'Nume / Name'      => $name,
        'Telefon / Phone'  => $phone,
        'Email'            => $email,
        'Oraș / City'      => $city,
    );

    $terms_ro = home_url('/termeni-conditii-regulament-lt/');
    $terms_en = home_url('/terms-conditions-regulations-lt/');
    $legal = '<p>Pentru reprogramare sau anulare, te rugăm să ne scrii cu cel puțin 24 de ore înainte la <a href="mailto:hello@mindshows.ro">hello@mindshows.ro</a>.<br>'
        . 'To reschedule or cancel, please contact us at least 24 hours in advance at <a href="mailto:hello@mindshows.ro">hello@mindshows.ro</a>.</p>'
        . '<p><strong>RO</strong><br>Participarea la Mind Shows Laser Tag este permisă numai după citirea și acceptarea Termenilor, Condițiilor și Regulamentului de Participare. Prin transmiterea rezervării, confirmați că ați avut posibilitatea de a citi aceste documente, că le acceptați și că vă obligați să le respectați. În cazul rezervărilor de grup, persoana care a efectuat rezervarea are responsabilitatea de a transmite aceste informații tuturor participanților înainte de joc. Rezervarea confirmată și participarea la activitate reprezintă un acord contractual între participanți și MIND SHOWS SRL, în condițiile documentelor menționate.</p>'
        . '<p><strong>EN</strong><br>Participation in Mind Shows Laser Tag is allowed only after reading and accepting the Terms, Conditions and Participation Rules. By submitting the booking, you confirm that you had the opportunity to read these documents, that you accept them and that you agree to follow them. For group bookings, the person who made the booking is responsible for sharing this information with all participants before the game. The confirmed booking and participation in the activity represent a contractual agreement between the participants and MIND SHOWS SRL, under the conditions set out in the above-mentioned documents.</p>'
        . '<p>&#187; <a href="' . esc_url($terms_ro) . '">Termeni, Condiții și Regulament (RO)</a><br>&#187; <a href="' . esc_url($terms_en) . '">Terms, Conditions and Rules (EN)</a></p>';

    mindshows_booking_respond(
        array('message' => 'Booking confirmed.'),
        array(
            array(
                get_option('admin_email'),
                'Rezervare nouă Laser Tag / New Laser Tag booking: ' . $title,
                'Rezervare nouă Laser Tag / New Laser Tag booking',
                'Trimis automat din platforma Mind Shows la ' . current_time('d.m.Y H:i') . '.',
                array_merge($rows, $contact),
                '<a href="' . esc_url(admin_url('post.php?post=' . $result . '&action=edit')) . '">Vezi în WordPress / View in WordPress</a>',
            ),
            array(
                $email,
                'Mind Shows Laser Tag - Rezervare confirmată / Booking confirmed',
                'Rezervare confirmată / Booking confirmed',
                sprintf('Salut %1$s! Am primit rezervarea ta la Laser Tag în %2$s. / Hi %1$s! We have received your Laser Tag booking in %2$s.', $name, $location),
                array_merge($rows, $contact),
                $legal,
            ),
        )
    );
}
add_action('wp_ajax_lt_submit_booking', 'lt_submit_booking_handler');
add_action('wp_ajax_nopriv_lt_submit_booking', 'lt_submit_booking_handler');

function lt_get_calendar_bookings_handler() {
    if (!current_user_can('edit_posts')) {
        wp_send_json(array());
    }
    $from = substr(lt_post_field('start'), 0, 10);
    $to   = substr(lt_post_field('end'), 0, 10);
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $from) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
        $from = current_time('Y-m-01');
        $to   = current_time('Y-m-t');
    }

    $default = lt_get_slot_duration();
    $events  = array();
    foreach (lt_booking_ids($from, $to) as $id) {
        $date   = lt_booking_date($id);
        $start  = (string) get_post_meta($id, 'lt_book_start_time', true);
        $rounds = (int) get_post_meta($id, 'lt_book_rounds', true);
        if (!$date || !preg_match('/^\d{1,2}:\d{2}/', $start) || $rounds < 1) {
            continue;
        }
        $begin   = lt_time_to_minutes($start);
        $minutes = (int) get_post_meta($id, 'lt_book_slot_minutes', true) ?: $default;
        $name    = (string) get_post_meta($id, 'lt_book_name', true) ?: html_entity_decode(get_the_title($id), ENT_QUOTES, 'UTF-8');
        $events[] = array(
            'id'    => $id,
            'title' => $name . ' (' . (int) get_post_meta($id, 'lt_book_players', true) . ' players)',
            'start' => $date . 'T' . lt_minutes_to_time($begin) . ':00',
            'end'   => $date . 'T' . lt_minutes_to_time($begin + $rounds * $minutes) . ':00',
            'url'   => admin_url('post.php?post=' . $id . '&action=edit'),
            'color' => '#ed1b68',
        );
    }
    wp_send_json($events);
}
add_action('wp_ajax_lt_get_calendar_bookings', 'lt_get_calendar_bookings_handler');

function lt_booking_details_meta_box() {
    add_meta_box('lt_booking_details', 'Detalii rezervare', 'lt_render_booking_details', 'lasertag_booking', 'side', 'high');
}
add_action('add_meta_boxes_lasertag_booking', 'lt_booking_details_meta_box');

function lt_render_booking_details($post) {
    $minutes = get_post_meta($post->ID, 'lt_book_slot_minutes', true);
    $terms   = get_post_meta($post->ID, 'lt_book_terms_accepted', true);
    $rows    = array(
        'Pachet'            => get_post_meta($post->ID, 'lt_book_package_name', true),
        'Preț'              => get_post_meta($post->ID, 'lt_book_price', true),
        'Durată rundă'      => $minutes ? $minutes . ' min' : '',
        'Termeni acceptați' => $terms ? mysql2date('d.m.Y H:i', $terms) : '',
    );
    echo '<table class="widefat striped"><tbody>';
    foreach ($rows as $label => $value) {
        echo '<tr><th scope="row">' . esc_html($label) . '</th><td>' . esc_html((string) $value !== '' ? $value : '—') . '</td></tr>';
    }
    echo '</tbody></table>';
}
