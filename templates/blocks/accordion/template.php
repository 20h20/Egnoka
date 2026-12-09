<?php
	$color = get_field('accordion_color');
	$title = get_field('accordion_title');
	$sidebaractive = get_field('accordion_sidebar');
	$picture = get_field('accordion_picture');
	$chapo = get_field('accordion_chapo');
	$button = get_field('accordion_button');
	$section_id = uniqid('accordion--');
?>

<section class="cbo-accordion <?php if($sidebaractive == 0): ?>accordion--nosidebar<?php endif; ?> <?php echo ($color === 'beige') ? 'accordion--beige' : ''; ?>" itemscope itemtype="https://schema.org/FAQPage">
	<div class="accordion-inner cbo-container <?php echo ($color === 'beige') ? 'container--padding container--nomargin' : ''; ?>">

		<?php if ($title): ?>
			<div class="accordion-title cbo-title-2 slide-up">
				<?php echo wp_kses_post($title); ?>
			</div>
		<?php endif; ?>

		<?php if($sidebaractive == 1): ?>
			<div class="accordion-content">
				<?php if($picture): ?>
					<span class="content-picture cbo-picture-cover slide-up">
						<img
							src="<?php echo esc_url($picture['sizes']['xsmall']); ?>"
							srcset="<?php echo esc_url($picture['sizes']['xsmall']); ?> 320w, 
									<?php echo esc_url($picture['sizes']['xsmall']); ?> 768w, 
									<?php echo esc_url($picture['sizes']['xsmall']); ?> 1024w"
							alt=""
							sizes="(min-width: 1024px) 50vw, (min-width: 768px) 60vw, 100vw"
							width="90" height="90"
							loading="lazy"
							decoding="async"
						>
					</span>
				<?php endif; ?>

				<?php if ($chapo): ?>
					<div class="content-chapo cbo-chapo slide-up">
						<?php echo wp_kses_post($chapo); ?>
					</div>
				<?php endif; ?>

				<?php if ($button): ?>
					<a class="content-button cbo-button slide-up" href="<?php echo esc_url($button['url']); ?>" target="<?php echo esc_attr($button['target'] ?: '_self'); ?>">
						<?php echo esc_html($button['title']); ?>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="accordion-list">
			<?php
				$index = 0;
				if (have_rows('accordion_list')):
				while (have_rows('accordion_list')): the_row();
				$item_id       = $section_id . '-item-' . $index;
				$title    = get_sub_field('title');
				$content  = get_sub_field('content');
				$is_first      = ($index === 0);
			?>
				<div class="list-el <?php echo $is_first ? 'el--open' : ''; ?>" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
					<h3 class="el-wrapper slide-up" itemprop="name">
						<button
							type="button"
							class="el-title cbo-chapo"
							aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>"
							aria-controls="<?php echo esc_attr($item_id); ?>"
							id="<?php echo esc_attr($item_id); ?>-button"
						>
							<?php echo esc_html($title); ?>
							<i class="icon icon--cross"></i>
						</button>
					</h3>

					<div
						id="<?php echo esc_attr($item_id); ?>"
						class="el-content slide-up cbo-cms"
						role="region"
						aria-labelledby="<?php echo esc_attr($item_id); ?>-button"
						itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer"
						<?php echo $is_first ? '' : 'hidden'; ?>
					>
						<div itemprop="text">
							<?php echo wp_kses_post($content); ?>
						</div>
					</div>
				</div>
			<?php
				$index++;
				endwhile;
				endif;
			?>
		</div>
	</div>

	<svg class="accordion-path" viewBox="0 0 850.6 707.95">
		<path id="blocsPathAnim" class="path-inner"
			d="M7.6,702.26s58.06-77.52,135.06-84.52,183.64,9,282.82-97,105.18-178,102.18-226-44.58-81-89.97-80.16c-58.83,0-99.28,65.15-72.28,118.97s76.86,103.81,168.25,109.19c93.19,5.49,168-103,168-103,0,0,112.12-173.36,139.56-338.18"
		/>
	</svg>
</section>