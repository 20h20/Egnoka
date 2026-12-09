<?php
	$title	= get_field('offers_title');
	$chapo	= get_field('offers_chapo');
?>

<section class="cbo-offers">
	<div class="offers-inner cbo-container">

		<?php if($title): ?>
			<div class="offers-title cbo-title-2 slide-up" itemprop="headline">
				<?php echo wp_kses_post($title); ?>
			</div>
		<?php endif; ?>

		<?php if($chapo): ?>
			<div class="offers-chapo cbo-chapo cbo-cms slide-up">
				<?php echo wp_kses_post($chapo); ?>
			</div>
		<?php endif; ?>

		<div class="offers-list">
			<?php
				if( have_rows('offers_list') ):
				while ( have_rows('offers_list') ) : the_row();
				$picture	= get_sub_field('picture');
				$title	= get_sub_field('title');
				$text	= get_sub_field('text');
				$link	= get_sub_field('link');
				$featured	= get_sub_field('featured');
				$featuredtxt	= get_sub_field('featured_text');
			?>
				<div class="list-el <?php echo ($featured === true) ? 'el--featured' : ''; ?>">
					<div class="el-inner slide-up">
						<div class="inner-top slide-up">
							<div class="inner-picture cbo-picture-cover slide-up">
								<?php if($featured === true): ?>
									<span class="cbo-tag picture-tag">
										<i class="icon icon--star"></i> <?php echo esc_html($featuredtxt); ?>
									</span>
								<?php endif; ?>

								<img
									src="<?php echo esc_url($picture['sizes']['small']); ?>"
									srcset="<?php echo esc_url($picture['sizes']['small']); ?> 320w, 
											<?php echo esc_url($picture['sizes']['small']); ?> 768w, 
											<?php echo esc_url($picture['sizes']['small']); ?> 1024w"
									alt="<?php echo esc_attr($picture['alt']); ?>"
									sizes="(min-width: 1024px) 50vw, (min-width: 768px) 60vw, 100vw"
									width="400" height="400"
									loading="lazy"
									decoding="async"
								>
							</div>

							<div class="inner-content slide-up">
								<?php if($title): ?>
									<div class="content-title cbo-title-4 slide-up">
										<?php echo esc_html($title); ?>
									</div>
								<?php endif; ?>

								<?php if($text): ?>
									<div class="content-text slide-up">
										<?php echo esc_html($text); ?>
									</div>
								<?php endif; ?>
							</div>
						</div>

						<?php if ($link): ?>
							<div class="inner-button slide-up">
								<a class="cbo-button" href="<?php echo esc_url($link['url']); ?>" target="<?php echo esc_attr($link['target'] ?: '_self'); ?>">
									<?php echo esc_html($link['title']); ?>
								</a>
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