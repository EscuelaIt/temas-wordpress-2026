<?php
/**
 * Plugin Name:       DBZ Tools
 * Description:       Register a DBZ Custom Post Type and some metaboxes and Custom Post Meta.
 * Version:           0.1.0
 * Requires at least: 6.8
 * Requires PHP:      7.4
 * Author:            AMC
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       amc-tools
 * Domain Path:       amc
 *
 * @package Eit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}



function cptui_register_my_cpts_dbz() {

	/**
	 * Post Type: DBZ.
	 */

	$labels = [
		"name" => esc_html__( "DBZ", "amc-fse" ),
		"singular_name" => esc_html__( "DBZ", "amc-fse" ),
		"menu_name" => esc_html__( "My DBZ", "amc-fse" ),
		"all_items" => esc_html__( "All DBZ", "amc-fse" ),
		"add_new" => esc_html__( "Add new", "amc-fse" ),
		"add_new_item" => esc_html__( "Add new DBZ", "amc-fse" ),
		"edit_item" => esc_html__( "Edit DBZ", "amc-fse" ),
		"new_item" => esc_html__( "New DBZ", "amc-fse" ),
		"view_item" => esc_html__( "View DBZ", "amc-fse" ),
		"view_items" => esc_html__( "View DBZ", "amc-fse" ),
		"search_items" => esc_html__( "Search DBZ", "amc-fse" ),
		"not_found" => esc_html__( "No DBZ found", "amc-fse" ),
		"not_found_in_trash" => esc_html__( "No DBZ found in trash", "amc-fse" ),
		"parent" => esc_html__( "Parent DBZ:", "amc-fse" ),
		"featured_image" => esc_html__( "Featured image for this DBZ", "amc-fse" ),
		"set_featured_image" => esc_html__( "Set featured image for this DBZ", "amc-fse" ),
		"remove_featured_image" => esc_html__( "Remove featured image for this DBZ", "amc-fse" ),
		"use_featured_image" => esc_html__( "Use as featured image for this DBZ", "amc-fse" ),
		"archives" => esc_html__( "DBZ archives", "amc-fse" ),
		"insert_into_item" => esc_html__( "Insert into DBZ", "amc-fse" ),
		"uploaded_to_this_item" => esc_html__( "Upload to this DBZ", "amc-fse" ),
		"filter_items_list" => esc_html__( "Filter DBZ list", "amc-fse" ),
		"filter_by_date" => esc_html__( "Filter DBZ by date", "amc-fse" ),
		"items_list_navigation" => esc_html__( "DBZ list navigation", "amc-fse" ),
		"items_list" => esc_html__( "DBZ list", "amc-fse" ),
		"attributes" => esc_html__( "DBZ attributes", "amc-fse" ),
		"name_admin_bar" => esc_html__( "DBZ", "amc-fse" ),
		"item_published" => esc_html__( "DBZ published", "amc-fse" ),
		"item_published_privately" => esc_html__( "DBZ published privately.", "amc-fse" ),
		"item_reverted_to_draft" => esc_html__( "DBZ reverted to draft.", "amc-fse" ),
		"item_trashed" => esc_html__( "DBZ trashed.", "amc-fse" ),
		"item_scheduled" => esc_html__( "DBZ scheduled", "amc-fse" ),
		"item_updated" => esc_html__( "DBZ updated.", "amc-fse" ),
		"template_name" => esc_html__( "Single DBZ: DBZ", "amc-fse" ),
		"parent_item_colon" => esc_html__( "Parent DBZ:", "amc-fse" ),
	];

	$args = [
		"label" => esc_html__( "DBZ", "amc-fse" ),
		"labels" => $labels,
		"description" => "",
		"public" => true,
		"publicly_queryable" => true,
		"show_ui" => true,
		"show_in_rest" => true,
		"rest_base" => "",
		"rest_controller_class" => "WP_REST_Posts_Controller",
		"rest_namespace" => "wp/v2",
		"has_archive" => true,
		"show_in_menu" => true,
		"show_in_nav_menus" => true,
		"delete_with_user" => false,
		"exclude_from_search" => false,
		"capability_type" => "post",
		"map_meta_cap" => true,
		"hierarchical" => false,
		"can_export" => false,
		"rewrite" => [ "slug" => "dbz", "with_front" => true ],
		"query_var" => true,
		"menu_icon" => "dashicons-star-half",
		"supports" => [ "title", "editor", "thumbnail", "custom-fields" ],
		"show_in_graphql" => false,
	];

	register_post_type( "dbz", $args );
}

add_action( 'init', 'cptui_register_my_cpts_dbz' );




/**
 * Registra los metaboxes relacionados con el CPT dbz
 */
function eit_register_dbz_post_meta() {
  $args = [
      'show_in_rest' => true,
      'single'       => true,
      'type'         => 'string',
    ];

    register_post_meta( 'dbz', 'dbz_name', $args + [
      'label' => 'Name',
    ]);

    register_post_meta( 'dbz', 'dbz_desc', $args + [
      'label' => 'Description',
    ]);

    register_post_meta( 'dbz', 'dbz_img', $args + [
      'label' => 'Image URL',
    ]);

    register_post_meta( 'dbz', 'dbz_link', $args + [
      'label' => 'Link to API',
    ]);
}
add_action( 'init', 'eit_register_dbz_post_meta');

/**
 * Añade un meta box con los campos personalizados del CPT dbz.
 */
function eit_dbz_add_meta_boxes() {
  add_meta_box(
    'eit_dbz_custom_fields',
    __( 'Detalles DBZ', 'eit' ),
    'eit_dbz_render_meta_box',
    'dbz',
    'normal',
    'default'
  );
}
add_action( 'add_meta_boxes', 'eit_dbz_add_meta_boxes' );

/**
 * Renderiza el meta box de campos personalizados.
 *
 * @param WP_Post $post El post actual.
 */
function eit_dbz_render_meta_box( $post ) {
  wp_nonce_field( 'eit_dbz_save_meta_box', 'eit_dbz_meta_box_nonce' );

  $fields = array(
    'dbz_name' => __( 'Nombre', 'eit' ),
    'dbz_desc'       => __( 'Descripción', 'eit' ),
    'dbz_img'    => __( 'URL de la imagen', 'eit' ),
    'dbz_link'=> __( 'Link API', 'eit' ),
  );

  foreach ( $fields as $meta_key => $label ) {
    $value = get_post_meta( $post->ID, $meta_key, true );
    ?>
    <p>
      <label for="<?php echo esc_attr( $meta_key ); ?>"><?php echo esc_html( $label ); ?></label><br />
      <input type="text" id="<?php echo esc_attr( $meta_key ); ?>" name="<?php echo esc_attr( $meta_key ); ?>" value="<?php echo esc_attr( $value ); ?>" class="widefat" />
    </p>
    <?php
  }
}

/**
 * Desa els camps personalitzats del CPT dbz.
 *
 * @param int $post_id ID del post.
 */
function eit_dbz_save_meta_box( $post_id ) {
  if ( ! isset( $_POST['eit_dbz_meta_box_nonce'] ) ) {
    return;
  }

  if ( ! wp_verify_nonce( $_POST['eit_dbz_meta_box_nonce'], 'eit_dbz_save_meta_box' ) ) {
    return;
  }

  if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
    return;
  }

  if ( ! current_user_can( 'edit_post', $post_id ) ) {
    return;
  }

  if ( get_post_type( $post_id ) !== 'dbz' ) {
    return;
  }

  $sanitize_fields = array(
    'dbz_name' => 'sanitize_text_field',
    'dbz_desc'        => 'sanitize_text_field',
    'dbz_img'     => 'esc_url_raw',
    'dbz_link' => 'esc_url_raw',
  );

  foreach ( $sanitize_fields as $meta_key => $sanitize_callback ) {
    if ( isset( $_POST[ $meta_key ] ) ) {
      update_post_meta( $post_id, $meta_key, call_user_func( $sanitize_callback, wp_unslash( $_POST[ $meta_key ] ) ) );
    }
  }
}
add_action( 'save_post', 'eit_dbz_save_meta_box' );