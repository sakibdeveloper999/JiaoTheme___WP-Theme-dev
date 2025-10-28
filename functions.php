<?php
// Theme functions and definitions

if ( ! function_exists( 'jiaotheme_setup' ) ) :
function jiaotheme_setup() {
    // Add default posts and comments RSS feed links to head.
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title.
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support( 'post-thumbnails' );

    // Register a single navigation menu location.
    register_nav_menus( array(
        'menu-1' => esc_html__( 'Primary', 'jiaotheme' ),
    ) );

    // Switch default core markup for search form, comment form, and comments to output valid HTML5.
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ) );

    // Set up the WordPress core custom background feature.
    add_theme_support( 'custom-background', apply_filters( 'jiaotheme_custom_background_args', array(
        'default-color' => 'ffffff',
        'default-image' => '',
    ) ) );

    // Add support for selective refresh for widgets.
    add_theme_support( 'customize-selective-refresh-widgets' );

    // Add support for custom logo.
    add_theme_support( 'custom-logo', array(
        'height'      => 250,
        'width'       => 250,
        'flex-width'  => true,
        'flex-height' => true,
    ) );

    // Add support for custom header image
    add_theme_support( 'custom-header', array(
        'width'         => 1600,
        'height'        => 400,
        'flex-height'   => true,
        'flex-width'    => true,
        'header-text'   => false,
    ) );
}
endif;
add_action( 'after_setup_theme', 'jiaotheme_setup' );

// Set the content width in pixels, based on the theme's design and stylesheet.
function jiaotheme_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'jiaotheme_content_width', 640 );
}
add_action( 'after_setup_theme', 'jiaotheme_content_width', 0 );

// Register widget areas.
function jiaotheme_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Sidebar', 'jiaotheme' ),
        'id'            => 'sidebar-1',
        'description'   => esc_html__( 'Add widgets here.', 'jiaotheme' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
    register_sidebar( array(
        'name'          => esc_html__( 'Header Widget Area', 'jiaotheme' ),
        'id'            => 'header-1',
        'description'   => esc_html__( 'Add widgets to the header.', 'jiaotheme' ),
        'before_widget' => '<div id="%1$s" class="header-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
    register_sidebar( array(
        'name'          => esc_html__( 'Footer Widget Area', 'jiaotheme' ),
        'id'            => 'footer-1',
        'description'   => esc_html__( 'Add widgets to the footer.', 'jiaotheme' ),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
}
add_action( 'widgets_init', 'jiaotheme_widgets_init' );

// Enqueue scripts and styles.
function jiaotheme_scripts() {
    wp_enqueue_style( 'jiaotheme-style', get_stylesheet_uri() );
    wp_enqueue_script( 'jiaotheme-navigation', get_template_directory_uri() . '/js/navigation.js', array('jquery'), '20251002', true );
    // Add Google Fonts or other dynamic assets here
    wp_enqueue_style( 'jiaotheme-google-fonts', 'https://fonts.googleapis.com/css?family=Roboto:400,700&display=swap', false );
}
add_action( 'wp_enqueue_scripts', 'jiaotheme_scripts' );

// Include additional files
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/template-functions.php';
