<?php
/**
 * Section: Promo
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-flex-middle uk-background-secondary uk-text-contrast uk-margin-remove uk-grid-collapse" uk-grid>
	<div class="uk-width-2-5@m uk-flex uk-flex-middle uk-flex-center">
		<div class="uk-width-3-4@m uk-padding" uk-scrollspy="cls: uk-animation-slide-left-medium; target: > *; delay: 120">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h5 class="uk-text-accent s3"><?php dd_text( 'heading' ); ?></h5><?php endif; ?>
			<?php if ( get_sub_field( 'heading_2' ) ) : ?><h2><?php dd_text( 'heading_2' ); ?></h2><?php endif; ?>
			<?php the_sub_field( 'text' ); ?>
		</div>
	</div>
	<div class="uk-width-expand@m" uk-scrollspy="cls: uk-animation-fade; delay: 200">
		<div class="uk-cover-container">
			<canvas width="900" height="450"></canvas>
			<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
		</div>
	</div>
</div>
