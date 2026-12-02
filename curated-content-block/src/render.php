<?php

/**
 * Normalize saved IDs and WordPress relationship values.
 *
 * @param array<int|WP_Post>|false|null $posts Selected posts.
 * @return int[]
 */
function pes_normalize_post_ids( $posts ) {
	if ( empty( $posts ) || ! is_array( $posts ) ) {
		return array();
	}

	$post_ids = array();
	foreach ( $posts as $post ) {
		$post_ids[] = $post instanceof WP_Post ? (int) $post->ID : (int) $post;
	}

	return array_values( array_filter( array_unique( $post_ids ) ) );
}

function pes_render_curated_content_block( $attributes ) {
	$number_of_posts = isset( $attributes['numberOfPosts'] ) ? max( 1, min( 12, (int) $attributes['numberOfPosts'] ) ) : 6;
	$content_source  = $attributes['contentSource'] ?? 'category';
	$more_link       = false;

	if ( 'category' === $content_source || 'popular' === $content_source ) {
		$category_id = ! empty( $attributes['category'] ) ? (int) $attributes['category'] : 0;
		if ( ! $category_id ) {
			return '';
		}

		$row = array(
			'how_do_you_want_to_show_articles' => 'category',
			'select_category'                  => $category_id,
			'how_many_show_category'           => $number_of_posts,
		);
		$query_args = pes_build_article_row_query_args( $row, $number_of_posts );
		if ( 'category' === $content_source ) {
			unset( $query_args['category__in'] );
			$query_args['cat'] = $category_id;
		}
		$more_link = get_category_link( $category_id );
	} elseif ( 'tag' === $content_source ) {
		$tag_id = ! empty( $attributes['tag'] ) ? (int) $attributes['tag'] : 0;
		if ( ! $tag_id ) {
			return '';
		}

		$row = array(
			'how_do_you_want_to_show_articles' => 'taxonomy',
			'select_tag'                       => $tag_id,
			'how_many_show_tag'                => $number_of_posts,
		);
		$query_args = pes_build_article_row_query_args( $row, $number_of_posts );
		$more_link = get_tag_link( $tag_id );
	} elseif ( 'manual' === $content_source ) {
		$post_ids = pes_normalize_post_ids( $attributes['manualPosts'] ?? array() );
		if ( ! $post_ids ) {
			return '';
		}

		$query_args = array_merge(
			pes_article_row_query_defaults(),
			array(
				'post__in'            => $post_ids,
				'orderby'             => 'post__in',
				'posts_per_page'      => $number_of_posts,
				'ignore_sticky_posts' => true,
			)
		);
	} else {
		return '';
	}

	$query = new WP_Query( $query_args );

	$args = array(
		'query'       => $query,
		'title'       => $attributes['title'] ?? 'Featured Stories',
		'more_link'   => ! empty( $attributes['exploreAllUrl'] ) ? $attributes['exploreAllUrl'] : $more_link,
		'more_label'  => $attributes['exploreAllLabel'] ?? 'Explore All',
		'layout'      => $attributes['layout'] ?? 'two-column-list',
		'group_items' => true,
	);
	ob_start();
	include __DIR__ . '/template.php';
	return ob_get_clean();
}

