<?php
/**
 * Section: Callout 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-small uk-background-accent">
	<div class="uk-container">

		<div class="uk-width-3-4@m uk-align-center uk-text-center" uk-scrollspy="cls: uk-animation-scale-up; target: > *; delay: 120">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h2><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
			<?php the_sub_field( 'text' ); ?>
			<p><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-scroll class="uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
		</div>

	</div>
</div>
