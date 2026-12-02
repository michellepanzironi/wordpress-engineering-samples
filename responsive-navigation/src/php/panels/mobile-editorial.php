<?php
/**
 * Mobile Editorial section template.
 *
 * Renders editorial columns as a vertical list with thumbnails, titles, and bylines.
 *
 * @package wordpress-engineering-samples
 */

$data       = pes_get_editorial_navigation_data();
$items      = $data['items'] ?? array();
$cta        = $data['cta'] ?? array();
$arrow_icon = get_template_directory_uri() . '/images/arrow-icon.svg';

if ( empty( $data ) ) {
	return;
}
?>

<div class="pes-mobile-section-editorial">
	<div class="pes-mobile-editorial-list">
		<?php foreach ( $items as $item ) : ?>
			<article class="pes-mobile-editorial-item">
				<?php if ( ! empty( $item['url'] ) ) : ?>
					<a class="pes-mobile-editorial-item__link" href="<?php echo esc_url( $item['url'] ); ?>">
						<?php if ( ! empty( $item['image'] ) ) : ?>
							<div class="pes-mobile-editorial-item__image">
								<img src="<?php echo esc_url( $item['image'] ); ?>" alt="" loading="lazy">
							</div>
						<?php else : ?>
							<div class="pes-mobile-editorial-item__image pes-mobile-editorial-item__image--placeholder">
							</div>
						<?php endif; ?>

						<div class="pes-mobile-editorial-item__content">
							<h3 class="pes-mobile-editorial-item__title">
								<?php echo esc_html( $item['title'] ); ?>
							</h3>
							<?php if ( ! empty( $item['author'] ) ) : ?>
								<p class="pes-mobile-editorial-item__author">
									<?php echo esc_html( $item['author'] ); ?>
								</p>
							<?php endif; ?>
						</div>
					</a>
				<?php else : ?>
					<?php if ( ! empty( $item['image'] ) ) : ?>
						<div class="pes-mobile-editorial-item__image">
							<img src="<?php echo esc_url( $item['image'] ); ?>" alt="" loading="lazy">
						</div>
					<?php else : ?>
						<div class="pes-mobile-editorial-item__image pes-mobile-editorial-item__image--placeholder">
						</div>
					<?php endif; ?>

					<div class="pes-mobile-editorial-item__content">
						<h3 class="pes-mobile-editorial-item__title pes-mobile-editorial-item__title--unresolved">
							<?php echo esc_html( $item['title'] ); ?>
						</h3>
						<?php if ( ! empty( $item['author'] ) ) : ?>
							<p class="pes-mobile-editorial-item__author">
								<?php echo esc_html( $item['author'] ); ?>
							</p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</article>
		<?php endforeach; ?>
	</div>

	<?php if ( ! empty( $cta['label'] ) ) : ?>
		<div class="pes-mobile-section-cta-wrapper">
			<?php if ( ! empty( $cta['url'] ) ) : ?>
				<a href="<?php echo esc_url( $cta['url'] ); ?>" class="pes-mobile-section-cta">
					<?php echo esc_html( $cta['label'] ); ?>
					<img loading="lazy" class="pes-mobile-section-cta__arrow" src="<?php echo esc_url( $arrow_icon ); ?>" alt="">
				</a>
			<?php else : ?>
				<span class="pes-mobile-section-cta pes-mobile-section-cta--unresolved">
					<?php echo esc_html( $cta['label'] ); ?>
					<img loading="lazy" class="pes-mobile-section-cta__arrow" src="<?php echo esc_url( $arrow_icon ); ?>" alt="">
				</span>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>
