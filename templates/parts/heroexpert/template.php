<?php
	$localization = get_field('expert_localization', get_the_ID());
	$linkedin = get_field('expert_linkedin', get_the_ID());
?>
	
<section class="cbo-herosimple cbo-heroexpert">
	<div class="heroexpert-inner cbo-container container--nomargin container--padding">
		<div class="herosimple-content">

			<div class="content-picture cbo-picture-cover slide-up">
				<?php
					if ( has_post_thumbnail() ) {
						the_post_thumbnail('large', array('sizes' => '(max-width:320px) 145px, (max-width:425px) 220px, 500px', 'itemprop' => 'image'));
					}
				?>
			</div>

			<div class="content-title cbo-title-1 slide-up" itemprop="headline">
				<h1>
					<?php the_title(); ?>
				</h1>
			</div>

			<div class="content-localization slide-up">
				<?php echo esc_html($localization); ?> <i class="icon icon--pin"></i>
			</div>

			<div class="content-text cbo-cms cbo-chapo slide-up">
				<?php the_excerpt(); ?>
			</div>

			<?php if ($linkedin): ?>
				<a class="content-linkedin slide-up" href="<?php echo esc_url( $linkedin ); ?>" itemprop="sameAs" target="_blank" title="Compte Linkedin de <?php the_title(); ?>" rel="noopener noreferrer">
					<i class="icon icon--linkedin" aria-hidden="true"></i>
				</a>
			<?php endif; ?>
			
		</div>
	</div>
</section>