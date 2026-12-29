<?php
/**
 * Plugin Name: Veritas – Theo dõi hồ sơ
 * Description: Nhận, cập nhật và cho khách hàng theo dõi tiến độ hồ sơ. Không lưu file giấy tờ của khách.
 * Version: 1.0.0
 * Requires PHP: 8.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const VLHS_VERSION = '1.0.0';
const VLHS_CAP     = 'vl_manage_cases';
const VLHS_ROLE    = 'vl_client';
const VLHS_PAGE    = 'ho-so';

/** Các trường nhập của hồ sơ: khóa => nhãn. */
const VLHS_FIELDS = array(
	'name'         => 'Họ tên / Công ty',
	'phone'        => 'Số điện thoại (Zalo)',
	'email'        => 'Email',
	'service'      => 'Dịch vụ',
	'mode'         => 'Hình thức',
	'assignee'     => 'Người phụ trách',
	'agency'       => 'Cơ quan tiếp nhận',
	'receipt'      => 'Số biên nhận',
	'submitted'    => 'Ngày nộp',
	'due'          => 'Ngày hẹn trả kết quả',
	'docs_have'    => 'Giấy tờ đã nhận',
	'docs_missing' => 'Giấy tờ còn thiếu',
	'lang'         => 'Ngôn ngữ của khách',
);

require __DIR__ . '/inc/admin.php';
require __DIR__ . '/inc/portal.php';

/* ---------- Đa ngôn ngữ (Polylang) ---------- */

/** wp-admin luôn hiện tiếng Việt; trang khách theo ngôn ngữ đang xem, hoặc theo $lang nếu có. */
function vlhs_t( $text, $lang = '' ) {
	if ( $lang ) {
		return function_exists( 'pll_translate_string' ) ? pll_translate_string( $text, $lang ) : $text;
	}
	return ! is_admin() && function_exists( 'pll__' ) ? pll__( $text ) : $text;
}

function vlhs_languages() {
	return function_exists( 'pll_languages_list' ) ? array_combine( pll_languages_list(), pll_languages_list( array( 'fields' => 'name' ) ) ) : array();
}

add_action( 'init', function () {
	if ( function_exists( 'pll_register_string' ) && ( is_admin() || ( defined( 'WP_CLI' ) && WP_CLI ) ) ) {
		foreach ( array_keys( require __DIR__ . '/inc/strings.php' ) as $text ) {
			pll_register_string( mb_substr( $text, 0, 40 ), $text, 'Theo dõi hồ sơ', mb_strlen( $text ) > 80 );
		}
	}
} );

/** Đang xem trang tra cứu hồ sơ, ở bất kỳ ngôn ngữ nào. */
function vlhs_is_portal() {
	$page = is_page() ? get_page_by_path( VLHS_PAGE ) : null;
	$id   = get_queried_object_id();
	return $page && ( $page->ID === $id || ( function_exists( 'pll_get_post' ) && (int) pll_get_post( $id, 'vi' ) === $page->ID ) );
}

/* ---------- Trạng thái ---------- */

function vlhs_modes() {
	return array(
		'full' => vlhs_t( 'Giao hết cho công ty' ),
		'self' => vlhs_t( 'Khách tự đi nộp' ),
	);
}

/** Các bước chính, tên bước thay đổi theo hình thức. */
function vlhs_steps( $mode, $lang = '' ) {
	$self  = 'self' === $mode;
	$steps = array(
		'new'       => 'Tiếp nhận yêu cầu',
		'consult'   => 'Tư vấn, báo giá',
		'docs'      => $self ? 'Nhận giấy tờ qua Zalo' : 'Nhận giấy tờ, ủy quyền',
		'ready'     => $self ? 'Hồ sơ sẵn sàng để khách đi nộp' : 'Soạn xong hồ sơ',
		'submitted' => $self ? 'Khách đã nộp hồ sơ' : 'Công ty đã nộp hồ sơ',
		'result'    => 'Có kết quả',
		'done'      => $self ? 'Hoàn tất' : 'Đã bàn giao kết quả',
	);
	return array_map( fn( $text ) => vlhs_t( $text, $lang ), $steps );
}

function vlhs_statuses( $mode, $lang = '' ) {
	return vlhs_steps( $mode, $lang ) + array(
		'supplement' => vlhs_t( 'Cần bổ sung giấy tờ', $lang ),
		'cancelled'  => vlhs_t( 'Đã hủy', $lang ),
	);
}

function vlhs_status_label( $case, $lang = '' ) {
	return vlhs_statuses( $case['mode'], $lang )[ $case['status'] ] ?? '';
}

/* ---------- Dữ liệu ---------- */

function vlhs_phone( $value ) {
	$digits = preg_replace( '/\D/', '', (string) $value );
	return str_starts_with( $digits, '84' ) && strlen( $digits ) >= 11 ? '0' . substr( $digits, 2 ) : $digits;
}

function vlhs_get( $id ) {
	$case = array( 'id' => $id );
	foreach ( array_keys( VLHS_FIELDS ) as $key ) {
		$case[ $key ] = (string) get_post_meta( $id, "_vlhs_$key", true );
	}
	$case['mode']   = $case['mode'] ?: 'full';
	$case['status'] = get_post_meta( $id, '_vlhs_status', true ) ?: 'new';
	$case['code']   = (string) get_post_meta( $id, '_vlhs_code', true );
	$case['client'] = (int) get_post_meta( $id, '_vlhs_client', true );
	return $case;
}

/** Lịch sử, mới nhất trước. Mỗi lần cập nhật là một dòng meta nên hai người lưu cùng lúc không ghi đè nhau. */
function vlhs_log( $id ) {
	return array_reverse( array_filter( get_post_meta( $id, '_vlhs_log' ), 'is_array' ) );
}

function vlhs_add_log( $id, $status, $public = '', $internal = '' ) {
	add_post_meta( $id, '_vlhs_log', wp_slash( array(
		'time'     => time(),
		'user'     => get_current_user_id(),
		'status'   => $status,
		'public'   => $public,
		'internal' => $internal,
	) ) );
}

/** Mã có phần ngẫu nhiên để không đoán được từ mã của hồ sơ khác. */
function vlhs_ensure_code( $id ) {
	$code = get_post_meta( $id, '_vlhs_code', true );
	if ( ! $code ) {
		$chars = '23456789ABCDEFGHJKMNPQRSTUVWXYZ';
		$tail  = '';
		for ( $i = 0; $i < 5; $i++ ) {
			$tail .= $chars[ random_int( 0, strlen( $chars ) - 1 ) ];
		}
		$code = sprintf( 'VT-%s-%04d-%s', wp_date( 'ym' ), $id, $tail );
		update_post_meta( $id, '_vlhs_code', $code );
	}
	return $code;
}

function vlhs_client_by_phone( $phone ) {
	$user = $phone ? get_user_by( 'login', $phone ) : false;
	return $user && array( VLHS_ROLE ) === array_values( $user->roles ) ? $user : null;
}

/** Đồng bộ mã, tiêu đề (dùng cho ô tìm kiếm) và tài khoản khách sau khi lưu. */
function vlhs_sync( $id ) {
	global $wpdb;
	$code   = vlhs_ensure_code( $id );
	$case   = vlhs_get( $id );
	$client = vlhs_client_by_phone( $case['phone'] );
	update_post_meta( $id, '_vlhs_client', $client ? $client->ID : 0 );
	$wpdb->update( $wpdb->posts, array( 'post_title' => trim( "$code · {$case['name']} · {$case['phone']}", ' ·' ) ), array( 'ID' => $id ) );
	clean_post_cache( $id );
}

function vlhs_find( $code, $phone ) {
	$ids = get_posts( array(
		'post_type'   => 'vl_case',
		'post_status' => 'private',
		'numberposts' => 1,
		'fields'      => 'ids',
		'meta_query'  => array(
			array( 'key' => '_vlhs_code', 'value' => $code ),
			array( 'key' => '_vlhs_phone', 'value' => $phone ),
		),
	) );
	return $ids ? vlhs_get( $ids[0] ) : null;
}

function vlhs_date_format( $lang = '' ) {
	$lang = $lang ?: ( ! is_admin() && function_exists( 'pll_current_language' ) ? pll_current_language() : 'vi' );
	return array( 'en' => 'j M Y', 'zh' => 'Y年n月j日' )[ $lang ] ?? 'd/m/Y';
}

function vlhs_date( $ymd, $lang = '' ) {
	$time = $ymd ? strtotime( $ymd ) : false;
	return $time ? gmdate( vlhs_date_format( $lang ), $time ) : '';
}

function vlhs_is_open( $case ) {
	return ! in_array( $case['status'], array( 'result', 'done', 'cancelled' ), true );
}

function vlhs_portal_url( $lang = '' ) {
	$page = get_page_by_path( VLHS_PAGE );
	$id   = $page && function_exists( 'pll_get_post' ) ? pll_get_post( $page->ID, $lang ?: ( is_admin() ? 'vi' : '' ) ) : 0;
	return $page ? get_permalink( $id ?: $page ) : home_url( '/' . VLHS_PAGE . '/' );
}

function vlhs_contact_url() {
	$page = get_page_by_path( 'lien-he' );
	$id   = $page && function_exists( 'pll_get_post' ) ? pll_get_post( $page->ID ) : 0;
	return $page ? get_permalink( $id ?: $page ) : home_url( '/lien-he/' );
}

/* ---------- Kiểu dữ liệu, vai trò, trang ---------- */

function vlhs_caps() {
	// Nhân viên xem và sửa; chỉ quản trị viên được xóa.
	return array_fill_keys( array( 'edit_post', 'read_post', 'edit_posts', 'edit_others_posts', 'edit_private_posts', 'edit_published_posts', 'publish_posts', 'read_private_posts', 'create_posts' ), VLHS_CAP )
		+ array_fill_keys( array( 'delete_post', 'delete_posts', 'delete_others_posts', 'delete_private_posts', 'delete_published_posts' ), 'manage_options' );
}

add_action( 'init', function () {
	register_post_type( 'vl_case', array(
		'labels'              => array(
			'name'               => 'Hồ sơ khách hàng',
			'singular_name'      => 'Hồ sơ',
			'menu_name'          => 'Hồ sơ khách hàng',
			'add_new'            => 'Tạo hồ sơ',
			'add_new_item'       => 'Tạo hồ sơ mới',
			'edit_item'          => 'Cập nhật hồ sơ',
			'search_items'       => 'Tìm mã, tên, số điện thoại',
			'not_found'          => 'Chưa có hồ sơ nào.',
			'not_found_in_trash' => 'Thùng rác trống.',
			'all_items'          => 'Tất cả hồ sơ',
		),
		'public'              => false,
		'show_ui'             => true,
		'show_in_rest'        => false,
		'exclude_from_search' => true,
		'can_export'          => false,
		'menu_icon'           => 'dashicons-portfolio',
		'menu_position'       => 3,
		'supports'            => false,
		'capabilities'        => vlhs_caps(),
	) );

	if ( get_option( 'vlhs_version' ) !== VLHS_VERSION ) {
		vlhs_install();
	}
} );

// Nhân viên hồ sơ cũng xem được mục "Yêu cầu tư vấn" của theme.
add_filter( 'register_vl_lead_post_type_args', function ( $args ) {
	$args['capabilities'] = vlhs_caps();
	return $args;
} );

function vlhs_install() {
	add_role( 'vl_staff', 'Nhân viên hồ sơ', array( 'read' => true, VLHS_CAP => true ) );
	add_role( VLHS_ROLE, 'Khách hàng', array() );
	get_role( 'administrator' )?->add_cap( VLHS_CAP );

	$page = get_page_by_path( VLHS_PAGE );
	$id   = $page ? $page->ID : wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_name'    => VLHS_PAGE,
		'post_title'   => 'Tra cứu hồ sơ',
		'post_excerpt' => 'Theo dõi hồ sơ của bạn đang ở bước nào.',
		'post_content' => '<!-- wp:shortcode -->[veritas_ho_so]<!-- /wp:shortcode -->',
	) );
	$menu = get_nav_menu_locations()['primary'] ?? 0;
	if ( ! $page && $id && $menu ) {
		wp_update_nav_menu_item( $menu, 0, array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $id, 'menu-item-status' => 'publish' ) );
	}
	update_option( 'vlhs_version', VLHS_VERSION );
}
