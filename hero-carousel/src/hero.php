<?php
/**
 * Homepage hero: renders every selected hero post, in saved order.
 * The first item renders active (server-side) for a fast LCP; JS progressively
 * enhances the rest into an autoplaying slideshow with functional dots.
 *
 * @var array{query?:WP_Query|null,is_preview?:bool} $args
 */

$hero_query = $args['query'] ?? pes_get_home_hero_slider_query();
$is_preview = ! empty( $args['is_preview'] );

if ( ! $hero_query || ! $hero_query->have_posts() ) {
	if ( $is_preview ) :
		?>
		<section class="pes-hero pes-hero--empty">
			<p><?php esc_html_e( 'Select hero stories to preview the homepage slideshow.', 'wordpress-engineering-samples' ); ?></p>
		</section>
		<?php
	endif;
	return;
}

$pes_hero_index       = 0;
$pes_hero_is_gradient = 'gradient' === get_field( 'slider_style', 'options' );
?>
<section class="pes-hero<?php echo $pes_hero_is_gradient ? ' pes-hero--gradient' : ''; ?>" data-pes-hero data-autoplay="5000">
	<div class="pes-hero__track" role="region" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Featured stories', 'wordpress-engineering-samples' ); ?>">
		<div class="pes-hero__items">
			<?php
			while ( $hero_query->have_posts() ) :
				$hero_query->the_post();
				$pes_hero_is_active   = 0 === $pes_hero_index;
				$pes_hero_image_attrs = array(
					'class'   => 'pes-hero__image',
					'loading' => $pes_hero_index < 3 ? 'eager' : 'lazy',
				);
				if ( $pes_hero_is_active || $pes_hero_index < 2 ) {
					$pes_hero_image_attrs['fetchpriority'] = 'high';
				}
				// Eager slides must not be rewritten by lazy-load plugins; otherwise the real image
				// may load only after the plugin's JavaScript runs.
				if ( $pes_hero_index < 3 ) {
					$pes_hero_image_attrs['class'] .= ' skip-lazy';
				}
				?>
			<article class="pes-hero__item<?php echo $pes_hero_is_active ? ' is-active' : ''; ?>" data-hero-index="<?php echo esc_attr( $pes_hero_index ); ?>" aria-hidden="<?php echo $pes_hero_is_active ? 'false' : 'true'; ?>"<?php echo $pes_hero_is_active ? '' : ' inert'; ?>>
				<a href="<?php the_permalink(); ?>" class="pes-hero__media">
					<?php
					$pes_hero_mobile_id = function_exists( 'get_field' ) ? (int) get_field( 'mobile_portrait_image' ) : 0;
					$pes_hero_has_thumb = has_post_thumbnail();

					if ( $pes_hero_mobile_id && $pes_hero_has_thumb ) :
						$pes_hero_mobile_url = wp_get_attachment_image_url( $pes_hero_mobile_id, 'pes-hero-mobile' );
						?>
					<picture>
						<?php if ( $pes_hero_mobile_url ) : ?>
						<source media="(max-width: 865px)" srcset="<?php echo esc_url( $pes_hero_mobile_url ); ?>">
						<?php endif; ?>
						<?php the_post_thumbnail( 'pes-hero', $pes_hero_image_attrs ); ?>
					</picture>
						<?php
					elseif ( $pes_hero_mobile_id ) :
						echo wp_get_attachment_image( $pes_hero_mobile_id, 'pes-hero-mobile', false, $pes_hero_image_attrs );
					elseif ( $pes_hero_has_thumb ) :
						the_post_thumbnail( 'pes-hero', $pes_hero_image_attrs );
					endif;
					?>
					<span class="pes-hero__scrim" aria-hidden="true"></span>
				</a>

				<div class="pes-hero__content">
					<?php
					if ( $pes_hero_is_gradient ) :
						$pes_hero_category = pes_get_post_display_category( get_the_ID() );
						if ( $pes_hero_category ) :
							?>
					<a href="<?php echo esc_url( get_category_link( $pes_hero_category['term_id'] ) ); ?>" class="pes-article-chip pes-article-chip--<?php echo esc_attr( $pes_hero_category['color_key'] ); ?>"><?php echo esc_html( $pes_hero_category['name'] ); ?></a>
							<?php
						endif;
					endif;
					?>
					<h2 class="pes-hero__title">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h2>
					<?php if ( $pes_hero_is_gradient ) : ?>
					<p class="pes-hero__meta"><?php echo esc_html_x( 'By', 'author byline', 'wordpress-engineering-samples' ); ?> <?php the_author(); ?> &bull; <?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></p>
					<?php endif; ?>
				</div>
			</article>
			<?php
			++$pes_hero_index;
			endwhile;
			?>
		</div>

		<?php if ( $hero_query->post_count > 1 ) : ?>
		<div class="pes-hero__dots" role="tablist" aria-label="<?php esc_attr_e( 'Slide navigation', 'wordpress-engineering-samples' ); ?>">
			<?php for ( $i = 0; $i < $hero_query->post_count; $i++ ) : ?>
				<button type="button" class="pes-hero__dot<?php echo 0 === $i ? ' pes-hero__dot--active' : ''; ?>" data-hero-index="<?php echo esc_attr( $i ); ?>" role="tab" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-current="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Show slide %d', 'wordpress-engineering-samples' ), $i + 1 ) ); ?>"></button>
			<?php endfor; ?>
		</div>
		<button type="button" class="pes-hero__autoplay" data-pause-label="<?php esc_attr_e( 'Pause slideshow', 'wordpress-engineering-samples' ); ?>" data-resume-label="<?php esc_attr_e( 'Resume slideshow', 'wordpress-engineering-samples' ); ?>" data-reduced-motion-label="<?php esc_attr_e( 'Autoplay unavailable with reduced motion', 'wordpress-engineering-samples' ); ?>" aria-label="<?php esc_attr_e( 'Pause slideshow', 'wordpress-engineering-samples' ); ?>">
			<?php esc_html_e( 'Pause slideshow', 'wordpress-engineering-samples' ); ?>
		</button>
		<?php endif; ?>

		<div class="pes-hero__live screen-reader-text" aria-live="polite" aria-atomic="true"></div>
	</div>
</section>
<?php
wp_reset_postdata();
