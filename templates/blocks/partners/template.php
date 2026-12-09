<?php
	$title	= get_field('partners_title');
	$chapo	= get_field('partners_chapo');
?>
<section class="cbo-partners">
	<div class="partners-inner cbo-container container--padding container--nomargin">

		<?php if($title): ?>
			<div class="partners-title cbo-title-2 slide-up">
				<?php echo $title ?>
			</div>
		<?php endif; ?>

		<?php if($chapo): ?>
			<div class="partners-chapo cbo-chapo slide-up">
				<?php echo $chapo ?>
			</div>
		<?php endif; ?>

		<div class="partners-container slide-up">
			<?php
				for($i=0; $i<2; $i++):
				$direction = ($i === 1) ? 'reverse' : 'normal';
			?>
				<div class="partners-list <?php echo $direction; ?>">
					<?php
						if( have_rows('partners_list') ):
						while( have_rows('partners_list') ): the_row();
						$logo = get_sub_field('logo');
					?>
						<div class="list-el">
							<div class="el-inner cbo-picture-contain">
								<img
									src="<?php echo esc_url($logo['sizes']['small']); ?>"
									srcset="<?php echo esc_url($logo['sizes']['small']); ?> 320w, 
											<?php echo esc_url($logo['sizes']['small']); ?> 768w, 
											<?php echo esc_url($logo['sizes']['small']); ?> 1024w"
									alt="<?php echo esc_attr($logo['alt']); ?>"
									sizes="(min-width: 1024px) 50vw, (min-width: 768px) 60vw, 100vw"
									width="120" height="100"
									loading="lazy"
									decoding="async"
								>
							</div>
						</div>
					<?php
						endwhile;
						endif;
					?>
			</div>
			<?php
				endfor;
			?>
		</div>
	</div>
</section>