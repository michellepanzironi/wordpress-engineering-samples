<?php
/**
 * Editorial pes-mega-menu panel template.
 *
 * Renders a 3-column grid of editorial columns with images, titles, and bylines.
 *
 * @package wordpress-engineering-samples
 */

$data  = pes_get_editorial_navigation_data();
$items = $data['items'] ?? array();
$cta   = $data['cta'] ?? array();

if ( empty( $data ) ) {
	return;
}
?>

<div class="pes-mega-menu__editorial-section">
	<div class="pes-mega-menu__editorial-grid">
		<?php foreach ( $items as $item ) : ?>
			<?php if ( ! empty( $item['url'] ) ) : ?>
				<a class="pes-mega-menu__editorial-card" href="<?php echo esc_url( $item['url'] ); ?>">
					<?php if ( ! empty( $item['image'] ) ) : ?>
						<div class="pes-mega-menu__editorial-image">
							<img src="<?php echo esc_url( $item['image'] ); ?>" alt="" loading="lazy">
						</div>
					<?php else : ?>
						<div class="pes-mega-menu__editorial-image pes-mega-menu__editorial-image--placeholder">
						</div>
					<?php endif; ?>

					<div class="pes-mega-menu__editorial-card-content">
						<h3 class="pes-mega-menu__editorial-title">
							<?php echo esc_html( $item['title'] ); ?>
						</h3>
						<?php if ( ! empty( $item['author'] ) ) : ?>
							<p class="pes-mega-menu__editorial-author">
								<?php echo esc_html( $item['author'] ); ?>
							</p>
						<?php endif; ?>
					</div>
				</a>
			<?php else : ?>
				<div class="pes-mega-menu__editorial-card">
					<?php if ( ! empty( $item['image'] ) ) : ?>
						<div class="pes-mega-menu__editorial-image">
							<img src="<?php echo esc_url( $item['image'] ); ?>" alt="" loading="lazy">
						</div>
					<?php else : ?>
						<div class="pes-mega-menu__editorial-image pes-mega-menu__editorial-image--placeholder">
						</div>
					<?php endif; ?>

					<div class="pes-mega-menu__editorial-card-content">
						<h3 class="pes-mega-menu__editorial-title pes-mega-menu__editorial-title--unresolved">
							<?php echo esc_html( $item['title'] ); ?>
						</h3>
						<?php if ( ! empty( $item['author'] ) ) : ?>
							<p class="pes-mega-menu__editorial-author">
								<?php echo esc_html( $item['author'] ); ?>
							</p>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>

	<?php if ( ! empty( $cta['label'] ) ) : ?>
		<div class="pes-mega-menu__editorial-footer">
			<?php if ( ! empty( $cta['url'] ) ) : ?>
				<a href="<?php echo esc_url( $cta['url'] ); ?>" class="pes-mega-menu__cta">
					<span><?php echo esc_html( $cta['label'] ); ?></span>
					<img loading="lazy" class="pes-mega-menu__cta-arrow" src="<?php echo esc_url( get_template_directory_uri() . '/images/arrow-icon.svg' ); ?>" alt="">
				</a>
			<?php else : ?>
				<span class="pes-mega-menu__cta pes-mega-menu__cta--unresolved">
					<span><?php echo esc_html( $cta['label'] ); ?></span>
					<img loading="lazy" class="pes-mega-menu__cta-arrow" src="<?php echo esc_url( get_template_directory_uri() . '/images/arrow-icon.svg' ); ?>" alt="">
				</span>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>
