<?php
if (!defined('ABSPATH')) {
    exit;
}
$t = $args['t'];

$open = function ($n) use ($t) {
    $id = "service-q{$n}";
    echo '<fieldset class="service-step" data-step="' . $n . '" aria-labelledby="' . $id . '"' . ($n > 1 ? ' hidden' : '') . '>';
    echo '<h3 class="service-question" id="' . $id . '" tabindex="-1">' . esc_html($t["service_q{$n}_title"]) . '</h3>';
    if (!empty($t["service_q{$n}_hint"])) {
        echo '<p class="service-hint">' . esc_html($t["service_q{$n}_hint"]) . '</p>';
    }
};
$close = function ($n) use ($t) {
    if (!empty($t["service_q{$n}_note"])) {
        echo '<p class="service-note">' . esc_html($t["service_q{$n}_note"]) . '</p>';
    }
    echo '</fieldset>';
};
$option = function ($type, $name, $value, $exclusive = false, $checked = false) {
    echo '<label class="service-opt"><input type="' . $type . '" name="' . $name . '" value="' . esc_attr($value) . '"' . ($exclusive ? ' data-exclusive' : '') . ($checked ? ' checked' : '') . '><span>' . esc_html($value) . '</span></label>';
};
$lists = function ($key) use ($args, $option) {
    foreach ($args['routes'] as $id => $route) {
        echo '<div class="service-opts" data-route="' . $id . '" hidden>';
        foreach ($route[$key] as $i => $value) {
            $option('checkbox', $key, $value, $i === count($route[$key]) - 1);
        }
        echo '</div>';
    }
};
$brief = array(2 => 'Obiective', 3 => 'Format', 4 => 'Participanți', 5 => 'Locație');
?>
<section class="service-form-section" id="service-form" data-step="1" data-post-id="<?php echo esc_attr($args['post_id']); ?>">
    <header class="service-form-head" data-reveal>
        <h2 class="service-title"><?php echo esc_html($t['service_form_title']); ?></h2>
        <?php if ($t['service_form_intro'] !== '') : ?>
        <p class="service-form-intro"><?php echo esc_html($t['service_form_intro']); ?></p>
        <?php endif; ?>
    </header>

    <div class="service-form-row">
        <aside class="service-box" aria-label="Proiectul tău">
            <span class="service-symbol" aria-hidden="true"></span>
            <h3 class="service-box-title" data-brief="1"></h3>
            <ul class="service-brief">
                <?php foreach ($brief as $n => $label) : ?>
                <li>
                    <button type="button" class="service-brief-line" data-goto="<?php echo $n; ?>" disabled>
                        <span class="service-brief-label"><?php echo esc_html($label); ?></span>
                        <span class="service-brief-value" data-brief="<?php echo $n; ?>"></span>
                    </button>
                </li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="service-link" data-goto="1">Schimbă direcția</button>
        </aside>

        <form class="service-form" novalidate>
            <div class="ms-hp" aria-hidden="true"><label>Website <input type="text" name="website" value="" tabindex="-1" autocomplete="off"></label></div>

            <div class="service-progress">
                <button type="button" class="irl-bk-back" data-back aria-label="Înapoi" hidden></button>
                <p class="service-count" aria-live="polite">Pasul 1 din 6</p>
                <div class="service-dots" aria-hidden="true">
                    <?php for ($i = 1; $i <= 6; $i++) : ?><span<?php echo $i === 1 ? ' class="on"' : ''; ?>></span><?php endfor; ?>
                </div>
            </div>

            <?php $open(1); ?>
                <div class="service-routes">
                    <?php foreach ($args['routes'] as $id => $route) : ?>
                    <label class="service-route">
                        <input type="radio" name="route" value="<?php echo esc_attr($id); ?>" data-label="<?php echo esc_attr($route['title']); ?>">
                        <span class="service-symbol" data-symbol="<?php echo esc_attr($id); ?>" aria-hidden="true"></span>
                        <span class="service-route-text">
                            <span class="service-route-title"><?php echo esc_html($route['title']); ?></span>
                            <?php if ($route['desc'] !== '') : ?><span class="service-route-desc"><?php echo esc_html($route['desc']); ?></span><?php endif; ?>
                        </span>
                    </label>
                    <?php endforeach; ?>
                </div>
                <div class="dev-in-field-group" data-idea hidden>
                    <label class="dev-in-label" for="service-idea">Povestește-ne puțin despre ideea ta <span class="service-optional">(opțional)</span></label>
                    <textarea class="service-textarea" id="service-idea" name="idea" rows="3" maxlength="2000" placeholder="Ce ai în minte?"></textarea>
                </div>
            <?php $close(1); ?>

            <?php $open(2); $lists('goals'); $close(2); ?>

            <?php $open(3); $lists('formats'); $close(3); ?>

            <?php $open(4); ?>
                <div class="service-opts">
                    <?php foreach ($args['counts'] as $value) { $option('radio', 'count', $value); } ?>
                </div>
            <?php $close(4); ?>

            <?php $open(5); ?>
                <div class="dev-in-field-group">
                    <label class="dev-in-label" for="service-place">Localitate, locație sau mai multe destinații <span class="service-optional">(opțional)</span></label>
                    <input type="text" class="dev-in-input" id="service-place" name="place" maxlength="200" placeholder="Ex: Constanța, București, sediul companiei...">
                </div>
                <div class="service-opts"><label class="service-opt"><input type="checkbox" name="place_unknown" value="1"><span>Nu am stabilit încă locația / Nu se aplică</span></label></div>
            <?php $close(5); ?>

            <?php $open(6); ?>
                <div class="service-fields">
                    <div class="dev-in-field-group">
                        <label class="dev-in-label" for="service-name">Nume și prenume</label>
                        <input type="text" class="dev-in-input" id="service-name" name="name" maxlength="80" placeholder="Nume complet" autocomplete="name" required>
                    </div>
                    <div class="dev-in-field-group">
                        <label class="dev-in-label" for="service-company">Companie / Organizație / Instituție <span class="service-optional">(opțional)</span></label>
                        <input type="text" class="dev-in-input" id="service-company" name="company" maxlength="120" placeholder="Dacă este cazul" autocomplete="organization">
                    </div>
                    <div class="dev-in-field-group" role="group" aria-labelledby="service-channel-label">
                        <span class="dev-in-label" id="service-channel-label">Cum preferi să te contactăm?</span>
                        <div class="service-opts">
                            <?php foreach (mindshows_service_channels() as $i => $channel) { $option('radio', 'channel', $channel, false, $i === 0); } ?>
                        </div>
                    </div>
                    <div class="dev-in-field-group" data-contact="phone">
                        <label class="dev-in-label" for="service-phone">Număr de telefon</label>
                        <input type="tel" class="dev-in-input" id="service-phone" name="phone" maxlength="30" placeholder="07xx xxx xxx" autocomplete="tel" inputmode="tel" required>
                    </div>
                    <div class="dev-in-field-group" data-contact="email" hidden>
                        <label class="dev-in-label" for="service-email">Adresă de e-mail</label>
                        <input type="email" class="dev-in-input" id="service-email" name="email" maxlength="100" placeholder="nume@exemplu.ro" autocomplete="email" required>
                    </div>
                    <button type="button" class="service-link" data-add-details aria-expanded="false" aria-controls="service-details-group">Adaugă detalii despre proiect</button>
                    <div class="dev-in-field-group" id="service-details-group" hidden>
                        <label class="dev-in-label" for="service-details">Alte detalii despre proiect <span class="service-optional">(opțional)</span></label>
                        <textarea class="service-textarea" id="service-details" name="details" rows="4" maxlength="2000" placeholder="Perioada, tematica, bugetul sau orice altă informație relevantă..."></textarea>
                    </div>
                    <?php get_template_part('template-parts/single/terms-field', null, array('id' => 'service-terms')); ?>
                </div>
            <?php $close(6); ?>

            <p class="irl-bk-error" role="alert" hidden></p>

            <div class="service-actions">
                <button type="button" class="service-btn ms-btn" data-next disabled>Continuă</button>
                <button type="submit" class="service-btn ms-btn" hidden disabled><?php echo esc_html($t['service_submit_text']); ?></button>
            </div>
        </form>

        <div class="service-done dev-in-done" data-visible="true" tabindex="-1" role="status" hidden>
            <div class="dev-in-done-header">
                <span class="dev-in-done-dot"></span>
                <span class="dev-in-done-tag">Solicitare trimisă</span>
            </div>
            <h3 class="dev-in-done-title"><?php echo esc_html($t['service_done_title']); ?></h3>
            <p class="dev-in-done-msg"><?php echo esc_html($t['service_done_msg']); ?></p>
            <button type="button" class="dev-in-reset-btn" data-again>Trimite altă solicitare</button>
        </div>
    </div>
</section>
