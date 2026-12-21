<?php
/**
 * Page head and site header. Edit the header under Site Settings.
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php
if ( ! dd_hide( 'header' ) ) :
	ob_start();
	while ( have_rows( 'header', 'option' ) ) :
		the_row();
		?>
<div class="uk-section uk-section-xsmall uk-section-default header">
	<div class="uk-container-alt">

		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-auto">
				<a href="<?php dd_url( 'link_url' ); ?>" class="logo-text"><?php dd_text( 'text' ); ?></a>
			</div>

			<div class="uk-width-expand uk-visible@m">
				<ul class="uk-subnav uk-flex-center main-nav">
					<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
					<?php endwhile; ?>
				</ul>
			</div>

			<div class="uk-width-auto uk-margin-auto-left">
				<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-scroll class="uk-button uk-button-primary uk-visible@s"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>

				<a href="<?php dd_url( 'link_url_2' ); ?>" class="uk-hidden@m uk-margin-small-left menu-toggle" uk-toggle="target: #offcanvas-push" uk-icon="icon: menu"></a>
			</div>
		</div>

	</div>
</div>


		<?php
	endwhile;
	echo dd_mark_current( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts.
endif;
?>
