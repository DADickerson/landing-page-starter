<?php
/**
 * Site footer. Edit it under Site Settings.
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
if ( ! dd_hide( 'footer' ) ) :
	while ( have_rows( 'footer', 'option' ) ) :
		the_row();
		?>
<div class="uk-section uk-section-secondary uk-text-left@m uk-text-center footer">
	<div class="uk-container">

		<div uk-grid uk-scrollspy="cls: uk-animation-fade; target: > div; delay: 100">
			<div class="uk-width-1-3@m">
				<a href="<?php dd_url( 'link_url' ); ?>" class="logo-text"><?php dd_text( 'text' ); ?></a>

				<ul class="uk-iconnav uk-flex-center uk-flex-left@m uk-margin-top">
					<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><a href="<?php dd_url( 'link_url' ); ?>" class="uk-icon-button" uk-icon="<?php dd_attr( 'uk_icon' ); ?>"></a></li>
					<?php endwhile; ?>
					<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<li><a href="<?php dd_url( 'link_url' ); ?>" class="uk-icon-button" uk-icon="<?php dd_attr( 'uk_icon' ); ?>"></a></li>
					<?php endwhile; ?>
				</ul>
			</div>
			<?php while ( have_rows( 'items_3' ) ) : the_row(); ?>
<div class="uk-width-expand@m">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h5><?php dd_text( 'heading' ); ?></h5><?php endif; ?>
				<ul class="uk-list uk-list-collapse uk-margin-small">
					<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
					<?php endwhile; ?>
				</ul>
			</div>
			<?php endwhile; ?>
		</div>

		<div class="footer-bottom">
			<?php the_sub_field( 'text_2' ); ?>
		</div>

	</div>
</div>

<div id="offcanvas-push" uk-offcanvas="mode: push; overlay: true; flip: true">
	<div class="uk-offcanvas-bar">

		<button class="uk-offcanvas-close" type="button" uk-close></button>

		<a href="<?php dd_url( 'link_url_2' ); ?>" class="logo-text"><?php dd_text( 'text_3' ); ?></a>

		<ul class="uk-nav uk-nav-primary uk-margin-medium-top">
			<?php while ( have_rows( 'items_4' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
			<?php endwhile; ?>
			<?php while ( have_rows( 'items_5' ) ) : the_row(); ?><li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-scroll><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?>
		</ul>

	</div>
</div>


		<?php
	endwhile;
endif;
?>
<?php wp_footer(); ?>
</body>
</html>
