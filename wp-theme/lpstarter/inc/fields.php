<?php
/**
 * What can be edited: one entry per section, plus the header and footer.
 * Field keys are added automatically in inc/acf.php.
 */

defined( 'ABSPATH' ) || exit;

function dd_section_layouts() {
	return array(
		'intro' => array( 'label' => 'Intro', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Eyebrow · Subheading' ),
			dd_f( 'textarea', 'heading_2', 'Heading 2', 'HEADLINEGoes Here' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'repeater', 'buttons', 'Buttons', array(
				dd_f( 'link', 'link', 'Link', 'Primary Button' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-button uk-button-primary' ),
			) ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Badge title' ),
			dd_f( 'text', 'text_3', 'Text 3', 'Lorem ipsum dolor sit amet consectetur.' ),
		) ),
		'callout' => array( 'label' => 'Callout', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Callout heading' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'textarea', 'text', 'Text', 'Label Detail one' ),
			) ),
		) ),
		'features' => array( 'label' => 'Features', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Section heading' ),
			dd_f( 'text', 'text', 'Text', 'Lorem ipsum dolor sit amet, consectetur adipiscin…' ),
			dd_f( 'repeater', 'cards', 'Cards', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'heading', 'Heading', 'Feature title one' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
			) ),
		) ),
		'description' => array( 'label' => 'Description', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Eyebrow' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Split heading' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'item', 'Item', 'Lorem ipsum dolor sit amet consectetur' ),
			) ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'callout_2' => array( 'label' => 'Callout 2', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Accent callout heading' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'link', 'link', 'Link', 'Button Label' ),
		) ),
		'services' => array( 'label' => 'Services', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Tile grid heading' ),
			dd_f( 'textarea', 'text', 'Text', 'Lorem ipsum dolor sit amet, consectetur adipiscin…' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'textarea', 'text', 'Text', 'CategoryTile Title One' ),
			) ),
		) ),
		'gallery' => array( 'label' => 'Gallery', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Gallery heading' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'image', 'image', 'Image' ),
			) ),
		) ),
		'promo' => array( 'label' => 'Promo', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Eyebrow' ),
			dd_f( 'textarea', 'heading_2', 'Heading 2', 'Promo heading accent' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'map' => array( 'label' => 'Map', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Contact heading' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'text', 'Text', 'Address' ),
				dd_f( 'text', 'text_2', 'Text 2', '123 Street Name, City, ST 00000' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'text', 'text', 'Text', 'Phone' ),
				dd_f( 'link', 'link', 'Link', '(000) 000-0000' ),
			) ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'attr', 'uk_icon', 'Uk Icon', 'clock' ),
				dd_f( 'text', 'text', 'Text', 'Hours' ),
				dd_f( 'text', 'text_2', 'Text 2', 'Mon–Fri 9am–5pm · Sat–Sun closed' ),
			) ),
			dd_f( 'repeater', 'items_4', 'Items 4', array(
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'attr', 'uk_icon', 'Uk Icon', 'facebook' ),
			) ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
		) ),
	);
}

function dd_header_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'textarea', 'text', 'Text', 'Brand NameLanding Page' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'link', 'link', 'Link', 'Link One' ),
		) ),
		dd_f( 'link', 'link', 'Link', 'Call to Action' ),
		dd_f( 'text', 'link_url_2', 'Link Url 2' ),
	);
}

function dd_footer_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'textarea', 'text', 'Text', 'Brand NameCity, ST' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'attr', 'uk_icon', 'Uk Icon', 'twitter' ),
		) ),
		dd_f( 'repeater', 'items_2', 'Items 2', array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'attr', 'uk_icon', 'Uk Icon', 'youtube' ),
		) ),
		dd_f( 'repeater', 'items_3', 'Items 3', array(
			dd_f( 'text', 'heading', 'Heading', 'Column One' ),
			dd_f( 'repeater', 'sub_items', 'Sub Items', array(
				dd_f( 'link', 'link', 'Link', 'Footer link' ),
			) ),
		) ),
		dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
		dd_f( 'text', 'link_url_2', 'Link Url 2' ),
		dd_f( 'textarea', 'text_3', 'Text 3', 'Brand NameLanding Page' ),
		dd_f( 'repeater', 'items_4', 'Items 4', array(
			dd_f( 'link', 'link', 'Link', 'Link One' ),
		) ),
		dd_f( 'repeater', 'items_5', 'Items 5', array(
			dd_f( 'link', 'link', 'Link', 'Call to Action' ),
		) ),
	);
}
