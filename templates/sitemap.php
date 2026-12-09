<?php
	/* Template Name: Sitemap */
	if (function_exists('cbo_register_block_usage')) {
		cbo_register_block_usage('herosimple');
	}
	get_header();
?>
	<div class="cbo-page">
		<section class="cbo-herosimple">
			<div class="herosimple-inner cbo-container container--nomargin container--padding">
				<div class="herosimple-content">

					<div class="content-title cbo-title-1 slide-up" itemprop="headline">
						<h1>
							<?php the_title(); ?>
						</h1>
					</div>
				</div>	
			</div>
		</section>

		<section class="cbo-text">
			<div class="text-inner cbo-container container--small">
				<div class="cbo-cms">
					<h2>
						<?php _e('Pages du site', 'textdomain'); ?>
					</h2>
					<ul>
						<?php wp_list_pages("title_li="); ?>
					</ul>

					<h2>
						<?php _e('Domaines d\'application', 'textdomain'); ?>
					</h2>
					<ul>
						<?php
							$args = array(
								'post_type'      => array('application'),
								'posts_per_page' => -1,
								'orderby'        => 'date',
								'order'          => 'DESC',
							);
							$cpt_query = new WP_Query($args);
							if ($cpt_query->have_posts()) :
								while ($cpt_query->have_posts()) : $cpt_query->the_post(); ?>
									<li>
										<a href="<?php the_permalink(); ?>" rel="bookmark" title="<?php the_title(); ?>">
											<?php the_title(); ?>
										</a>
									</li>
								<?php endwhile;
								wp_reset_postdata();
							else :
								echo '<li>' . __('Aucun article trouvé.', 'textdomain') . '</li>';
							endif;
						?>
					</ul>

					<h2>
						<?php _e('Nos études de cas', 'textdomain'); ?>
					</h2>
					<ul>
						<?php
							$args = array(
								'post_type'      => array('casestudies'),
								'posts_per_page' => -1,
								'orderby'        => 'date',
								'order'          => 'DESC',
							);
							$cpt_query = new WP_Query($args);
							if ($cpt_query->have_posts()) :
								while ($cpt_query->have_posts()) : $cpt_query->the_post(); ?>
									<li>
										<a href="<?php the_permalink(); ?>" rel="bookmark" title="<?php the_title(); ?>">
											<?php the_title(); ?>
										</a>
									</li>
								<?php endwhile;
								wp_reset_postdata();
							else :
								echo '<li>' . __('Aucun article trouvé.', 'textdomain') . '</li>';
							endif;
						?>
					</ul>

					<h2>
						<?php _e('Nos témoignages', 'textdomain'); ?>
					</h2>
					<ul>
						<?php
							$args = array(
								'post_type'      => array('testimonials'),
								'posts_per_page' => -1,
								'orderby'        => 'date',
								'order'          => 'DESC',
							);
							$cpt_query = new WP_Query($args);
							if ($cpt_query->have_posts()) :
								while ($cpt_query->have_posts()) : $cpt_query->the_post(); ?>
									<li>
										<a href="<?php the_permalink(); ?>" rel="bookmark" title="<?php the_title(); ?>">
											<?php the_title(); ?>
										</a>
									</li>
								<?php endwhile;
								wp_reset_postdata();
							else :
								echo '<li>' . __('Aucun article trouvé.', 'textdomain') . '</li>';
							endif;
						?>
					</ul>

					<h2>
						<?php _e('Les experts', 'textdomain'); ?>
					</h2>
					<ul>
						<?php
							$args = array(
								'post_type'      => array('experts'),
								'posts_per_page' => -1,
								'orderby'        => 'date',
								'order'          => 'DESC',
							);
							$cpt_query = new WP_Query($args);
							if ($cpt_query->have_posts()) :
								while ($cpt_query->have_posts()) : $cpt_query->the_post(); ?>
									<li>
										<a href="<?php the_permalink(); ?>" rel="bookmark" title="<?php the_title(); ?>">
											<?php the_title(); ?>
										</a>
									</li>
								<?php endwhile;
								wp_reset_postdata();
							else :
								echo '<li>' . __('Aucun article trouvé.', 'textdomain') . '</li>';
							endif;
						?>
					</ul>
				</div>
			</div>
		</section>

	</div>
<?php 
	get_footer();
?>