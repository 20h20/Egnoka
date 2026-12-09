<?php
	// Sont appelé ici tous les composants ACF

	require get_template_directory() . '/templates/blocks/accordion/block.php';
	require get_template_directory() . '/templates/blocks/accordionpicture/block.php';
	require get_template_directory() . '/templates/blocks/articles/block.php';
	require get_template_directory() . '/templates/blocks/blocs/block.php';
	require get_template_directory() . '/templates/blocks/blocompare/block.php';
	require get_template_directory() . '/templates/blocks/blocsrich/block.php';
	require get_template_directory() . '/templates/blocks/blocslide/block.php';
	require get_template_directory() . '/templates/blocks/casestudies/block.php';
	require get_template_directory() . '/templates/blocks/community/block.php';
	require get_template_directory() . '/templates/blocks/comparator/block.php';
	require get_template_directory() . '/templates/blocks/contact/block.php';
	require get_template_directory() . '/templates/blocks/cta/block.php';
	require get_template_directory() . '/templates/blocks/experts/block.php';
	require get_template_directory() . '/templates/blocks/expertslider/block.php';
	require get_template_directory() . '/templates/blocks/gallery/block.php';
	require get_template_directory() . '/templates/blocks/herosimple/block.php';
	require get_template_directory() . '/templates/blocks/herotextpicture/block.php';
	require get_template_directory() . '/templates/blocks/herovideo/block.php';
	require get_template_directory() . '/templates/blocks/keynumbers/block.php';
	require get_template_directory() . '/templates/blocks/offers/block.php';
	require get_template_directory() . '/templates/blocks/partners/block.php';
	require get_template_directory() . '/templates/blocks/testimonial/block.php';
	require get_template_directory() . '/templates/blocks/testimonialslist/block.php';
	require get_template_directory() . '/templates/blocks/text/block.php';
	require get_template_directory() . '/templates/blocks/textpicture/block.php';
	require get_template_directory() . '/templates/blocks/textitle/block.php';
	require get_template_directory() . '/templates/blocks/video/block.php';

	function allow_only_custom_blocks( $allowed_blocks, $editor_context ) {
		return array(
			'acf/accordion',
			'acf/accordionpicture',
			'acf/articles',
			'acf/blocs',
			'acf/blocompare',
			'acf/blocsrich',
			'acf/blocslide',
			'acf/casestudies',
			'acf/community',
			'acf/comparator',
			'acf/contact',
			'acf/cta',
			'acf/experts',
			'acf/expertslider',
			'acf/gallery',
			'acf/herosimple',
			'acf/herotextpicture',
			'acf/herovideo',
			'acf/keynumbers',
			'acf/offers',
			'acf/partners',
			'acf/testimonial',
			'acf/testimonialslist',
			'acf/text',
			'acf/textpicture',
			'acf/textitle',
			'acf/video',
		);
	}
	add_filter( 'allowed_block_types_all', 'allow_only_custom_blocks', 10, 2 );


	/* ************************* */
	/* ADD NEW CATEGORIES INTO ACF BLOCK REGISTER */
	/* ************************* */
	function add_custom_block_categories($categories) {
		return array_merge(
			$categories,
			array(
				array(
					'slug'  => 'hero',
					'title' => __('En-tête'),
					'icon'  => null,
				),
				array(
					'slug'  => 'text',
					'title' => __('Texte'),
					'icon'  => null,
				),
				array(
					'slug'  => 'relation',
					'title' => __('Relation'),
					'icon'  => null,
				),
				array(
					'slug'  => 'bloc',
					'title' => __('Blocs'),
					'icon'  => null,
				),
			)
		);
	}
	add_filter('block_categories_all', 'add_custom_block_categories');

?>