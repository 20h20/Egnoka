	</div><!-- End main -->

	<?php
		$address	= get_field('footer_address', 'option');
		$phone	= get_field('footer_phone', 'option');
		$mail	= get_field('global_mail', 'option');
		$linkedinurl	= get_field('global_linkedinurl', 'option');
		$button	= get_field('footer_button', 'option');
	?>

	<footer itemscope itemtype="http://schema.org/WPFooter" role="contentinfo">
		<div class="footer-inner cbo-container">
			<div class="footer-contact">
				<a class="contact-logo cbo-picture-contain slide-up" title="<?php echo get_bloginfo('description'); ?>" href="<?php echo home_url(); ?>/" rel="home" aria-label="Revenir à l'accueil">
					<img
						decoding="async"
						src="<?php bloginfo('template_directory'); ?>/library/img/logo-egnoka-white.svg"
						alt="<?php echo esc_attr( get_bloginfo('name') ); ?>"sizes="100vw"
						loading="lazy"
						width="250" height="70"
						itemprop="logo"
					>
				</a>

				<div class="contact-list">
					<div class="list-el slide-up">
						<span class="el-title">
							Siège social :
						</span>
						<span class="el-text">
							<?php echo esc_html($address); ?>
						</span>
					</div>

					<div class="list-el slide-up">
						<span class="el-title">
							Téléphones : 
						</span>
						<span class="el-text">
							<?php echo esc_html($phone); ?>
						</span>
					</div>

					<div class="list-el slide-up">
						<span class="el-title">
							E-mail :
						</span>
						<span class="el-text">
							<?php echo esc_html($mail); ?>
						</span>
					</div>
				</div>

				<a class="contact-social slide-up" href="<?php echo esc_url( $linkedinurl ); ?>" itemprop="sameAs" target="_blank" title="Notre compte Linkedin" rel="noopener noreferrer">
					<i class="icon icon--linkedin" aria-hidden="true"></i>
				</a>
			</div>

			<div class="footer-nav">
				<div class="nav-title slide-up">
					Navigation
					<i class="icon icon--arrow-next" aria-hidden="true"></i>
				</div>
				<nav class="nav-links slide-up" role="navigation" aria-label="Navigation du pied de page" itemscope itemtype="http://schema.org/SiteNavigationElement">
					<?php wp_nav_menu( array(
						'theme_location' => 'menu-footer',
					));?>
				</nav>

				<?php if ($button): ?>
                    <a class="footer-button cbo-button slide-up" href="<?php echo esc_url($button['url']); ?>" target="<?php echo esc_attr($button['target'] ?: '_self'); ?>">
                        <?php echo esc_html($button['title']); ?>
                    </a>
                <?php endif; ?>

				<svg class="nav-path" width="266.341" height="506.997" viewBox="0 0 266.341 506.997">
					<path id="Tracé_7427" d="M260.592,47.711a100.068,100.068,0,0,0-14.487,1.9,129.421,129.421,0,0,0-32.864,11.11A103.378,103.378,0,0,0,177.9,89.179c-10.428,13.284-18.619,30.816-21.924,53.953a43.972,43.972,0,0,0-.566,6.35,100.787,100.787,0,0,0,1.213,18.152,153.9,153.9,0,0,0,7.356,28.607,220.732,220.732,0,0,0,17.865,37.714,212.226,212.226,0,0,1,12.5,21.028,347.157,347.157,0,0,1,24.143,57.8,343.634,343.634,0,0,1,15.736,86.647A325.411,325.411,0,0,1,221.5,507H59.4s3.011-7.2,6.774-19.011a332.769,332.769,0,0,0,11.29-46.679c3.011-18.445,4.516-38.913,2.258-58.814S71.446,343.257,59.4,327.076a168.845,168.845,0,0,1-12.74-16.522A267.721,267.721,0,0,1,21.118,264.24,259.136,259.136,0,0,1,1.782,193.01a250.871,250.871,0,0,1,5.886-91.266s1.4-3.988,3.952-10.562S17.872,75.446,22.47,65.1s10.1-21.879,16.239-33.2A255.379,255.379,0,0,1,58.828,0H266.341V48.86Z" fill="#ad927e"/>
				</svg>

			</div>

			<div class="footer-bottom">
				<span itemprop="copyrightHolder">© Copyright <span itemprop="name">Egnoka</span> <?php echo date("Y"); ?> - Tous droits réservés.</span>
				<nav role="navigation" aria-label="Navigation légale" itemscope itemtype="http://schema.org/SiteNavigationElement">
					<?php wp_nav_menu( array(
						'theme_location' => 'menu-annexe',
					));?>
				</nav>
			</div>
		</div>
	</footer>
	<?php wp_footer(); ?>
	<script defer="defer" src="<?php echo get_template_directory_uri(); ?>/library/js/scripts.js"></script>

</body>
</html>