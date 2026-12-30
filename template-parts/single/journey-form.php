<?php
$prefix   = $args['prefix'];
$packages = $args['packages'];
$series   = $args['series'];
$row = function ($name, $label, $input) use ($prefix) {
    echo '<div class="custom-form-row"><label class="custom-label" for="' . esc_attr($prefix . '-' . $name) . '">' . esc_html($label) . '</label><div class="custom-input-pill">' . $input . '</div></div>';
};
$id = function ($name) use ($prefix) {
    return 'id="' . esc_attr($prefix . '-' . $name) . '" name="' . esc_attr($name) . '"';
};
?>
<form class="jr-form" novalidate data-post-id="<?php echo esc_attr($args['post_id']); ?>">
    <div class="ms-hp" aria-hidden="true"><label>Website <input type="text" name="website" value="" tabindex="-1" autocomplete="off"></label></div>

    <?php
    $row('name', 'Nume Complet', '<input type="text" ' . $id('name') . ' placeholder="Numele tau" autocomplete="name" maxlength="80">');
    $row('phone', 'Nr. Telefon', '<input type="tel" ' . $id('phone') . ' placeholder="07XX XXX XXX" autocomplete="tel" inputmode="tel" maxlength="20">');
    $row('email', 'Email', '<input type="email" ' . $id('email') . ' placeholder="exemplu@email.com" autocomplete="email" maxlength="100">');

    $options = '<option value="">Alege o optiune</option>';
    foreach (mindshows_journey_applicants($args['post_id']) as $applicant) {
        $options .= '<option value="' . esc_attr($applicant) . '">' . esc_html($applicant) . '</option>';
    }
    $row('applicant', 'Completez ca', '<select ' . $id('applicant') . '>' . $options . '</select>');

    if ($args['with_package']) {
        $options = '<option value="">Alege pachetul dorit</option>';
        foreach ($packages as $pkg) {
            $options .= '<option value="' . esc_attr($pkg['label']) . '">' . esc_html($pkg['label']) . '</option>';
        }
        $row('package', 'Pachet', '<select ' . $id('package') . '>' . $options . '</select>');
    }

    if ($series) {
        $label = esc_attr($prefix . '-series-label');
        echo '<div class="custom-form-row" role="group" aria-labelledby="' . $label . '"><span class="custom-label" id="' . $label . '">Serie Tabara (una sau mai multe)</span><div class="jr-series">';
        foreach ($series as $serie) {
            $full = $serie['percent'] >= 100;
            echo '<label class="jr-serie"><input type="checkbox" value="' . esc_attr($serie['line']) . '"' . ($full ? ' disabled' : '') . '><span>' . esc_html($serie['name'] . ($full ? ' (Complet)' : '')) . '</span></label>';
        }
        echo '</div><input type="hidden" ' . $id('series') . ' value="" data-error="Alege cel putin o serie."></div>';
    }

    $row('city', 'Oras Domiciliu', '<input type="text" ' . $id('city') . ' placeholder="Oras" autocomplete="address-level2" maxlength="60" required>');
    ?>

    <div class="terms-wrapper">
        <label for="<?php echo esc_attr($prefix); ?>-terms">
            <input type="checkbox" id="<?php echo esc_attr($prefix); ?>-terms" name="terms" value="1">
            <span class="terms-text">Am citit <a href="<?php echo esc_url(mindshows_terms_url()); ?>" target="_blank" rel="noopener">termenii si conditiile</a> si sunt de acord cu prelucrarea datelor.</span>
        </label>
    </div>

    <div class="form-submit-wrapper">
        <button type="submit" class="jr-submit" disabled>Trimite Mesaj</button>
    </div>

    <p class="jr-response is-error" role="alert" hidden></p>
    <p class="jr-response is-sent" role="status" aria-live="polite" hidden></p>
</form>
