<?php
/**
 * Section: Services
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="services" class="uk-section uk-section-muted">
	<div class="uk-container">

		<div class="uk-text-center" uk-scrollspy="cls: uk-animation-fade; target: > *; delay: 120">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-secondary section-title center"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
			<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-width-2-3@m uk-align-center"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		</div>

		<div class="uk-child-width-1-2@s uk-child-width-1-4@m uk-grid-small uk-margin-medium-top" uk-grid uk-scrollspy="cls: uk-animation-slide-bottom-small; target: > div; delay: 100">
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div><a href="<?php dd_url( 'link_url' ); ?>" class="service">
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
				<div class="service-label"><?php dd_text( 'text' ); ?></div>
			</a></div>
			<?php endwhile; ?>
		</div>

	</div>
</div>
