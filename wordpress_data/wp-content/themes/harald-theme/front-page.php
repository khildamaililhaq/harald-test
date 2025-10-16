<?php get_header(); ?>

<main>
    <section id="hero">
        <div class="container">
            <h1><?php echo esc_html( get_theme_mod( 'hero_title', 'Promotional Website' ) ); ?></h1>
            <p><?php echo esc_html( get_theme_mod( 'hero_subtitle', 'Your success is our priority.' ) ); ?></p>
            <a href="#contact" class="cta-button">Get in Touch</a>
        </div>
    </section>

    <section id="services">
        <div class="container">
            <h2>Our Services</h2>
            <div class="service-summary">
                <?php
                $args = array(
                    'post_type' => 'services',
                    'posts_per_page' => 3,
                    'order' => 'DESC',
                );
                $services_query = new WP_Query( $args );

                if ( $services_query->have_posts() ) : while ( $services_query->have_posts() ) : $services_query->the_post();
                ?>
                    <div class="service" data-aos="fade-up">
                        <div class="service-thumbnail">
                            <a href="<?php the_permalink(); ?>">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail('medium'); ?>
                                <?php endif; ?>
                            </a>
                        </div>
                        <h3><?php the_title(); ?></h3>
                        <?php the_excerpt(); ?>
                        <a href="<?php the_permalink(); ?>" class="read-more">Read More</a>
                    </div>
                <?php
                endwhile; endif;
                wp_reset_postdata();
                ?>
            </div>
        </div>
    </section>

    <section id="testimonials">
        <div class="container">
            <h2>What Our Clients Say</h2>
            <div class="testimonial-summary">
                <?php
                $args = array(
                    'post_type' => 'testimonials',
                    'posts_per_page' => 2,
                    'order' => 'DESC',
                );
                $testimonials_query = new WP_Query( $args );

                if ( $testimonials_query->have_posts() ) : while ( $testimonials_query->have_posts() ) : $testimonials_query->the_post();
                ?>
                    <div class="testimonial" data-aos="fade-up">
                        <div class="testimonial-thumbnail">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail('thumbnail'); ?>
                            <?php endif; ?>
                        </div>
                        <div class="testimonial-content">
                            <?php the_content(); ?>
                            <span>- <?php the_title(); ?></span>
                        </div>
                    </div>
                <?php
                endwhile; endif;
                wp_reset_postdata();
                ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
