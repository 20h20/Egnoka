<?php
	$name = get_field('testimonialpage_name', get_the_ID());
	$function = get_field('testimonialpage_function', get_the_ID());
	$cover = get_field('testimonialpage_cover', get_the_ID());
	$excerpt = get_the_excerpt();
    $limited_excerpt = wp_trim_words($excerpt, 40, '...');
?>

<div class="testimonial-box">
	<a class="box-inner" href="<?php the_permalink(); ?>" itemprop="url">
		<span class="box-picture <?= $cover == 1 ? 'cbo-picture-cover' : '' ?> <?= $cover == 0 ? 'cbo-picture-contain' : '' ?> slide-up">
			<span class="picture-link slide-up">
				<i class="icon icon--arrow-oblique arrow-out" aria-hidden="true"></i>
				<i class="icon icon--arrow-oblique arrow-in" aria-hidden="true"></i>
			</span>
			<svg class="picture-shape shape--top" viewBox="0 0 116.71 117.43">
				<path d="M37.81,79.73c1.28.13,2.56.19,3.85.19,20.8,0,37.66-16.86,37.66-37.66,0-1.5-.09-2.99-.26-4.48v-.13C79.05,16.86,95.91,0,116.71,0c0,0,0,0,0,0H.21l-.21,117.43c.07-20.84,16.97-37.69,37.81-37.7"/>
			</svg>
			<?php 
				the_post_thumbnail('medium', array(
					'sizes' => '(max-width:320px) 145px, (max-width:425px) 220px, 500px',
					'itemprop' => 'image',
				));
			?>
		</span>

		<span class="box-content">
			<span class="content-inner slide-up">
				<span class="content-text slide-up">
					<?php echo $limited_excerpt; ?>
				</span>

				<span class="content-infos">
					<span class="infos-left">
						<span class="infos-name cbo-chapo slide-up">
							<?php echo esc_html($name); ?>
						</span>
						<span class="infos-function slide-up">
							<?php echo esc_html($function); ?>
						</span>
					</span>
					<i class="icon icon--testimonial slide-up"></i>
				</span>
			</span>
		</span>
	</a>
</div>