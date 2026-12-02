<?php
/**
 * Desktop navigation pes-mega-menu template.
 *
 * Renders panel area only. Triggers are the existing masthead links.
 * Renders at desktop breakpoints only. Mobile navigation is handled separately.
 */
?>
<div class="pes-mega-menu" role="region" aria-label="<?php esc_attr_e( 'Navigation panel', 'wordpress-engineering-samples' ); ?>">
	<div class="pes-mega-menu__panel-container">
		<div class="pes-mega-menu__panel pes-mega-menu__panel--events" data-panel="events">
			<?php include __DIR__ . '/panels/events.php'; ?>
		</div>

		<div class="pes-mega-menu__panel pes-mega-menu__panel--editorial" data-panel="editorial">
			<?php include __DIR__ . '/panels/editorial.php'; ?>
		</div>
	</div>

	<div class="pes-mega-menu__scrim"></div>
</div>
