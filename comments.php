<?php
/**
 * The template for displaying comments
 *
 * @package Sekolah_Pro
 * @version 1.0.0
 */

if (post_password_required()) {
    return;
}
?>

<div id="comments" class="comments-area mt-5">
    
    <?php if (have_comments()): ?>
        <h4 class="comments-title mb-4">
            <?php
            $comment_count = get_comments_number();
            if ($comment_count === '1') {
                printf(
                    esc_html__('Satu komentar pada &ldquo;%1$s&rdquo;', 'sekolah-pro'),
                    '<span>' . get_the_title() . '</span>'
                );
            } else {
                printf(
                    esc_html(_nx('%1$s komentar pada &ldquo;%2$s&rdquo;', '%1$s komentar pada &ldquo;%2$s&rdquo;', $comment_count, 'comments title', 'sekolah-pro')),
                    number_format_i18n($comment_count),
                    '<span>' . get_the_title() . '</span>'
                );
            }
            ?>
        </h4>
        
        <ol class="comment-list list-unstyled">
            <?php
            wp_list_comments(array(
                'style'       => 'ol',
                'short_ping'  => true,
                'avatar_size' => 60,
                'callback'    => 'sekolah_comment_callback',
            ));
            ?>
        </ol>
        
        <?php if (get_comment_pages_count() > 1 && get_option('page_comments')): ?>
            <nav class="comment-navigation mt-4">
                <div class="d-flex justify-content-between">
                    <div class="nav-previous">
                        <?php previous_comments_link('<i class="bi bi-arrow-left"></i> ' . __('Komentar Sebelumnya', 'sekolah-pro')); ?>
                    </div>
                    <div class="nav-next">
                        <?php next_comments_link(__('Komentar Selanjutnya', 'sekolah-pro') . ' <i class="bi bi-arrow-right"></i>'); ?>
                    </div>
                </div>
            </nav>
        <?php endif; ?>
        
    <?php endif; ?>
    
    <?php if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')): ?>
        <div class="alert alert-info">
            <?php esc_html_e('Komentar ditutup.', 'sekolah-pro'); ?>
        </div>
    <?php endif; ?>
    
    <?php
    $commenter = wp_get_current_commenter();
    $req = get_option('require_name_email');
    $aria_req = ($req ? " aria-required='true'" : '');
    
    comment_form(array(
        'title_reply'         => __('Tinggalkan Komentar', 'sekolah-pro'),
        'title_reply_to'      => __('Balas Komentar %s', 'sekolah-pro'),
        'cancel_reply_link'   => __('Batal Balas', 'sekolah-pro'),
        'label_submit'        => __('Kirim Komentar', 'sekolah-pro'),
        'class_submit'        => 'btn btn-primary',
        'submit_button'       => '<button type="submit" class="btn btn-primary">%4$s</button>',
        'comment_field'       => '<div class="form-group mb-3">
            <label for="comment">' . __('Komentar', 'sekolah-pro') . '</label>
            <textarea id="comment" name="comment" class="form-control" rows="5" aria-required="true"></textarea>
        </div>',
        'fields'              => array(
            'author' => '<div class="row">
                <div class="col-md-6 form-group mb-3">
                    <label for="author">' . __('Nama', 'sekolah-pro') . ($req ? ' <span class="required">*</span>' : '') . '</label>
                    <input id="author" name="author" type="text" class="form-control" value="' . esc_attr($commenter['comment_author']) . '"' . $aria_req . '>
                </div>',
            'email'  => '<div class="col-md-6 form-group mb-3">
                    <label for="email">' . __('Email', 'sekolah-pro') . ($req ? ' <span class="required">*</span>' : '') . '</label>
                    <input id="email" name="email" type="email" class="form-control" value="' . esc_attr($commenter['comment_author_email']) . '"' . $aria_req . '>
                </div>
            </div>',
            'url'    => '<div class="form-group mb-3">
                <label for="url">' . __('Website', 'sekolah-pro') . '</label>
                <input id="url" name="url" type="url" class="form-control" value="' . esc_attr($commenter['comment_author_url']) . '">
            </div>',
        ),
    ));
    ?>
    
</div>

<?php
/**
 * Custom comment callback
 */
function sekolah_comment_callback($comment, $args, $depth) {
    $tag = ($args['style'] === 'div') ? 'div' : 'li';
    ?>
    <<?php echo $tag; ?> id="comment-<?php comment_ID(); ?>" <?php comment_class('comment mb-4'); ?>>
        <article class="comment-body d-flex">
            <div class="comment-author-avatar me-3">
                <?php echo get_avatar($comment, 60, '', '', array('class' => 'rounded-circle')); ?>
            </div>
            
            <div class="comment-content flex-grow-1">
                <div class="comment-meta mb-2">
                    <span class="comment-author fw-bold">
                        <?php comment_author_link(); ?>
                    </span>
                    <span class="comment-date text-muted ms-2">
                        <i class="bi bi-clock"></i>
                        <?php echo human_time_diff(get_comment_time('U'), current_time('timestamp')) . ' lalu'; ?>
                    </span>
                </div>
                
                <div class="comment-text">
                    <?php comment_text(); ?>
                </div>
                
                <div class="comment-actions mt-2">
                    <?php
                    comment_reply_link(array_merge($args, array(
                        'reply_text' => '<i class="bi bi-reply"></i> ' . __('Balas', 'sekolah-pro'),
                        'depth'      => $depth,
                        'max_depth'  => $args['max_depth'],
                        'before'     => '',
                        'after'      => '',
                    )));
                    ?>
                    
                    <?php edit_comment_link('<i class="bi bi-pencil"></i> ' . __('Edit', 'sekolah-pro'), '<span class="ms-2">', '</span>'); ?>
                </div>
            </div>
        </article>
    <?php
}
?>
