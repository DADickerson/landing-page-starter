<?php
/**
 * Section: Gallery
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-default">
	<div class="uk-container">

		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-secondary section-title" uk-scrollspy="cls: uk-animation-fade"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>

		<div class="uk-child-width-1-2 uk-child-width-1-4@m uk-grid-small gallery" uk-grid uk-lightbox="animation: fade" uk-scrollspy="cls: uk-animation-scale-up; target: > div; delay: 120">
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div><a href="<?php dd_url( 'link_url' ); ?>"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></a></div>
			<?php endwhile; ?>
		</div>

	</div>
</div>
