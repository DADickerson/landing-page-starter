<?php
/**
 * Section: Intro
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-background-muted">
	<div class="uk-flex-middle uk-grid-collapse" uk-grid>
		<div class="uk-width-1-2@m">
			<div class="uk-container"><div class="uk-padding-large intro" uk-scrollspy="cls: uk-animation-slide-left-medium; target: > *; delay: 120">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h5 class="uk-text-accent-dark s3"><?php dd_text( 'heading' ); ?></h5><?php endif; ?>
				<?php if ( get_sub_field( 'heading_2' ) ) : ?><h1 class="uk-text-secondary lh1"><?php dd_text( 'heading_2' ); ?></h1><?php endif; ?>

				<?php the_sub_field( 'text' ); ?>

				<p>
					<?php while ( have_rows( 'buttons' ) ) : the_row(); ?>
<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-scroll class="<?php dd_attr( 'css_class' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
					<?php endwhile; ?>
				</p>
			</div></div>
		</div>
		<div class="uk-width-expand@m" uk-scrollspy="cls: uk-animation-fade; delay: 200">
			<div class="uk-cover-container">
				<canvas width="800" height="800"></canvas>
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>

				<div class="hero-badge uk-position-bottom-left uk-position-medium" uk-scrollspy="cls: uk-animation-slide-bottom-small; delay: 600">
					<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="font15 w800 lh1 uk-margin-remove"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
					<?php if ( get_sub_field( 'text_3' ) ) : ?><p class="font8 uk-margin-remove"><?php dd_text( 'text_3' ); ?></p><?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>
