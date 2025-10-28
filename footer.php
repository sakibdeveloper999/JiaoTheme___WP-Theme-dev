<?php
/**
 * The template for displaying the footer
 */
?>
    <footer id="colophon" class="site-footer">
        <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
            <div class="footer-widgets">
                <?php dynamic_sidebar( 'footer-1' ); ?>
            </div>
        <?php endif; ?>
        <div class="site-info">
            <?php
            printf( esc_html__( 'Proudly powered by %s', 'jiaotheme' ), '<a href="' . esc_url( __( 'https://wordpress.org/', 'jiaotheme' ) ) . '">WordPress</a>' );
            ?>
        </div><!-- .site-info -->
    </footer><!-- #colophon -->
</div><!-- #page -->
<?php wp_footer(); ?>
</body>
</html>
