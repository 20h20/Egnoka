<?php
    $title  = get_field('expertslider_title');
    $button = get_field('expertslider_button');
?>

<section class="cbo-expertslider">
    <div class="expertslider-inner cbo-container container--medium">

        <?php if ($title): ?>
            <div class="expertslider-title cbo-title-2 slide-up">
                <?php echo wp_kses_post($title); ?>
            </div>
        <?php endif; ?>

        <div class="expertslider-list">
            <?php
                global $post;
                $posts = get_field('expertslider_list');
                if ($posts):
                foreach ($posts as $post):
                setup_postdata($post);
                $post_type = get_post_type();
            ?>
                <article <?php post_class('list-el'); ?>>
                    <div class="el-inner">
                        <?php if ( has_post_thumbnail() ) { ?>
                            <div class="inner-picture cbo-picture-cover">
                                <?php 
                                    the_post_thumbnail('medium', array(
                                    'sizes' => '(max-width:320px) 145px, (max-width:425px) 220px, 500px',
                                        'itemprop' => 'image',
                                    ));
                                ?>
                            </div>
                        <?php } ?>

                        <div class="inner-content">
                            <div class="content-text">
                                <div class="content-name">
                                    <?php the_title(); ?>
                                </div>

                                <div class="content-desc">
                                    <?php the_excerpt(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            <?php
                endforeach;
                wp_reset_postdata();
                endif;
            ?>
        </div>

        <?php if ($button): ?>
            <div class="expertslider-button slide-up">
                <a class="cbo-button" href="<?php echo esc_url($button['url']); ?>" target="<?php echo esc_attr($button['target'] ?: '_self'); ?>">
                    <?php echo esc_html($button['title']); ?>
                </a>
            </div>
        <?php endif; ?>
    </div>

    <svg class="expertslider-path" viewBox="0 0 1949.06 554.26">
        <path class="path-inner" d="M1938.06,192.81c-.12-.42-13.84-45.76-70.8-90.53-33.6-26.41-75.45-47.47-124.4-62.6-61.52-19.02-134.44-28.67-216.74-28.67-65.96,0-138.63,14.3-215.99,42.49-62.18,22.67-127.47,54.3-194.07,94.02-112.09,66.86-190.46,134.63-193.35,137.14-3.12,2.85-72.77,66.33-166.9,128.92-56.4,37.51-110.5,67.41-160.78,88.89-63.36,27.07-120.95,40.79-171.16,40.79h-4.5c-73.81,0-141.28-18.53-200.55-55.09-47.3-29.17-89.43-69.79-125.19-120.72C32.97,281.08,11.87,196.03,11,192.45"/>
    </svg>
</section>