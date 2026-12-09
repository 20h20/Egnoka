<?php
	$terms = wp_get_post_terms( get_the_ID(), 'casestudies_cat' );
	$categories_list = '';

	if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			$categories_list .= '<span class="cbo-tag" itemprop="articleSection">' . esc_html( $term->name ) . '</span>';
		}
	}
?>
<article <?php post_class('list-el'); ?>>
	<a class="el-inner slide-up" href="<?php the_permalink(); ?>" itemprop="url">
		<span class="inner-content">
			<span class="inner-category slide-up">
				<?php echo $categories_list; ?>
			</span>
			<span class="el-content slide-up">
				<h3 class="content-title cbo-title-4">
					<?php the_title(); ?>
				</h3>

				<?php if ( has_excerpt() ) : ?>
					<div class="content-text cbo-cms slide-up">
						<?php the_excerpt(); ?>
					</div>
				<?php endif; ?>
			</span>
		</span>

		<?php if ( has_post_thumbnail() ) { ?>
			<span class="el-picture cbo-picture-cover">
				<span class="picture-link slide-up">
					<i class="icon icon--arrow-oblique arrow-out" aria-hidden="true"></i>
					<i class="icon icon--arrow-oblique arrow-in" aria-hidden="true"></i>
				</span>
				<svg class="picture-shape shape--top" viewBox="0 0 116.71 117.43">
					<path d="M37.81,79.73c1.28.13,2.56.19,3.85.19,20.8,0,37.66-16.86,37.66-37.66,0-1.5-.09-2.99-.26-4.48v-.13C79.05,16.86,95.91,0,116.71,0c0,0,0,0,0,0H.21l-.21,117.43c.07-20.84,16.97-37.69,37.81-37.7"/>
				</svg>
				<?php 
					the_post_thumbnail('small', array(
						'sizes' => '(max-width:320px) 145px, (max-width:425px) 220px, 500px',
						'itemprop' => 'image',
					));
				?>
			</span>
		<?php } else { ?>
			<span class="el-picture picture--none cbo-picture-cover ">
				<span class="picture-link slide-up">
					<i class="icon icon--arrow-oblique arrow-out" aria-hidden="true"></i>
    				<i class="icon icon--arrow-oblique arrow-in" aria-hidden="true"></i>
				</span>
				<svg class="picture-shape shape--top" viewBox="0 0 116.71 117.43">
					<path d="M37.81,79.73c1.28.13,2.56.19,3.85.19,20.8,0,37.66-16.86,37.66-37.66,0-1.5-.09-2.99-.26-4.48v-.13C79.05,16.86,95.91,0,116.71,0c0,0,0,0,0,0H.21l-.21,117.43c.07-20.84,16.97-37.69,37.81-37.7"/>
				</svg>
				<img
					src="<?php bloginfo('template_directory'); ?>/library/img/logo-egnoka.png"
					alt="Egnoka, sans image"
					itemprop="image"
					loading="lazy"
					decoding="async"
					width="250"
					height="250"
				>
			</span>
		<?php } ?>
	</a>
</article>