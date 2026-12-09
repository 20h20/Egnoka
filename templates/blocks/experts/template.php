<?php
    $title  = get_field('experts_title');
    $button = get_field('experts_button');
    $last   = get_field('experts_lastarticles');
    $is_articles_page = is_home() || is_category() || is_tag() || is_archive() || is_404();
?>

<section class="cbo-experts">
    <div class="experts-inner cbo-container container--small">

        <?php if ($title || $button): ?>
            <div class="experts-head">
                <?php if ($title): ?>
                    <div class="experts-title cbo-title-2 slide-up">
                        <?php echo wp_kses_post($title); ?>
                    </div>
                <?php endif; ?>

                <?php if ($button): ?>
                    <a class="experts-button cbo-button slide-up" href="<?php echo esc_url($button['url']); ?>" target="<?php echo esc_attr($button['target'] ?: '_self'); ?>">
                        <?php echo esc_html($button['title']); ?>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="experts-list">
            <?php
                if ($last) {
                    if ($is_articles_page) {
                        if (have_posts()) :
                            while (have_posts()) : the_post();
                            get_part('expert/template');
                            endwhile;
                        else:
                            echo '<p>' . esc_html__('Aucun expert trouvé.', 'textdomain') . '</p>';
                        endif;
                    } else {
                        $args = [
                            'posts_per_page' => 999,
                            'post_status'   => 'publish',
                            'post_type'   => 'experts',
                        ];
                        $posts_query = new WP_Query($args);
                        if ($posts_query->have_posts()) :
                            while ($posts_query->have_posts()) : $posts_query->the_post();
                            get_part('expert/template');
                            endwhile;
                            wp_reset_postdata();
                        endif;
                    }
                } else {
                    $acf_posts = get_field('experts_articles');
                    if (!$is_articles_page && !empty($acf_posts)):
                        global $post;
                        $original_post = $post;
                        foreach ($acf_posts as $post):
                            setup_postdata($post);
                            get_part('expert/template');
                        endforeach;
                        $post = $original_post;
                        wp_reset_postdata();
                    endif;
                }
            ?>
        </div>
    </div>
</section>