<section class="cbo-testimonial">
	<div class="testimonial-inner cbo-container container--small">
		<?php
			global $post;
			$posts = get_field('testimonial_featured');
			if ($posts):
				foreach ($posts as $post):
					setup_postdata($post);
					$post_type = get_post_type();
					get_part('testimonial/template');
				endforeach;
				wp_reset_postdata();
			endif;
		?>
	</div>
</section>