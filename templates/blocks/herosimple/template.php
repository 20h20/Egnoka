<?php
    $picture   = get_field('herosimple_picture');
    $title   = get_field('herosimple_title');
    $content = get_field('herosimple_content');

    if (!empty($use_post_title)) {
        $title = get_the_title();
    }
?>

<section class="cbo-herosimple">
    <div class="herosimple-inner cbo-container container--nomargin container--padding">
        <div class="herosimple-content">

            <?php if ($picture): ?>
                <div class="content-picturetop cbo-picture-contain">
                    <img 
                        src="<?php echo esc_url($picture['sizes']['small']); ?>"
                        srcset="<?php echo esc_url($picture['sizes']['small']); ?> 320w, 
                            <?php echo esc_url($picture['sizes']['small']); ?> 768w"
                        alt="<?php echo esc_attr($picture['alt']); ?>"
                        sizes="(min-width: 1024px) 50vw, (min-width: 768px) 60vw, 100vw"
                        decoding="async"
                        width="500" 
                        height="300"
                    >
                </div>
            <?php endif; ?>

            <?php if ($title): ?>
                <div class="content-title cbo-title-1 slide-up" itemprop="headline">
                    <?php echo wp_kses_post($title); ?>
                </div>
            <?php endif; ?>

            <?php if ($content): ?>
                <div class="content-text cbo-cms cbo-chapo slide-up">
                    <?php echo wp_kses_post($content); ?>
                </div>
            <?php endif; ?>

            <?php
                get_part('button/template');
            ?>
        </div>
    </div>
</section>