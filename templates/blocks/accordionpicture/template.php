<?php
	$color  = get_field('accordionpicture_color');
	$title	= get_field('accordionpicture_title');
	$picturepos = get_field('accordionpicture_picturepos');
	$picture = get_field('accordionpicture_picture');
	$section_id = uniqid('accordionpicture--');
?>

<section class="cbo-accordionpicture accordionpicture--<?php echo esc_attr($picturepos); ?> <?php echo ($color === 'beige') ? 'accordionpicture--beige' : ''; ?>">
	<div class="accordionpicture-inner cbo-container <?php echo ($color === 'beige') ? 'container--padding container--nomargin' : ''; ?>">

		<?php if ($title): ?>
			<div class="accordionpicture-title cbo-title-2 slide-up" itemprop="headline">
				<?php echo wp_kses_post($title); ?>
			</div>
		<?php endif; ?>

		<div class="accordionpicture-picture cbo-picture-cover slide-up">
			<svg class="picture-shape shape--top" viewBox="0 0 116.71 117.43">
				<path d="M37.81,79.73c1.28.13,2.56.19,3.85.19,20.8,0,37.66-16.86,37.66-37.66,0-1.5-.09-2.99-.26-4.48v-.13C79.05,16.86,95.91,0,116.71,0c0,0,0,0,0,0H.21l-.21,117.43c.07-20.84,16.97-37.69,37.81-37.7"/>
			</svg>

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
				class="parallax-image"
			>

			<svg class="picture-shape shape--bottom" viewBox="0 0 116.71 117.43">
				<path d="M78.9,37.7c-1.28-.13-2.56-.19-3.85-.19-20.8,0-37.66,16.86-37.66,37.66,0,1.5.09,2.99.26,4.48v.13c0,20.8-16.86,37.66-37.66,37.66,0,0,0,0,0,0h116.49l.21-117.43c-.07,20.84-16.97,37.69-37.81,37.7"/>
			</svg>
		</div>

		<div class="accordionpicture-list">
			<?php
				$index = 0;
				if (have_rows('accordionpicture_list')):
				while (have_rows('accordionpicture_list')): the_row();
				$item_id       = $section_id . '-item-' . $index;
				$title_item    = get_sub_field('title');
				$content_item  = get_sub_field('content');
				$is_first      = ($index === 0);
			?>
				<div class="list-el <?php echo $is_first ? 'el--open' : ''; ?>">
					<h3 class="el-wrapper slide-up" itemprop="name">
						<button
							type="button"
							class="el-title cbo-chapo"
							aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>"
							aria-controls="<?php echo esc_attr($item_id); ?>"
							id="<?php echo esc_attr($item_id); ?>-button"
						>
							<?php echo esc_html($title_item); ?>
							<i class="icon icon--arrow-down"></i>
						</button>
					</h3>

					<div
						id="<?php echo esc_attr($item_id); ?>"
						class="el-content cbo-cms"
						role="region"
						aria-labelledby="<?php echo esc_attr($item_id); ?>-button"
						<?php echo $is_first ? '' : 'hidden'; ?>
					>
						<?php echo wp_kses_post($content_item); ?>
					</div>
				</div>
			<?php
				$index++;
				endwhile;
				endif;
			?>
		</div>

	</div>

	<svg class="accordionpicture-path" viewBox="0 0 170.996 436.256">
		<path d="M.261,111.518a135.578,135.578,0,0,0,32.922,14.574c16.549,4.9,40.876,8.546,65.748-.251l4.208-1.61q.918-.377,1.835-.779c14.875-6.5,35.33-18.445,48.307-38.439,7.752-11.944,9.173-21.241,9.187-21.333l.04-.207c.075-.312,7.357-31.5-5.83-49.754-5.563-7.7-14.11-12.085-25.4-13.035Q129.043.5,126.908.5m.006,0c-9.883,0-18.138,3.013-24.6,8.989-16.2,14.99-16.2,43.877-16.2,44.168v.108l-.01.109c-.011.133-1.134,13.731,3.873,34.4,0,0,10.191,30.967,15.193,39.982a212.073,212.073,0,0,0,26.218,38.914,163.773,163.773,0,0,1,37.467,83.087c3.071,22.106.519,37.339.223,38.98-.205,2.508-3.1,32.772-24.6,65.81a164.328,164.328,0,0,1-50.412,49.441c-25.621,16.188-56.9,26.7-92.969,31.251a2.259,2.259,0,0,1-.283.017" transform="translate(0)" fill="none" stroke="#ad927e" stroke-miterlimit="10" stroke-width="1"/>
	</svg>
</section>