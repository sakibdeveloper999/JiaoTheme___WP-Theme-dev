        <?php if ( is_active_sidebar( 'header-1' ) ) : ?>
            <div class="header-widgets">
                <?php dynamic_sidebar( 'header-1' ); ?>
            </div>
        <?php endif; ?>
<?php
/**
 * The header for our theme
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'jiaotheme' ); ?></a>
    <header id="masthead" class="site-header" role="banner">
        <div class="site-branding">
            <?php
            // Display custom logo if set
            the_custom_logo();

            // Dynamic site title
            if ( is_front_page() && is_home() ) :
                echo '<h1 class="site-title"><a href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . get_bloginfo( 'name' ) . '</a></h1>';
            else :
                echo '<p class="site-title"><a href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . get_bloginfo( 'name' ) . '</a></p>';
            endif;

            // Dynamic site description
            $description = get_bloginfo( 'description', 'display' );
            if ( $description || is_customize_preview() ) :
                echo '<p class="site-description">' . $description . '</p>';
            endif;
            ?>
        </div><!-- .site-branding -->

        <?php
        // Optional: Display header image if set in customizer
        if ( get_header_image() ) : ?>
            <div class="header-image">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                    <img src="<?php header_image(); ?>" width="<?php echo esc_attr( get_custom_header()->width ); ?>" height="<?php echo esc_attr( get_custom_header()->height ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>" />
                </a>
            </div>
        <?php endif; ?>

        <div class="header-search">
            <?php get_search_form(); ?>
        </div>
        <nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'jiaotheme' ); ?>">
            <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle menu', 'jiaotheme' ); ?>"><?php esc_html_e( 'Menu', 'jiaotheme' ); ?></button>
            <?php
            wp_nav_menu( array(
                'theme_location' => 'menu-1',
                'menu_id'        => 'primary-menu',
                'container'      => false,
                'menu_class'     => 'menu',
                'fallback_cb'    => 'jiaotheme_fallback_menu',
                'depth'          => 2,
            ) );
            ?>
        </nav><!-- #site-navigation -->

    </header><!-- #masthead -->

<?php
// Fallback menu for when no menu is assigned
if ( ! function_exists( 'jiaotheme_fallback_menu' ) ) {
    function jiaotheme_fallback_menu() {
        echo '<ul class="menu"><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'jiaotheme' ) . '</a></li></ul>';
    }
}
