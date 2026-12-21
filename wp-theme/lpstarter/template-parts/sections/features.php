<?php
/**
 * Section: Features
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-muted">
	<div class="uk-container">

		<div class="uk-text-center" uk-scrollspy="cls: uk-animation-fade; target: > *; delay: 120">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-secondary section-title center"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
			<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-width-2-3@m uk-align-center"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		</div>

		<div class="uk-child-width-1-3@m uk-grid-match uk-margin-medium-top" uk-grid uk-scrollspy="cls: uk-animation-slide-bottom-medium; target: > div; delay: 150">
			<?php while ( have_rows( 'cards' ) ) : the_row(); ?>
<div>
				<div class="uk-card uk-card-default card">
					<div class="uk-card-media-top"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></div>
					<div class="uk-card-body">
						<?php if ( get_sub_field( 'heading' ) ) : ?><h3><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
						<?php the_sub_field( 'text' ); ?>
					</div>
				</div>
			</div>
			<?php endwhile; ?>
		</div>

	</div>
</div>
