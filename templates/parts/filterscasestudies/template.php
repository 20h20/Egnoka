<nav class="cbo-filterscasestudies" aria-label="Filtrer les études de cas par catégorie">
	<div class="filterscasestudies-inner slide-up">

		<span id="filterscasestudies-label slide-up">
			Filtrer par :
		</span>

		<ul class="filterscasestudies-list slide-up" aria-labelledby="filter-label" itemscope itemtype="https://schema.org/SiteNavigationElement" aria-label="Filtrer les études de cas par catégorie">
			<?php
				$all_categories_url = home_url('/nos-etudes-de-cas');
				$offers_parent = get_term_by('slug', 'types-doffre', 'casestudies_cat');
				$current_term = get_queried_object();
				if ( $offers_parent) {
					$offers_children = get_terms(array(
						'taxonomy'	=> 'casestudies_cat',
						'parent'	=> $offers_parent->term_id,
						'orderby'	=> 'name',
						'order'	=> 'ASC',
						'hide_empty' => false,
					));
			?>
				<div class="list-el">
					<select id="secteurs-select" name="types-doffre" class="el-inner">

						<option value="<?php echo esc_url($all_categories_url); ?>"
							<?php  if (!is_tax('casestudies_cat')) { echo 'selected'; }?>>
							Toutes les études de cas
						</option>

						<?php if ($offers_parent) : ?>
							<?php
								$offers_children = get_terms([
									'taxonomy' => 'casestudies_cat',
									'parent' => $offers_parent->term_id,
									'orderby' => 'name',
									'order' => 'ASC',
									'hide_empty' => false,
								]);
							?>

							<?php foreach ($offers_children as $child) : ?>
								<option value="<?php echo esc_url(get_term_link($child)); ?>"
									<?php
										if (is_tax('casestudies_cat') && isset($current_term->term_id) && $current_term->term_id == $child->term_id) {
											echo 'selected';
										}
									?>>
									<?php echo esc_html($child->name); ?>
								</option>
							<?php endforeach; ?>

						<?php endif; ?>

					</select>
				</div>
			<?php
				}
			?>
		</ul>
	</div>
</nav>