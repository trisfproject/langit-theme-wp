<?php
/**
 * Products custom post type and helpers.
 *
 * @package Langit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Products post type and taxonomy.
 */
function langit_register_products() {
	register_post_type(
		'product',
		array(
			'labels'       => array(
				'name'                  => esc_html__( 'Products', 'langit' ),
				'singular_name'         => esc_html__( 'Product', 'langit' ),
				'add_new_item'          => esc_html__( 'Add New Product', 'langit' ),
				'edit_item'             => esc_html__( 'Edit Product', 'langit' ),
				'new_item'              => esc_html__( 'New Product', 'langit' ),
				'view_item'             => esc_html__( 'View Product', 'langit' ),
				'search_items'          => esc_html__( 'Search Products', 'langit' ),
				'not_found'             => esc_html__( 'No products found', 'langit' ),
				'all_items'             => esc_html__( 'Products', 'langit' ),
				'menu_name'             => esc_html__( 'Products', 'langit' ),
				'featured_image'        => esc_html__( 'Product Image', 'langit' ),
				'set_featured_image'    => esc_html__( 'Set product image', 'langit' ),
				'remove_featured_image' => esc_html__( 'Remove product image', 'langit' ),
			),
			'public'       => true,
			'has_archive'  => 'products',
			'menu_icon'    => 'dashicons-cart',
			'rewrite'      => array(
				'slug'       => 'products',
				'with_front' => false,
			),
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		)
	);

	register_taxonomy(
		'product_category',
		'product',
		array(
			'labels'       => array(
				'name'          => esc_html__( 'Product Categories', 'langit' ),
				'singular_name' => esc_html__( 'Product Category', 'langit' ),
				'search_items'  => esc_html__( 'Search Product Categories', 'langit' ),
				'all_items'     => esc_html__( 'All Product Categories', 'langit' ),
				'edit_item'     => esc_html__( 'Edit Product Category', 'langit' ),
				'add_new_item'  => esc_html__( 'Add New Product Category', 'langit' ),
			),
			'hierarchical' => true,
			'public'       => true,
			'rewrite'      => array(
				'slug'       => 'product-category',
				'with_front' => false,
			),
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'langit_register_products' );

/**
 * Return the public Products archive URL.
 *
 * @return string
 */
function langit_get_products_archive_url() {
	$archive_url = get_post_type_archive_link( 'product' );

	return $archive_url ? $archive_url : home_url( '/products/' );
}

/**
 * Add product details metabox.
 */
function langit_add_product_meta_boxes() {
	add_meta_box(
		'langit-product-details',
		esc_html__( 'Product Details', 'langit' ),
		'langit_product_details_meta_box',
		'product',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes_product', 'langit_add_product_meta_boxes' );

/**
 * Render product details metabox.
 *
 * @param WP_Post $post Current post.
 */
function langit_product_details_meta_box( $post ) {
	$value = get_post_meta( $post->ID, 'langit_product_spec', true );
	wp_nonce_field( 'langit_save_product_details', 'langit_product_details_nonce' );
	?>
	<p>
		<label for="langit_product_spec"><strong><?php esc_html_e( 'Product Specification', 'langit' ); ?></strong></label>
		<input
			type="text"
			id="langit_product_spec"
			name="langit_product_spec"
			value="<?php echo esc_attr( $value ); ?>"
			class="widefat"
			placeholder="e.g. 4MP / Full-Color / IP67"
		>
		<span class="description"><?php esc_html_e( 'Short specification badge shown on product cards.', 'langit' ); ?></span>
	</p>
	<?php
}

/**
 * Save product details metabox.
 *
 * @param int $post_id Current post ID.
 */
function langit_save_product_details( $post_id ) {
	if ( ! isset( $_POST['langit_product_details_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['langit_product_details_nonce'] ) ), 'langit_save_product_details' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['langit_product_spec'] ) ) {
		$value = sanitize_text_field( wp_unslash( $_POST['langit_product_spec'] ) );
		if ( '' === $value ) {
			delete_post_meta( $post_id, 'langit_product_spec' );
		} else {
			update_post_meta( $post_id, 'langit_product_spec', $value );
		}
	}
}
add_action( 'save_post_product', 'langit_save_product_details' );
