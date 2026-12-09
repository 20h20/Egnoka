<?php
	$title	= get_field('blocs_title');
	$chapo	= get_field('blocs_chapo');
	$number	= get_field('blocs_number');
?>

<section class="cbo-blocs">
	<div class="blocs-inner cbo-container container--nomargin container--padding">

		<?php if($title): ?>
			<div class="blocs-title cbo-title-2 slide-up" itemprop="headline">
				<?php echo wp_kses_post($title); ?>
			</div>
		<?php endif; ?>

		<?php if($chapo): ?>
			<div class="blocs-chapo cbo-chapo cbo-cms  slide-up">
				<?php echo wp_kses_post($chapo); ?>
			</div>
		<?php endif; ?>

		<div class="blocs-list list--<?php echo $number ?>">
			<?php
				if( have_rows('blocs_list') ):
				while ( have_rows('blocs_list') ) : the_row();
				$icon	= get_sub_field('icon');
				$title	= get_sub_field('title');
				$content	= get_sub_field('text');
			?>
				<div class="list-el">
					<div class="el-inner">
						<div class="inner-top slide-up">
							<?php if($icon): ?>
								<span class="inner-icon cbo-picture-contain">
									<img
										src="<?php echo esc_url($icon['sizes']['xsmall']); ?>"
										srcset="<?php echo esc_url($icon['sizes']['xsmall']); ?> 320w, 
												<?php echo esc_url($icon['sizes']['xsmall']); ?> 768w, 
												<?php echo esc_url($icon['sizes']['xsmall']); ?> 1024w"
										alt=""
										sizes="(min-width: 1024px) 50vw, (min-width: 768px) 60vw, 100vw"
										width="60" height="60"
										loading="lazy"
										decoding="async"
									>
								</span>
							<?php endif; ?>

							<?php if($title): ?>
								<div class="inner-title cbo-title-4 slide-up">
									<?php echo esc_html($title); ?>
								</div>
							<?php endif; ?>
						</div>

						<?php if($content): ?>
							<div class="inner-content slide-up">
								<?php echo wp_kses_post($content); ?>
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

	<svg class="blocs-path" viewBox="0 0 850.6 707.95">
		<path id="blocsPathAnim" class="path-inner"
			d="M7.6,702.26s58.06-77.52,135.06-84.52,183.64,9,282.82-97,105.18-178,102.18-226-44.58-81-89.97-80.16c-58.83,0-99.28,65.15-72.28,118.97s76.86,103.81,168.25,109.19c93.19,5.49,168-103,168-103,0,0,112.12-173.36,139.56-338.18"
		/>
	</svg>
</section>