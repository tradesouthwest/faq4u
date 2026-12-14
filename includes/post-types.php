<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register FAQ Custom Post Type and Category Taxonomy.
 */
function faq4u_register_post_types(): void {
	$tax_labels = array(
		'name'              => _x( 'FAQ Categories', 'taxonomy general name', 'faq4u' ),
		'singular_name'     => _x( 'FAQ Category', 'taxonomy singular name', 'faq4u' ),
		'search_items'      => __( 'Search FAQ Categories', 'faq4u' ),
		'all_items'         => __( 'All FAQ Categories', 'faq4u' ),
		'parent_item'       => __( 'Parent Category', 'faq4u' ),
		'parent_item_colon' => __( 'Parent Category:', 'faq4u' ),
		'edit_item'         => __( 'Edit Category', 'faq4u' ),
		'update_item'       => __( 'Update Category', 'faq4u' ),
		'add_new_item'      => __( 'Add New FAQ Category', 'faq4u' ),
		'new_item_name'     => __( 'New Category Name', 'faq4u' ),
		'menu_name'         => __( 'Categories', 'faq4u' ),
	);

	register_taxonomy(
		'faq4u_category',
		array( 'faq4u_item' ),
		array(
			'hierarchical'      => true,
			'labels'            => $tax_labels,
			'show_ui'           => true,
			'show_admin_column' => true,
			'query_var'         => false,
			'rewrite'           => false,
			'show_in_rest'      => false,
		)
	);

	$cpt_labels = array(
		'name'               => _x( 'FAQ4u Items', 'post type general name', 'faq4u' ),
		'singular_name'      => _x( 'FAQ Item', 'post type singular name', 'faq4u' ),
		'menu_name'          => _x( 'FAQ4u', 'admin menu', 'faq4u' ),
		'add_new'            => _x( 'Add Question', 'faq', 'faq4u' ),
		'add_new_item'       => __( 'Add New FAQ Question', 'faq4u' ),
		'edit_item'          => __( 'Edit FAQ Question', 'faq4u' ),
		'new_item'           => __( 'New FAQ Question', 'faq4u' ),
		'view_item'          => __( 'View FAQ Question', 'faq4u' ),
		'search_items'       => __( 'Search FAQs', 'faq4u' ),
		'not_found'          => __( 'No FAQ items found.', 'faq4u' ),
		'not_found_in_trash' => __( 'No FAQ items found in Trash.', 'faq4u' ),
		'all_items'          => __( 'All Questions', 'faq4u' ),
	);

	register_post_type(
		'faq4u_item',
		array(
			'labels'              => $cpt_labels,
			'public'              => false,
			'publicly_queryable'  => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_position'       => 26,
			'menu_icon'           => 'dashicons-editor-help',
			'capability_type'     => 'post',
			'hierarchical'        => false,
			'supports'            => array( 'title', 'editor', 'page-attributes' ),
			'taxonomies'          => array( 'faq4u_category' ),
			'has_archive'         => false,
			'rewrite'             => false,
			'show_in_rest'        => false,
		)
	);
}
add_action( 'init', 'faq4u_register_post_types' );

/**
 * Add Sort Order column to the FAQ4u admin list table.
 */
function faq4u_admin_columns( array $columns ): array {
	$new_columns = array();
	foreach ( $columns as $key => $title ) {
		$new_columns[ $key ] = $title;
		if ( 'taxonomy-faq4u_category' === $key ) {
			$new_columns['faq4u_order'] = __( 'Display Order', 'faq4u' );
		}
	}
	return $new_columns;
}
add_filter( 'manage_faq4u_item_posts_columns', 'faq4u_admin_columns' );

function faq4u_admin_column_content( string $column, int $post_id ): void {
	if ( 'faq4u_order' === $column ) {
		echo esc_html( (string) get_post_field( 'menu_order', $post_id ) );
	}
}
add_action( 'manage_faq4u_item_posts_custom_column', 'faq4u_admin_column_content', 10, 2 );

/**
 * Display a quick shortcode cheat-sheet notice on the FAQ4u admin screen.
 */
function faq4u_admin_shortcode_notice(): void {
	$screen = get_current_screen();
	if ( ! $screen || 'edit-faq4u_item' !== $screen->id ) {
		return;
	}
	?>
	<div class="notice notice-info">
		<p>
			<strong><?php esc_html_e( 'FAQ4u Shortcodes:', 'faq4u' ); ?></strong>
			<?php esc_html_e( 'Use', 'faq4u' ); ?> <code>[faq4u]</code> <?php esc_html_e( 'to display all categories with search and quick-jump filters, or', 'faq4u' ); ?>
			<code>[faq4u category="terminology"]</code> <?php esc_html_e( 'to embed a single category section anywhere. Use the "Order" field in Page Attributes to sort questions within a category.', 'faq4u' ); ?>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'faq4u_admin_shortcode_notice' );