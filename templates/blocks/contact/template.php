<?php
	$title = get_field('contact_title');
	$chapo = get_field('contact_chapo');
	$adresse = get_field('contact_adresse');
	$formcall = get_field('contact_call');
	$formail = get_field('contact_mail');
?>

<section class="cbo-contact" itemscope itemtype="http://schema.org/ContactPage">
	<div class="contact-inner cbo-container">

		<div class="contact-form">
			<div class="form-inner cbo-form slide-up">
				<?php
					$posts = get_field('contact_form');
					if( $posts ):
						foreach( $posts as $p ):
							$cf7_id= $p->ID;
							echo do_shortcode( '[contact-form-7 id="'.$cf7_id.'" ]' );
						endforeach;
					endif;
				?>
			</div>
		</div>

		<div class="contact-content">
			<?php if($title): ?>
				<div class="contact-title cbo-title-2 slide-up">
					<?php echo wp_kses_post($title); ?>
				</div>
			<?php endif; ?>

			<?php if($chapo): ?>
				<div class="contact-chapo cbo-cms slide-up">
					<?php echo wp_kses_post($chapo); ?>
				</div>
			<?php endif; ?>

			<div class="contact-list">
				<?php if($adresse): ?>
					<div class="list-el slide-up">
						<i class="icon icon--pin" aria-hidden="true"></i>
						<span class="el-content">
							<?php echo wp_kses_post($adresse); ?>
						</span>
					</div>
				<?php endif; ?>

				<?php if($formcall): ?>
					<div class="list-el slide-up" itemprop="telephone">
						<i class="icon icon--phone" aria-hidden="true"></i>
						<span class="el-content">
							<?php echo wp_kses_post($formcall); ?>
						</span>
					</div>
				<?php endif; ?>

				<?php if($formail): ?>
					<div class="list-el slide-up">
						<i class="icon icon--mail" aria-hidden="true"></i>
						<a class="el-content" href="mailto:<?php echo esc_url($formail); ?>" itemprop="mail">
							<?php echo esc_html($formail); ?>
						</a>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<svg class="contact-path" viewBox="0 0 850.6 707.95">
		<path id="blocsPathAnim" class="path-inner"
			d="M7.6,702.26s58.06-77.52,135.06-84.52,183.64,9,282.82-97,105.18-178,102.18-226-44.58-81-89.97-80.16c-58.83,0-99.28,65.15-72.28,118.97s76.86,103.81,168.25,109.19c93.19,5.49,168-103,168-103,0,0,112.12-173.36,139.56-338.18"
		/>
	</svg>
</section>