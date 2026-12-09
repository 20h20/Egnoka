<?php
	$title	= get_field('cta_title');
	$chapo	= get_field('cta_chapo');
?>

<section class="cbo-cta">
	<div class="cta-inner cbo-container container--medium">
		<div class="cta-box">
			<div class="box-content">
				<div class="content-tag slide-up">
					<img
						decoding="async"
						src="<?php bloginfo('template_directory'); ?>/library/img/push-picture.png"
						alt="" sizes="100vw"
						width="164" height="50"
						loading="lazy"
					>
					Et pourquoi pas vous ?
				</div>

				<?php if($title): ?>
					<div class="content-title cbo-title-3 slide-up" itemprop="headline">
						<?php echo wp_kses_post($title); ?>
					</div>
				<?php endif; ?>

				<?php if($chapo): ?>
					<div class="content-text cbo-chapo slide-up" itemprop="description">
						<?php echo wp_kses_post($chapo); ?>
					</div>
				<?php endif; ?>

				<?php get_part('button/template', null, array()); ?>
			</div>

			<div class="box-picture cbo-picture-contain slide-up">
				<img
					decoding="async"
					src="<?php bloginfo('template_directory'); ?>/library/img/cta-picture.png"
					alt="" sizes="100vw"
					width="314" height="526"
					loading="lazy"
				>
			</div>
		</div>
	</div>
</section>