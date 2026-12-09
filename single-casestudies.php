<?php
	get_header();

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
	<article id="post-<?php the_ID(); ?>" <?php post_class('cbo-page page--single'); ?>>
		<div class="single-content">
			<?php
				if(have_posts()):
				the_post();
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
						</div>	
					</div>
				</section>
			<?php
				the_content();
				endif;
			?>
		</div>

		<section class="cbo-casestudies casestudies--beige">
			<div class="casestudies-inner cbo-container container--padding container--nomargin">

				<div class="casestudies-head">
					<div class="relation-title cbo-title-2">
						<h3>
							D’autres études de cas
						</h3>
					</div>

					<a class="casestudies-button cbo-button slide-up" href="<?php echo home_url(); ?>/nos-etudes-de-cas/">
						Toutes les études de cas
					</a>
				</div>

				<div class="casestudies-list relation-list">
					<?php
						$post_id = get_the_ID();
						if ( $post_id ) {
							$terms = wp_get_post_terms($post_id, 'casestudies_cat');

							if ( ! empty($terms) && ! is_wp_error($terms) ) {
								$current_term_slug = $terms[0]->slug;
								$args = array(
									'post_type'      => 'casestudies',
									'posts_per_page' => 4,
									'post__not_in'   => array($post_id),
									'tax_query'      => array(
										array(
											'taxonomy' => 'casestudies_cat',
											'field'    => 'slug',
											'terms'    => $current_term_slug,
										),
									),
								);

								$query = new WP_Query($args);

								if ($query->have_posts()) :
									while ($query->have_posts()) : $query->the_post();
										get_part('casestudie/template');
									endwhile;
									wp_reset_postdata();
								else :
									echo '<strong style="text-align:center;width:100%">Aucune étude de cas</strong>';
								endif;

							} else {
								echo '<strong style="text-align:center;width:100%">Aucune catégorie associée à cette étude de cas</strong>';
							}
						}
					?>
				</div>
			</div>
		</section>
	</article>
<?php
	get_footer();
?>