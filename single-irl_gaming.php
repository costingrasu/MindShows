<?php

get_header();

while ( have_posts() ) : the_post();
    $post_id  = get_the_ID();
    $sections = mindshows_single_sections_data($post_id, 'irl_gaming');

    $show = array();
    foreach (array('galerie', 'about', 'detalii', 'pentru_tine', 'booking') as $slug) {
        $value = mindshows_field("irl_show_{$slug}", $post_id);
        $show[$slug] = ($value === null) ? true : (bool) $value;
    }
?>

<main class="dev-single-main irl-single-main">

    <?php get_template_part('template-parts/single/hero', null, $sections['hero']); ?>

    <?php if ($show['galerie']) : ?>
    <?php get_template_part('template-parts/single/galerie', null, $sections['galerie']); ?>
    <?php endif; ?>

    <?php if ($show['about']) : ?>
    <?php get_template_part('template-parts/single/about', null, array('rows' => $sections['about'])); ?>

    <div class="dev-divider-rule"></div>
    <?php endif; ?>

    <?php if ($show['detalii']) : ?>
    <?php get_template_part('template-parts/single/detalii', null, array('items' => $sections['detalii'])); ?>

    <div class="dev-divider-rule"></div>
    <?php endif; ?>

    <?php if ($show['pentru_tine']) : ?>
    <?php get_template_part('template-parts/single/pentru-tine', null, $sections['pentru_tine']); ?>

    <div class="dev-divider-rule"></div>
    <?php endif; ?>

    <?php if ($show['booking']) :
        $bk = mindshows_irl_booking_settings($post_id);
        $game_title = get_the_title();
        $bk_sessions = mindshows_irl_sessions_payload($post_id, $game_title);
        $bk_has_dates = !empty($bk_sessions['locations']);
        $bk_multi_loc = count($bk_sessions['locations']) > 1;
        $bk_cards = array(
            'public'  => array($bk['irl_public_title'], $bk['irl_public_subtitle'], $bk['irl_public_desc']),
            'private' => array($bk['irl_private_title'], $bk['irl_private_subtitle'], $bk['irl_private_desc']),
        );
    ?>
    <section class="dev-inscriere irl-booking<?php echo $bk_multi_loc ? ' irl-bk-multi-loc' : ''; ?>" id="irl-booking" data-ms="inscriere" data-mode="public" data-step="cards" data-post-id="<?php echo esc_attr($post_id); ?>">
        <h2 class="dev-inscriere-title" data-reveal><?php echo esc_html($bk['irl_booking_title']); ?></h2>

        <div class="irl-bk-row">
            <div class="irl-bk-cards" data-reveal>
                <?php foreach ($bk_cards as $mode => $card) : ?>
                <button type="button" class="irl-bk-card" data-mode="<?php echo esc_attr($mode); ?>" aria-pressed="<?php echo $mode === 'public' ? 'true' : 'false'; ?>">
                    <span class="irl-bk-card-title"><?php echo esc_html($card[0]); ?></span>
                    <span class="irl-bk-card-sub"><?php echo esc_html($card[1]); ?></span>
                    <span class="irl-bk-card-desc"><?php echo esc_html($card[2]); ?></span>
                </button>
                <?php endforeach; ?>
            </div>

            <?php get_template_part('template-parts/single/booking-panel', null, array('bk' => $bk, 'game_title' => $game_title, 'has_dates' => $bk_has_dates)); ?>
        </div>
    </section>

    <script type="application/json" id="dev-sessions-data">
        <?php echo wp_json_encode($bk_sessions, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?>
    </script>
    <?php endif; ?>

</main>

<?php
endwhile;

get_footer();
