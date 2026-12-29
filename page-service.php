<?php
/*
Template Name: Service Page
*/
get_header();

$service = mindshows_service_data(get_queried_object_id());
$about   = $service['about'];
?>

<main class="dev-single-main service-main">

    <?php get_template_part('template-parts/single/hero', null, $service['hero']); ?>

    <?php if ($service['show']['description']) : ?>
    <section class="service-about<?php echo $about['directions'] ? '' : ' is-text-only'; ?>">
        <div class="service-about-text" data-reveal>
            <h2 class="service-title"><?php echo esc_html($about['title']); ?></h2>
            <div class="service-about-copy"><?php echo wp_kses_post($about['text']); ?></div>
        </div>

        <?php if ($about['directions']) : ?>
        <ul class="service-dirs" data-reveal>
            <?php foreach ($about['directions'] as $dir) : ?>
            <li>
                <a class="service-dir" href="<?php echo esc_url($dir['url']); ?>" style="--dir: <?php echo esc_attr($dir['color']); ?>">
                    <span><?php echo esc_html($dir['label']); ?></span>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
    </section>
    <?php endif; ?>

    <?php if ($service['show']['galerie']) : ?>
    <?php get_template_part('template-parts/single/galerie', null, $service['galerie']); ?>
    <?php endif; ?>

    <?php if ($service['show']['form']) : ?>
    <?php get_template_part('template-parts/service/form', null, $service['form']); ?>
    <?php endif; ?>

</main>

<?php
get_footer();
