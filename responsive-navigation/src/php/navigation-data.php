<?php
/**
 * Navigation query and data helpers.
 */

/**
 * Resolve a category menu item (plus its CTA child) into a pes-mega-menu section.
 *
 * The CTA is the first nested custom-link child with a label and URL; it is
 * null when none is configured. Returns null when the item is not a valid
 * category link.
 *
 * @param WP_Post   $item  Top-level category menu item.
 * @param WP_Post[] $items All items of the menu.
 * @return array{title:string,url:string,category_id:int,cta:?array{label:string,url:string}}|null
 */
function pes_get_menu_category_section( $item, array $items ) {
	$category_id = (int) $item->object_id;

	if ( 'taxonomy' !== $item->type || 'category' !== $item->object || $category_id < 1 || '' === trim( $item->title ) ) {
		return null;
	}

	$term = get_term( $category_id, 'category' );
	if ( ! $term || is_wp_error( $term ) ) {
		return null;
	}

	$cta = null;
	foreach ( $items as $child ) {
		if ( (int) $item->ID === (int) $child->menu_item_parent && 'custom' === $child->type && '' !== trim( $child->title ) && '' !== trim( $child->url ) ) {
			$cta = array(
				'label' => $child->title,
				'url'   => $child->url,
			);
			break;
		}
	}

	return array(
		'title'       => $item->title,
		'url'         => $item->url,
		'category_id' => $category_id,
		'cta'         => $cta,
	);
}

/**
 * Get the top-level items of the menu assigned to a theme location.
 *
 * @param string $location Registered menu location.
 * @return array{top:WP_Post[],items:WP_Post[]}
 */
function pes_get_location_menu_items( $location ) {
	$result    = array(
		'top'   => array(),
		'items' => array(),
	);
	$locations = get_nav_menu_locations();

	if ( empty( $locations[ $location ] ) ) {
		return $result;
	}

	$items = wp_get_nav_menu_items( $locations[ $location ] );

	if ( ! is_array( $items ) ) {
		return $result;
	}

	$result['items'] = $items;
	foreach ( $items as $item ) {
		if ( 0 === (int) $item->menu_item_parent ) {
			$result['top'][] = $item;
		}
	}

	return $result;
}
/**
 * Whether a menu item URL is a real destination (nonempty and not `#`).
 *
 * @param string $url Menu item URL.
 * @return bool
 */
function pes_is_meaningful_menu_url( $url ) {
	$url = trim( (string) $url );

	return '' !== $url && '#' !== $url;
}

/**
 * Get the header navigation items from the `primary` menu location.
 *
 * Each top-level item has one structural child Custom Link whose URL fragment
 * (`#events`, `#editorial`) identifies the
 * pes-mega-menu panel. The child never renders. Invalid and duplicate panels are
 * skipped. A URL that is empty or `#` is returned as an empty string.
 *
 * @return array<int,array{panel:string,label:string,url:string}>
 */
function pes_get_primary_navigation_items() {
	$valid_panels = array( 'events', 'editorial' );
	$menu         = pes_get_location_menu_items( 'primary' );
	$result       = array();
	$seen         = array();

	foreach ( $menu['top'] as $parent ) {
		$panel = '';

		foreach ( $menu['items'] as $child ) {
			if ( (int) $child->menu_item_parent !== (int) $parent->ID ) {
				continue;
			}

			$fragment = wp_parse_url( trim( (string) $child->url ), PHP_URL_FRAGMENT );
			$panel    = is_string( $fragment ) ? $fragment : '';
			break;
		}

		if ( ! in_array( $panel, $valid_panels, true ) || isset( $seen[ $panel ] ) ) {
			continue;
		}

		$seen[ $panel ] = true;
		$result[]       = array(
			'panel' => $panel,
			'label' => wp_strip_all_tags( $parent->title ),
			'url'   => pes_is_meaningful_menu_url( $parent->url ) ? trim( $parent->url ) : '',
		);
	}

	return $result;
}
/**
 * Get the configured Events pes-mega-menu sections from the `events` menu location.
 *
 * Each section is resolved independently; an invalid or missing one is null
 * and the others are kept.
 *
 * - coverage / results: the first and second top-level category items.
 * - performances: the third top-level item (heading); its last child is the
 *   CTA and the preceding children are links.
 *
 * @return array{coverage:?array,results:?array,performances:?array}
 */
function pes_get_events_menu_sections() {
	static $sections = null;

	if ( null !== $sections ) {
		return $sections;
	}

	$menu     = pes_get_location_menu_items( 'events' );
	$sections = array(
		'coverage'     => isset( $menu['top'][0] ) ? pes_get_menu_category_section( $menu['top'][0], $menu['items'] ) : null,
		'results'      => isset( $menu['top'][1] ) ? pes_get_menu_category_section( $menu['top'][1], $menu['items'] ) : null,
		'performances' => null,
	);

	$parent = $menu['top'][2] ?? null;

	if ( $parent && '' !== trim( $parent->title ) ) {
		$children = array_values(
			array_filter(
				$menu['items'],
				static function ( $child ) use ( $parent ) {
					return (int) $parent->ID === (int) $child->menu_item_parent;
				}
			)
		);
		$cta_item = array_pop( $children );
		$links    = array();

		foreach ( $children as $child ) {
			if ( '' !== trim( $child->title ) && '' !== trim( $child->url ) ) {
				$links[] = array(
					'label' => $child->title,
					'url'   => $child->url,
				);
			}
		}

		if ( $links ) {
			$has_cta                  = $cta_item && '' !== trim( $cta_item->title ) && '' !== trim( $cta_item->url );
			$sections['performances'] = array(
				'title' => $parent->title,
				'items' => $links,
				'cta'   => $has_cta ? array(
					'label' => $cta_item->title,
					'url'   => $cta_item->url,
				) : null,
			);
		}
	}

	return $sections;
}

/**
 * Get published posts for a Events pes-mega-menu category, newest first.
 *
 * @param int $limit       Number of posts to retrieve.
 * @param int $category_id Category term ID.
 * @return WP_Query
 */
function pes_get_events_category_query( $limit, $category_id ) {
	$args = pes_article_row_query_defaults();

	$args['posts_per_page'] = $limit;
	$args['orderby']        = 'date';
	$args['order']          = 'DESC';
	$args['tax_query']      = array(
		array(
			'taxonomy' => 'category',
			'field'    => 'term_id',
			'terms'    => absint( $category_id ),
		),
	);

	return new WP_Query( $args );
}

/**
 * Normalize posts into the label/url/image shape the Events
 * template expects.
 *
 * @param WP_Query $query Query with the posts to normalize.
 * @return array<int,array{post_id:int,label:string,url:string,image:string}>
 */
function pes_normalize_events_posts( WP_Query $query ) {
	$items = array();

	foreach ( $query->posts as $post ) {
		$items[] = array(
			'post_id' => $post->ID,
			'label'   => get_the_title( $post ),
			'url'     => get_permalink( $post ),
			'image'   => get_the_post_thumbnail_url( $post, 'pes-navigation-card' ) ?: '',
		);
	}

	return $items;
}

/**
 * Get normalized recent posts for a Events category section.
 *
 * @param int $category_id Category term ID.
 * @param int $limit       Number of posts to retrieve.
 * @return array
 */
function pes_get_events_section_posts( $category_id, $limit ) {
	return pes_normalize_events_posts( pes_get_events_category_query( $limit, $category_id ) );
}

/**
 * Get Events navigation data.
 *
 * Supports multiple states: default (no live events), one live event, multiple live events.
 *
 * @return array Events data structure
 */
function pes_get_events_navigation_data() {
	$event_data   = function_exists( 'pes_get_events_data' ) ? pes_get_events_data() : array();
	$event_state  = $event_data['primary'] ?? array( 'state' => 'none' );
	$is_active   = in_array( $event_state['state'] ?? 'none', array( 'upcoming', 'live' ), true );
	$live_events = array();

	foreach ( $event_data['live_events'] ?? array() as $live_event ) {
		$live_post_id = (int) $live_event['post_id'];
		$event_title  = ! empty( $live_event['event_name'] ) ? $live_event['event_name'] : get_the_title( $live_post_id );
		$live_events[] = array(
			'post_id'      => $live_post_id,
			'title'        => $event_title,
			'url'          => $live_event['post_url'] ?? '',
			'image'        => $live_event['image_url'] ?? '',
			'banner_label' => $event_title,
		);
	}

	// Menu-driven sections are only present when configured; Happening Now never depends on them.
	$sections     = pes_get_events_menu_sections();
	$headings     = array();
	$heading_urls = array();
	$ctas         = array();
	$coverage     = array();
	$results      = array();
	$performances = array();

	if ( $sections['coverage'] ) {
		$headings['live_coverage']     = $sections['coverage']['title'];
		$heading_urls['live_coverage'] = $sections['coverage']['url'];
		$coverage                      = pes_get_events_section_posts( $sections['coverage']['category_id'], 3 );

		if ( $sections['coverage']['cta'] ) {
			$ctas['all_events'] = $sections['coverage']['cta'];
		}
	}

	if ( $sections['results'] ) {
		$headings['results']     = $sections['results']['title'];
		$heading_urls['results'] = $sections['results']['url'];
		$results                 = pes_get_events_section_posts( $sections['results']['category_id'], 4 );

		if ( $sections['results']['cta'] ) {
			$ctas['all_coverage'] = $sections['results']['cta'];
		}
	}

	if ( $sections['performances'] ) {
		$headings['performances'] = $sections['performances']['title'];
		$performances             = $sections['performances']['items'];

		if ( $sections['performances']['cta'] ) {
			$ctas['all_performances'] = $sections['performances']['cta'];
		}
	}

	return array(
		'state'                => $is_active ? $event_state['state'] : 'default',
		'active'               => $is_active,
		'event_state'           => $event_state,
		'live_events'          => $live_events,
		'headings'             => $headings,
		'heading_urls'         => $heading_urls,
		'recent_live_coverage' => $coverage,
		'recent_results'       => $results,
		'other_performances'   => $performances,
		'ctas'                 => $ctas,
	);
}
/**
 * Get Editorial navigation data from the menu assigned to the `editorial` location.
 *
 * The direct children of the first top-level item are the cards, in menu
 * order; the last top-level item is the footer CTA. Post items add a featured
 * image and author byline. Category items add a category featured image (or
 * latest article image) and parse author from title. Returns an empty array
 * when the menu is unassigned or empty.
 *
 * @return array{items:array,cta:array{label:string,url:string}}|array
 */
function pes_get_editorial_navigation_data() {
	// Check cache first
	$cache_key = defined( 'CACHE_ENV' ) ? CACHE_ENV . 'editorial_nav_data' : 'editorial_nav_data';
	$cached    = wp_cache_get( $cache_key );

	if ( false !== $cached ) {
		return $cached;
	}

	$menu = pes_get_location_menu_items( 'editorial' );

	if ( empty( $menu['top'] ) ) {
		return array();
	}

	$top    = $menu['top'];
	$parent = $top[0];
	$cta    = count( $top ) > 1 ? array_pop( $top ) : null;

	$items = array();
	foreach ( $menu['items'] as $item ) {
		if ( (int) $parent->ID !== (int) $item->menu_item_parent ) {
			continue;
		}

		$card = array(
			'title'  => $item->title,
			'author' => '',
			'url'    => $item->url,
			'image'  => '',
		);

		$category_id = null;

		// Handle individual post items
		if ( 'post_type' === $item->type && 'post' === $item->object ) {
			$post = get_post( (int) $item->object_id );

			if ( $post ) {
				$name           = get_the_author_meta( 'display_name', $post->post_author );
				$card['author'] = '' !== trim( (string) $name ) ? 'by ' . $name : '';
				$card['image']  = get_the_post_thumbnail_url( $post, 'pes-navigation-card' ) ?: '';
			}
		}

		// Handle category items (direct category links)
		if ( 'taxonomy' === $item->type && 'category' === $item->object ) {
			$category_id = (int) $item->object_id;
		}

		// Handle custom links that might point to category pages
		if ( 'custom' === $item->type && ! empty( $item->url ) ) {
			// Extract slug from URL like /category/columns/column-name/
			// We want the LAST slug in the path (the specific category, not parent)
			if ( preg_match( '#/category/(.+?)/?$#', $item->url, $url_matches ) ) {
				// Get all slugs after /category/
				$path_parts = explode( '/', trim( $url_matches[1], '/' ) );
				// Use the last slug (the most specific category)
				$category_slug = end( $path_parts );
				$term = get_term_by( 'slug', $category_slug, 'category' );
				if ( $term && ! is_wp_error( $term ) ) {
					$category_id = $term->term_id;
				}
			}
		}

		// Process category data if we found a category ID
		if ( $category_id ) {
			$term = get_term( $category_id, 'category' );

			if ( $term && ! is_wp_error( $term ) ) {
				// Parse author from title if present (e.g., "Column Name by Author Name")
				if ( preg_match( '/\s+by\s+(.+)$/i', $item->title, $matches ) ) {
					$card['author'] = 'By ' . trim( $matches[1] );
					// Remove the "by Author" part from the title
					$card['title'] = trim( preg_replace( '/\s+by\s+.+$/i', '', $item->title ) );
				}

				// Try to get category featured image from ACF or similar
				$category_image = function_exists( 'get_field' ) ? get_field( 'featured_image', 'category_' . $category_id ) : false;

				if ( $category_image ) {
					// Handle ACF image field (could be array or URL)
					if ( is_array( $category_image ) ) {
						$card['image'] = $category_image['sizes']['pes-navigation-card'] ?? $category_image['url'] ?? '';
					} else {
						$card['image'] = $category_image;
					}
				}

				// Fallback: get latest article's featured image from category
				if ( empty( $card['image'] ) ) {
					$latest_post_args = array(
						'posts_per_page' => 1,
						'post_type'      => 'post',
						'post_status'    => 'publish',
						'orderby'        => 'date',
						'order'          => 'DESC',
						'tax_query'      => array(
							array(
								'taxonomy' => 'category',
								'field'    => 'term_id',
								'terms'    => $category_id,
							),
						),
					);

					$latest_posts = get_posts( $latest_post_args );
					if ( ! empty( $latest_posts ) ) {
						$card['image'] = get_the_post_thumbnail_url( $latest_posts[0], 'pes-navigation-card' ) ?: '';
					}
				}
			}
		}

		$items[] = $card;
	}

	$result = array(
		'items' => $items,
		'cta'   => $cta ? array(
			'label' => $cta->title,
			'url'   => $cta->url,
		) : array(),
	);

	// Cache the result for 1 hour
	$cache_ttl = defined( 'CACHE_TTL' ) ? CACHE_TTL : 3600;
	wp_cache_set( $cache_key, $result, '', $cache_ttl );

	return $result;
}

/**
 * Clear Editorial navigation cache when menu or posts are updated.
 */
function pes_clear_editorial_navigation_cache() {
	$cache_key = defined( 'CACHE_ENV' ) ? CACHE_ENV . 'editorial_nav_data' : 'editorial_nav_data';
	wp_cache_delete( $cache_key );
}
add_action( 'wp_update_nav_menu', 'pes_clear_editorial_navigation_cache' );
add_action( 'save_post', 'pes_clear_editorial_navigation_cache' );
add_action( 'delete_post', 'pes_clear_editorial_navigation_cache' );
