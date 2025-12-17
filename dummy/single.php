<?php
/**
 * The template for displaying single posts
 *
 * @package ModernShop
 */

get_header();
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
                    
                    <div class="entry-meta">
                        <?php modernshop_posted_on(); ?>
                        <?php modernshop_posted_by(); ?>
                    </div>
                </header>
                
                <?php if (has_post_thumbnail()) : ?>
                    <div class="post-thumbnail">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>
                
                <div class="entry-content">
                    <?php the_content(); ?>
                    
                    <?php wp_link_pages(array(
                        'before' => '<div class="page-links">' . __('Pages:', 'modernshop'),
                        'after'  => '</div>',
                    )); ?>
                </div>
                
                <footer class="entry-footer">
                    <?php modernshop_entry_footer(); ?>
                </footer>
            </article>
            
            <?php
            // If comments are open or we have at least one comment, load up the comment template
            if (comments_open() || get_comments_number()) :
                comments_template();
            endif;
            ?>
            
            <?php the_post_navigation(array(
                'prev_text' => '<span class="nav-subtitle">' . __('Previous:', 'modernshop') . '</span> <span class="nav-title">%title</span>',
                'next_text' => '<span class="nav-subtitle">' . __('Next:', 'modernshop') . '</span> <span class="nav-title">%title</span>',
            )); ?>
            
        <?php endwhile; ?>
    </main>
</div>

<?php
get_sidebar();
get_footer();