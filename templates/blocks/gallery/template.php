<?php
	$title	= get_field('gallery_title');
	$chapo	= get_field('gallery_chapo');
	$galerie	= get_field('gallery_list');
?>
<section class="cbo-gallery">
	<div class="gallery-inner cbo-container">

		<?php if($title): ?>
			<div class="gallery-title cbo-title-2 slide-up" itemprop="headline">
				<?php echo wp_kses_post($title); ?>
			</div>
		<?php endif; ?>

		<?php if($chapo): ?>
			<div class="gallery-chapo cbo-chapo cbo-cms slide-up">
				<?php echo wp_kses_post($chapo); ?>
			</div>
		<?php endif; ?>

		<div class="gallery-list">
			<?php
				if( $galerie ):
				foreach( $galerie as $image ):
			?>
				<div class="list-el slide-up">
					<div class="el-inner cbo-picture-cover">
						<img
							src="<?php echo esc_url($image['sizes']['medium']); ?>"
							srcset="<?php echo esc_url($image['sizes']['medium']); ?> 320w, 
								<?php echo esc_url($image['sizes']['medium']); ?> 768w, 
								<?php echo esc_url($image['sizes']['medium']); ?> 1024w"
							<?php echo esc_attr($image['alt']); ?>
							sizes="(min-width: 1024px) 50vw, (min-width: 768px) 60vw, 100vw"
							width="500" height="500"
							loading="lazy"
							decoding="async"
						>
					</div>
				</div>
			<?php 
				endforeach;
				endif;
			?>
		</div>
	</div>
</section>