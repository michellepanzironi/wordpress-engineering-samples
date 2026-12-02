<?php
/**
 * Minimal mobile navigation shell for the selected Editorial and Events panels.
 *
 * The menu button is provided by the consuming theme's masthead.
 */

$navigation_items = pes_get_primary_navigation_items();
?>
<nav id="pes-mobile-nav" class="pes-mobile-nav" aria-hidden="true" inert>
	<div class="pes-mobile-nav__scrim" aria-hidden="true"></div>
	<div class="pes-mobile-nav__container" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Site navigation', 'wordpress-engineering-samples' ); ?>" tabindex="-1">
		<button class="pes-mobile-nav__close" type="button" aria-label="<?php esc_attr_e( 'Close navigation', 'wordpress-engineering-samples' ); ?>">
			<span aria-hidden="true">&times;</span>
		</button>

		<section class="pes-mobile-nav__screen" data-screen="root" inert>
			<h2><?php esc_html_e( 'Explore', 'wordpress-engineering-samples' ); ?></h2>
			<ul>
				<?php foreach ( $navigation_items as $item ) : ?>
					<li>
						<a class="pes-mobile-nav__root-title" href="<?php echo esc_url( $item['url'] ); ?>" data-section="<?php echo esc_attr( $item['panel'] ); ?>">
							<?php echo esc_html( $item['label'] ); ?>
						</a>
						<button class="pes-mobile-nav__root-link" type="button" data-section="<?php echo esc_attr( $item['panel'] ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Open %s navigation', 'wordpress-engineering-samples' ), $item['label'] ) ); ?>">
							<span aria-hidden="true">&rsaquo;</span>
						</button>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>

		<section class="pes-mobile-nav__screen" data-screen="events" inert>
			<button class="pes-mobile-nav__back" type="button"><?php esc_html_e( 'Back', 'wordpress-engineering-samples' ); ?></button>
			<h2><?php esc_html_e( 'Events', 'wordpress-engineering-samples' ); ?></h2>
			<?php include __DIR__ . '/panels/mobile-events.php'; ?>
		</section>

		<section class="pes-mobile-nav__screen" data-screen="editorial" inert>
			<button class="pes-mobile-nav__back" type="button"><?php esc_html_e( 'Back', 'wordpress-engineering-samples' ); ?></button>
			<h2><?php esc_html_e( 'Editorial', 'wordpress-engineering-samples' ); ?></h2>
			<?php include __DIR__ . '/panels/mobile-editorial.php'; ?>
		</section>
	</div>
</nav>
