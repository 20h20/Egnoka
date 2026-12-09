<?php
	function cbo_experts() { 
		register_post_type( 'experts',
		array( 'labels' => array(
			'name' => __( 'Nos experts', 'bonestheme' ),
			'singular_name' => __( 'Expert', 'bonestheme' ),
			'all_items' => __( 'Tous les experts', 'bonestheme' ), 
			'add_new' => __( 'Ajouter', 'bonestheme' ), 
			'add_new_item' => __( 'Ajouter un expert', 'bonestheme' ),
			'edit' => __( 'Modifier', 'bonestheme' ),
			'edit_item' => __( 'Modifier un expert', 'bonestheme' ),
			'new_item' => __( 'Nouvel expert', 'bonestheme' ),
			'view_item' => __( 'Voir l\expert', 'bonestheme' ),
			'search_items' => __( 'Rechercher', 'bonestheme' ),
			'not_found' =>  __( 'Aucun expert trouvé.', 'bonestheme' ),
			'not_found_in_trash' => __( 'Aucun expert dans la corbeille', 'bonestheme' ),
			'parent_item_colon' => ''
		),
		'description' => __( 'Ceci est un expert d\'exemple', 'bonestheme' ),
		'public' => true,
		'publicly_queryable' => true,
		'exclude_from_search' => false,
		'show_ui' => true,
		'query_var' => true,
		'menu_position' => 3, 
		'menu_icon' => 'dashicons-businesswoman',
		'rewrite'	=> array( 'slug' => 'expert', 'with_front'   => true ), // slug du single
		'has_archive' => 'nos-experts', // slug de la page d'archive
		'capability_type' => 'post',
		'hierarchical' => false,
		'show_in_rest' => true,
		'supports' => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt'), 
	)); }
	add_action( 'init', 'cbo_experts');
?>