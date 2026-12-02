<?php
/**
 * Events pes-mega-menu panel template.
 *
 * Renders Events content with support for:
 * - Default state (no live events)
 * - One live event state
 * - Multiple live events state
 *
 * @package wordpress-engineering-samples
 */

$data = pes_get_events_navigation_data();

$is_live       = 'live' === $data['state'];
$live_events   = array_slice( $data['live_events'] ?? array(), 0, 2 ); // desktop shows 2 cards max
$live_event_count = count( $live_events );
$live_coverage = $data['recent_live_coverage'] ?? array();
$results       = $data['recent_results'] ?? array();
$performances  = $data['other_performances'] ?? array();
$ctas          = $data['ctas'] ?? array();
$headings      = $data['headings'] ?? array();
$heading_urls = $data['heading_urls'] ?? array();
?>

<div class="pes-mega-menu__events-section pes-mega-menu__events-section--<?php echo $is_live ? 'live' : 'default'; ?><?php echo $is_live ? ' pes-mega-menu__events-section--live-' . esc_attr( min( $live_event_count, 2 ) ) : ''; ?>">
	<?php if ( $is_live ) : ?>
		<!-- HAPPENING NOW: Featured live event cards -->
		<div class="pes-mega-menu__events-group pes-mega-menu__events-group--happening-now">
			<h3 class="pes-mega-menu__events-group-title"><span class="pes-mega-menu__live-dot"></span>Happening Now</h3>
			<div class="pes-mega-menu__live-events">
				<?php foreach ( $live_events as $event ) : ?>
					<div class="pes-mega-menu__live-event-card">
						<?php if ( ! empty( $event['image'] ) ) : ?>
							<div class="pes-mega-menu__live-event-image">
								<a href="<?php echo esc_url( $event['url'] ); ?>"><img loading="lazy" src="<?php echo esc_url( $event['image'] ); ?>" alt="<?php echo esc_attr( $event['title'] ); ?>"></a>
							</div>
						<?php else : ?>
							<div class="pes-mega-menu__live-event-image pes-mega-menu__live-event-image--placeholder"></div>
						<?php endif; ?>
						<div class="pes-mega-menu__live-event-title">
							<?php if ( ! empty( $event['url'] ) ) : ?>
								<a href="<?php echo esc_url( $event['url'] ); ?>">
									<?php echo esc_html( $event['title'] ); ?>
								</a>
							<?php else : ?>
								<span class="pes-mega-menu__live-event-title-text">
									<?php echo esc_html( $event['title'] ); ?>
								</span>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php foreach ( $is_live ? array( 'live_coverage', 'results' ) : array( 'results', 'live_coverage' ) as $section ) : ?>
	<?php if ( 'live_coverage' === $section && isset( $headings['live_coverage'] ) ) : ?>
	<div class="pes-mega-menu__events-group pes-mega-menu__events-group--coverage">
		<h3 class="pes-mega-menu__events-group-title"><?php if ( ! empty( $heading_urls['live_coverage'] ) ) : ?><a href="<?php echo esc_url( $heading_urls['live_coverage'] ); ?>"><?php echo esc_html( $headings['live_coverage'] ); ?></a><?php else : ?><?php echo esc_html( $headings['live_coverage'] ); ?><?php endif; ?></h3>
		<ul class="pes-mega-menu__events-list">
			<?php foreach ( $live_coverage as $item ) : ?>
				<li>
					<?php if ( ! empty( $item['url'] ) ) : ?>
						<a href="<?php echo esc_url( $item['url'] ); ?>">
							<?php echo esc_html( $item['label'] ); ?>
						</a>
					<?php else : ?>
						<span><?php echo esc_html( $item['label'] ); ?></span>
					<?php endif; ?>

					<div class="pes-mega-menu__coverage-thumbnail">
						<?php if ( ! empty( $item['image'] ) ) : ?>
							<img loading="lazy" src="<?php echo esc_url( $item['image'] ); ?>" alt="<?php echo esc_attr( $item['label'] ); ?>">
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php if ( ! empty( $ctas['all_events']['url'] ) && ! empty( $ctas['all_events']['label'] ) ) : ?>
			<a href="<?php echo esc_url( $ctas['all_events']['url'] ); ?>" class="pes-mega-menu__cta">
				<span><?php echo esc_html( $ctas['all_events']['label'] ); ?></span>
				<img loading="lazy" class="pes-mega-menu__cta-arrow" src="<?php echo esc_url( get_template_directory_uri() . '/images/arrow-icon.svg' ); ?>" alt="">
			</a>
		<?php endif; ?>
	</div>

	<?php endif; ?>

	<?php if ( 'results' === $section && isset( $headings['results'] ) ) : ?>
	<div class="pes-mega-menu__events-group pes-mega-menu__events-group--results">
		<h3 class="pes-mega-menu__events-group-title"><?php if ( ! empty( $heading_urls['results'] ) ) : ?><a href="<?php echo esc_url( $heading_urls['results'] ); ?>"><?php echo esc_html( $headings['results'] ); ?></a><?php else : ?><?php echo esc_html( $headings['results'] ); ?><?php endif; ?></h3>
		<ul class="pes-mega-menu__events-list">
			<?php foreach ( $results as $item ) : ?>
				<li>
					<?php if ( ! empty( $item['url'] ) ) : ?>
						<a href="<?php echo esc_url( $item['url'] ); ?>">
							<?php echo esc_html( $item['label'] ); ?>
						</a>
					<?php else : ?>
						<span><?php echo esc_html( $item['label'] ); ?></span>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php if ( ! empty( $ctas['all_coverage']['url'] ) && ! empty( $ctas['all_coverage']['label'] ) ) : ?>
			<a href="<?php echo esc_url( $ctas['all_coverage']['url'] ); ?>" class="pes-mega-menu__cta">
				<span><?php echo esc_html( $ctas['all_coverage']['label'] ); ?></span>
				<img loading="lazy" class="pes-mega-menu__cta-arrow" src="<?php echo esc_url( get_template_directory_uri() . '/images/arrow-icon.svg' ); ?>" alt="">
			</a>
		<?php endif; ?>
	</div>

	<?php endif; ?>
	<?php endforeach; ?>

	<!-- OTHER PERFORMANCES -->
	<?php if ( isset( $headings['performances'] ) ) : ?>
	<div class="pes-mega-menu__events-group pes-mega-menu__events-group--performances">
		<h3 class="pes-mega-menu__events-group-title"><?php echo esc_html( $headings['performances'] ); ?></h3>
		<ul class="pes-mega-menu__events-list">
			<?php foreach ( $performances as $item ) : ?>
				<li>
					<?php if ( ! empty( $item['url'] ) ) : ?>
						<a href="<?php echo esc_url( $item['url'] ); ?>">
							<?php echo esc_html( $item['label'] ); ?>
						</a>
					<?php else : ?>
						<span><?php echo esc_html( $item['label'] ); ?></span>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php if ( ! empty( $ctas['all_performances']['url'] ) && ! empty( $ctas['all_performances']['label'] ) ) : ?>
			<a href="<?php echo esc_url( $ctas['all_performances']['url'] ); ?>" class="pes-mega-menu__cta">
				<span><?php echo esc_html( $ctas['all_performances']['label'] ); ?></span>
				<img loading="lazy" class="pes-mega-menu__cta-arrow" src="<?php echo esc_url( get_template_directory_uri() . '/images/arrow-icon.svg' ); ?>" alt="">
			</a>
		<?php endif; ?>
	</div>
	<?php endif; ?>
</div>
