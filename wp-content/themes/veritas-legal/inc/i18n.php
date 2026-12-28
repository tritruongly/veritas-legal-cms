<?php
/**
 * Đa ngôn ngữ qua Polylang. Không có Polylang thì website chạy bằng tiếng Việt như thường.
 * Admin sửa bản dịch chữ cố định tại: Ngôn ngữ > Dịch chuỗi (Languages > Translations).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vl_lang() {
	return ( function_exists( 'pll_current_language' ) ? pll_current_language() : '' ) ?: 'vi';
}

function vl_t( $text ) {
	return function_exists( 'pll__' ) ? pll__( $text ) : $text;
}

function vl_home() {
	return function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
}

function vl_date_format() {
	return array( 'en' => 'j M Y', 'zh' => 'Y年n月j日' )[ vl_lang() ] ?? 'd/m/Y';
}

/** Trang theo slug tiếng Việt, trả về bản dịch của ngôn ngữ đang xem (null nếu chưa dịch). */
function vl_page( $slug ) {
	$page = get_page_by_path( $slug );
	if ( ! $page || ! function_exists( 'pll_get_post' ) || ! pll_current_language() ) {
		return $page;
	}
	$id = pll_get_post( $page->ID );
	return $id ? get_post( $id ) : null;
}

/** Slug của bản tiếng Việt: dùng để chọn icon và template cho mọi bản dịch. */
function vl_base_slug( $post ) {
	$post = get_post( $post );
	$id   = $post && function_exists( 'pll_get_post' ) ? pll_get_post( $post->ID, 'vi' ) : 0;
	return $id ? get_post_field( 'post_name', $id ) : ( $post->post_name ?? '' );
}

// Bản dịch của trang Liên hệ, Lĩnh vực, Tra cứu hồ sơ dùng chung template với bản tiếng Việt.
add_filter( 'page_template_hierarchy', function ( $templates ) {
	$slug = vl_base_slug( get_queried_object_id() );
	if ( $slug ) {
		array_unshift( $templates, "page-$slug.php" );
	}
	return $templates;
} );

/** Cờ của theme nếu có, nếu không thì dùng cờ của Polylang (ngôn ngữ admin tự thêm). */
function vl_flag( $lang ) {
	$file = "/assets/img/flags/{$lang['slug']}.svg";
	$url  = is_file( get_template_directory() . $file ) ? get_template_directory_uri() . $file : $lang['flag'];
	return $url ? sprintf( '<img class="flag" src="%s" width="21" height="14" alt="" />', esc_url( $url ) ) : '';
}

function vl_lang_switcher() {
	$langs = function_exists( 'pll_the_languages' ) ? pll_the_languages( array( 'raw' => 1, 'hide_if_empty' => 0 ) ) : array();
	if ( ! is_array( $langs ) || count( $langs ) < 2 ) {
		return;
	}
	$items   = '';
	$current = '';
	foreach ( $langs as $lang ) {
		$flag = vl_flag( $lang );
		if ( $lang['current_lang'] ) {
			$current = $flag;
		}
		$items .= sprintf( '<li><a href="%s" lang="%s" hreflang="%2$s"%s>%s%s</a></li>', esc_url( $lang['url'] ), esc_attr( $lang['locale'] ), $lang['current_lang'] ? ' aria-current="true"' : '', $flag, esc_html( $lang['name'] ) );
	}
	printf( '<details class="lang"><summary aria-label="%s">%s<span>%s</span></summary><ul>%s</ul></details>', esc_attr( vl_t( 'Chọn ngôn ngữ' ) ), $current, esc_html( strtoupper( vl_lang() ) ), $items ); // phpcs:ignore
}

/** Các mục trong Tùy biến có thể dịch. */
const VL_TRANSLATED_OPTIONS = array( 'address', 'mail_addr', 'hours', 'news_lead' );

add_action( 'init', function () {
	if ( ! function_exists( 'pll_register_string' ) || ! ( is_admin() || ( defined( 'WP_CLI' ) && WP_CLI ) ) ) {
		return;
	}
	foreach ( array_keys( require __DIR__ . '/strings.php' ) as $text ) {
		pll_register_string( mb_substr( $text, 0, 40 ), $text, 'Veritas Legal', mb_strlen( $text ) > 80 );
	}
	foreach ( VL_TRANSLATED_OPTIONS as $key ) {
		if ( vl_opt_raw( $key ) ) {
			pll_register_string( vl_fields()[ $key ][0], vl_opt_raw( $key ), 'Thông tin công ty' );
		}
	}
} );
