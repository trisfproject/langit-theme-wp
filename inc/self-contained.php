<?php
/**
 * Self-contained theme setup helper.
 * Auto-creates pages, menu items, and registers demo importer.
 *
 * @package Langit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Perform automatic page and menu setup upon theme activation.
 */
function langit_self_contained_setup() {
	// 1. Create standard static pages
	$home_id     = langit_create_page_if_not_exists( 'Home', 'home', 'templates/home.php' );
	$company_id  = langit_create_page_if_not_exists( 'Company', 'company', 'templates/company.php' );
	$products_id = langit_create_page_if_not_exists( 'Products', 'products', 'page-products.php' );
	$services_id = langit_create_page_if_not_exists( 'Services', 'services' );
	$projects_id = langit_create_page_if_not_exists( 'Projects', 'projects' );
	$clients_id  = langit_create_page_if_not_exists( 'Clients', 'clients' );
	$contact_id  = langit_create_page_if_not_exists( 'Contact', 'contact', 'templates/contact.php' );
	$blog_id     = langit_create_page_if_not_exists( 'Blog', 'blog' );

	// 2. Set front page settings
	if ( $home_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}
	if ( $blog_id ) {
		update_option( 'page_for_posts', $blog_id );
	}

	// 3. Create and assign primary navigation menu
	langit_auto_generate_menu( array(
		'home'     => $home_id,
		'company'  => $company_id,
		'products' => $products_id,
		'services' => $services_id,
		'projects' => $projects_id,
		'clients'  => $clients_id,
		'contact'  => $contact_id,
		'blog'     => $blog_id,
	) );
}
add_action( 'after_switch_theme', 'langit_self_contained_setup' );

/**
 * Helper to create page if it does not exist.
 *
 * @param string $title Page title.
 * @param string $slug Page slug.
 * @param string $template Optional page template.
 * @return int Page ID.
 */
function langit_create_page_if_not_exists( $title, $slug, $template = '' ) {
	$page = get_page_by_path( $slug );
	if ( ! $page ) {
		$page_id = wp_insert_post( array(
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => '',
		) );
	} else {
		$page_id = $page->ID;
	}

	if ( $page_id && ! is_wp_error( $page_id ) && ! empty( $template ) ) {
		update_post_meta( $page_id, '_wp_page_template', $template );
	}

	return $page_id;
}

/**
 * Create and assign navigation menu.
 *
 * @param array $pages Created page IDs mapped by slugs.
 */
function langit_auto_generate_menu( $pages ) {
	$menu_name = 'Primary Menu';
	$menu_obj  = wp_get_nav_menu_object( $menu_name );

	if ( ! $menu_obj ) {
		$menu_id = wp_create_nav_menu( $menu_name );
		if ( is_wp_error( $menu_id ) ) {
			return;
		}
	} else {
		$menu_id = $menu_obj->term_id;
	}

	// Assign menu to the primary nav location
	$locations = get_theme_mod( 'nav_menu_locations' );
	$locations['primary'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );

	// Query menu items to prevent duplicates
	$menu_items = wp_get_nav_menu_items( $menu_id );
	if ( empty( $menu_items ) ) {
		// 1. Home Link
		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title'     => esc_html__( 'Home', 'langit' ),
			'menu-item-url'       => home_url( '/' ),
			'menu-item-type'      => 'custom',
			'menu-item-status'    => 'publish',
			'menu-item-position'  => 1,
		) );

		// 2. Company Page
		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title'     => esc_html__( 'Company', 'langit' ),
			'menu-item-object'    => 'page',
			'menu-item-object-id' => $pages['company'],
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
			'menu-item-position'  => 2,
		) );

		// 3. Services Archive
		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title'     => esc_html__( 'Services', 'langit' ),
			'menu-item-object'    => 'service',
			'menu-item-type'      => 'post_type_archive',
			'menu-item-status'    => 'publish',
			'menu-item-position'  => 3,
		) );

		// 4. Products link
		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title'     => esc_html__( 'Products', 'langit' ),
			'menu-item-url'       => home_url( '/products/' ),
			'menu-item-type'      => 'custom',
			'menu-item-status'    => 'publish',
			'menu-item-position'  => 4,
		) );

		// 5. Projects Archive
		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title'     => esc_html__( 'Projects', 'langit' ),
			'menu-item-object'    => 'project',
			'menu-item-type'      => 'post_type_archive',
			'menu-item-status'    => 'publish',
			'menu-item-position'  => 5,
		) );

		// 6. Clients Archive
		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title'     => esc_html__( 'Clients', 'langit' ),
			'menu-item-object'    => 'client',
			'menu-item-type'      => 'post_type_archive',
			'menu-item-status'    => 'publish',
			'menu-item-position'  => 6,
		) );

		// 7. Contact Page
		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title'     => esc_html__( 'Contact', 'langit' ),
			'menu-item-object'    => 'page',
			'menu-item-object-id' => $pages['contact'],
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
			'menu-item-position'  => 7,
		) );

		// 8. Blog Page
		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title'     => esc_html__( 'Blog', 'langit' ),
			'menu-item-object'    => 'page',
			'menu-item-object-id' => $pages['blog'],
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
			'menu-item-position'  => 8,
		) );
	}
}

/**
 * Register Admin Menu for Demo Import.
 */
function langit_add_demo_import_menu() {
	add_menu_page(
		esc_html__( 'Global Teknindo', 'langit' ),
		esc_html__( 'Global Teknindo', 'langit' ),
		'manage_options',
		'global-teknindo',
		'langit_demo_import_page_callback',
		'dashicons-admin-generic',
		60
	);

	add_submenu_page(
		'global-teknindo',
		esc_html__( 'Demo Import', 'langit' ),
		esc_html__( 'Demo Import', 'langit' ),
		'manage_options',
		'global-teknindo-demo-import',
		'langit_demo_import_page_callback'
	);
}
add_action( 'admin_menu', 'langit_add_demo_import_menu' );

/**
 * Render Demo Import admin page.
 */
function langit_demo_import_page_callback() {
	$action  = isset( $_POST['langit_import_action'] ) ? sanitize_text_field( wp_unslash( $_POST['langit_import_action'] ) ) : '';
	$message = '';

	if ( 'import' === $action ) {
		$result = langit_execute_demo_import();
		if ( is_wp_error( $result ) ) {
			$message = '<div class="notice notice-error"><p>' . esc_html( $result->get_error_message() ) . '</p></div>';
		} else {
			$message = '<div class="notice notice-success"><p>' . esc_html__( 'Demo data imported successfully!', 'langit' ) . '</p></div>';
		}
	}

	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Demo Data Import', 'langit' ); ?></h1>
		<p><?php esc_html_e( 'Import sample posts, services, products, clients, FAQs, and testimonials to populate your website layout.', 'langit' ); ?></p>

		<?php echo $message; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

		<div class="card" style="max-width: 600px; padding: 20px; margin-top: 20px;">
			<h2><?php esc_html_e( '1-Click Demo Import', 'langit' ); ?></h2>
			<p><?php esc_html_e( 'Importing demo content will populate CPT records and taxonomy tags, and link local product/service images from the theme assets.', 'langit' ); ?></p>
			<form method="post" action="">
				<input type="hidden" name="langit_import_action" value="import">
				<?php submit_button( esc_html__( 'Import Demo Data', 'langit' ), 'primary', 'submit', true ); ?>
			</form>
		</div>
	</div>
	<?php
}

/**
 * Execute demo content insertion.
 *
 * @return bool|WP_Error
 */
function langit_execute_demo_import() {
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$files = array(
		'product'     => 'products.json',
		'service'     => 'services.json',
		'project'     => 'projects.json',
		'client'      => 'clients.json',
		'faq'         => 'faq.json',
		'testimonial' => 'testimonials.json',
	);

	$demo_dir  = get_template_directory() . '/inc/demo';
	$theme_dir = get_template_directory();

	foreach ( $files as $post_type => $filename ) {
		$filepath = $demo_dir . '/' . $filename;
		if ( ! file_exists( $filepath ) ) {
			continue;
		}

		$raw_data = file_get_contents( $filepath );
		$data     = json_decode( $raw_data, true );
		if ( ! is_array( $data ) ) {
			continue;
		}

		foreach ( $data as $item ) {
			// Find post by title to avoid duplicating
			$existing = get_posts( array(
				'post_type'   => $post_type,
				'title'       => $item['title'],
				'post_status' => 'any',
				'numberposts' => 1,
			) );

			if ( $existing ) {
				$post_id = $existing[0]->ID;
			} else {
				$post_id = wp_insert_post( array(
					'post_title'   => $item['title'],
					'post_content' => $item['content'],
					'post_excerpt' => $item['excerpt'],
					'post_status'  => 'publish',
					'post_type'    => $post_type,
				) );

				if ( is_wp_error( $post_id ) ) {
					continue;
				}
			}

			// Taxonomies
			if ( isset( $item['taxonomies'] ) && is_array( $item['taxonomies'] ) ) {
				foreach ( $item['taxonomies'] as $tax => $terms ) {
					$term_ids = array();
					foreach ( $terms as $term ) {
						$term_obj = get_term_by( 'slug', $term['slug'], $tax );
						if ( ! $term_obj ) {
							$inserted = wp_insert_term( $term['name'], $tax, array( 'slug' => $term['slug'] ) );
							if ( ! is_wp_error( $inserted ) ) {
								$term_ids[] = $inserted['term_id'];
							}
						} else {
							$term_ids[] = $term_obj->term_id;
						}
					}
					wp_set_object_terms( $post_id, $term_ids, $tax );
				}
			}

			// Meta values
			if ( isset( $item['meta'] ) && is_array( $item['meta'] ) ) {
				foreach ( $item['meta'] as $meta_key => $meta_value ) {
					update_post_meta( $post_id, $meta_key, $meta_value );
				}
			}

			// Attachment image sideloading from assets
			if ( ! empty( $item['image_filename'] ) ) {
				$attachment_id = get_post_thumbnail_id( $post_id );
				if ( ! $attachment_id ) {
					$img_found = '';
					$folders   = array( 'products', 'services', 'projects', '' );
					foreach ( $folders as $folder ) {
						$test_path = $theme_dir . '/assets/images/' . ( $folder ? $folder . '/' : '' ) . $item['image_filename'];
						if ( file_exists( $test_path ) ) {
							$img_found = $test_path;
							break;
						}
					}

					if ( $img_found ) {
						$tmp_file = wp_upload_dir()['path'] . '/' . basename( $img_found );
						copy( $img_found, $tmp_file );

						$file_array = array(
							'name'     => basename( $tmp_file ),
							'tmp_name' => $tmp_file,
						);

						$attachment_id = media_handle_sideload( $file_array, $post_id );
						if ( ! is_wp_error( $attachment_id ) ) {
							set_post_thumbnail( $post_id, $attachment_id );
						}
					}
				}
			}
		}
	}

	return true;
}
