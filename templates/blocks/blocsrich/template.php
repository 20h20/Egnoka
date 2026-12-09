<?php
	$color  = get_field('blocsrich_color');
	$title	= get_field('blocsrich_title');
	$chapo	= get_field('blocsrich_chapo');
?>

<section class="cbo-blocsrich <?php echo ($color === 'beige') ? 'blocsrich--beige' : ''; ?>">
	<div class="blocsrich-inner cbo-container <?php echo ($color === 'beige') ? 'container--padding container--nomargin' : ''; ?>">

		<?php if($title): ?>
			<div class="blocsrich-title cbo-title-2 slide-up" itemprop="headline">
				<?php echo wp_kses_post($title); ?>
			</div>
		<?php endif; ?>

		<?php if($chapo): ?>
			<div class="blocsrich-chapo cbo-chapo slide-up">
				<?php echo wp_kses_post($chapo); ?>
			</div>
		<?php endif; ?>

		<div class="blocsrich-list">
			<?php
				if( have_rows('blocsrich_list') ):
				while ( have_rows('blocsrich_list') ) : the_row();
				$icon	= get_sub_field('icon');
				$title	= get_sub_field('title');
				$content	= get_sub_field('text');
			?>
				<div class="list-el">
					<div class="el-inner">
						<?php if($icon): ?>
							<div class="inner-icon cbo-picture-contain slide-up">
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
							</div>
						<?php endif; ?>

						<div class="inner-content">
							<?php if($title): ?>
								<div class="inner-title cbo-title-4 slide-up">
									<?php echo esc_html($title); ?>
								</div>
							<?php endif; ?>

							<?php if($content): ?>
								<div class="inner-content slide-up">
									<?php echo wp_kses_post($content); ?>
								</div>
							<?php endif; ?>
						</div>
					</div>
				</div>
			<?php
				endwhile;
				endif;
			?>
		</div>
	</div>
</section>