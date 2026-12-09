<?php
	$uptitle	= get_field('textitle_uptitle');
	$title	= get_field('textitle_title');
	$picture	= get_field('textitle_picture');
	$text	= get_field('textitle_text');
?>
<section class="cbo-textitle">
	<div class="textitle-inner cbo-container container--medium">

		<div class="textitle-title">
			<?php if($uptitle): ?>
				<div class="title-tag slide-up">
					<?php echo esc_html($uptitle); ?>
				</div>
			<?php endif; ?>

			<?php if($title): ?>
				<div class="cbo-title-2 slide-up">
					<?php echo wp_kses_post($title); ?>
				</div>
			<?php endif; ?>

			<?php if($picture): ?>
				<div class="textitle-picture cbo-picture-contain">
					<img
						src="<?php echo esc_url($picture['sizes']['xsmall']); ?>"
						srcset="<?php echo esc_url($picture['sizes']['xsmall']); ?> 320w, 
								<?php echo esc_url($picture['sizes']['xsmall']); ?> 768w, 
								<?php echo esc_url($picture['sizes']['xsmall']); ?> 1024w"
						alt="<?php echo esc_attr($picture['alt']); ?>"
						sizes="(min-width: 1024px) 50vw, (min-width: 768px) 60vw, 100vw"
						width="60" height="60"
						loading="lazy"
						decoding="async"
					>
				</div>
			<?php endif; ?>
		</div>
		

		<div class="textitle-content cbo-cms slide-up">
			<?php echo wp_kses_post($text); ?>
		</div>
	</div>
</section>