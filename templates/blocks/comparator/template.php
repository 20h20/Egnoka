<?php 
	$title	= get_field('comparator_title');

	if (have_rows('comparator_columns')) {
		while (have_rows('comparator_columns')) {
			the_row();
			$col_label = get_sub_field('label');
			$headers[] = $col_label ? $col_label : 'Colonne';
		}
	}
	$columns_count = count($headers);
?>

<section class="cbo-comparator">
	<div class="comparator-inner cbo-container container--small">

		<?php if($title): ?>
			<div class="comparator-title cbo-title-2 slide-up" itemprop="headline">
				<?php echo wp_kses_post($title); ?>
			</div>
		<?php endif; ?>

		<div class="comparator-table">
			<table>
				<thead>
					<tr>
						<th></th>
						<?php
							if( have_rows('comparator_columns') ):
							while ( have_rows('comparator_columns') ) : the_row();
							$label = get_sub_field('label');
							$highlight = get_sub_field('featured');
						?>
							<th class="<?= $highlight ? 'col--highlight' : '' ?>">
								<?php echo esc_html($label); ?>
							</th>
						<?php
							endwhile;
							endif;
						?>
					</tr>
				</thead>

				<tbody>
					<?php
						if (have_rows('comparator_rows')) :
						while (have_rows('comparator_rows')) : the_row();
						$label   = get_sub_field('label');
						$stars_per_column = array_fill(0, $columns_count, 0);
						$highlightcell = get_sub_field('featured_cell');
						if (have_rows('stars')) {
							$i = 0;
							while (have_rows('stars')) {
								the_row();
								$count = intval(get_sub_field('stars_count'));
								$featured_cell = get_sub_field('featured_cell');
								if ($i < $columns_count) {
									$stars_per_column[$i] = max(0, min(5, $count));
									$highlight_per_column[$i] = $featured_cell ? true : false;
								}
								$i++;
							}
						}
					?>
						<?php if ($label) : ?>
							<tr>
								<td></td>
								<td class="table-label" colspan="<?= $columns_count; ?>">
									<?= esc_html($label); ?>
								</td>
							</tr>
						<?php endif; ?>

						<tr class="compare-row">
							<td class="compare-label">
								<?= esc_html($label); ?>
							</td>

							<?php foreach ($stars_per_column as $index => $stars): ?>
								<td class="stars-cell <?= $highlight_per_column[$index] ? 'cell--highlight' : '' ?>">
									<div class="cell-inner">
										<?php for ($i = 1; $i <= 5; $i++): ?>
											<div class="star">
												<?php if ($i <= $stars): ?>
													<i class="icon icon--star"></i>
												<?php else: ?>
													<i class="icon icon--star-empty"></i>
												<?php endif; ?>
											</div>
										<?php endfor; ?>
									</div>
								</td>
							<?php endforeach; ?>
						</tr>
					<?php
						endwhile;
						endif;
					?>
				</tbody>
			</table>
		</div>
	</div>
</section>