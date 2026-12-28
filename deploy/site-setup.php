<?php
/** Thiết lập ban đầu cho website thật: chuyên mục, trang Liên hệ, menu. Không tạo bài mẫu. */

if ( get_option( 'vl_site_ready' ) ) {
	WP_CLI::success( 'Website đã được thiết lập, bỏ qua.' );
	return;
}

wp_delete_post( 1, true );
wp_delete_post( 2, true );

$cats = array();
foreach ( array( 'Doanh nghiệp', 'Đất đai & BĐS', 'Sở hữu trí tuệ', 'Lao động', 'Thuế', 'Hoạt động công ty' ) as $name ) {
	$term = term_exists( $name, 'category' ) ?: wp_insert_term( $name, 'category' );
	if ( is_wp_error( $term ) ) {
		WP_CLI::error( $term );
	}
	$cats[] = (int) $term['term_id'];
}
update_option( 'default_category', $cats[0] );
wp_delete_term( 1, 'category' );

$contact = wp_insert_post( array( 'post_type' => 'page', 'post_name' => 'lien-he', 'post_title' => 'Liên hệ', 'post_status' => 'publish' ), true );
if ( is_wp_error( $contact ) ) {
	WP_CLI::error( $contact );
}

$news         = array( 'menu-item-type' => 'custom', 'menu-item-title' => 'Tin tức', 'menu-item-url' => home_url( '/' ) );
$contact_item = array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $contact );
$areas        = array_map( fn( $id ) => array( 'menu-item-type' => 'taxonomy', 'menu-item-object' => 'category', 'menu-item-object-id' => $id ), array_slice( $cats, 0, 5 ) );

$locations = array();
foreach ( array(
	'primary'        => array( 'Menu chính', array( $news, $contact_item ) ),
	'footer_areas'   => array( 'Footer lĩnh vực', $areas ),
	'footer_company' => array( 'Footer công ty', array( $news, $contact_item ) ),
) as $location => $menu ) {
	$id = wp_create_nav_menu( $menu[0] );
	foreach ( $menu[1] as $item ) {
		wp_update_nav_menu_item( $id, 0, $item + array( 'menu-item-status' => 'publish' ) );
	}
	$locations[ $location ] = $id;
}
set_theme_mod( 'nav_menu_locations', $locations );

update_option( 'vl_site_ready', 1 );
WP_CLI::success( 'Đã tạo chuyên mục, trang Liên hệ và menu.' );
