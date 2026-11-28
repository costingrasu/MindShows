<?php
/*
Template Name: IRL Gaming Page
*/
get_header();

$sections = mindshows_listing_sections_data('irl_gaming');

$show = array();
foreach (array('dirs', 'games', 'book', 'booking') as $slug) {
    $value = mindshows_field("irlpage_show_{$slug}");
    $show[$slug] = ($value === null) ? true : (bool) $value;
}
if (!$show['booking']) {
    $sections['hero']['btn_href'] = '';
    $sections['book']['btn_href'] = '';
}

$games_title = mindshows_field('irlpage_games_title') ?: 'JOCURI VALABILE';
$games_desc  = mindshows_field('irlpage_games_description') ?: '';
$games_btn   = mindshows_field('irlpage_games_button_text') ?: 'Descopera';
$games_empty = mindshows_field('irlpage_games_empty_text') ?: 'Momentan nu sunt jocuri disponibile.';
$all_games   = ($show['games'] || $show['booking']) ? mindshows_irl_game_cards() : array();
$games       = $show['games'] ? $all_games : array();

if ($show['booking']) {
    $bk_texts = array();
    foreach (mindshows_irlpage_booking_defaults() as $name => $default) {
        $value = trim((string) mindshows_field($name));
        $bk_texts[$name] = $value !== '' ? $value : (strpos($name, '_desc') ? '' : $default);
    }
    $bk = mindshows_irl_booking_settings(get_queried_object_id());
    $bk_data = array();
    $bk_options = array();
    foreach ($all_games as $game) {
        $label = $game['title'] !== '' ? $game['title'] : '#' . $game['id'];
        $game_bk = mindshows_irl_booking_settings($game['id']);
        $bk_options[$game['id']] = $label;
        $bk_data[] = array(
            'id'             => $game['id'],
            'title'          => $label,
            'sessions'       => mindshows_irl_sessions_payload($game['id'], $label),
            'location_types' => $game_bk['irl_location_types'],
            'objectives'     => $game_bk['irl_objectives'],
        );
    }
}
?>

<main class="page-development page-irl-gaming">
    <?php get_template_part('template-parts/listing/hero', null, $sections['hero']); ?>

    <?php if ($show['dirs']) : ?>
    <?php get_template_part('template-parts/listing/dirs', null, $sections['dirs']); ?>
    <?php endif; ?>

    <?php if ($show['games']) : ?>
    <div class="devpage-divider" data-reveal aria-hidden="true"></div>
    <section class="irlpage-games" id="irlpage-jocuri">
        <header class="devpage-heading irlpage-games-head" data-reveal>
            <h2 class="devpage-heading-title"><?php echo esc_html($games_title); ?></h2>
            <?php if ($games_desc !== '') : ?>
            <div class="devpage-heading-desc"><?php echo wp_kses_post($games_desc); ?></div>
            <?php endif; ?>
        </header>

        <?php if (empty($games)) : ?>
        <p class="irlpage-games-empty" data-reveal><?php echo esc_html($games_empty); ?></p>
        <?php else : ?>
        <ul class="irlpage-games-list">
            <?php foreach ($games as $game) : ?>
            <li class="irlpage-games-item" data-reveal>
                <article class="irlpage-game">
                    <?php if ($game['image_id'] && wp_attachment_is_image($game['image_id'])) : ?>
                    <?php echo wp_get_attachment_image($game['image_id'], 'full', false, array('class' => 'irlpage-game-photo', 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '(max-width: 1024px) calc(100vw - 20px), 1180px')); ?>
                    <?php else : ?>
                    <img src="<?php echo esc_url($game['image']); ?>" alt="" class="irlpage-game-photo" loading="lazy" decoding="async" />
                    <?php endif; ?>
                    <div class="irlpage-game-shade" aria-hidden="true"></div>
                    <div class="irlpage-game-symbol" aria-hidden="true"></div>

                    <div class="irlpage-game-content">
                        <div class="irlpage-game-head">
                            <?php if ($game['title'] !== '') : ?>
                            <h3 class="irlpage-game-title"><?php echo esc_html($game['title']); ?></h3>
                            <?php endif; ?>
                            <?php if ($game['location'] !== '') : ?>
                            <div class="irlpage-game-loc-wrap">
                                <p class="irlpage-game-location">
                                    <svg class="irlpage-game-pin" width="28" height="28" viewBox="0 0 24 24" aria-hidden="true"><path fill="#FFFFFF" d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.6"/></svg>
                                    <span><?php echo esc_html($game['location']); ?></span>
                                </p>
                            </div>
                            <?php endif; ?>
                        </div>

                        <?php if ($game['desc'] !== '') : ?>
                        <p class="irlpage-game-desc"><?php echo esc_html($game['desc']); ?></p>
                        <?php endif; ?>

                        <div class="irlpage-game-row">
                            <?php if ($game['age'] !== '' || $game['places'] !== '') : ?>
                            <p class="irlpage-game-badge">
                                <?php if ($game['age'] !== '') : ?><span><?php echo esc_html($game['age']); ?></span><?php endif; ?>
                                <?php if ($game['places'] !== '') : ?><span><?php echo esc_html($game['places']); ?></span><?php endif; ?>
                            </p>
                            <?php endif; ?>
                            <a href="<?php echo esc_url($game['url']); ?>" class="devpage-btn irlpage-game-btn"<?php if ($game['title'] !== '') : ?> aria-label="<?php echo esc_attr($games_btn . ' - ' . $game['title']); ?>"<?php endif; ?>><?php echo esc_html($games_btn); ?></a>
                        </div>
                    </div>
                </article>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
    </section>
    <?php endif; ?>

    <?php if ($show['book']) : ?>
    <?php get_template_part('template-parts/listing/book', null, $sections['book']); ?>
    <?php endif; ?>

    <?php if ($show['booking']) : ?>
    <div class="devpage-divider" data-reveal aria-hidden="true"></div>
    <section class="irlpage-booking irl-booking" id="irlpage-booking" data-listing data-mode="public" data-step="games" data-post-id="">
        <header class="devpage-heading irlpage-games-head" data-reveal>
            <h2 class="devpage-heading-title"><?php echo esc_html($bk_texts['irlpage_booking_title']); ?></h2>
            <?php if ($bk_texts['irlpage_booking_description'] !== '') : ?>
            <div class="devpage-heading-desc"><?php echo esc_html($bk_texts['irlpage_booking_description']); ?></div>
            <?php endif; ?>
        </header>

        <?php if (empty($all_games)) : ?>
        <p class="irlpage-games-empty" data-reveal><?php echo esc_html($games_empty); ?></p>
        <?php else : ?>
        <div class="irlpage-bk-toggle" role="group" aria-label="Tip joc" data-reveal>
            <button type="button" class="irlpage-bk-mode" data-mode="public" aria-pressed="true">Public</button>
            <button type="button" class="irlpage-bk-mode" data-mode="private" aria-pressed="false">Private</button>
        </div>

        <div class="irlpage-bk-boxes" data-reveal>
            <div class="irlpage-bk-box" data-mode="public" data-active="true">
                <div class="irlpage-bk-symbol" aria-hidden="true"></div>
                <h3 class="irlpage-bk-title">Public Games</h3>
                <div class="irlpage-bk-home">
                    <div class="irlpage-bk-text">
                        <p class="irlpage-bk-sub"><?php echo esc_html($bk_texts['irlpage_public_subtitle']); ?></p>
                        <?php if ($bk_texts['irlpage_public_desc'] !== '') : ?>
                        <p class="irlpage-bk-desc"><?php echo esc_html($bk_texts['irlpage_public_desc']); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="irlpage-bk-carousel">
                        <ul class="irlpage-bk-track">
                            <?php foreach ($all_games as $i => $game) : ?>
                            <li>
                                <button type="button" class="irlpage-bk-game<?php echo $i === 0 ? ' is-current' : ''; ?>" data-game-id="<?php echo esc_attr($game['id']); ?>">
                                    <?php if ($game['image_id'] && wp_attachment_is_image($game['image_id'])) : ?>
                                    <?php echo wp_get_attachment_image($game['image_id'], 'medium_large', false, array('class' => 'irlpage-bk-game-photo', 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '174px')); ?>
                                    <?php else : ?>
                                    <img src="<?php echo esc_url($game['image']); ?>" alt="" class="irlpage-bk-game-photo" loading="lazy" decoding="async" />
                                    <?php endif; ?>
                                    <span class="irlpage-bk-game-title"><?php echo esc_html($bk_options[$game['id']]); ?></span>
                                </button>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <?php if (count($all_games) > 1) : ?>
                        <div class="irlpage-bk-nav">
                            <button type="button" class="irlpage-bk-arrow" data-dir="-1" aria-label="Jocul anterior" disabled></button>
                            <div class="irlpage-bk-dots">
                                <?php foreach ($all_games as $i => $game) : ?>
                                <button type="button" class="irlpage-bk-dot" aria-label="<?php echo esc_attr($bk_options[$game['id']]); ?>" aria-current="<?php echo $i === 0 ? 'true' : 'false'; ?>"></button>
                                <?php endforeach; ?>
                            </div>
                            <button type="button" class="irlpage-bk-arrow" data-dir="1" aria-label="Jocul urmator"></button>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="irlpage-bk-slot">
                    <?php get_template_part('template-parts/single/booking-panel', null, array('bk' => $bk, 'game_title' => '', 'has_dates' => true, 'games' => $bk_options)); ?>
                </div>
            </div>

            <div class="irlpage-bk-box" data-mode="private" data-active="false">
                <div class="irlpage-bk-symbol" aria-hidden="true"></div>
                <h3 class="irlpage-bk-title">Private Games</h3>
                <div class="irlpage-bk-home">
                    <div class="irlpage-bk-text">
                        <p class="irlpage-bk-sub"><?php echo esc_html($bk_texts['irlpage_private_subtitle']); ?></p>
                        <?php if ($bk_texts['irlpage_private_desc'] !== '') : ?>
                        <p class="irlpage-bk-desc"><?php echo esc_html($bk_texts['irlpage_private_desc']); ?></p>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="devpage-btn irlpage-bk-start">Start Now</button>
                </div>
                <div class="irlpage-bk-slot"></div>
            </div>
        </div>

        <script type="application/json" id="dev-sessions-data">{"locations":[],"sessions":{}}</script>
        <script type="application/json" id="irlpage-booking-data"><?php echo wp_json_encode($bk_data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?></script>
        <?php endif; ?>
    </section>
    <?php endif; ?>
</main>

<?php
get_footer();
