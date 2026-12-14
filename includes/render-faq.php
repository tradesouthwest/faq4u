<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shortcode: [faq4u]
 *
 * Attributes:
 * - category       (string) Comma-separated category slugs to display (default: all non-empty categories)
 * - order          (string) 'ASC' or 'DESC' by menu_order/title (default: 'ASC')
 * - search         (string) 'true' or 'false' to show live keyword filter (default: 'true')
 * - nav            (string) 'true' or 'false' to show category jump pills (default: 'true')
 * - expand_buttons (string) 'true' or 'false' to show Expand All / Collapse All buttons (default: 'true')
 * - schema         (string) 'true' or 'false' to inject FAQPage JSON-LD structured data (default: 'true')
 */
function faq4u_render_shortcode( $atts ): string {
	$atts = shortcode_atts(
		array(
			'category'       => '',
			'order'          => 'ASC',
			'search'         => 'true',
			'nav'            => 'true',
			'expand_buttons' => 'true',
			'schema'         => 'true',
		),
		$atts,
		'faq4u'
	);

	wp_enqueue_style( 'faq4u-styles' );
	wp_enqueue_script( 'faq4u-scripts' );

	$order          = ( 'DESC' === strtoupper( $atts['order'] ) ) ? 'DESC' : 'ASC';
	$show_search    = filter_var( $atts['search'], FILTER_VALIDATE_BOOLEAN );
	$show_nav       = filter_var( $atts['nav'], FILTER_VALIDATE_BOOLEAN );
	$show_expand    = filter_var( $atts['expand_buttons'], FILTER_VALIDATE_BOOLEAN );
	$include_schema = filter_var( $atts['schema'], FILTER_VALIDATE_BOOLEAN );

	$term_args = array(
		'taxonomy'   => 'faq4u_category',
		'hide_empty' => true,
		'orderby'    => 'name',
		'order'      => 'ASC',
	);

	// Support specific category slug(s) and preserve user-requested order if multiple slugs given
	$requested_slugs = array();
	if ( ! empty( $atts['category'] ) ) {
		$requested_slugs = array_filter( array_map( 'sanitize_title', explode( ',', $atts['category'] ) ) );
		if ( ! empty( $requested_slugs ) ) {
			$term_args['slug'] = $requested_slugs;
		}
	} else {
		// Preferred logical display order for core categories when showing all
		$preferred_order = array( 'regional', 'terminology', 'resources', 'methodology' );
		$requested_slugs = $preferred_order;
	}

	$terms = get_terms( $term_args );

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return '<div class="faq4u-notice">' . esc_html__( 'No FAQ items found for the selected category.', 'faq4u' ) . '</div>';
	}

	// Sort terms according to requested/preferred order while keeping any custom categories alphabetically after
	usort(
		$terms,
		function ( $a, $b ) use ( $requested_slugs ) {
			$pos_a = array_search( $a->slug, $requested_slugs, true );
			$pos_b = array_search( $b->slug, $requested_slugs, true );

			if ( false !== $pos_a && false !== $pos_b ) {
				return $pos_a <=> $pos_b;
			}
			if ( false !== $pos_a ) {
				return -1;
			}
			if ( false !== $pos_b ) {
				return 1;
			}
			return strcmp( $a->name, $b->name );
		}
	);

	$sections    = array();
	$schema_list = array();

	foreach ( $terms as $term ) {
		$query = new WP_Query(
			array(
				'post_type'      => 'faq4u_item',
				'post_status'    => 'publish',
				'posts_per_page' => 100,
				'orderby'        => array(
					'menu_order' => $order,
					'title'      => 'ASC',
				),
				'tax_query'      => array(    // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
					array(
						'taxonomy' => 'faq4u_category',
						'field'    => 'term_id',
						'terms'    => $term->term_id,
					),
				),
				'no_found_rows'  => true,
			)
		);

		if ( ! $query->have_posts() ) {
			continue;
		}

		$items = array();
		while ( $query->have_posts() ) {
			$query->the_post();
			$post_id   = get_the_ID();
			$question  = get_the_title();
			$raw_body  = get_the_content();
			$html_body = apply_filters( 'the_content', $raw_body );
			$anchor    = 'faq-' . sanitize_title( get_post_field( 'post_name', $post_id ) );

			$items[] = array(
				'id'       => $post_id,
				'anchor'   => $anchor,
				'question' => $question,
				'answer'   => $html_body,
				'search'   => strtolower( wp_strip_all_tags( $question . ' ' . $raw_body . ' ' . $term->name ) ),
			);

			if ( $include_schema ) {
				$schema_list[] = array(
					'@type'          => 'Question',
					'name'           => wp_strip_all_tags( $question ),
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => trim( wp_strip_all_tags( $html_body ) ),
					),
				);
			}
		}
		wp_reset_postdata();

		if ( ! empty( $items ) ) {
			$sections[] = array(
				'term'  => $term,
				'items' => $items,
			);
		}
	}

	if ( empty( $sections ) ) {
		return '<div class="faq4u-notice">' . esc_html__( 'No published FAQ questions are available yet.', 'faq4u' ) . '</div>';
	}

	$is_single_category = ( count( $sections ) === 1 );
	$instance_id        = wp_unique_id( 'faq4u-' );

	ob_start();
	?>
	<div class="faq4u-container" id="<?php echo esc_attr( $instance_id ); ?>">
		<?php if ( ( $show_nav && ! $is_single_category ) || $show_search || $show_expand ) : ?>
			<div class="faq4u-toolbar">
				<?php if ( $show_nav && ! $is_single_category ) : ?>
					<nav class="faq4u-cat-nav" aria-label="<?php esc_attr_e( 'FAQ Categories', 'faq4u' ); ?>">
						<button type="button" class="faq4u-cat-pill is-active" data-faq-cat="all">
							<?php esc_html_e( 'All Categories', 'faq4u' ); ?>
						</button>
						<?php foreach ( $sections as $sec ) : ?>
							<button
								type="button"
								class="faq4u-cat-pill"
								data-faq-cat="<?php echo esc_attr( $sec['term']->slug ); ?>"
							>
								<?php echo esc_html( $sec['term']->name ); ?>
								<span class="faq4u-pill-count"><?php echo esc_html( (string) count( $sec['items'] ) ); ?></span>
							</button>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>

				<div class="faq4u-utility-row">
					<?php if ( $show_search ) : ?>
						<div class="faq4u-search-wrap">
							<label for="<?php echo esc_attr( $instance_id ); ?>-search" class="screen-reader-text">
								<?php esc_html_e( 'Search FAQs', 'faq4u' ); ?>
							</label>
							<input
								type="search"
								id="<?php echo esc_attr( $instance_id ); ?>-search"
								class="faq4u-search-input"
								placeholder="<?php esc_attr_e( 'Search questions, sensors, or terms...', 'faq4u' ); ?>"
							/>
						</div>
					<?php endif; ?>

					<?php if ( $show_expand ) : ?>
						<div class="faq4u-bulk-actions">
							<button type="button" class="faq4u-text-btn" data-faq-action="expand-all">
								<?php esc_html_e( 'Expand All', 'faq4u' ); ?>
							</button>
							<span class="faq4u-sep" aria-hidden="true">/</span>
							<button type="button" class="faq4u-text-btn" data-faq-action="collapse-all">
								<?php esc_html_e( 'Collapse All', 'faq4u' ); ?>
							</button>
						</div>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>

		<div class="faq4u-sections">
			<?php foreach ( $sections as $sec ) : ?>
				<section
					class="faq4u-section"
					id="faq-section-<?php echo esc_attr( $sec['term']->slug ); ?>"
					data-section-cat="<?php echo esc_attr( $sec['term']->slug ); ?>"
					aria-labelledby="faq-heading-<?php echo esc_attr( $sec['term']->slug ); ?>"
				>
					<header class="faq4u-section-header">
						<div class="faq4u-section-title-row">
							<h2 class="faq4u-section-title" id="faq-heading-<?php echo esc_attr( $sec['term']->slug ); ?>">
								<?php echo esc_html( $sec['term']->name ); ?>
							</h2>
							<span class="faq4u-section-badge">
								<?php
								printf(
									/* translators: %d: number of questions */
									esc_html( _n( '%d Question', '%d Questions', count( $sec['items'] ), 'faq4u' ) ),
									count( $sec['items'] )
								);
								?>
							</span>
						</div>
						<?php if ( ! empty( $sec['term']->description ) ) : ?>
							<p class="faq4u-section-desc"><?php echo esc_html( $sec['term']->description ); ?></p>
						<?php endif; ?>
					</header>

					<div class="faq4u-accordion-list">
						<?php foreach ( $sec['items'] as $item ) : ?>
							<details
								class="faq4u-item"
								id="<?php echo esc_attr( $item['anchor'] ); ?>"
								data-search="<?php echo esc_attr( $item['search'] ); ?>"
							>
								<summary class="faq4u-question">
									<span class="faq4u-question-text"><?php echo esc_html( $item['question'] ); ?></span>
									<span class="faq4u-icon" aria-hidden="true"></span>
								</summary>
								<div class="faq4u-answer">
									<div class="faq4u-answer-inner">
										<?php echo $item['answer']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<div class="faq4u-answer-meta">
											<a
												href="#<?php echo esc_attr( $item['anchor'] ); ?>"
												class="faq4u-permalink"
												data-copy-link="<?php echo esc_attr( '#' . $item['anchor'] ); ?>"
												title="<?php esc_attr_e( 'Copy direct link to this question', 'faq4u' ); ?>"
											>
												# <?php esc_html_e( 'Copy link', 'faq4u' ); ?>
											</a>
										</div>
									</div>
								</div>
							</details>
						<?php endforeach; ?>
					</div>
				</section>
			<?php endforeach; ?>
		</div>

		<p class="faq4u-empty-state" hidden>
			<?php esc_html_e( 'No FAQ questions match your current filter or search term.', 'faq4u' ); ?>
		</p>

		<?php if ( $include_schema && ! empty( $schema_list ) ) : ?>
			<?php
			$schema_payload = array(
				'@context'   => 'https://schema.org',
				'@type'      => 'FAQPage',
				'mainEntity' => $schema_list,
			);
			?>
			<script type="application/ld+json"><?php echo wp_json_encode( $schema_payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
		<?php endif; ?>
	</div>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'faq4u', 'faq4u_render_shortcode' );