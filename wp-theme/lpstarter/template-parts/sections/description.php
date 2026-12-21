<?php
/**
 * Section: Description
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-background-default">
	<div class="uk-flex-middle uk-grid-collapse" uk-grid>
		<div class="uk-width-1-2@m">
			<div class="uk-container"><div class="uk-padding-large" uk-scrollspy="cls: uk-animation-slide-left-medium; target: > *; delay: 100">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h5 class="uk-text-accent-dark s3"><?php dd_text( 'heading' ); ?></h5><?php endif; ?>
				<?php if ( get_sub_field( 'heading_2' ) ) : ?><h2 class="uk-text-secondary lh1 section-title"><?php dd_text( 'heading_2' ); ?></h2><?php endif; ?>

				<?php the_sub_field( 'text' ); ?>

				<ul class="uk-list check-list">
					<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
					<?php endwhile; ?>
				</ul>
			</div></div>
		</div>
		<div class="uk-width-expand@m" uk-scrollspy="cls: uk-animation-slide-right-medium; delay: 200">
			<div class="uk-cover-container">
				<canvas width="800" height="600"></canvas>
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
			</div>
		</div>
	</div>
</div>
