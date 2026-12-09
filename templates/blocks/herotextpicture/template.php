<?php
	$title	= get_field('herotextpicture_title');
	$content	= get_field('herotextpicture_content');
?>

<section class="cbo-herotextpicture">
	<div class="herotextpicture-inner cbo-container container--nomargin container--padding">
		<div class="herotextpicture-list">
			<div class="list-inner">
				<?php
					if( have_rows('herotextpicture_list') ):
					while ( have_rows('herotextpicture_list') ) : the_row();
					$picture	= get_sub_field('picture');
				?>
					<div class="list-el cbo-picture-cover slide-left">
						<img
							src="<?php echo esc_url($picture['sizes']['xsmall']); ?>"
							srcset="<?php echo esc_url($picture['sizes']['small']); ?> 320w,
								<?php echo esc_url($picture['sizes']['large']); ?> 1024w"
							sizes="100vw"
							alt="<?php echo esc_attr($picture['alt'] ?: 'Illustration décorative'); ?>"
							width="900"
							height="900"
							class="parallax-image"
						>
					</div>
				<?php
					endwhile;
					endif;
				?>
			</div>
		</div>
	
		<div class="herotextpicture-content">
			<?php if($title): ?>
				<div class="herotextpicture-title cbo-title-1 slide-up" itemprop="headline">
					<?php echo wp_kses_post($title); ?>
				</div>
			<?php endif; ?>

			<?php if($content): ?>
				<div class="herotextpicture-text cbo-chapo cbo-cms slide-up">
					<?php echo wp_kses_post($content); ?>
				</div>
			<?php endif; ?>

			<?php
				get_part('button/template');
			?>
		</div>
	</div>

	<svg class="herotextpicture-path" viewBox="0 0 850.6 707.95">
		<path id="blocsPathAnim" class="path-inner"
			d="M7.6,702.26s58.06-77.52,135.06-84.52,183.64,9,282.82-97,105.18-178,102.18-226-44.58-81-89.97-80.16c-58.83,0-99.28,65.15-72.28,118.97s76.86,103.81,168.25,109.19c93.19,5.49,168-103,168-103,0,0,112.12-173.36,139.56-338.18"
		/>
	</svg>
</section>