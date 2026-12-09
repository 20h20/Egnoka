<?php
	$localization = get_field('expert_localization', get_the_ID());
	$linkedin = get_field('expert_linkedin', get_the_ID());
?>

<article <?php post_class('list-el'); ?>>
	<div class="el-inner">
		<div class="inner-user">
			<?php if ( has_post_thumbnail() ) { ?>
				<div class="user-picture cbo-picture-cover slide-up">
					<?php 
						the_post_thumbnail('small', array(
							'sizes' => '(max-width:320px) 145px, (max-width:425px) 220px, 500px',
							'itemprop' => 'image',
						));
					?>
				</div>
			<?php } ?>

			<div class="user-name cbo-chapo slide-up">
				<?php the_title(); ?>
			</div>
		</div>

		<?php if ($localization): ?>
			<div class="inner-localization slide-up">
				<?php echo esc_html($localization); ?> <i class="icon icon--pin"></i>
			</div>
		<?php endif; ?>
		
		<div class="inner-links">
			<a class="links-button cbo-button slide-up" href="<?php the_permalink(); ?>" itemprop="url">
				Voir le profil
			</a>

			<?php if ($linkedin): ?>
				<a class="links-linkedin slide-up" href="<?php echo esc_url( $linkedin ); ?>" itemprop="sameAs" target="_blank" title="Compte Linkedin de <?php the_title(); ?>" rel="noopener noreferrer">
					<i class="icon icon--linkedin" aria-hidden="true"></i>
				</a>
			<?php endif; ?>
		</div>
	</div>
</article>