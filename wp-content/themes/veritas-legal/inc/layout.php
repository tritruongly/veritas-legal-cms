<?php
/** Thành phần bố cục dùng chung: icon, menu con, chia phần nội dung, form tư vấn. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vl_icon( $name ) {
	$paths = array(
		'phone'     => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/>',
		'mail'      => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m2 7 10 7L22 7"/>',
		'pin'       => '<path d="M12 22s7-7.1 7-12a7 7 0 1 0-14 0c0 4.900 7 12 7 12z"/><circle cx="12" cy="10" r="2.500"/>',
		'chat'      => '<path d="M21 12a8 8 0 0 1-11.600 7.100L4 21l1.900-5.400A8 8 0 1 1 21 12z"/>',
		'briefcase' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12.500h18"/>',
		'home'      => '<path d="M3 11 12 3l9 8M5 9.500V21h14V9.500M10 21v-6h4v6"/>',
		'bulb'      => '<path d="M9 18h6M10 21h4M8.500 15a6 6 0 1 1 7 0c-.6.5-1 1.200-1 2v1h-5v-1c0-.8-.4-1.500-1-2z"/>',
		'users'     => '<circle cx="9" cy="8" r="3.500"/><path d="M2.500 20a6.500 6.500 0 0 1 13 0M16 4.800a3.500 3.500 0 0 1 0 6.400M18 14.300a6.500 6.500 0 0 1 3.500 5.700"/>',
		'receipt'   => '<path d="M5 3v18l2.300-1.500L9.700 21l2.300-1.500 2.300 1.500 2.400-1.500L19 21V3zM9 8h6M9 12h6"/>',
		'scale'     => '<path d="M12 3v18M7 21h10M4 7h16M4 7l-2.500 6a2.700 2.700 0 0 0 5 0zM20 7l-2.500 6a2.700 2.700 0 0 0 5 0z"/>',
		'shield'    => '<path d="M12 3 4 6v6c0 4.500 3.300 7.800 8 9 4.700-1.200 8-4.500 8-9V6zM9 12l2 2 4-4"/>',
		'clock'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.500 2"/>',
		'wallet'    => '<rect x="3" y="6" width="18" height="14" rx="2"/><path d="M3 10h18M16 15h2"/>',
		'check'     => '<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>',
	);
	return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.700" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ( $paths[ $name ] ?? $paths['scale'] ) . '</svg>';
}

/** Trang con của "Lĩnh vực hành nghề". */
function vl_areas() {
	$page = vl_page( 'linh-vuc' );
	return $page ? get_pages( array( 'parent' => $page->ID, 'sort_column' => 'menu_order' ) ) : array();
}

function vl_area_icon( $slug ) {
	$map = array(
		'doanh-nghiep'            => 'briefcase',
		'hop-dong-tu-van-phap-ly' => 'receipt',
		'giay-phep-thu-tuc'       => 'bulb',
		'dat-dai-bat-dong-san'    => 'home',
		'giai-quyet-tranh-chap'   => 'users',
		'ho-tro-to-tung'          => 'scale',
	);
	return vl_icon( $map[ $slug ] ?? 'scale' );
}

/** Menu chính: tự thêm các lĩnh vực làm menu con, trừ khi menu đã có sẵn mục con. */
add_filter( 'wp_nav_menu_objects', function ( $items, $args ) {
	$areas = vl_page( 'linh-vuc' );
	if ( 'primary' !== $args->theme_location || ! $areas ) {
		return $items;
	}
	foreach ( $items as $item ) {
		if ( 'page' !== $item->object || (int) $item->object_id !== $areas->ID || in_array( (string) $item->ID, array_map( 'strval', wp_list_pluck( $items, 'menu_item_parent' ) ), true ) ) {
			continue;
		}
		$item->classes[] = 'menu-item-has-children';
		foreach ( vl_areas() as $page ) {
			$child                   = wp_setup_nav_menu_item( clone $page );
			$child->db_id            = $page->ID;
			$child->menu_item_parent = $item->ID;
			$child->current          = is_page( $page->ID );
			$items[]                 = $child;
		}
		break;
	}
	return $items;
}, 10, 2 );

/**
 * Chia nội dung trang theo từng tiêu đề H2 để mỗi phần có nền riêng.
 * Nếu H2 nằm trong khối lồng nhau thì giữ nguyên một phần, tránh vỡ HTML.
 */
function vl_sections( $html ) {
	$parts = array_values( array_filter( array_map( 'trim', preg_split( '/(?=<h2\b)/i', $html ) ) ) );
	foreach ( $parts as $part ) {
		if ( preg_match_all( '/<div\b/i', $part ) !== preg_match_all( '/<\/div>/i', $part ) ) {
			return array( $html );
		}
	}
	return $parts;
}

function vl_map( $address ) {
	if ( $address ) {
		printf(
			'<iframe class="map" src="%s" title="%s" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>',
			esc_url( 'https://www.google.com/maps?output=embed&hl=' . ( 'zh' === vl_lang() ? 'zh-CN' : vl_lang() ) . '&q=' . rawurlencode( $address ) ),
			esc_attr( vl_t( 'Bản đồ trụ sở Veritas Legal' ) )
		);
	}
}

/* ---------- Form yêu cầu tư vấn: lưu vào wp-admin > Yêu cầu tư vấn ---------- */

add_action( 'init', function () {
	register_post_type( 'vl_lead', array(
		'labels'       => array( 'name' => 'Yêu cầu tư vấn', 'singular_name' => 'Yêu cầu tư vấn', 'edit_item' => 'Xem yêu cầu' ),
		'public'       => false,
		'show_ui'      => true,
		'menu_icon'    => 'dashicons-format-chat',
		'supports'     => array( 'title', 'editor' ),
		'capabilities' => array_fill_keys(
			array( 'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts', 'publish_posts', 'read_private_posts', 'delete_posts', 'create_posts' ),
			'manage_options'
		),
	) );
} );

function vl_lead_draft() {
	$token = sanitize_key( $_COOKIE['vl_lead_draft'] ?? '' );
	$draft = $token ? get_transient( 'vl_lead_draft_' . $token ) : null;
	return is_array( $draft ) ? $draft : array();
}

function vl_lead_store_draft( $draft ) {
	$token = wp_generate_password( 20, false );
	set_transient( 'vl_lead_draft_' . $token, $draft, 30 * MINUTE_IN_SECONDS );
	setcookie( 'vl_lead_draft', $token, time() + 30 * MINUTE_IN_SECONDS, COOKIEPATH ?: '/', COOKIE_DOMAIN, is_ssl(), true );
}

function vl_lead_clear_draft() {
	$token = sanitize_key( $_COOKIE['vl_lead_draft'] ?? '' );
	if ( $token ) {
		delete_transient( 'vl_lead_draft_' . $token );
	}
	setcookie( 'vl_lead_draft', '', time() - HOUR_IN_SECONDS, COOKIEPATH ?: '/', COOKIE_DOMAIN, is_ssl(), true );
}

function vl_handle_lead() {
	$post    = wp_unslash( $_POST );
	$text    = fn( $key, $max ) => is_string( $post[ $key ] ?? null ) ? mb_substr( sanitize_textarea_field( $post[ $key ] ), 0, $max ) : '';
	$name    = str_replace( "\n", ' ', $text( 'name', 100 ) );
	$phone   = preg_replace( '/[^\d+]/', '', $text( 'phone', 30 ) );
	$email   = sanitize_email( $text( 'email', 150 ) );
	$message = $text( 'message', 3000 );
	$topic   = str_replace( "\n", ' ', $text( 'topic', 180 ) );
	$token   = sanitize_key( $text( 'lead_token', 40 ) );
	$key     = 'vl_lead_' . md5( $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] );
	$sent    = (int) get_transient( $key );
	$errors  = array();
	$ok      = false;
	$back    = remove_query_arg( 'tu-van', wp_get_referer() ?: home_url( '/' ) );
	if ( function_exists( 'pll_switch_language' ) ) {
		pll_switch_language( sanitize_key( $text( 'lang_code', 10 ) ) ?: 'vi' );
	}

	if ( $token && get_transient( 'vl_lead_done_' . $token ) ) {
		vl_lead_clear_draft();
		wp_safe_redirect( add_query_arg( 'tu-van', 'ok', $back ) . '#tu-van' );
		exit;
	}

	if ( ! wp_verify_nonce( $text( '_vllead', 50 ), 'vl_lead' ) || '' !== $text( 'website', 50 ) || $sent >= 5 ) {
		$errors['form'] = true;
	}
	if ( ! preg_match( '/^\+?\d{9,14}$/', $phone ) ) {
		$errors['phone'] = vl_t( 'Nhập số điện thoại gồm 9 đến 14 chữ số.' );
	}
	if ( '' !== $text( 'email', 150 ) && ! is_email( $email ) ) {
		$errors['email'] = vl_t( 'Email chưa đúng định dạng.' );
	}
	if ( '' === $message ) {
		$errors['message'] = vl_t( 'Nhập nội dung cần tư vấn.' );
	}

	if ( ! $errors ) {
		$lead = wp_insert_post( wp_slash( array(
			'post_type'    => 'vl_lead',
			'post_status'  => 'private',
			'post_title'   => trim( "$phone $name" ),
			'post_content' => "Họ tên: $name\nĐiện thoại: $phone\nEmail: $email\nChủ đề: $topic\n\n$message",
		) ), true );
		$ok = $lead && ! is_wp_error( $lead );
		if ( $ok ) {
			update_post_meta( $lead, '_vl_lang', sanitize_key( $text( 'lang_code', 10 ) ) );
			set_transient( $key, $sent + 1, 10 * MINUTE_IN_SECONDS );
			if ( $token ) {
				set_transient( 'vl_lead_done_' . $token, 1, 30 * MINUTE_IN_SECONDS );
			}
			vl_lead_clear_draft();
		} else {
			$errors['form'] = true;
		}
	}

	if ( ! $ok ) {
		vl_lead_store_draft( array(
			'name'    => $name,
			'phone'   => $text( 'phone', 30 ),
			'email'   => $text( 'email', 150 ),
			'message' => $message,
			'topic'   => $topic,
			'errors'  => $errors,
		) );
	}
	wp_safe_redirect( add_query_arg( 'tu-van', $ok ? 'ok' : 'loi', $back ) . '#tu-van' );
	exit;
}
add_action( 'admin_post_vl_lead', 'vl_handle_lead' );
add_action( 'admin_post_nopriv_vl_lead', 'vl_handle_lead' );
