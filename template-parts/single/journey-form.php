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

    if ($args['with_package']) {
        $options = '<option value="">Alege pachetul dorit</option>';
        foreach ($packages as $pkg) {
            $options .= '<option value="' . esc_attr($pkg['label']) . '">' . esc_html($pkg['label']) . '</option>';
        }
        $row('package', 'Pachet', '<select ' . $id('package') . '>' . $options . '</select>');
    }

    if ($series) {
        $options = '<option value="">Selectează perioada</option>';
        foreach ($series as $serie) {
            $full = $serie['percent'] >= 100;
            $options .= '<option value="' . esc_attr($serie['line']) . '"' . ($full ? ' disabled' : '') . '>' . esc_html($serie['name'] . ($full ? ' (Complet)' : '')) . '</option>';
        }
        $row('series', 'Serie Tabara', '<select ' . $id('series') . '>' . $options . '</select>');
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
