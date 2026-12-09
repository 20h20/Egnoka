<?php
	$title	= get_field('keynumbers_title');
	$chapo	= get_field('keynumbers_chapo');
?>

<section class="cbo-keynumbers">
	<div class="keynumbers-inner cbo-container">

		<?php if($title): ?>
			<div class="keynumbers-title cbo-title-2 slide-up" itemprop="headline">
				<?php echo wp_kses_post($title); ?>
			</div>
		<?php endif; ?>

		<?php if($chapo): ?>
			<div class="keynumbers-chapo cbo-chapo cbo-cms slide-up">
				<?php echo wp_kses_post($chapo); ?>
			</div>
		<?php endif; ?>

		<div class="keynumbers-list">
			<?php
				if( have_rows('keynumbers_list') ):
				while ( have_rows('keynumbers_list') ) : the_row();
				$picture	= get_sub_field('picture');
				$number	= get_sub_field('number');
				$content	= get_sub_field('content');
			?>
				<div class="list-el">
					<div class="el-inner">
						<div class="inner-content slide-up">
							<?php if($number): ?>
								<div class="content-number slide-up">
									<?php echo esc_html($number); ?>
								</div>
							<?php endif; ?>

							<?php if($content): ?>
								<div class="content-text cbo-cms slide-up">
									<?php echo esc_html($content); ?>
								</div>
							<?php endif; ?>
						</div>

						<?php if($picture): ?>
							<div class="inner-picture cbo-picture-cover">
								<img decoding="async"
									src="<?php echo esc_url($picture['sizes']['medium']); ?>"
									srcset="<?php echo esc_url($picture['sizes']['small']); ?> 320w, 
											<?php echo esc_url($picture['sizes']['medium']); ?> 768w, 
											<?php echo esc_url($picture['sizes']['medium']); ?> 1024w"
									alt="<?php echo esc_attr($picture['alt']); ?>"
									sizes="(min-width: 1024px) 50vw, (min-width: 768px) 60vw, 100vw"
									width="500" height="400"
									loading="lazy"
									decoding="async"
								>
							</div>
						<?php endif; ?>
					</div>
				</div>
			<?php
				endwhile;
				endif;
			?>
		</div>

	</div>
</section>