<?php
/** Trang khách hàng: tra cứu bằng mã + số điện thoại, hoặc đăng nhập xem tất cả hồ sơ. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vlhs_is_client( $user = null ) {
	$user = $user ?: wp_get_current_user();
	return $user->exists() && in_array( VLHS_ROLE, $user->roles, true ) && ! $user->has_cap( VLHS_CAP );
}

/* ---------- Giới hạn số lần thử sai ---------- */

function vlhs_throttle_keys( $subject ) {
	$ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? '';
	return array( 'vlhs_ip_' . md5( $ip ), 'vlhs_id_' . md5( strtolower( $subject ) ) );
}

function vlhs_blocked( $subject ) {
	foreach ( vlhs_throttle_keys( $subject ) as $key ) {
		if ( (int) get_transient( $key ) >= 10 ) {
			return true;
		}
	}
	return false;
}

function vlhs_fail( $subject ) {
	foreach ( vlhs_throttle_keys( $subject ) as $key ) {
		set_transient( $key, (int) get_transient( $key ) + 1, 15 * MINUTE_IN_SECONDS );
	}
}

// Áp dụng cho mọi đường đăng nhập, kể cả wp-login.php.
add_filter( 'authenticate', function ( $user, $login ) {
	return $login && vlhs_blocked( $login ) ? new WP_Error( 'vlhs_blocked', vlhs_t( 'Bạn đã thử sai quá nhiều lần. Vui lòng thử lại sau 15 phút.' ) ) : $user;
}, 100, 2 );
add_action( 'wp_login_failed', function ( $login, $error = null ) {
	if ( ! $error || 'vlhs_blocked' !== $error->get_error_code() ) {
		vlhs_fail( $login );
	}
}, 10, 2 );
add_filter( 'login_errors', fn( $message ) => str_contains( $message, vlhs_t( 'Bạn đã thử sai quá nhiều lần. Vui lòng thử lại sau 15 phút.' ) ) ? $message : 'Thông tin đăng nhập chưa đúng.' );

/* ---------- Khách không vào wp-admin, không lộ qua trang tác giả ---------- */

add_action( 'admin_init', function () {
	if ( vlhs_is_client() && ! wp_doing_ajax() && 'admin-post.php' !== ( $GLOBALS['pagenow'] ?? '' ) ) {
		wp_safe_redirect( vlhs_portal_url() );
		exit;
	}
} );
add_action( 'admin_page_access_denied', function () {
	if ( vlhs_is_client() ) {
		wp_safe_redirect( vlhs_portal_url() );
		exit;
	}
} );
add_filter( 'show_admin_bar', fn( $show ) => vlhs_is_client() ? false : $show );
add_filter( 'login_redirect', fn( $to, $requested, $user ) => $user instanceof WP_User && vlhs_is_client( $user ) ? vlhs_portal_url() : $to, 10, 3 );
add_action( 'template_redirect', function () {
	if ( is_author() && vlhs_is_client( get_userdata( get_queried_object_id() ) ?: new WP_User() ) ) {
		$GLOBALS['wp_query']->set_404();
		status_header( 404 );
	}
}, 1 );

/* ---------- Xử lý form ---------- */

function vlhs_state( $set = null ) {
	static $state = array( 'error' => '', 'notice' => '', 'case' => null );
	if ( $set ) {
		$state = array_merge( $state, $set );
	}
	return $state;
}

add_action( 'template_redirect', function () {
	if ( ! vlhs_is_portal() ) {
		return;
	}
	nocache_headers();
	add_filter( 'wp_robots', 'wp_robots_no_robots' );
	wp_enqueue_style( 'vlhs-portal', plugins_url( 'assets/portal.css', __DIR__ ), array(), filemtime( plugin_dir_path( __DIR__ ) . 'assets/portal.css' ) );

	if ( 'doi' === ( $_GET['mat-khau'] ?? '' ) ) {
		vlhs_state( array( 'notice' => vlhs_t( 'Đã đổi mật khẩu.' ) ) );
	}
	$action = $_POST['vlhs_action'] ?? '';
	if ( ! is_string( $action ) || ! $action ) {
		return;
	}
	if ( ! wp_verify_nonce( $_POST['_vlhs'] ?? '', 'vlhs_portal' ) ) {
		vlhs_state( array( 'error' => vlhs_t( 'Phiên đã hết hạn, vui lòng thử lại.' ) ) );
		return;
	}
	$text = fn( $key ) => is_string( $_POST[ $key ] ?? null ) ? trim( wp_unslash( $_POST[ $key ] ) ) : '';

	if ( 'lookup' === $action ) {
		$code  = strtoupper( preg_replace( '/[^A-Za-z0-9-]/', '', $text( 'code' ) ) );
		$phone = vlhs_phone( $text( 'phone' ) );
		if ( vlhs_blocked( $code ) ) {
			vlhs_state( array( 'error' => vlhs_t( 'Bạn đã thử sai quá nhiều lần. Vui lòng thử lại sau 15 phút.' ) ) );
			return;
		}
		$case = $code && $phone ? vlhs_find( $code, $phone ) : null;
		if ( ! $case ) {
			vlhs_fail( $code );
			vlhs_state( array( 'error' => vlhs_t( 'Không tìm thấy hồ sơ. Bạn kiểm tra lại mã hồ sơ và số điện thoại đã đăng ký.' ) ) );
			return;
		}
		vlhs_state( array( 'case' => $case ) );
	} elseif ( 'login' === $action ) {
		$login = $text( 'login' );
		$phone = vlhs_phone( $login );
		$user  = wp_signon( array(
			'user_login'    => preg_match( '/^[\d+ .\-]+$/', $login ) ? $phone : $login,
			'user_password' => is_string( $_POST['password'] ?? null ) ? wp_unslash( $_POST['password'] ) : '',
			'remember'      => ! empty( $_POST['remember'] ),
		) );
		if ( is_wp_error( $user ) ) {
			vlhs_state( array( 'error' => 'vlhs_blocked' === $user->get_error_code() ? $user->get_error_message() : vlhs_t( 'Số điện thoại hoặc mật khẩu chưa đúng.' ) ) );
			return;
		}
		wp_safe_redirect( vlhs_is_client( $user ) ? vlhs_portal_url() : admin_url( 'edit.php?post_type=vl_case' ) );
		exit;
	} elseif ( 'password' === $action && vlhs_is_client() ) {
		$user = wp_get_current_user();
		$new  = is_string( $_POST['new'] ?? null ) ? wp_unslash( $_POST['new'] ) : '';
		$old  = is_string( $_POST['old'] ?? null ) ? wp_unslash( $_POST['old'] ) : '';
		if ( vlhs_blocked( $user->user_login ) || ! wp_check_password( $old, $user->user_pass, $user->ID ) ) {
			vlhs_fail( $user->user_login );
			vlhs_state( array( 'error' => vlhs_t( 'Mật khẩu hiện tại chưa đúng.' ) ) );
			return;
		}
		if ( mb_strlen( $new ) < 8 ) {
			vlhs_state( array( 'error' => vlhs_t( 'Mật khẩu mới cần ít nhất 8 ký tự.' ) ) );
			return;
		}
		wp_set_password( $new, $user->ID );
		wp_set_auth_cookie( $user->ID );
		wp_safe_redirect( add_query_arg( 'mat-khau', 'doi', vlhs_portal_url() ) );
		exit;
	}
} );

/* ---------- Hiển thị ---------- */

function vlhs_lines( $text ) {
	$items = array_filter( array_map( 'trim', explode( "\n", $text ) ) );
	return $items ? '<ul><li>' . implode( '</li><li>', array_map( 'esc_html', $items ) ) . '</li></ul>' : '';
}

/** $full = true khi khách đã đăng nhập; tra cứu nhanh không hiện số biên nhận và giấy tờ đã nhận. */
function vlhs_render_case( $case, $full ) {
	$log   = vlhs_log( $case['id'] );
	$steps = vlhs_steps( $case['mode'] );
	$keys  = array_keys( $steps );
	// "Cần bổ sung" và "Đã hủy" không phải bước chính: giữ vị trí ở bước gần nhất đã qua.
	$at = $case['status'];
	foreach ( $log as $row ) {
		if ( isset( $steps[ $at ] ) ) {
			break;
		}
		$at = $row['status'];
	}
	$pos  = max( 0, (int) array_search( $at, $keys, true ) );
	$rows = array_filter( array(
		'Hình thức'            => vlhs_modes()[ $case['mode'] ],
		'Cơ quan tiếp nhận'    => $case['agency'],
		'Số biên nhận'         => $full ? $case['receipt'] : '',
		'Ngày nộp'             => vlhs_date( $case['submitted'] ),
		'Ngày hẹn trả kết quả' => vlhs_date( $case['due'] ),
	) );
	ob_start();
	?>
	<div class="hs-case">
		<div class="hs-case__head">
			<div><small><?php echo esc_html( $case['code'] ); ?></small><h3><?php echo esc_html( $case['service'] ?: vlhs_t( 'Hồ sơ pháp lý' ) ); ?></h3></div>
			<span class="hs-status hs-status--<?php echo esc_attr( $case['status'] ); ?>"><?php echo esc_html( vlhs_status_label( $case ) ); ?></span>
		</div>
		<ol class="hs-steps">
			<?php foreach ( $keys as $i => $key ) : ?>
			<li class="<?php echo $i < $pos || 'done' === $case['status'] ? 'is-done' : ( $i === $pos ? 'is-now' : '' ); ?>"<?php echo $i === $pos ? ' aria-current="step"' : ''; ?>><?php echo esc_html( $steps[ $key ] ); ?></li>
			<?php endforeach; ?>
		</ol>
		<dl class="hs-info"><?php foreach ( $rows as $label => $value ) : ?><div><dt><?php echo esc_html( vlhs_t( $label ) ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div><?php endforeach; ?></dl>
		<?php if ( $case['docs_missing'] ) : ?><div class="hs-docs hs-docs--missing"><strong><?php echo esc_html( vlhs_t( 'Giấy tờ cần gửi thêm qua Zalo' ) ); ?></strong><?php echo vlhs_lines( $case['docs_missing'] ); // phpcs:ignore ?></div><?php endif; ?>
		<?php if ( $full && $case['docs_have'] ) : ?><div class="hs-docs"><strong><?php echo esc_html( vlhs_t( 'Giấy tờ công ty đã nhận' ) ); ?></strong><?php echo vlhs_lines( $case['docs_have'] ); // phpcs:ignore ?></div><?php endif; ?>
		<h4><?php echo esc_html( vlhs_t( 'Lịch sử cập nhật' ) ); ?></h4>
		<ol class="hs-log">
			<?php
			$last   = null;
			$labels = vlhs_statuses( $case['mode'] );
			$public = array();
			foreach ( array_reverse( $log ) as $row ) { // Bỏ các dòng chỉ có ghi chú nội bộ.
				if ( $row['public'] || $row['status'] !== $last ) {
					$public[] = $row;
				}
				$last = $row['status'];
			}
			foreach ( array_reverse( $public ) as $row ) :
				?>
			<li><time><?php echo esc_html( wp_date( vlhs_date_format() . ' H:i', $row['time'] ) ); ?></time><strong><?php echo esc_html( $labels[ $row['status'] ] ?? '' ); ?></strong><?php echo $row['public'] ? '<p>' . nl2br( esc_html( $row['public'] ) ) . '</p>' : ''; ?></li>
			<?php endforeach; ?>
		</ol>
	</div>
	<?php
	return ob_get_clean();
}

function vlhs_form_open( $action ) {
	return '<form method="post" action="' . esc_url( vlhs_portal_url() ) . '"><input type="hidden" name="vlhs_action" value="' . esc_attr( $action ) . '" />' . wp_nonce_field( 'vlhs_portal', '_vlhs', false, false );
}

add_shortcode( 'veritas_ho_so', function () {
	$state = vlhs_state();
	$out   = '<div class="hs">';
	if ( $state['error'] ) {
		$out .= '<p class="hs-alert hs-alert--error" role="alert">' . esc_html( $state['error'] ) . '</p>';
	}
	if ( $state['notice'] ) {
		$out .= '<p class="hs-alert" role="status">' . esc_html( $state['notice'] ) . '</p>';
	}

	if ( vlhs_is_client() ) {
		$user = wp_get_current_user();
		$ids  = get_posts( array( 'post_type' => 'vl_case', 'post_status' => 'private', 'numberposts' => 100, 'fields' => 'ids', 'meta_key' => '_vlhs_client', 'meta_value' => (string) $user->ID ) );
		$out .= '<div class="hs-bar"><h2>' . esc_html( sprintf( vlhs_t( 'Hồ sơ của %s' ), $user->display_name ) ) . '</h2><a href="' . esc_url( wp_logout_url( vlhs_portal_url() ) ) . '">' . esc_html( vlhs_t( 'Đăng xuất' ) ) . '</a></div>';
		foreach ( $ids as $i => $id ) {
			$case = vlhs_get( $id );
			$out .= '<details class="hs-item"' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( $case['code'] . ' · ' . ( $case['service'] ?: vlhs_t( 'Hồ sơ pháp lý' ) ) ) . '<span>' . esc_html( vlhs_status_label( $case ) ) . '</span></summary>' . vlhs_render_case( $case, true ) . '</details>';
		}
		if ( ! $ids ) {
			$out .= '<p>' . esc_html( vlhs_t( 'Bạn chưa có hồ sơ nào.' ) ) . '</p>';
		}
		$out .= '<details class="hs-item"><summary>' . esc_html( vlhs_t( 'Đổi mật khẩu' ) ) . '</summary>' . vlhs_form_open( 'password' )
			. '<label>' . esc_html( vlhs_t( 'Mật khẩu hiện tại' ) ) . '<input type="password" name="old" required autocomplete="current-password" /></label>'
			. '<label>' . esc_html( vlhs_t( 'Mật khẩu mới (ít nhất 8 ký tự)' ) ) . '<input type="password" name="new" required minlength="8" autocomplete="new-password" /></label>'
			. '<button class="btn btn--gold">' . esc_html( vlhs_t( 'Đổi mật khẩu' ) ) . '</button></form></details>';
		return $out . '</div>';
	}

	if ( $state['case'] ) {
		return $out . vlhs_render_case( $state['case'], false ) . '<p><a class="btn btn--light" href="' . esc_url( vlhs_portal_url() ) . '">' . esc_html( vlhs_t( 'Tra cứu hồ sơ khác' ) ) . '</a></p></div>';
	}

	$out .= '<div class="hs-forms"><div class="hs-box"><h2>' . esc_html( vlhs_t( 'Tra cứu nhanh' ) ) . '</h2><p>' . esc_html( vlhs_t( 'Nhập mã hồ sơ nhân viên đã gửi cho bạn qua Zalo.' ) ) . '</p>' . vlhs_form_open( 'lookup' )
		. '<label>' . esc_html( vlhs_t( 'Mã hồ sơ' ) ) . '<input type="text" name="code" required maxlength="40" placeholder="VT-2612-0001-ABCDE" autocomplete="off" /></label>'
		. '<label>' . esc_html( vlhs_t( 'Số điện thoại đã đăng ký' ) ) . '<input type="tel" name="phone" required maxlength="20" autocomplete="tel" /></label>'
		. '<button class="btn btn--gold">' . esc_html( vlhs_t( 'Tra cứu' ) ) . '</button></form>'
		. '<p class="hs-help"><a href="' . esc_url( vlhs_contact_url() ) . '">' . esc_html( vlhs_t( 'Bạn chưa nhận được hoặc đã mất mã?' ) ) . '</a> ' . esc_html( vlhs_t( 'Liên hệ văn phòng để được hỗ trợ. Không cần gửi yêu cầu tư vấn mới.' ) ) . '</p></div>';
	$out .= '<div class="hs-box"><h2>' . esc_html( vlhs_t( 'Đăng nhập' ) ) . '</h2><p>' . esc_html( vlhs_t( 'Xem tất cả hồ sơ của bạn. Tài khoản do Veritas Legal cấp.' ) ) . '</p>' . vlhs_form_open( 'login' )
		. '<label>' . esc_html( vlhs_t( 'Số điện thoại' ) ) . '<input type="text" name="login" required maxlength="60" autocomplete="username" /></label>'
		. '<label>' . esc_html( vlhs_t( 'Mật khẩu' ) ) . '<input type="password" name="password" required autocomplete="current-password" /></label>'
		. '<label class="hs-check"><input type="checkbox" name="remember" value="1" /> ' . esc_html( vlhs_t( 'Ghi nhớ đăng nhập' ) ) . '</label>'
		. '<button class="btn btn--gold">' . esc_html( vlhs_t( 'Đăng nhập' ) ) . '</button><p class="hs-help"><a href="' . esc_url( vlhs_contact_url() ) . '">' . esc_html( vlhs_t( 'Quên mật khẩu?' ) ) . '</a> ' . esc_html( vlhs_t( 'Nhân viên sẽ cấp lại mật khẩu. Bạn không cần gửi mật khẩu qua tin nhắn.' ) ) . '</p></form></div></div>';
	return $out . '</div>';
} );
