<?php

function harald_theme_setup() {
    add_theme_support( 'post-thumbnails' );
}

add_action( 'after_setup_theme', 'harald_theme_setup' );

function harald_theme_scripts() {
    wp_enqueue_style( 'harald-theme-style', get_stylesheet_uri() );
    wp_enqueue_script( 'harald-theme-main', get_template_directory_uri() . '/js/main.js', array(), '1.0', true );
}

add_action( 'wp_enqueue_scripts', 'harald_theme_scripts' );

function create_services_post_type() {
    register_post_type( 'services',
        array(
            'labels' => array(
                'name' => __( 'Services' ),
                'singular_name' => __( 'Service' )
            ),
            'public' => true,
            'has_archive' => true,
            'supports' => array( 'title', 'editor', 'thumbnail' ),
            'rewrite' => array('slug' => 'services'),
        )
    );
}

add_action( 'init', 'create_services_post_type' );

function create_testimonials_post_type() {
    register_post_type( 'testimonials',
        array(
            'labels' => array(
                'name' => __( 'Testimonials' ),
                'singular_name' => __( 'Testimonial' )
            ),
            'public' => true,
            'has_archive' => false,
            'supports' => array( 'title', 'editor', 'thumbnail' ),
        )
    );
}

add_action( 'init', 'create_testimonials_post_type' );

function register_my_menus() {
    register_nav_menus(
        array(
            'primary' => __( 'Primary Menu' ),
        )
    );
}

add_action( 'init', 'register_my_menus' );

function create_contact_form_submissions_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'contact_form_submissions';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        name tinytext NOT NULL,
        email text NOT NULL,
        message text NOT NULL,
        submission_date datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    dbDelta( $sql );
}

add_action( 'after_switch_theme', 'create_contact_form_submissions_table' );

function add_submissions_menu_page() {
    add_menu_page(
        'Submissions',
        'Submissions',
        'manage_options',
        'submissions',
        'render_submissions_page',
        'dashicons-email-alt',
        20
    );
}

add_action( 'admin_menu', 'add_submissions_menu_page' );

function render_submissions_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'contact_form_submissions';
    $submissions = $wpdb->get_results( "SELECT * FROM $table_name ORDER BY submission_date DESC" );

    ?>
    <div class="wrap">
        <h1>Contact Form Submissions</h1>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ( $submissions as $submission ) : ?>
                    <tr>
                        <td><?php echo esc_html($submission->name); ?></td>
                        <td><?php echo esc_html($submission->email); ?></td>
                        <td><?php echo esc_html($submission->message); ?></td>
                        <td><?php echo esc_html($submission->submission_date); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}

function handle_contact_form_submission() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'contact_form_submissions';

    $name = sanitize_text_field($_POST["name"]);
    $email = sanitize_email($_POST["email"]);
    $message = sanitize_textarea_field($_POST["message"]);

    if ( !empty($name) && !empty($email) && !empty($message) && is_email($email) ) {
        $wpdb->insert(
            $table_name,
            array(
                'name' => $name,
                'email' => $email,
                'message' => $message,
            )
        );
        wp_redirect( home_url('/contact?success=1') );
        exit;
    } else {
        wp_redirect( home_url('/contact?error=1') );
        exit;
    }
}

add_action( 'admin_post_contact_form_submission', 'handle_contact_form_submission' );
add_action( 'admin_post_nopriv_contact_form_submission', 'handle_contact_form_submission' );

function harald_customize_register( $wp_customize ) {
    $wp_customize->add_section( 'hero_section', array(
        'title' => __( 'Hero Section', 'harald' ),
        'priority' => 30,
    ) );

    $wp_customize->add_setting( 'hero_image', array(
        'default' => '',
        'transport' => 'refresh',
    ) );

    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'hero_image', array(
        'label' => __( 'Hero Image', 'harald' ),
        'section' => 'hero_section',
        'settings' => 'hero_image',
    ) ) );

    $wp_customize->add_setting( 'hero_title', array(
        'default' => 'Promotional Website',
        'transport' => 'refresh',
    ) );

    $wp_customize->add_control( 'hero_title', array(
        'label' => __( 'Hero Title', 'harald' ),
        'section' => 'hero_section',
        'type' => 'text',
    ) );

    $wp_customize->add_setting( 'hero_subtitle', array(
        'default' => 'Your success is our priority.',
        'transport' => 'refresh',
    ) );

    $wp_customize->add_control( 'hero_subtitle', array(
        'label' => __( 'Hero Subtitle', 'harald' ),
        'section' => 'hero_section',
        'type' => 'textarea',
    ) );

    $wp_customize->add_setting( 'hero_text_color', array(
        'default' => '#ffffff',
        'transport' => 'refresh',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'hero_text_color', array(
        'label' => __( 'Hero Text Color', 'harald' ),
        'section' => 'hero_section',
        'settings' => 'hero_text_color',
    ) ) );
}

add_action( 'customize_register', 'harald_customize_register' );

function harald_hero_image_style() {
    $css = '';
    $image_url = get_theme_mod( 'hero_image' );
    $text_color = get_theme_mod( 'hero_text_color', '#ffffff' );

    if ( !empty($image_url) ) {
        $css .= "#hero { background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('" . esc_url( $image_url ) . "'); }";
    }

    $css .= "#hero h1, #hero p { color: " . esc_attr( $text_color ) . "; }";

    if ( ! empty( $css ) ) {
        echo '<style type="text/css">' . $css . '</style>';
    }
}

add_action( 'wp_head', 'harald_hero_image_style' );

