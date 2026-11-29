<?php
/*
Template Name: Journeys Page
*/
get_header();

$hero_bg_img      = mindshows_field('journeys_hero_bg_image');
$hero_bg_img_url  = ($hero_bg_img && isset($hero_bg_img['url'])) ? $hero_bg_img['url'] : get_template_directory_uri() . '/assets/images/bg-journeys.webp';
$hero_title       = mindshows_field('journeys_hero_title') ?: 'JOURNEYS';
$hero_subtitle    = mindshows_field('journeys_hero_subtitle') ?: 'Redefinim felul in care calatorim';
$hero_description = mindshows_field('journeys_hero_description') ?: 'Prin excursii, taberele, retreaturi sau o escapadă la munte dedicate tinerilor. Construim experiențe gamificate, atent gândite și antrenante care facilitează atât explorarea, cât și descoperirea de sine și dezvoltarea personală. Nu doar ne plimbăm, ci trăim povești care ne cresc.';
$hero_btn_text    = mindshows_field('journeys_hero_button_text') ?: 'Start Now';
$hero_btn_link    = mindshows_field('journeys_hero_button_link') ?: '#lista-excursii';

$about_img        = mindshows_field('journeys_about_image');
$about_img_url    = ($about_img && isset($about_img['url'])) ? $about_img['url'] : get_template_directory_uri() . '/assets/images/bg-journeys.webp';
$about_title      = mindshows_field('journeys_about_title') ?: 'TABERE DE VARA';
$about_desc       = mindshows_field('journeys_about_description') ?: '<p>În spatele fiecărei tabere reușite se află o idee puternică. Noi suntem cei care o construiesc.</p><p>Mind Shows transformă taberele organizate de agențiile de turism în experiențe educaționale memorabile, prin concepte originale, scenarii imersive și design atent gândit. Creăm tematici care captivează, activități care dezvoltă și povești care leagă emoțional participanții de tot ceea ce trăiesc.</p>';

$list_title       = mindshows_field('journeys_list_title') ?: 'TABERE DE VARA 2026';
$list_desc        = mindshows_field('journeys_list_description') ?: 'Povești unice create cu atenție de o echipă cu peste 10 ani de experiență în conceptualizarea și facilitarea de programe educaționale pentru tineri';
$card_btn_text    = mindshows_field('journeys_card_button_text') ?: 'Descopera';
?>

<main class="page-journeys">
    <section class="journeys-hero hero-fade-up">
        <div class="journeys-hero-bg">
            <img src="<?php echo esc_url($hero_bg_img_url); ?>" alt="<?php echo esc_attr($hero_title); ?>" class="journeys-bg-img" fetchpriority="high" />
        </div>

        <div class="journeys-hero-content">
            <h1 class="journeys-title"><?php echo esc_html($hero_title); ?></h1>
            <p class="journeys-subtitle"><?php echo esc_html($hero_subtitle); ?></p>
            <div class="journeys-desc"><?php echo wp_kses_post($hero_description); ?></div>
            
            <a href="<?php echo esc_url($hero_btn_link); ?>" class="journeys-hero-btn"><?php echo esc_html($hero_btn_text); ?></a>
        </div>
    </section>

    <section class="journeys-about">
        <div class="journeys-about-container">
            <div class="journeys-about-image-wrapper">
                <img src="<?php echo esc_url($about_img_url); ?>" alt="<?php echo esc_attr($about_title); ?>" class="journeys-about-img" loading="lazy" />
                <span class="journeys-about-title title-mobile"><?php echo esc_html($about_title); ?></span>
            </div>

            <div class="journeys-about-content">
                <h2 class="journeys-about-title title-desktop"><?php echo esc_html($about_title); ?></h2>
                <div class="journeys-about-desc">
                    <?php echo wp_kses_post($about_desc); ?>
                </div>
            </div>
        </div>
    </section>

    <section id="lista-excursii" class="journeys-list">
        <div class="journeys-list-header">
            <h2 class="journeys-list-title"><?php echo esc_html($list_title); ?></h2>
            <p class="journeys-list-desc"><?php echo esc_html($list_desc); ?></p>
        </div>
        
        <div class="journeys-cards-container">
            <?php
            $journeys_args = array(
                'post_type'      => 'journey',
                'posts_per_page' => -1, 
                'post_status'    => 'publish'
            );
            $journeys_query = new WP_Query($journeys_args);

            if ( $journeys_query->have_posts() ) :
                while ( $journeys_query->have_posts() ) : $journeys_query->the_post();
                    
                    $card = mindshows_journey_card_data(get_the_ID());
                    ?>

                    <article class="journey-card fade-up-element" style="--card-font: <?php echo esc_attr($card['font']); ?>; --card-color: <?php echo esc_attr($card['color']); ?>;">
                        <div class="journey-card-bg" style="background-image: url('<?php echo esc_url($card['image_url']); ?>');"></div>

                        <div class="journey-card-content">
                            <h3 class="journey-card-title"><?php the_title(); ?></h3>
                            
                            <?php if ($card['location']) : ?>
                            <div class="journey-card-location">
                                <svg class="icon-location" width="52" height="52" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M35.8143 10.5569C34.5367 9.25023 33.007 8.21666 31.318 7.51881C29.629 6.82096 27.8159 6.47337 25.9886 6.49711C22.1573 6.49711 18.8745 7.86814 16.1858 10.5569C14.8622 11.8217 13.8175 13.349 13.1184 15.041C12.4193 16.733 12.0813 18.5524 12.126 20.3826C12.126 22.9494 12.743 25.2573 13.9464 27.3291L14.2054 27.7176L25.722 45.4952L37.9546 27.4967C39.2349 25.3494 39.8965 22.89 39.8664 20.3902C39.8664 16.5285 38.503 13.2456 35.8143 10.5569Z" fill="white"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M25.9809 14.1597C25.1031 14.1288 24.2289 14.2861 23.417 14.6212C22.6051 14.9562 21.8743 15.4611 21.2737 16.102C20.6446 16.7116 20.1476 17.444 19.8135 18.2538C19.4793 19.0635 19.3152 19.9333 19.3314 20.8092C19.3314 22.6601 19.9788 24.2139 21.2737 25.5468C21.8836 26.1755 22.616 26.6723 23.4257 27.0064C24.2354 27.3405 25.1051 27.5048 25.9809 27.4891C26.8608 27.5018 27.7341 27.3363 28.5484 27.0025C29.3626 26.6687 30.1008 26.1735 30.7185 25.5468C31.3466 24.9297 31.8432 24.1918 32.1783 23.3775C32.5135 22.5633 32.6802 21.6896 32.6685 20.8092C32.6832 19.9328 32.5177 19.0628 32.1823 18.2531C31.8469 17.4434 31.3486 16.7112 30.7185 16.102C30.1103 15.4627 29.3738 14.9591 28.5573 14.6244C27.7409 14.2897 26.8629 14.1313 25.9809 14.1597Z" fill="#1D1D1D"/>
                                </svg>
                                <span class="location-text"><?php echo esc_html($card['location']); ?></span>
                            </div>
                            <?php endif; ?>
                            
                            <p class="journey-card-desc"><?php echo esc_html($card['description']); ?></p>
                            
                            <div class="journey-card-footer">
                                <div class="journey-card-info">
                                    <?php if ($card['age']) : ?><span><?php echo esc_html($card['age']); ?></span><?php endif; ?>
                                    <?php if ($card['capacity']) : ?><span><?php echo esc_html($card['capacity']); ?></span><?php endif; ?>
                                </div>
                                <a href="<?php echo esc_url(get_permalink()); ?>" class="journey-card-btn ms-btn"><?php echo esc_html($card_btn_text); ?></a>
                            </div>
                        </div>
                    </article>

                <?php 
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p style="color:white; text-align:center; width: 100%;">No Journeys available.</p>';
            endif;
            ?>
        </div>
    </section>

</main>

<?php get_footer(); ?>