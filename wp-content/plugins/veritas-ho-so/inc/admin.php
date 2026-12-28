<?php
/** Màn hình quản lý hồ sơ trong wp-admin. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_enqueue_scripts', function () {
	$screen = get_current_screen();
	if ( ! $screen || 'vl_case' !== $screen->post_type ) {
		return;
	}
	$base = plugin_dir_path( __DIR__ ) . 'assets/';
	wp_dequeue_script( 'autosave' );
	wp_enqueue_style( 'vlhs-admin', plugins_url( 'assets/admin.css', __DIR__ ), array(), filemtime( $base . 'admin.css' ) );
	wp_enqueue_script( 'vlhs-admin', plugins_url( 'assets/admin.js', __DIR__ ), array(), filemtime( $base . 'admin.js' ), true );
} );

/* ---------- Form hồ sơ ---------- */

add_action( 'add_meta_boxes_vl_case', function () {
	remove_meta_box( 'submitdiv', 'vl_case', 'side' );
	remove_meta_box( 'slugdiv', 'vl_case', 'normal' );
	add_meta_box( 'vlhs-info', 'Thông tin hồ sơ', 'vlhs_box_info', 'vl_case', 'normal', 'high' );
	add_meta_box( 'vlhs-log', 'Lịch sử xử lý', 'vlhs_box_log', 'vl_case', 'normal' );
	add_meta_box( 'vlhs-update', 'Cập nhật tiến độ', 'vlhs_box_update', 'vl_case', 'side', 'high' );
	add_meta_box( 'vlhs-client', 'Gửi cho khách', 'vlhs_box_client', 'vl_case', 'side' );
} );

function vlhs_input( $case, $key, $type = 'text', $attrs = '' ) {
	printf(
		'<label class="vlhs-field"><span>%s</span><input type="%s" name="vlhs[%s]" value="%s" %s /></label>',
		esc_html( VLHS_FIELDS[ $key ] ),
		esc_attr( $type ),
		esc_attr( $key ),
		esc_attr( $case[ $key ] ),
		$attrs // phpcs:ignore -- chuỗi cố định trong code.
	);
}

function vlhs_box_info( $post ) {
	$case = vlhs_get( $post->ID );
	wp_nonce_field( 'vlhs_save', 'vlhs_nonce' );
	echo '<div class="vlhs-grid">';
	vlhs_input( $case, 'name', 'text', 'required maxlength="150"' );
	vlhs_input( $case, 'phone', 'tel', 'required maxlength="20" pattern="[0-9+ .\-]{9,20}"' );
	vlhs_input( $case, 'email', 'email', 'maxlength="150"' );
	vlhs_input( $case, 'service', 'text', 'required maxlength="200" list="vlhs-services"' );
	echo '<datalist id="vlhs-services">';
	foreach ( function_exists( 'vl_areas' ) ? vl_areas() : array() as $area ) {
		printf( '<option value="%s">', esc_attr( $area->post_title ) );
	}
	echo '</datalist><label class="vlhs-field"><span>Hình thức</span><select name="vlhs[mode]">';
	foreach ( vlhs_modes() as $key => $label ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( $case['mode'], $key, false ), esc_html( $label ) );
	}
	echo '</select></label><label class="vlhs-field"><span>Người phụ trách</span>';
	wp_dropdown_users( array(
		'name'             => 'vlhs[assignee]',
		'capability'       => VLHS_CAP,
		'selected'         => $case['code'] ? (int) $case['assignee'] : get_current_user_id(),
		'show_option_none' => 'Chưa phân công',
		'option_none_value' => 0,
	) );
	echo '</label>';
	vlhs_input( $case, 'agency', 'text', 'maxlength="200"' );
	vlhs_input( $case, 'receipt', 'text', 'maxlength="100"' );
	vlhs_input( $case, 'submitted', 'date' );
	vlhs_input( $case, 'due', 'date' );
	if ( vlhs_languages() ) {
		printf( '<label class="vlhs-field"><span>%s (dùng cho tin nhắn gửi khách)</span><select name="vlhs[lang]">', esc_html( VLHS_FIELDS['lang'] ) );
		foreach ( vlhs_languages() as $slug => $name ) {
			printf( '<option value="%s"%s>%s</option>', esc_attr( $slug ), selected( $case['lang'] ?: 'vi', $slug, false ), esc_html( $name ) );
		}
		echo '</select></label><span></span>';
	}
	foreach ( array( 'docs_have', 'docs_missing' ) as $key ) {
		printf( '<label class="vlhs-field"><span>%s (mỗi dòng một loại, khách xem được)</span><textarea name="vlhs[%s]" rows="4">%s</textarea></label>', esc_html( VLHS_FIELDS[ $key ] ), esc_attr( $key ), esc_textarea( $case[ $key ] ) );
	}
	echo '</div>';
}

function vlhs_box_update( $post ) {
	$case = vlhs_get( $post->ID );
	if ( $case['code'] ) {
		printf( '<p class="vlhs-code">%s</p>', esc_html( $case['code'] ) );
	}
	echo '<label class="vlhs-field"><span>Trạng thái</span><select name="vlhs_status">';
	foreach ( vlhs_statuses( $case['mode'] ) as $key => $label ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( $case['status'], $key, false ), esc_html( $label ) );
	}
	echo '</select></label>';
	echo '<label class="vlhs-field"><span>Ghi chú cho khách (khách xem được)</span><textarea name="vlhs_public" rows="3"></textarea></label>';
	echo '<label class="vlhs-field vlhs-internal"><span>Ghi chú nội bộ (khách không thấy)</span><textarea name="vlhs_internal" rows="3"></textarea></label>';
	submit_button( $case['code'] ? 'Lưu cập nhật' : 'Tạo hồ sơ', 'primary large', 'save', false );
}

function vlhs_box_log( $post ) {
	$log = vlhs_log( $post->ID );
	if ( ! $log ) {
		echo '<p>Chưa có cập nhật.</p>';
		return;
	}
	$labels = vlhs_statuses( vlhs_get( $post->ID )['mode'] );
	echo '<ol class="vlhs-log">';
	foreach ( $log as $row ) {
		$user = get_userdata( $row['user'] );
		printf( '<li><strong>%s</strong> <span>%s · %s</span>', esc_html( $labels[ $row['status'] ] ?? '' ), esc_html( wp_date( 'd/m/Y H:i', $row['time'] ) ), esc_html( $user ? $user->display_name : 'Hệ thống' ) );
		if ( $row['public'] ) {
			echo '<p>' . nl2br( esc_html( $row['public'] ) ) . '</p>';
		}
		if ( $row['internal'] ) {
			echo '<p class="vlhs-internal"><em>Nội bộ:</em> ' . nl2br( esc_html( $row['internal'] ) ) . '</p>';
		}
		echo '</li>';
	}
	echo '</ol>';
}

function vlhs_box_client( $post ) {
	$case = vlhs_get( $post->ID );
	if ( ! $case['code'] ) {
		echo '<p>Lưu hồ sơ trước, sau đó bạn có thể gửi mã và cấp tài khoản cho khách.</p>';
		return;
	}
	$log     = vlhs_log( $post->ID );
	$lang    = $case['lang'];
	$message = sprintf( vlhs_t( 'Veritas Legal xin thông báo hồ sơ %1$s (%2$s).', $lang ), $case['code'], $case['service'] )
		. "\n" . sprintf( vlhs_t( 'Trạng thái: %s.', $lang ), vlhs_status_label( $case, $lang ) );
	if ( $log && $log[0]['public'] ) {
		$message .= "\n" . $log[0]['public'];
	}
	if ( vlhs_is_open( $case ) && $case['due'] ) {
		$message .= "\n" . sprintf( vlhs_t( 'Ngày hẹn trả kết quả: %s.', $lang ), vlhs_date( $case['due'], $lang ) );
	}
	$message .= "\n" . sprintf( vlhs_t( 'Tra cứu bằng mã hồ sơ và số điện thoại tại: %s', $lang ), vlhs_portal_url( $lang ) );

	printf( '<textarea id="vlhs-message" rows="7" readonly>%s</textarea>', esc_textarea( $message ) );
	printf( '<p><button type="button" class="button" data-vlhs-copy="vlhs-message">Sao chép tin nhắn</button> <a class="button" target="_blank" rel="noopener" href="%s">Mở Zalo khách</a></p>', esc_url( 'https://zalo.me/' . $case['phone'] ) );

	$has = (bool) $case['client'];
	printf( '<hr><p><strong>Tài khoản khách:</strong> %s</p>', $has ? 'đã có, đăng nhập bằng số ' . esc_html( $case['phone'] ) : 'chưa cấp' );
	printf(
		'<button type="button" class="button" id="vlhs-account" data-id="%d" data-nonce="%s" data-reset="%d">%s</button><div id="vlhs-account-result" hidden><p>Mật khẩu chỉ hiện một lần, hãy gửi cho khách ngay:</p><textarea id="vlhs-credentials" rows="6" readonly></textarea><p><button type="button" class="button" data-vlhs-copy="vlhs-credentials">Sao chép</button></p></div>',
		(int) $post->ID,
		esc_attr( wp_create_nonce( 'vlhs_account_' . $post->ID ) ),
		(int) $has,
		$has ? 'Đặt lại mật khẩu' : 'Cấp tài khoản'
	);
}

/* ---------- Lưu ---------- */

add_filter( 'wp_insert_post_data', function ( $data ) {
	// Hồ sơ luôn ở trạng thái riêng tư, không bao giờ công khai.
	if ( 'vl_case' === $data['post_type'] && ( 'auto-draft' !== $data['post_status'] || isset( $_POST['vlhs_nonce'] ) ) && 'trash' !== $data['post_status'] ) {
		$data['post_status'] = 'private';
	}
	return $data;
} );

add_action( 'save_post_vl_case', function ( $id ) {
	if ( ! isset( $_POST['vlhs_nonce'] ) || ! wp_verify_nonce( $_POST['vlhs_nonce'], 'vlhs_save' ) || ! current_user_can( 'edit_post', $id ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ) {
		return;
	}
	$input = is_array( $_POST['vlhs'] ?? null ) ? wp_unslash( $_POST['vlhs'] ) : array();
	$old   = vlhs_get( $id );
	foreach ( array_keys( VLHS_FIELDS ) as $key ) {
		$value = is_string( $input[ $key ] ?? null ) ? $input[ $key ] : '';
		$value = match ( $key ) {
			'phone'                     => vlhs_phone( $value ),
			'email'                     => sanitize_email( $value ),
			'lang'                      => isset( vlhs_languages()[ $value ] ) ? $value : '',
			'mode'                      => isset( vlhs_modes()[ $value ] ) ? $value : 'full',
			'assignee'                  => user_can( (int) $value, VLHS_CAP ) ? (string) (int) $value : '',
			'submitted', 'due'          => preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ? $value : '',
			'docs_have', 'docs_missing' => sanitize_textarea_field( $value ),
			default                     => sanitize_text_field( $value ),
		};
		update_post_meta( $id, "_vlhs_$key", wp_slash( $value ) );
	}

	$note     = fn( $key ) => sanitize_textarea_field( wp_unslash( is_string( $_POST[ $key ] ?? null ) ? $_POST[ $key ] : '' ) );
	$public   = $note( 'vlhs_public' );
	$internal = $note( 'vlhs_internal' );
	$status   = sanitize_key( $_POST['vlhs_status'] ?? '' );
	$status   = isset( vlhs_statuses( 'full' )[ $status ] ) ? $status : $old['status'];
	update_post_meta( $id, '_vlhs_status', $status );
	if ( ! $old['code'] || $status !== $old['status'] || $public || $internal ) {
		vlhs_add_log( $id, $status, $public, $internal );
	}
	vlhs_sync( $id );
} );

add_filter( 'post_updated_messages', function ( $messages ) {
	$messages['vl_case'] = array_fill( 0, 11, 'Đã lưu hồ sơ. Bạn có thể sao chép tin nhắn ở khung "Gửi cho khách".' );
	return $messages;
} );

/* ---------- Cấp tài khoản: mật khẩu trả về một lần, không lưu bản rõ ---------- */

add_action( 'wp_ajax_vlhs_account', function () {
	$id = (int) ( $_POST['id'] ?? 0 );
	check_ajax_referer( "vlhs_account_$id" );
	if ( 'vl_case' !== get_post_type( $id ) || ! current_user_can( 'edit_post', $id ) ) {
		wp_send_json_error( 'Bạn không có quyền.', 403 );
	}
	$case = vlhs_get( $id );
	if ( ! preg_match( '/^\d{9,14}$/', $case['phone'] ) ) {
		wp_send_json_error( 'Số điện thoại chưa hợp lệ. Hãy sửa và lưu hồ sơ trước.' );
	}
	$password = wp_generate_password( 10, false );
	$user     = vlhs_client_by_phone( $case['phone'] );
	if ( $user ) {
		wp_set_password( $password, $user->ID );
	} elseif ( username_exists( $case['phone'] ) ) {
		wp_send_json_error( 'Số này đang là tài khoản nhân viên.' );
	} else {
		$result = wp_insert_user( array(
			'user_login'    => $case['phone'],
			'user_pass'     => $password,
			'display_name'  => $case['name'],
			'nickname'      => $case['name'],
			'user_nicename' => 'kh-' . strtolower( wp_generate_password( 12, false ) ), // Không lộ số điện thoại qua URL.
			'role'          => VLHS_ROLE,
		) );
		if ( is_wp_error( $result ) ) {
			wp_send_json_error( $result->get_error_message() );
		}
	}
	// Gắn mọi hồ sơ cùng số điện thoại vào tài khoản.
	foreach ( get_posts( array( 'post_type' => 'vl_case', 'post_status' => 'private', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_vlhs_phone', 'meta_value' => $case['phone'] ) ) as $case_id ) {
		vlhs_sync( $case_id );
	}
	$template = "Tài khoản theo dõi hồ sơ tại Veritas Legal\nĐịa chỉ: %1\$s\nTên đăng nhập: %2\$s\nMật khẩu: %3\$s\nBạn nên đổi mật khẩu sau khi đăng nhập.";
	wp_send_json_success( sprintf( vlhs_t( $template, $case['lang'] ), vlhs_portal_url( $case['lang'] ), $case['phone'], $password ) );
} );

/* ---------- Danh sách hồ sơ ---------- */

add_filter( 'manage_vl_case_posts_columns', fn() => array(
	'cb'       => '<input type="checkbox" />',
	'title'    => 'Hồ sơ',
	'service'  => 'Dịch vụ',
	'status'   => 'Trạng thái',
	'assignee' => 'Phụ trách',
	'due'      => 'Ngày hẹn',
	'updated'  => 'Cập nhật',
) );

add_action( 'manage_vl_case_posts_custom_column', function ( $column, $id ) {
	$case = vlhs_get( $id );
	switch ( $column ) {
		case 'service':
			echo esc_html( $case['service'] ) . '<br><small>' . esc_html( vlhs_modes()[ $case['mode'] ] ) . '</small>';
			break;
		case 'status':
			printf( '<span class="vlhs-badge vlhs-badge--%s">%s</span>', esc_attr( $case['status'] ), esc_html( vlhs_status_label( $case ) ) );
			break;
		case 'assignee':
			$user = $case['assignee'] ? get_userdata( (int) $case['assignee'] ) : null;
			echo esc_html( $user ? $user->display_name : '—' );
			break;
		case 'due':
			echo esc_html( vlhs_date( $case['due'] ) ?: '—' );
			if ( $case['due'] && vlhs_is_open( $case ) ) {
				$today = wp_date( 'Y-m-d' );
				if ( $case['due'] < $today ) {
					echo '<br><strong class="vlhs-late">Quá hẹn</strong>';
				} elseif ( $case['due'] <= wp_date( 'Y-m-d', time() + 3 * DAY_IN_SECONDS ) ) {
					echo '<br><strong class="vlhs-soon">Sắp đến hẹn</strong>';
				}
			}
			break;
		case 'updated':
			$log = vlhs_log( $id );
			echo esc_html( $log ? wp_date( 'd/m/Y H:i', $log[0]['time'] ) : '—' );
	}
}, 10, 2 );

add_action( 'restrict_manage_posts', function ( $type ) {
	if ( 'vl_case' !== $type ) {
		return;
	}
	$current = sanitize_key( $_GET['vlhs_status'] ?? '' );
	echo '<select name="vlhs_status"><option value="">Mọi trạng thái</option>';
	printf( '<option value="late"%s>Quá hẹn trả kết quả</option>', selected( $current, 'late', false ) );
	foreach ( vlhs_statuses( 'full' ) as $key => $label ) {
		$label = array( 'ready' => 'Hồ sơ đã sẵn sàng', 'submitted' => 'Đã nộp hồ sơ', 'docs' => 'Nhận giấy tờ', 'done' => 'Hoàn tất' )[ $key ] ?? $label;
		printf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( $current, $key, false ), esc_html( $label ) );
	}
	echo '</select>';
	wp_dropdown_users( array( 'name' => 'vlhs_assignee', 'capability' => VLHS_CAP, 'selected' => (int) ( $_GET['vlhs_assignee'] ?? 0 ), 'show_option_none' => 'Mọi người phụ trách', 'option_none_value' => 0 ) );
} );

add_action( 'pre_get_posts', function ( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() || 'vl_case' !== $query->get( 'post_type' ) ) {
		return;
	}
	$meta   = array();
	$status = sanitize_key( $_GET['vlhs_status'] ?? '' );
	if ( 'late' === $status ) {
		$meta[] = array( 'key' => '_vlhs_due', 'value' => '', 'compare' => '!=' );
		$meta[] = array( 'key' => '_vlhs_due', 'value' => wp_date( 'Y-m-d' ), 'compare' => '<' );
		$meta[] = array( 'key' => '_vlhs_status', 'value' => array( 'result', 'done', 'cancelled' ), 'compare' => 'NOT IN' );
	} elseif ( $status ) {
		$meta[] = array( 'key' => '_vlhs_status', 'value' => $status );
	}
	if ( ! empty( $_GET['vlhs_assignee'] ) ) {
		$meta[] = array( 'key' => '_vlhs_assignee', 'value' => (string) (int) $_GET['vlhs_assignee'] );
	}
	if ( $meta ) {
		$query->set( 'meta_query', $meta );
	}
} );

add_filter( 'months_dropdown_results', fn( $months, $type ) => 'vl_case' === $type ? array() : $months, 10, 2 );
add_filter( 'bulk_actions-edit-vl_case', function ( $actions ) {
	unset( $actions['edit'] );
	return $actions;
} );
add_filter( 'display_post_states', fn( $states, $post ) => 'vl_case' === $post->post_type ? array() : $states, 10, 2 );

/* ---------- Tạo hồ sơ từ "Yêu cầu tư vấn" ---------- */

add_filter( 'post_row_actions', function ( $actions, $post ) {
	if ( 'vl_case' === $post->post_type ) {
		unset( $actions['inline hide-if-no-js'] );
	}
	if ( 'vl_lead' === $post->post_type && 'trash' !== $post->post_status && current_user_can( VLHS_CAP ) ) {
		$case = (int) get_post_meta( $post->ID, '_vlhs_case', true );
		unset( $actions['inline hide-if-no-js'] );
		if ( $case && get_post( $case ) ) {
			$actions['vlhs'] = sprintf( '<a href="%s">Xem hồ sơ đã tạo</a>', esc_url( get_edit_post_link( $case ) ) );
		} else {
			$actions['vlhs'] = sprintf( '<a href="%s"><strong>Tạo hồ sơ</strong></a>', esc_url( wp_nonce_url( admin_url( "admin-post.php?action=vlhs_from_lead&lead={$post->ID}" ), "vlhs_lead_{$post->ID}" ) ) );
		}
	}
	return $actions;
}, 10, 2 );

add_action( 'admin_post_vlhs_from_lead', function () {
	$lead = get_post( (int) ( $_GET['lead'] ?? 0 ) );
	if ( ! $lead || 'vl_lead' !== $lead->post_type || ! current_user_can( VLHS_CAP ) ) {
		wp_die( 'Không tìm thấy yêu cầu.', 403 );
	}
	check_admin_referer( "vlhs_lead_{$lead->ID}" );
	$case = (int) get_post_meta( $lead->ID, '_vlhs_case', true );
	if ( ! $case || ! get_post( $case ) ) {
		$line = fn( $label ) => preg_match( "/^$label:[ \t]*(.*)$/mu", $lead->post_content, $m ) ? trim( $m[1] ) : '';
		$case = wp_insert_post( array( 'post_type' => 'vl_case', 'post_status' => 'private' ), true );
		if ( is_wp_error( $case ) ) {
			wp_die( esc_html( $case->get_error_message() ) );
		}
		$data = array( 'name' => $line( 'Họ tên' ), 'phone' => vlhs_phone( $line( 'Điện thoại' ) ), 'email' => $line( 'Email' ), 'mode' => 'full', 'assignee' => (string) get_current_user_id(), 'lang' => (string) get_post_meta( $lead->ID, '_vl_lang', true ) );
		foreach ( $data as $key => $value ) {
			update_post_meta( $case, "_vlhs_$key", wp_slash( $value ) );
		}
		update_post_meta( $case, '_vlhs_status', 'new' );
		$parts = explode( "\n\n", str_replace( "\r", '', $lead->post_content ), 2 );
		vlhs_add_log( $case, 'new', '', 'Khách gửi từ website: ' . ( $parts[1] ?? '' ) );
		vlhs_sync( $case );
		update_post_meta( $lead->ID, '_vlhs_case', $case );
	}
	wp_safe_redirect( get_edit_post_link( $case, 'raw' ) );
	exit;
} );
