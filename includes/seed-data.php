<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Populate initial categories and starter FAQs once on first activation.
 */
function faq4u_seed_initial_content(): void {
	if ( get_option( 'faq4u_seeded_v1' ) ) {
		return;
	}

	$categories = array(
		'regional'    => array(
			'name'        => 'Regional',
			'description' => 'Geographic scope, bounding-box coordinates, and crisis-zone selection criteria.',
		),
		'terminology' => array(
			'name'        => 'Terminology',
			'description' => 'Definitions of scientific units, satellite sensors, and atmospheric flux metrics.',
		),
		'resources'   => array(
			'name'        => 'Resources',
			'description' => 'Open-data downloads, upstream NASA/NOAA archives, and academic citation formats.',
		),
		'methodology' => array(
			'name'        => 'Methodology & Data',
			'description' => 'Monthly ingestion pipelines, baseline normalization, and data verification standards.',
		),
	);

	$term_ids = array();
	foreach ( $categories as $slug => $meta ) {
		$existing = term_exists( $slug, 'faq4u_category' );
		if ( $existing && is_array( $existing ) ) {
			$term_ids[ $slug ] = (int) $existing['term_id'];
		} else {
			$inserted = wp_insert_term(
				$meta['name'],
				'faq4u_category',
				array(
					'slug'        => $slug,
					'description' => $meta['description'],
				)
			);
			if ( ! is_wp_error( $inserted ) ) {
				$term_ids[ $slug ] = (int) $inserted['term_id'];
			}
		}
	}

	$starter_faqs = array(
		// Regional (3 items)
		array(
			'cat'      => 'regional',
			'order'    => 1,
			'question' => 'Why does DegradationIndex.org track specific hotspot regions instead of global averages?',
			'answer'   => '<p>Global averages often mask acute, localized environmental tipping points. By isolating high-impact crisis zones—such as the <strong>Permian Basin</strong> (USA), <strong>Mato Grosso</strong> (Brazil), <strong>Riau Province</strong> (Indonesia), and <strong>Shanxi Province</strong> (China)—researchers and journalists can observe primary degradation drivers directly at their source.</p>',
		),
		array(
			'cat'      => 'regional',
			'order'    => 2,
			'question' => 'How are geographic Bounding Boxes (BBOX) defined for each tracked region?',
			'answer'   => '<p>Every hotspot is anchored to a fixed four-coordinate bounding box formatted as <code>[minLon, minLat, maxLon, maxLat]</code> in WGS84 decimal degrees. Using immutable spatial boundaries ensures that month-over-month comparisons query the exact same geographic footprint without boundary drift.</p>',
		),
		array(
			'cat'      => 'regional',
			'order'    => 3,
			'question' => 'Can new crisis zones or urban emission hubs be nominated for inclusion?',
			'answer'   => '<p>Yes. Candidate regions must exhibit measurable, recurring anthropogenic anomalies and have continuous coverage from at least one public satellite archive (such as NASA EMIT, MODIS, or the US Greenhouse Gas Center STAC catalog).</p>',
		),

		// Terminology (3 items)
		array(
			'cat'      => 'terminology',
			'order'    => 1,
			'question' => 'What do units like "kt CH4 / mo" and "ppb CH4 anomaly" mean?',
			'answer'   => '<p><strong>kt CH4 / mo</strong> stands for kilotons (1,000 metric tons) of methane emitted per month within a monitored bounding box. <strong>ppb CH4 anomaly</strong> measures parts-per-billion atmospheric methane concentration enhancements above the regional background baseline.</p>',
		),
		array(
			'cat'      => 'terminology',
			'order'    => 2,
			'question' => 'What is a STAC API and how does this site use it?',
			'answer'   => '<p><strong>STAC</strong> (SpatioTemporal Asset Catalog) is an open specification that standardizes how geospatial satellite imagery and raster datasets are indexed. Our automated backend queries the US Greenhouse Gas Center STAC API to retrieve calibrated observation granules for specific bounding boxes and date windows.</p>',
		),
		array(
			'cat'      => 'terminology',
			'order'    => 3,
			'question' => 'How is the 30-Day Delta (Δ) percentage calculated?',
			'answer'   => '<p>The <strong>30-Day Δ</strong> represents the percentage change between the current monthly snapshot and the prior 30-day reporting period for that exact bounding box. Positive values (<code>+</code>) indicate intensifying emissions or land-cover loss, while negative values (<code>-</code>) indicate a reduction relative to the previous cycle.</p>',
		),

		// Resources (3 items)
		array(
			'cat'      => 'resources',
			'order'    => 1,
			'question' => 'Where can I download the raw JSON dataset powering the homepage index?',
			'answer'   => '<p>You can download our normalized machine-readable snapshot directly from the homepage telemetry bar using the <strong>Download Raw JSON</strong> button, or access it programmatically at <code>/wp-content/uploads/degradation-index/top_cities_degradation.json</code> with zero API keys or rate limits.</p>',
		),
		array(
			'cat'      => 'resources',
			'order'    => 2,
			'question' => 'Which primary scientific archives supply the underlying satellite telemetry?',
			'answer'   => '<p>All figures are derived from public, peer-reviewed Earth observation archives, including <strong>NASA EMIT</strong> (Imaging Spectrometer), <strong>NASA MODIS</strong> (Terra/Aqua Land Cover), the <strong>US Greenhouse Gas Center</strong>, and <strong>ODIAC / Vulcan</strong> fossil-fuel CO<sub>2</sub> inventories. Every row in our index links directly to its upstream catalog record.</p>',
		),
		array(
			'cat'      => 'resources',
			'order'    => 3,
			'question' => 'How should journalists or researchers cite DegradationIndex.org?',
			'answer'   => '<p>Our compiled index snapshots are released under <strong>CC BY 4.0</strong>. When citing figures, please reference both DegradationIndex.org (including the UTC snapshot timestamp) and the primary upstream sensor archive listed in the row\'s <em>Inspect</em> provenance drawer.</p>',
		),

		// Methodology & Data (3 items)
		array(
			'cat'      => 'methodology',
			'order'    => 1,
			'question' => 'How often are the metrics on DegradationIndex.org updated?',
			'answer'   => '<p>Our automated ingestion pipeline runs once per month on the <strong>1st of every month at 00:00 UTC</strong>. Pre-computing static JSON snapshots ensures sub-second page load performance while aligning with satellite validation and Level-3 product release cycles.</p>',
		),
		array(
			'cat'      => 'methodology',
			'order'    => 2,
			'question' => 'Why does the site use static JSON snapshots instead of live interactive GIS maps?',
			'answer'   => '<p>Heavy WebGL map interfaces consume megabytes of bandwidth and delay access to underlying numbers. By serving server-rendered semantic HTML tables backed by flat JSON snapshots, researchers can filter, sort, and verify exact metrics immediately on any connection.</p>',
		),
		array(
			'cat'      => 'methodology',
			'order'    => 3,
			'question' => 'How are cloud cover and sensor gaps handled during monthly data extraction?',
			'answer'   => '<p>During monthly aggregation, pixels flagged with high cloud opacity or instrument quality warnings in the upstream QA bands are masked out before spatial averaging. If valid observations fall below coverage thresholds for a given cycle, the previous validated baseline is retained and noted in the provenance drawer.</p>',
		),
	);

	foreach ( $starter_faqs as $item ) {
		$cat_slug = $item['cat'];
		if ( empty( $term_ids[ $cat_slug ] ) ) {
			continue;
		}

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'faq4u_item',
				'post_title'   => $item['question'],
				'post_content' => $item['answer'],
				'post_status'  => 'publish',
				'menu_order'   => $item['order'],
			)
		);

		if ( $post_id && ! is_wp_error( $post_id ) ) {
			wp_set_object_terms( $post_id, array( $term_ids[ $cat_slug ] ), 'faq4u_category' );
		}
	}

	update_option( 'faq4u_seeded_v1', 1 );
}