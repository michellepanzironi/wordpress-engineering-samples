<?php
/**
 * Renders the compact Featured Stories homepage article list.
 *
 * Expects either:
 * - $args = [ 'row' => array, 'per_page_default' => int ] (legacy ACF row), or
 * - $args = [ 'query' => WP_Query, 'title' => string, 'more_link' => string|false, 'more_label' => string ]
 *   (e.g. from the portfolio/curated-content block).
 */

$row              = $args['row'] ?? null;
$per_page_default = $args['per_page_default'] ?? 12;
$query            = $args['query'] ?? null;
$layout           = $args['layout'] ?? 'two-column-list';

if ( $query instanceof WP_Query ) {
	$presentation = array(
		'title'      => $args['title'] ?? '',
		'more_link'  => $args['more_link'] ?? false,
		'more_label' => $args['more_label'] ?? 'Explore All',
	);
} elseif ( $row ) {
	$presentation              = pes_get_article_row_presentation( $row );
	$presentation['more_label'] = 'Explore All';
	$query                      = new WP_Query( pes_build_article_row_query_args( $row, $per_page_default ) );
} else {
	return;
}

if ( ! $query->have_posts() ) {
	wp_reset_postdata();
	return;
}

if ( 'text-list' === $layout ) :
	?>
	<section class="pes-learn pes-curated-content pes-curated-content--text-list">
		<header class="pes-learn__header">
			<h2 class="pes-learn__title"><?php echo esc_html( $presentation['title'] ); ?></h2>
			<?php if ( $presentation['more_link'] ) : ?>
				<a href="<?php echo esc_url( $presentation['more_link'] ); ?>" class="pes-learn__more pes-explore-all"><span><?php echo esc_html( $presentation['more_label'] ); ?></span></a>
			<?php endif; ?>
		</header>

		<div class="pes-learn__items">
			<?php while ( $query->have_posts() ) : ?>
				<?php $query->the_post(); ?>
				<article class="pes-learn__item" id="post-<?php echo esc_attr( (string) get_the_ID() ); ?>">
					<h3 class="pes-learn__article-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<p class="pes-learn__meta">
						<span class="pes-learn__author">By <?php the_author(); ?></span>
						<span class="pes-learn__date"><?php echo esc_html( get_the_date() ); ?></span>
					</p>
				</article>
			<?php endwhile; ?>
			<?php wp_reset_postdata(); ?>
		</div>
	</section>
	<?php
	return;
endif;
$group_items = ! empty( $args['group_items'] ) && $query->post_count > 6;
$item_index  = 0;
?>
<section class="pes-compact-list pes-curated-content">
	<header class="pes-compact-list__header">
		<h2 class="pes-compact-list__title"><?php echo esc_html( $presentation['title'] ); ?></h2>
		<?php if ( $presentation['more_link'] ) : ?>
			<a href="<?php echo esc_url( $presentation['more_link'] ); ?>" class="pes-compact-list__more pes-explore-all"><span><?php echo esc_html( $presentation['more_label'] ); ?></span></a>
		<?php endif; ?>
	</header>


	<div class="pes-compact-list__items<?php echo $group_items ? ' pes-compact-list__items--grouped' : ''; ?>">
		<?php while ( $query->have_posts() ) : ?>
			<?php $query->the_post(); ?>
			<?php if ( $group_items && 0 === $item_index % 6 ) : ?>
				<div class="pes-compact-list__group">
			<?php endif; ?>
			<article class="pes-compact-list__item" id="post-<?php echo esc_attr( (string) get_the_ID() ); ?>">
				<div class="pes-compact-list__copy">
					<h3 class="pes-compact-list__article-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<p class="pes-compact-list__meta">
						<span class="pes-compact-list__author">By <?php the_author(); ?></span>
						<span class="pes-compact-list__date"><?php echo esc_html( get_the_date() ); ?> <span aria-hidden="true">&bull;</span> <?php echo esc_html( sprintf( _n( '%s comment', '%s comments', get_comments_number(), 'wordpress-engineering-samples' ), number_format_i18n( get_comments_number() ) ) ); ?></span>
					</p>
				</div>
				<a href="<?php the_permalink(); ?>" class="pes-compact-list__media">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'pes-compact', array( 'class' => 'pes-compact-list__image' ) ); ?>
					<?php endif; ?>
				</a>
			</article>
			<?php ++$item_index; ?>
			<?php if ( $group_items && ( 0 === $item_index % 6 || $item_index === $query->post_count ) ) : ?>
				</div>
			<?php endif; ?>
		<?php endwhile; ?>
		<?php wp_reset_postdata(); ?>
	</div>
</section>