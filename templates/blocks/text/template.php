<?php
	$text = get_field('text_content');
	$size = get_field('text_size');
	$color = get_field('text_color');
?>
<section class="cbo-text text--<?php echo $size; ?> <?php echo ($color === 'beige') ? 'text--beige' : ''; ?>">
	<div class="text-inner cbo-container container--medium <?php echo ($color === 'beige') ? 'container--padding container--nomargin' : ''; ?>">
		<div class="cbo-cms">
			<?php echo wp_kses_post($text); ?>
		</div>
	</div>
</section>