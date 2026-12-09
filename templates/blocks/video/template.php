<?php
	$title	= get_field('video_title');
	$chapo	= get_field('video_chapo');
	$picture	= get_field('video_picture');
	$videoid	= get_field('video_id');
?>
<section class="cbo-video">
	<div class="video-inner cbo-container container--small">

		<?php if ($title): ?>
			<div class="video-title cbo-title-2 slide-up">
				<?php echo wp_kses_post($title); ?>
			</div>
		<?php endif; ?>

		<?php if ($chapo): ?>
			<div class="video-chapo cbo-chapo cbo-cms slide-up">
				<?php echo wp_kses_post($chapo); ?>
			</div>
		<?php endif; ?>

		<div class="video-container slide-up">
			<div class="video-player cbo-picture-cover">
				<i class="icon icon--player"></i>
				<img
					src="<?php echo esc_url($picture['sizes']['medium']); ?>"
					srcset="<?php echo esc_url($picture['sizes']['small']); ?> 320w, 
						<?php echo esc_url($picture['sizes']['medium']); ?> 768w, 
						<?php echo esc_url($picture['sizes']['large']); ?> 1024w"
					alt="<?php echo esc_attr($picture['alt']); ?>"
					sizes="(min-width: 1024px) 50vw, (min-width: 768px) 60vw, 100vw"
					loading="lazy"
					decoding="async"
					width="1000"
					height="1000"
					class="player-picture"
				>
				<iframe data-requires-vendor-consent="Youtube" width="100%" height="100%" data-src="https://www.youtube.com/embed/<?php echo $videoid; ?>?rel=0&amp;showinfo=0&amp;autoplay=0" frameborder="0" allowfullscreen></iframe>
			</div>
		</div>
	</div>
</section>