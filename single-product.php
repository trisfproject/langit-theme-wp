<?php
/**
 * Single product template.
 *
 * @package Langit
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		$langit_product_spec = get_post_meta( get_the_ID(), 'langit_product_spec', true );
		$langit_terms        = get_the_terms( get_the_ID(), 'product_category' );
		
		// Query related products from same category
		$langit_tax_query = array();
		if ( ! is_wp_error( $langit_terms ) && ! empty( $langit_terms ) ) {
			$langit_tax_query = array(
				array(
					'taxonomy' => 'product_category',
					'field'    => 'term_id',
					'terms'    => wp_list_pluck( $langit_terms, 'term_id' ),
				),
			);
		}

		$langit_related_products = new WP_Query(
			array(
				'post_type'              => 'product',
				'post_status'            => 'publish',
				'posts_per_page'         => 3,
				'post__not_in'           => array( get_the_ID() ),
				'tax_query'              => $langit_tax_query,
				'orderby'                => 'rand',
				'no_found_rows'          => true,
				'update_post_meta_cache' => true,
				'update_post_term_cache' => true,
			)
		);
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> itemscope itemtype="https://schema.org/Product">
			<header class="page-hero single-hero">
				<div class="container page-hero__content single-hero__content stack">
					<div class="single-hero__meta-row">
						<span class="single-hero__breadcrumb-eyebrow"><?php esc_html_e( 'PRODUCT', 'langit' ); ?></span>
						<?php if ( ! is_wp_error( $langit_terms ) && ! empty( $langit_terms ) ) : ?>
							<span class="single-hero__breadcrumb-separator">&gt;</span>
							<span class="single-hero__breadcrumb-category">
								<?php
								$langit_term_links = array();
								foreach ( $langit_terms as $langit_term ) {
									$langit_term_links[] = sprintf(
										'<a href="%1$s" rel="tag">%2$s</a>',
										esc_url( get_term_link( $langit_term ) ),
										esc_html( $langit_term->name )
									);
								}
								echo wp_kses_post( implode( ', ', $langit_term_links ) );
								?>
							</span>
						<?php endif; ?>
					</div>
					<?php the_title( '<h1 class="entry-title" itemprop="name">', '</h1>' ); ?>
					<?php if ( has_excerpt() ) : ?>
						<p class="lede" itemprop="description"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</div>
			</header>

			<div class="container single-service-grid has-image">
				<div class="single-service-grid__image">
					<figure class="single-featured-image">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'langit-social', array_merge( langit_featured_image_attrs( true ), array( 'itemprop' => 'image' ) ) ); ?>
						<?php else : ?>
							<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/products/default-product.webp' ); ?>" alt="<?php the_title_attribute(); ?>" itemprop="image" class="attachment-langit-social size-langit-social">
						<?php endif; ?>
					</figure>
				</div>

				<div class="single-service-grid__content stack" itemprop="offers" itemscope itemtype="https://schema.org/Offer">
					<?php if ( ! empty( $langit_product_spec ) ) : ?>
						<div class="product-spec-badge-wrapper">
							<span class="product-card__badge spec-badge"><?php echo esc_html( $langit_product_spec ); ?></span>
						</div>
					<?php endif; ?>

					<div class="entry-content stack" itemprop="description">
						<?php
						the_content();
						?>
					</div>

					<div class="single-service-actions">
						<?php
						langit_button(
							array(
								'url'              => home_url( '/contact/' ),
								'label'            => esc_html__( 'Consult via WhatsApp', 'langit' ),
								'variant'          => 'primary',
								'whatsapp_context' => 'product_inquiry',
								'service_name'     => get_the_title(),
							)
						);
						?>
					</div>
				</div>
			</div>

			<?php if ( $langit_related_products->have_posts() ) : ?>
				<section class="section section--surface related-posts">
					<div class="container stack">
						<h2 class="section-title text-center"><?php esc_html_e( 'Related Products', 'langit' ); ?></h2>
						<div class="products-grid">
							<?php
							while ( $langit_related_products->have_posts() ) :
								$langit_related_products->the_post();
								$p_spec = get_post_meta( get_the_ID(), 'langit_product_spec', true );
								?>
								<article class="card post-card product-card">
									<div class="product-card__media">
										<a href="<?php the_permalink(); ?>">
											<?php if ( has_post_thumbnail() ) : ?>
												<?php the_post_thumbnail( 'medium' ); ?>
											<?php else : ?>
												<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/products/default-product.webp' ); ?>" alt="<?php the_title_attribute(); ?>">
											<?php endif; ?>
										</a>
									</div>
									<header class="product-card__header">
										<?php if ( ! empty( $p_spec ) ) : ?>
											<div class="product-card__badge"><?php echo esc_html( $p_spec ); ?></div>
										<?php endif; ?>
										<h3 class="product-card__title">
											<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
										</h3>
									</header>
									<div class="entry-summary product-card__summary">
										<p><?php echo esc_html( get_the_excerpt() ); ?></p>
									</div>
									<div class="product-card__actions">
										<?php
										langit_button(
											array(
												'url'              => home_url( '/contact/' ),
												'label'            => esc_html__( 'Consult via WhatsApp', 'langit' ),
												'variant'          => 'primary',
												'whatsapp_context' => 'product_inquiry',
												'service_name'     => get_the_title(),
											)
										);
										?>
									</div>
								</article>
								<?php
							endwhile;
							wp_reset_postdata();
							?>
						</div>
					</div>
				</section>
			<?php endif; ?>
		</article>
		<?php
	endwhile;
	?>
</main>

<?php
get_footer();
