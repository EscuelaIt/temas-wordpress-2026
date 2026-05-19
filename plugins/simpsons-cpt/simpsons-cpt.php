<?php
/**
 * Plugin Name:       Simposons CPT
 * Description:       Register a Simpsons Custom Post Type and a custom taxonomy
 * Version:           0.1.0
 * Requires at least: 6.8
 * Requires PHP:      7.4
 * Author:            AMC
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       amc-simpsons
 * Domain Path:       amc
 *
 * @package Eit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

add_action( 'acf/include_fields', function() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
	'key' => 'group_69f338cb292ba',
	'title' => 'Simpsons',
	'fields' => array(
		array(
			'key' => 'field_69f338cbe59fb',
			'label' => 'Imagen',
			'name' => 'imagen',
			'aria-label' => '',
			'type' => 'url',
			'instructions' => '',
			'required' => 0,
			'conditional_logic' => 0,
			'wrapper' => array(
				'width' => '',
				'class' => '',
				'id' => '',
			),
			'default_value' => '',
			'allow_in_bindings' => 0,
			'placeholder' => '',
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'post_type',
				'operator' => '==',
				'value' => 'simpson',
			),
		),
	),
	'menu_order' => 0,
	'position' => 'normal',
	'style' => 'default',
	'label_placement' => 'top',
	'instruction_placement' => 'label',
	'hide_on_screen' => '',
	'active' => true,
	'description' => '',
	'show_in_rest' => 0,
	'display_title' => '',
	'allow_ai_access' => false,
	'ai_description' => '',
) );
} );




add_action( 'init', function() {
	register_taxonomy( 'family', array(
	0 => 'simpson',
), array(
	'labels' => array(
		'name' => 'Families',
		'singular_name' => 'Family',
		'menu_name' => 'Families',
		'all_items' => 'All Families',
		'edit_item' => 'Edit Family',
		'view_item' => 'View Family',
		'update_item' => 'Update Family',
		'add_new_item' => 'Add New Family',
		'new_item_name' => 'New Family Name',
		'search_items' => 'Search Families',
		'popular_items' => 'Popular Families',
		'separate_items_with_commas' => 'Separate families with commas',
		'add_or_remove_items' => 'Add or remove families',
		'choose_from_most_used' => 'Choose from the most used families',
		'not_found' => 'No families found',
		'no_terms' => 'No families',
		'items_list_navigation' => 'Families list navigation',
		'items_list' => 'Families list',
		'back_to_items' => '← Go to families',
		'item_link' => 'Family Link',
		'item_link_description' => 'A link to a family',
	),
	'public' => true,
	'show_in_menu' => true,
	'show_in_rest' => true,
	'show_admin_column' => true,
) );
} );

