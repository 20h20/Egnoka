<?php
	$uptitle	= get_field('herovideo_uptitle');
    $title	= get_field('herovideo_title');
	$content	= get_field('herovideo_content');
	$video	= get_field('herovideo_video');
?>

<section class="cbo-herovideo">
    <div class="herovideo-picture cbo-picture-cover">
        <video autoplay="" muted="" playsinline="" loop="" src="<?php echo esc_url($video['url']); ?>">
            <source loading="lazy" type="video/mp4" src="<?php echo esc_url($video['url']); ?>" itemprop="contentUrl">
        </video>
    </div>

    <div class="herovideo-inner cbo-container container--nomargin container--padding">
        <div class="herovideo-content">
            <?php if($uptitle): ?>
                <span class="content-tag slide-up">
                    <img
                        decoding="async"
                        src="<?php bloginfo('template_directory'); ?>/library/img/push-picture.png"
                        alt="" sizes="100vw"
                        width="164" height="50"
                        loading="lazy"
                    >
                    <?php echo esc_html($uptitle); ?>
                </span>
            <?php endif; ?>

            <?php if($title): ?>
                <div class="content-title cbo-title-1 slide-up" itemprop="headline">
                    <?php echo wp_kses_post($title); ?>
                </div>
            <?php endif; ?>

            <?php if($content): ?>
                <div class="content-chapo cbo-chapo slide-up">
                    <?php echo wp_kses_post($content); ?>
                </div>
            <?php endif; ?>

            <?php get_part('button/template', null, array()); ?>
        </div>
    </div>
</section>