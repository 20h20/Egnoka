<?php
	$picture	= get_field('community_picture');
	$title	= get_field('community_title');
	$chapo	= get_field('community_chapo');
	$pictureone	= get_field('community_pictureone');
	$picturetwo	= get_field('community_picturetwo');
	$picturethree	= get_field('community_picturethree');
?>

<section class="cbo-community">
	<div class="community-inner cbo-container container--medium">

		<div class="community-content">
			<?php if($picture): ?>
				<div class="content-picture cbo-picture-contain">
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

			<?php if($title): ?>
				<div class="community-title cbo-title-2 slide-up" itemprop="headline">
					<?php echo wp_kses_post($title); ?>
				</div>
			<?php endif; ?>

			<?php if($chapo): ?>
				<div class="community-chapo cbo-chapo slide-up">
					<?php echo wp_kses_post($chapo); ?>
				</div>
			<?php endif; ?>

			<?php get_part('button/template', null, array()); ?>
		</div>

		<div class="community-rings" aria-hidden="true">
			<svg viewBox="0 0 1000 1000">
				<circle class="ring-stroke" cx="500" cy="500" r="300" />
				<circle class="ring-stroke" cx="500" cy="500" r="400" />
				<circle class="ring-stroke" cx="500" cy="500" r="500" />
			</svg>
		</div>

		<?php if($pictureone): ?>
			<div class="orbit orbit--one">
				<div class="orbit-item">
					<div class="community-avatar avatar--one cbo-picture-cover" aria-hidden="true">
						<img
							decoding="async"
							src="<?php echo esc_url($pictureone['sizes']['xsmall']); ?>"
							srcset="<?php echo esc_url($pictureone['sizes']['small']); ?> 320w, <?php echo esc_url($pictureone['sizes']['small']); ?> 768w"
							alt="" sizes="100vw"
							loading="lazy"
							width="60" height="60"
						>
					</div>
				</div>
			</div>
		<?php endif; ?>

		<?php if($picturetwo): ?>
			<div class="orbit orbit--two">
				<div class="orbit-item">
					<div class="community-avatar avatar--two cbo-picture-cover" aria-hidden="true">
						<img
							decoding="async"
							src="<?php echo esc_url($picturetwo['sizes']['xsmall']); ?>"
							srcset="<?php echo esc_url($picturetwo['sizes']['small']); ?> 320w, <?php echo esc_url($picturetwo['sizes']['small']); ?> 768w"
							alt="" sizes="100vw"
							loading="lazy"
							width="60" height="60"
						>
					</div>
				</div>
			</div>
		<?php endif; ?>

		<?php if($picturethree): ?>
			<div class="orbit orbit--three">
				<div class="orbit-item">
					<div class="community-avatar avatar--three cbo-picture-cover" aria-hidden="true">
						<img
							decoding="async"
							src="<?php echo esc_url($picturethree['sizes']['xsmall']); ?>"
							srcset="<?php echo esc_url($picturethree['sizes']['small']); ?> 320w, <?php echo esc_url($picturethree['sizes']['small']); ?> 768w"
							alt="" sizes="100vw"
							loading="lazy"
							width="60" height="60"
						>
					</div>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>