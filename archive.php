<?php
/* Template Name: Archive */
get_header(); ?>
<main id="primary" class="site-main">
    <h1><?php the_archive_title(); ?></h1>
    <?php if ( have_posts() ) :
        while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>">
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <div><?php the_excerpt(); ?></div>
            </article>
        <?php endwhile;
    else :
        echo '<p>' . esc_html__( 'No posts found.', 'jiaotheme' ) . '</p>';
    endif; ?>
</main>
<?php get_sidebar(); ?>
<?php get_footer(); ?>
