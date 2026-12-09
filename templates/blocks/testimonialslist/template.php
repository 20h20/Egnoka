<?php
	$title  = get_field('testimonialslist_title');
	$chapo  = get_field('testimonialslist_chapo');

	$testimonials_archive_page_id = (int) get_option('cbo_testimonials_archive_page');
	$is_testimonials_archive = is_post_type_archive('testimonials');

	$selected_testimonials = get_field('testimonialslist_featured');

	if ($is_testimonials_archive) {
		$args = [
			'post_type'              => 'testimonials',
			'post_status'            => 'publish',
			'posts_per_page'         => -1,
			'orderby'                => 'date',
			'order'                  => 'DESC',
			'ignore_sticky_posts'    => true,
			'tax_query'              => [
				[
					'taxonomy' => 'testimonials_cat',
					'field'    => 'slug',
					'terms'    => ['ensemble-egnoka'],
					'operator' => 'NOT IN',
				],
			],
		];

	} elseif (!empty($selected_testimonials)) {
		$selected_ids = array_map(function ($post) {
			return is_object($post) ? $post->ID : $post;
		}, $selected_testimonials);

		$args = [
			'post_type'           => 'testimonials',
			'post_status'         => 'publish',
			'post__in'            => $selected_ids,
			'orderby'             => 'post__in',
			'posts_per_page'      => -1,
			'ignore_sticky_posts' => true,
		];

	} else {
		$args = [
			'post_type'           => 'testimonials',
			'post_status'         => 'publish',
			'posts_per_page'      => 4,
			'orderby'             => 'date',
			'order'               => 'DESC',
			'ignore_sticky_posts' => true,
		];
	}

	$query = new WP_Query($args);
	$testimonials_count = $query->post_count;
	$has_slider         = !$is_testimonials_archive && $testimonials_count > 2;
?>

<section class="cbo-testimonialslist">
	<div class="testimonialslist-inner cbo-container">

		<?php if ($title) : ?>
			<div class="testimonialslist-title cbo-title-2 slide-up" itemprop="headline">
				<?php echo wp_kses_post($title); ?>
			</div>
		<?php endif; ?>

		<?php if ($chapo) : ?>
			<div class="testimonialslist-chapo cbo-chapo cbo-cms slide-up">
				<?php echo wp_kses_post($chapo); ?>
			</div>
		<?php endif; ?>

		<div class="testimonialslist-list<?php echo $has_slider ? ' testimonialslist--relation' : ''; ?>">
			<?php if ($query->have_posts()) : ?>
				<?php while ($query->have_posts()) : $query->the_post(); ?>
					<?php get_part('testimonial/template'); ?>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<p><?php esc_html_e('Aucun témoignage trouvé.', 'textdomain'); ?></p>
			<?php endif; ?>
		</div>

	</div>
</section>