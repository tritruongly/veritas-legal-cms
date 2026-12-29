<?php
/**
 * Veritas Legal theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const VL_FONTS = 'https://fonts.googleapis.com/css2?family=Source+Serif+4:ital,opsz,wght@0,8..60,500;0,8..60,600;1,8..60,500&family=Be+Vietnam+Pro:wght@300;400;500;600&display=swap';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'editor-styles' );
	add_editor_style( array( VL_FONTS, 'assets/css/editor.css' ) );

	add_image_size( 'vl-card', 720, 450, true );
	add_image_size( 'vl-hero', 1400, 600, true );

	register_nav_menus( array(
		'primary'        => 'Menu chính',
		'footer_areas'   => 'Footer: Lĩnh vực',
		'footer_company' => 'Footer: Công ty',
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'vl-fonts', VL_FONTS, array(), null );
	wp_enqueue_style( 'vl-main', "$uri/assets/css/main.css", array(), filemtime( "$dir/assets/css/main.css" ) );
	wp_enqueue_style( 'vl-wp', "$uri/assets/css/wp.css", array( 'vl-main' ), filemtime( "$dir/assets/css/wp.css" ) );
	wp_enqueue_style( 'vl-site', "$uri/assets/css/site.css", array( 'vl-wp' ), filemtime( "$dir/assets/css/site.css" ) );
	wp_enqueue_script( 'vl-main', "$uri/assets/js/main.js", array(), filemtime( "$dir/assets/js/main.js" ), true );
} );

/* ---------- Thông tin công ty (Giao diện > Tùy biến) ---------- */

function vl_fields() {
	return array(
		'hotline'   => array( 'Hotline', '' ),
		'hotline2'  => array( 'Hotline 2', '' ),
		'zalo'      => array( 'Số Zalo', '' ),
		'email'     => array( 'Email', '' ),
		'address'   => array( 'Địa chỉ trụ sở', '' ),
		'mail_addr' => array( 'Địa chỉ gửi thư', '' ),
		'hours'     => array( 'Giờ làm việc', '' ),
		'cta_url'   => array( 'Link nút Đặt lịch / Liên hệ', '/lien-he/' ),
		'news_lead' => array( 'Mô tả trang Tin tức', 'Cập nhật văn bản pháp luật, phân tích chuyên sâu và hoạt động của Veritas Legal.' ),
	);
}

function vl_opt_raw( $key ) {
	return get_theme_mod( "vl_$key", vl_fields()[ $key ][1] );
}

function vl_opt( $key ) {
	return in_array( $key, VL_TRANSLATED_OPTIONS, true ) ? vl_t( vl_opt_raw( $key ) ) : vl_opt_raw( $key );
}

function vl_tel( $number ) {
	$digits = preg_replace( '/\D/', '', $number );
	if ( str_starts_with( $digits, '0' ) ) {
		$digits = '84' . substr( $digits, 1 );
	}
	return 'tel:+' . $digits;
}

/** Số nội địa trên bản tiếng Việt; bản Anh và Trung dùng dạng +84. */
function vl_phone( $number ) {
	if ( 'vi' === vl_lang() ) {
		return $number;
	}
	$digits = preg_replace( '/\D/', '', $number );
	if ( str_starts_with( $digits, '0' ) ) {
		$digits = '84' . substr( $digits, 1 );
	}
	if ( preg_match( '/^84(\d{3})(\d{3})(\d{3})$/', $digits, $m ) ) {
		return "+84 {$m[1]} {$m[2]} {$m[3]}";
	}
	return $number;
}

function vl_zalo_url() {
	$number = preg_replace( '/\D/', '', vl_opt( 'zalo' ) );
	return $number ? 'https://zalo.me/' . $number : '';
}

/** Trang danh sách tin tức (Cài đặt > Đọc > Trang bài viết). */
function vl_news_url() {
	$page = (int) get_option( 'page_for_posts' );
	return $page ? get_permalink( $page ) : vl_home();
}

function vl_cta_url() {
	$url = vl_opt( 'cta_url' );
	if ( ! str_starts_with( $url, '/' ) ) {
		return $url;
	}
	$page = vl_page( trim( $url, '/' ) );
	return $page ? get_permalink( $page ) : home_url( $url );
}

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'vl_company', array( 'title' => 'Thông tin công ty', 'priority' => 25 ) );
	foreach ( vl_fields() as $key => $field ) {
		$wp_customize->add_setting( "vl_$key", array( 'default' => $field[1], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "vl_$key", array( 'label' => $field[0], 'section' => 'vl_company', 'type' => 'text' ) );
	}
} );

/* ---------- Chức danh tác giả (Hồ sơ người dùng) ---------- */

add_filter( 'user_contactmethods', function ( $methods ) {
	$methods['vl_title'] = 'Chức danh (hiện dưới tên tác giả)';
	return $methods;
} );

/* ---------- Helpers hiển thị ---------- */

function vl_reading_time( $post = null ) {
	$text  = trim( wp_strip_all_tags( get_post_field( 'post_content', $post ) ) );
	$words = $text === '' ? 0 : count( preg_split( '/\s+/u', $text ) );
	if ( 'zh' === vl_lang() ) {
		$words = mb_strlen( $text ) / 2; // Tiếng Trung không có dấu cách giữa các từ.
	}
	return sprintf( vl_t( '%d phút đọc' ), max( 1, (int) ceil( $words / 220 ) ) );
}

function vl_tag() {
	$cats = get_the_category();
	if ( $cats ) {
		printf( '<a class="tag" href="%s">%s</a>', esc_url( get_category_link( $cats[0] ) ), esc_html( $cats[0]->name ) );
	}
}

function vl_thumb( $class = '', $size = 'vl-card' ) {
	$has = has_post_thumbnail();
	printf(
		'<a href="%s" class="thumb %s" tabindex="-1" aria-hidden="true">%s</a>',
		esc_url( get_permalink() ),
		esc_attr( trim( $class . ( $has ? ' has-img' : '' ) ) ),
		$has ? get_the_post_thumbnail( null, $size ) : ''
	);
}

/** Hai chữ cái cuối của tên, ví dụ "LS. Nguyễn Minh An" => "MA". */
function vl_initials( $name ) {
	$parts = array_slice( preg_split( '/\s+/u', trim( $name ) ), -2 );
	return mb_strtoupper( implode( '', array_map( fn( $p ) => mb_substr( $p, 0, 1 ), $parts ) ) );
}

add_filter( 'nav_menu_link_attributes', function ( $atts, $item ) {
	$is_news = untrailingslashit( $item->url ) === untrailingslashit( vl_news_url() );
	if ( $item->current || ( $is_news && ( is_single() || is_archive() || is_search() ) ) ) {
		$atts['class'] = 'is-active';
	}
	return $atts;
}, 10, 2 );

add_filter( 'excerpt_length', fn() => 28 );
add_filter( 'excerpt_more', fn() => '…' );

/* ---------- Mục lục: gắn id cho các H2 trong bài ---------- */

function vl_toc_content( $html ) {
	$toc  = array();
	$html = preg_replace_callback( '/<h2\b([^>]*)>(.*?)<\/h2>/is', function ( $m ) use ( &$toc ) {
		$id    = 'muc-' . ( count( $toc ) + 1 );
		$attrs = preg_replace( '/\sid=("|\').*?\1/i', '', $m[1] );
		// Bỏ số thứ tự gõ tay vì mục lục tự đánh số.
		$toc[ $id ] = preg_replace( '/^\d+\.\s*/', '', wp_strip_all_tags( $m[2] ) );
		return "<h2 id=\"$id\"$attrs>{$m[2]}</h2>";
	}, $html );
	return array( $html, $toc );
}

/* ---------- Đọc nhiều nhất ---------- */

add_action( 'template_redirect', function () {
	if ( is_singular( 'post' ) && ! is_user_logged_in() && ! is_preview() ) {
		$id = get_queried_object_id();
		update_post_meta( $id, '_vl_views', (int) get_post_meta( $id, '_vl_views', true ) + 1 );
	}
} );

/* ---------- Đăng ký bản tin: lưu vào wp-admin > Đăng ký bản tin ---------- */

add_action( 'init', function () {
	register_post_type( 'vl_subscriber', array(
		'labels'          => array( 'name' => 'Đăng ký bản tin', 'singular_name' => 'Email đăng ký' ),
		'public'          => false,
		'show_ui'         => true,
		'menu_icon'       => 'dashicons-email',
		'supports'        => array( 'title' ),
		'capabilities'    => array_fill_keys(
			array( 'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts', 'publish_posts', 'read_private_posts', 'delete_posts', 'create_posts' ),
			'manage_options'
		),
	) );
	add_post_type_support( 'page', 'excerpt' );
	register_block_pattern_category( 'veritas', array( 'label' => 'Veritas Legal' ) );
} );

function vl_handle_subscribe() {
	$back = wp_get_referer() ?: home_url( '/' );
	$ok   = false;
	if ( wp_verify_nonce( $_POST['_vlnonce'] ?? '', 'vl_subscribe' ) && empty( $_POST['website'] ) ) {
		$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
		if ( is_email( $email ) ) {
			$exists = get_posts( array( 'post_type' => 'vl_subscriber', 'title' => $email, 'post_status' => 'any', 'fields' => 'ids', 'numberposts' => 1 ) );
			$ok     = $exists || wp_insert_post( array( 'post_type' => 'vl_subscriber', 'post_title' => $email, 'post_status' => 'private' ) );
		}
	}
	wp_safe_redirect( add_query_arg( 'dang-ky', $ok ? 'ok' : 'loi', $back ) . '#ban-tin' );
	exit;
}
add_action( 'admin_post_vl_subscribe', 'vl_handle_subscribe' );
add_action( 'admin_post_nopriv_vl_subscribe', 'vl_handle_subscribe' );

add_filter( 'document_title_parts', function ( $parts ) {
	if ( ! is_front_page() ) {
		return $parts;
	}
	return array( 'title' => vl_t( 'Công ty Luật Veritas tại TP.HCM | Tư vấn pháp lý' ) );
} );

add_filter( 'pll_rel_hreflang_attributes', function ( $hreflangs ) {
	if ( isset( $hreflangs['zh'] ) ) {
		$hreflangs['zh-Hans'] = $hreflangs['zh'];
		unset( $hreflangs['zh'] );
	}
	return $hreflangs;
} );

/* ---------- SEO cơ bản (tự tắt nếu cài Yoast / Rank Math) ---------- */

add_action( 'wp_head', function () {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	$desc = is_front_page() ? vl_t( 'Veritas trong tiếng Latin mang ý nghĩa “Sự thật”. Chúng tôi lấy sự chính trực làm nền tảng, sự tận tâm làm cam kết và tính chuyên nghiệp làm chuẩn mực trong mọi giải pháp pháp lý.' ) : ( is_singular() ? get_the_excerpt( get_queried_object_id() ) : vl_opt( 'news_lead' ) );
	printf( '<meta name="description" content="%s" />' . "\n", esc_attr( wp_strip_all_tags( $desc ) ) );
	printf( '<meta property="og:title" content="%s" />' . "\n", esc_attr( wp_get_document_title() ) );
	printf( '<meta property="og:description" content="%s" />' . "\n", esc_attr( wp_strip_all_tags( $desc ) ) );
	if ( is_singular() && has_post_thumbnail() ) {
		printf( '<meta property="og:image" content="%s" />' . "\n", esc_url( get_the_post_thumbnail_url( null, 'vl-hero' ) ) );
	}
} );

/* ---------- Giảm tải cho server nhỏ ---------- */

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'xmlrpc_enabled', '__return_false' );

require __DIR__ . '/inc/i18n.php';
require __DIR__ . '/inc/layout.php';
