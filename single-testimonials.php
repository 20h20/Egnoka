<?php
	get_header();
	$name = get_field('testimonialpage_name', get_the_ID());
	$function = get_field('testimonialpage_function', get_the_ID());
	$picture = get_field('testimonialpage_picture', get_the_ID());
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

							<?php if ($picture): ?>
								<div class="content-picture picture--testimonial cbo-picture-contain slide-up">
									<img
										src="<?php echo esc_url($picture['sizes']['small']); ?>"
										srcset="<?php echo esc_url($picture['sizes']['small']); ?> 320w, 
												<?php echo esc_url($picture['sizes']['small']); ?> 768w
										alt="<?php echo esc_attr($picture['alt']); ?>"
										sizes="(min-width: 1024px) 50vw, (min-width: 768px) 60vw, 100vw"
										width="200" height="80"
										decoding="async"
									>
								</div>
							<?php endif; ?>

							<div class="content-title cbo-title-1 slide-up" itemprop="headline">
								<h1>
									<?php echo esc_html($name); ?>
								</h1>
							</div>

							<?php if ($function): ?>
								<div class="content-text cbo-cms cbo-chapo slide-up">
									<?php echo esc_html($function); ?>
								</div>
							<?php endif; ?>
						</div>	
					</div>
				</section>

				<section class="cbo-text text--small">
					<div class="text-inner cbo-container container--medium">
						<div class="cbo-cms">
							<blockquote>
								<?php the_excerpt(); ?>
							</blockquote>
						</div>
					</div>
				</section>
			
			<?php
				the_content();
				endif;
			?>
		</div>
	</article>
<?php
	get_footer();
?>