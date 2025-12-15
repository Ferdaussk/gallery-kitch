<?php
/**
 * The template for displaying comments
 *
 * @package ModernShop
 */

if (post_password_required()) {
    return;
}
?>

<div id="comments" class="comments-area">
    <?php if (have_comments()) : ?>
        <h2 class="comments-title">
            <?php
            $modernshop_comment_count = get_comments_number();
            if ('1' === $modernshop_comment_count) {
                printf(
                    /* translators: 1: title. */
                    __('One thought on &ldquo;%1$s&rdquo;', 'modernshop'),
                    '<span>' . get_the_title() . '</span>'
                );
            } else {
                printf(
                    /* translators: 1: comment count number, 2: title. */
                    _nx(
                        '%1$s thought on &ldquo;%2$s&rdquo;',
                        '%1$s thoughts on &ldquo;%2$s&rdquo;',
                        $modernshop_comment_count,
                        'comments title',
                        'modernshop'
                    ),
                    number_format_i18n($modernshop_comment_count),
                    '<span>' . get_the_title() . '</span>'
                );
            }
            ?>
        </h2>
        
        <?php the_comments_navigation(); ?>
        
        <ol class="comment-list">
            <?php
            wp_list_comments(array(
                'style'      => 'ol',
                'short_ping' => true,
                'avatar_size' => 60,
            ));
            ?>
        </ol>
        
        <?php the_comments_navigation(); ?>
        
        <?php if (!comments_open()) : ?>
            <p class="no-comments"><?php esc_html_e('Comments are closed.', 'modernshop'); ?></p>
        <?php endif; ?>
        
    <?php endif; ?>
    
    <?php
    comment_form(array(
        'title_reply_before' => '<h2 id="reply-title" class="comment-reply-title">',
        'title_reply_after'  => '</h2>',
        'comment_field' => '<p class="comment-form-comment"><label for="comment">' . _x('Comment', 'noun') . '</label><textarea id="comment" name="comment" cols="45" rows="8" aria-required="true"></textarea></p>',
    ));
    ?>
</div>