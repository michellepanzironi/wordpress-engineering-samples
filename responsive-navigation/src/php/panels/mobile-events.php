<?php
/**
 * Mobile Events section template.
 *
 * Renders Events content with support for 0, 1, or 2+ live events.
 * Live state from provider drives the layout.
 *
 * @package wordpress-engineering-samples
 */

$data             = pes_get_events_navigation_data();
$state            = $data['state'] ?? 'default';
$live_events      = $data['live_events'] ?? array();
$live_coverage    = $data['recent_live_coverage'] ?? array();
$results          = $data['recent_results'] ?? array();
$performances     = $data['other_performances'] ?? array();
$ctas             = $data['ctas'] ?? array();
$headings         = $data['headings'] ?? array();
$heading_urls = $data['heading_urls'] ?? array();
$is_live          = 'live' === $state;
$arrow_icon       = get_template_directory_uri() . '/images/arrow-icon.svg';
?>

<div class="pes-mobile-section-events">
	<?php $show_happening_now = $is_live && ! empty( $live_events ); ?>
	<?php if ( $show_happening_now ) : ?>
		<div class="pes-mobile-section-group">
			<button class="pes-mobile-section-group__toggle" type="button" aria-expanded="false" aria-controls="pes-mobile-event-happening-now">
				<h3 class="pes-mobile-section-group__title">Happening Now</h3>
				<span class="pes-mobile-section-group__toggle-icon" aria-hidden="true"><img loading="lazy" src="<?php echo esc_url( $arrow_icon ); ?>" alt=""></span>
			</button>

			<div class="pes-mobile-section-group__content" id="pes-mobile-event-happening-now">
				<div class="pes-mobile-live-events">
					<?php foreach ( $live_events as $event ) : ?>
						<?php $event_has_url = ! empty( $event['url'] ); ?>
						<div class="pes-mobile-live-event-card">
							<?php if ( $event_has_url ) : ?>
							<a class="pes-mobile-live-event-card__link" href="<?php echo esc_url( $event['url'] ); ?>">
							<?php else : ?>
							<div class="pes-mobile-live-event-card__link">
							<?php endif; ?>
								<?php if ( ! empty( $event['image'] ) ) : ?>
									<div class="pes-mobile-live-event-card__image">
										<img loading="lazy" src="<?php echo esc_url( $event['image'] ); ?>" alt="">
									</div>
								<?php else : ?>
									<div class="pes-mobile-live-event-card__image pes-mobile-live-event-card__image--placeholder">
										<span class="pes-mobile-live-indicator">
											<span class="pes-mobile-live-dot"></span>
											<?php esc_html_e( 'LIVE', 'wordpress-engineering-samples' ); ?>
										</span>
									</div>
								<?php endif; ?>

								<div class="pes-mobile-live-event-title"><?php echo esc_html( $event['title'] ); ?></div>
							<?php echo $event_has_url ? '</a>' : '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<?php foreach ( $show_happening_now ? array( 'live_coverage', 'results' ) : array( 'results', 'live_coverage' ) as $section ) : ?>
	<?php if ( 'live_coverage' === $section && isset( $headings['live_coverage'] ) ) : ?>
	<div class="pes-mobile-section-group">
		<button class="pes-mobile-section-group__toggle" type="button" aria-expanded="false" aria-controls="pes-mobile-event-live-coverage">
			<h3 class="pes-mobile-section-group__title"><?php echo esc_html( $headings['live_coverage'] ); ?></h3>
			<span class="pes-mobile-section-group__toggle-icon" aria-hidden="true"><img loading="lazy" src="<?php echo esc_url( $arrow_icon ); ?>" alt=""></span>
		</button>

		<div class="pes-mobile-section-group__content" id="pes-mobile-event-live-coverage">
			<ul class="pes-mobile-event-list">
				<?php foreach ( $live_coverage as $item ) : ?>
					<?php $item_has_url = ! empty( $item['url'] ); ?>
					<li>
						<?php /* Image first, title below; one link wraps both. */ ?>
						<?php if ( $item_has_url ) : ?>
						<a class="pes-mobile-event-item" href="<?php echo esc_url( $item['url'] ); ?>">
						<?php else : ?>
						<div class="pes-mobile-event-item">
						<?php endif; ?>
							<?php if ( ! empty( $item['image'] ) ) : ?>
								<div class="pes-mobile-event-thumbnail">
									<img loading="lazy" src="<?php echo esc_url( $item['image'] ); ?>" alt="">
								</div>
							<?php endif; ?>
							<span class="pes-mobile-event-item__label"><?php echo esc_html( $item['label'] ); ?></span>
						<?php echo $item_has_url ? '</a>' : '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?>
					</li>
				<?php endforeach; ?>
			</ul>

			<?php if ( ! empty( $ctas['all_events']['url'] ) && ! empty( $ctas['all_events']['label'] ) ) : ?>
				<a href="<?php echo esc_url( $ctas['all_events']['url'] ); ?>" class="pes-mobile-section-cta">
					<?php echo esc_html( $ctas['all_events']['label'] ); ?>
					<img loading="lazy" class="pes-mobile-section-cta__arrow" src="<?php echo esc_url( $arrow_icon ); ?>" alt="">
				</a>
			<?php endif; ?>
		</div>
	</div>
	<?php endif; ?>

	<?php if ( 'results' === $section && isset( $headings['results'] ) ) : ?>
	<div class="pes-mobile-section-group">
		<button class="pes-mobile-section-group__toggle" type="button" aria-expanded="false" aria-controls="pes-mobile-event-results">
			<h3 class="pes-mobile-section-group__title"><?php echo esc_html( $headings['results'] ); ?></h3>
			<span class="pes-mobile-section-group__toggle-icon" aria-hidden="true"><img loading="lazy" src="<?php echo esc_url( $arrow_icon ); ?>" alt=""></span>
		</button>

		<div class="pes-mobile-section-group__content" id="pes-mobile-event-results">
			<ul class="pes-mobile-event-list">
				<?php foreach ( $results as $item ) : ?>
					<li>
						<?php if ( ! empty( $item['url'] ) ) : ?>
							<a href="<?php echo esc_url( $item['url'] ); ?>">
								<?php echo esc_html( $item['label'] ); ?>
							</a>
						<?php else : ?>
							<span>
								<?php echo esc_html( $item['label'] ); ?>
							</span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>

			<?php if ( ! empty( $ctas['all_coverage']['url'] ) && ! empty( $ctas['all_coverage']['label'] ) ) : ?>
				<a href="<?php echo esc_url( $ctas['all_coverage']['url'] ); ?>" class="pes-mobile-section-cta">
					<?php echo esc_html( $ctas['all_coverage']['label'] ); ?>
					<img loading="lazy" class="pes-mobile-section-cta__arrow" src="<?php echo esc_url( $arrow_icon ); ?>" alt="">
				</a>
			<?php endif; ?>
		</div>
	</div>
	<?php endif; ?>
	<?php endforeach; ?>

	<?php if ( isset( $headings['performances'] ) ) : ?>
	<div class="pes-mobile-section-group">
		<button class="pes-mobile-section-group__toggle" type="button" aria-expanded="false" aria-controls="pes-mobile-event-performances">
			<h3 class="pes-mobile-section-group__title"><?php echo esc_html( $headings['performances'] ); ?></h3>
			<span class="pes-mobile-section-group__toggle-icon" aria-hidden="true"><img loading="lazy" src="<?php echo esc_url( $arrow_icon ); ?>" alt=""></span>
		</button>

		<div class="pes-mobile-section-group__content" id="pes-mobile-event-performances">
			<ul class="pes-mobile-event-list">
				<?php foreach ( $performances as $item ) : ?>
					<li>
						<?php if ( ! empty( $item['url'] ) ) : ?>
							<a href="<?php echo esc_url( $item['url'] ); ?>">
								<?php echo esc_html( $item['label'] ); ?>
							</a>
						<?php else : ?>
							<span>
								<?php echo esc_html( $item['label'] ); ?>
							</span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>

			<?php if ( ! empty( $ctas['all_performances']['url'] ) && ! empty( $ctas['all_performances']['label'] ) ) : ?>
				<a href="<?php echo esc_url( $ctas['all_performances']['url'] ); ?>" class="pes-mobile-section-cta">
					<?php echo esc_html( $ctas['all_performances']['label'] ); ?>
					<img loading="lazy" class="pes-mobile-section-cta__arrow" src="<?php echo esc_url( $arrow_icon ); ?>" alt="">
				</a>
			<?php endif; ?>
		</div>
	</div>
	<?php endif; ?>
</div>
