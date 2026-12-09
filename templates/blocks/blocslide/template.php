<?php
	$title	= get_field('blocslide_title');
	$chapo	= get_field('blocslide_chapo');
?>

<section class="cbo-blocslide">
	<div class="blocslide-inner cbo-container">

		<div class="blocslide-content">
			<?php if($title): ?>
				<div class="blocslide-title cbo-title-2" itemprop="headline">
					<?php echo wp_kses_post($title); ?>
				</div>
			<?php endif; ?>

			<?php if($chapo): ?>
				<div class="blocslide-chapo cbo-cms">
					<?php echo wp_kses_post($chapo); ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="blocslide-list">
			<?php
				if( have_rows('blocslide_list') ):
				while ( have_rows('blocslide_list') ) : the_row();
				$picture = get_sub_field('picture');
				$title = get_sub_field('title');
				$content = get_sub_field('content');
			?>
				<div class="list-el">
					<div class="el-inner slide-up">
						<div class="inner-top slide-up">
							<?php if($picture): ?>
								<div class="inner-picture cbo-picture-contain slide-up">
									<img
										src="<?php echo esc_url($picture['sizes']['small']); ?>"
										srcset="<?php echo esc_url($picture['sizes']['small']); ?> 320w, <?php echo esc_url($picture['sizes']['medium']); ?> 768w, <?php echo esc_url($picture['sizes']['medium']); ?> 1024w"
										alt="<?php echo esc_attr($picture['alt']); ?>" sizes="100vw"
										loading="lazy"
										decoding="async"
										width="82" height="72"
									>
								</div>
							<?php endif; ?>

							<?php if($title): ?>
								<div class="inner-title cbo-title-4 slide-up">
									<?php echo esc_html($title); ?>
								</div>
							<?php endif; ?>
						</div>

						<div class="inner-content">
							<?php if($content): ?>
								<div class="content-text cbo-cms slide-up">
									<?php echo wp_kses_post($content); ?>
								</div>
							<?php endif; ?>
						</div>
					</div>

					<svg class="el-arrow slide-up" viewBox="0 0 62.71 42.2">
						<path id="Tracé_7427" data-name="Tracé 7427" class="cls-1" d="M33.21,17c.3,0,.5,0,.6-.1,6.6-2,12.9-4.9,18.7-8.6,2.6-1.8,5-3.9,7.1-6.2.6-.6,1.2-1.2,1.8-1.7.2-.2.5-.3.8-.4.2,0,.4,0,.5.2,0,.2,0,.4-.1.6-5.2,5.7-11.1,10.5-18.2,13.6-3.6,1.6-7.3,3-11.1,4.2-.4,0-.8.3-1.1.6-2.4,3.7-5.7,6.8-9.6,9-5.8,3.6-11.8,6.9-17.7,10.4-.4.2-.8.6-1.1.9,4.5.3,9,.4,13.7.7,0,.6-.4,1.1-1,1.2-.6.2-1.3.3-1.9.4-3.6.2-7.2.3-10.8.4-.8,0-1.6-.1-2.3-.3-1-.2-1.6-1.1-1.5-2,0-.3.2-.6.4-.9,1.6-2.5,3.3-4.9,5-7.3.5-.7,1.1-.9,1.6-.6s.6,1,.2,1.8c-.8,1.3-1.6,2.6-2.5,4,.2,0,.4-.1.6-.2,5.8-3.6,11.6-7.2,17.3-11,1.7-1.2,3.3-2.5,4.8-3.9.6-.6,1.2-1.3,1.8-2.1h-1.3c-2.6.4-5.3.4-7.9,0-2.3-.3-4.5-1.3-6.2-2.9-.6-.6-1.2-1.2-1.6-1.9-2.1-2.9-1.3-7,1.6-9h.1c3.8-2.9,11.1-4.2,16.1.3,2.7,2.3,4,6,3.4,9.5,0,.4-.1.9-.2,1.3M14.91,15.6c1.5,1.3,3.4,2.2,5.4,2.5,3.1.5,6.2.5,9.2-.1.6,0,1.1-.5,1.3-1.1,1.3-3.3.4-7.1-2.3-9.4-4-2.9-9.4-3-13.5-.2-2.3,1.4-3,4.4-1.5,6.7.1.2.2.3.3.5.4.5.8.9,1,1.2"/>
					</svg>
				</div>
			<?php
				endwhile;
				endif;
			?>
		</div>
	</div>
</section>