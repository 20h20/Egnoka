<?php
	$post_id = get_the_ID();
	$post_type = get_post_type( $post_id );
	$taxonomy = ($post_type === 'casestudies') ? 'casestudies_cat' : 'category';

	$terms = wp_get_post_terms( $post_id, $taxonomy );
	$categories_list = '';
	if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			$url = get_term_link( $term->term_id, $taxonomy );
			$categories_list .= '<a href="' . esc_url( $url ) . '" class="cbo-tag" itemprop="articleSection">';
			$categories_list .= esc_html( $term->name );
			$categories_list .= '</a>';
		}
	}
?>

<section class="cbo-herosimple cbo-heroarticle">
	<div class="herosimple-inner cbo-container container--nomargin container--padding">
		<div class="herosimple-content">
			<div class="content-category slide-up">
				<?php echo $categories_list; ?>
			</div>

			<div class="content-title cbo-title-1 slide-up" itemprop="headline">
				<h1>
					<?php the_title(); ?>
				</h1>
			</div>

			<?php if ( has_excerpt() ) : ?>
				<div class="content-text cbo-cms cbo-chapo slide-up">
					<?php the_excerpt(); ?>
				</div>
			<?php endif; ?>

			<div class="content-picture cbo-picture-cover">
				<?php
					if ( has_post_thumbnail() ) {
						the_post_thumbnail('large', array('sizes' => '(max-width:320px) 145px, (max-width:425px) 220px, 500px', 'itemprop' => 'image'));
					} else {
						echo '<img src="' . get_template_directory_uri() . '/library/img/logo-egnoka.png" class="picture-default" alt="" itemprop="image">';
					}
				?>
			</div>
		</div>	
	</div>
</section>