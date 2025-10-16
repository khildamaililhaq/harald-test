<?php get_header(); ?>

<div class="container">
    <h1>Our Services</h1>

    <div class="services-grid">
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            <div class="service-item">
                <a href="<?php the_permalink(); ?>">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <?php the_post_thumbnail(); ?>
                    <?php endif; ?>
                    <h2><?php the_title(); ?></h2>
                </a>
            </div>
        <?php endwhile; endif; ?>
    </div>
</div>

<?php get_footer(); ?>
