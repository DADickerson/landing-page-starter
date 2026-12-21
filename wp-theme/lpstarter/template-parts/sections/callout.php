<?php
/**
 * Section: Callout
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-small uk-section-secondary uk-preserve-color uk-text-contrast">
	<div class="uk-container">

		<div class="uk-width-3-4@m uk-align-center uk-text-center" uk-scrollspy="cls: uk-animation-slide-bottom-small; target: > *; delay: 120">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h2><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
			<?php the_sub_field( 'text' ); ?>

			<div class="uk-flex uk-flex-center uk-flex-wrap hours">
				<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div><?php dd_text( 'text' ); ?></div>
				<?php endwhile; ?>
			</div>
		</div>

	</div>
</div>
