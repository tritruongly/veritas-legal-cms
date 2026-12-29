<?php
$status = sanitize_key( $_GET['tu-van'] ?? '' );
$draft  = vl_lead_draft();
$errors = is_array( $draft['errors'] ?? null ) ? $draft['errors'] : array();
$value  = fn( $key ) => esc_attr( $draft[ $key ] ?? '' );
$topic  = $draft['topic'] ?? '';
?>
<div class="lead" id="tu-van">
	<h2><?php echo esc_html( vl_t( 'Gửi yêu cầu tư vấn' ) ); ?></h2>
	<?php if ( 'ok' === $status ) : ?>
	<p class="lead__note" role="status"><?php echo esc_html( sprintf( vl_t( 'Cảm ơn bạn. Chúng tôi đã nhận được yêu cầu và sẽ liên hệ lại. Nếu cần gấp, vui lòng gọi %s.' ), vl_phone( vl_opt( 'hotline' ) ) ) ); ?></p>
	<?php else : ?>
	<?php if ( 'loi' === $status ) : ?><p class="lead__note lead__note--error" role="alert"><?php echo esc_html( $errors ? vl_t( 'Chưa gửi được. Bạn kiểm tra các ô được đánh dấu bên dưới.' ) : sprintf( vl_t( 'Chưa gửi được. Bạn kiểm tra lại số điện thoại và nội dung, hoặc gọi trực tiếp %s.' ), vl_phone( vl_opt( 'hotline' ) ) ) ); ?></p><?php endif; ?>
	<p class="lead__status" data-lead-status hidden></p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-lead-form novalidate
		data-phone-error="<?php echo esc_attr( vl_t( 'Nhập số điện thoại gồm 9 đến 14 chữ số.' ) ); ?>"
		data-email-error="<?php echo esc_attr( vl_t( 'Email chưa đúng định dạng.' ) ); ?>"
		data-message-error="<?php echo esc_attr( vl_t( 'Nhập nội dung cần tư vấn.' ) ); ?>"
		data-sending="<?php echo esc_attr( vl_t( 'Đang gửi…' ) ); ?>"
		data-unknown="<?php echo esc_attr( vl_t( 'Chưa rõ yêu cầu đã được lưu hay chưa. Bạn kiểm tra lại, hoặc gọi văn phòng trước khi gửi lại.' ) ); ?>"
		data-label="<?php echo esc_attr( vl_t( 'Gửi yêu cầu' ) ); ?>"
		data-ask="<?php echo esc_attr( vl_t( 'Gửi yêu cầu về nội dung này' ) ); ?>">
		<input type="hidden" name="action" value="vl_lead" />
		<input type="hidden" name="lang_code" value="<?php echo esc_attr( vl_lang() ); ?>" />
		<input type="hidden" name="topic" value="<?php echo esc_attr( $topic ); ?>" data-lead-topic />
		<input type="hidden" name="lead_token" value="<?php echo esc_attr( wp_generate_password( 20, false ) ); ?>" />
		<?php wp_nonce_field( 'vl_lead', '_vllead' ); ?>
		<input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" />
		<div class="lead__topic lead__wide" data-lead-topic-box <?php echo $topic ? '' : 'hidden'; ?>>
			<p><span><?php echo esc_html( vl_t( 'Chủ đề yêu cầu' ) ); ?>:</span> <strong data-lead-topic-label><?php echo esc_html( $topic ); ?></strong></p>
			<button type="button" class="text-link" data-lead-topic-clear><?php echo esc_html( vl_t( 'Đổi chủ đề' ) ); ?></button>
		</div>
		<label><?php echo esc_html( vl_t( 'Họ và tên' ) ); ?><input type="text" name="name" maxlength="100" autocomplete="name" value="<?php echo $value( 'name' ); // phpcs:ignore ?>" /></label>
		<label><?php echo esc_html( vl_t( 'Số điện thoại *' ) ); ?><input type="tel" name="phone" required maxlength="20" autocomplete="tel" value="<?php echo $value( 'phone' ); // phpcs:ignore ?>" aria-describedby="lead-phone-error" <?php echo isset( $errors['phone'] ) ? 'aria-invalid="true"' : ''; ?> /><span class="lead__error" id="lead-phone-error"><?php echo esc_html( $errors['phone'] ?? '' ); ?></span></label>
		<label class="lead__wide">Email<input type="email" name="email" maxlength="150" autocomplete="email" value="<?php echo $value( 'email' ); // phpcs:ignore ?>" aria-describedby="lead-email-error" <?php echo isset( $errors['email'] ) ? 'aria-invalid="true"' : ''; ?> /><span class="lead__error" id="lead-email-error"><?php echo esc_html( $errors['email'] ?? '' ); ?></span></label>
		<label class="lead__wide"><?php echo esc_html( vl_t( 'Nội dung cần tư vấn *' ) ); ?><textarea name="message" rows="4" required maxlength="3000" placeholder="<?php echo esc_attr( vl_t( 'Tôi cần rà soát hợp đồng trước khi ký.' ) ); ?>" data-unsure="<?php echo esc_attr( vl_t( 'Bạn muốn Veritas hỗ trợ việc gì?' ) ); ?>" data-lead-message aria-describedby="lead-message-error" <?php echo isset( $errors['message'] ) ? 'aria-invalid="true"' : ''; ?>><?php echo esc_textarea( $draft['message'] ?? '' ); ?></textarea><span class="lead__error" id="lead-message-error"><?php echo esc_html( $errors['message'] ?? '' ); ?></span></label>
		<p class="lead__hint lead__wide"><?php echo esc_html( vl_t( 'Bạn chỉ cần nêu vấn đề và thời hạn nếu có. Vui lòng chưa gửi số giấy tờ, thông tin tài khoản hoặc tài liệu mật.' ) ); ?>
			<?php
			$privacy = get_option( 'vl_privacy_page', array() );
			$privacy_id = is_array( $privacy ) ? (int) ( $privacy[ vl_lang() ] ?? 0 ) : 0;
			if ( $privacy_id ) :
				?>
			<a href="<?php echo esc_url( get_permalink( $privacy_id ) ); ?>"><?php echo esc_html( vl_t( 'Cách sử dụng thông tin' ) ); ?></a>
			<?php endif; ?>
			<a href="<?php echo esc_url( vl_cta_url() ); ?>"><?php echo esc_html( vl_t( 'Cần hỗ trợ thì liên hệ văn phòng.' ) ); ?></a>
		</p>
		<button class="btn btn--gold lead__wide" data-lead-submit><?php echo esc_html( vl_t( 'Gửi yêu cầu' ) ); ?></button>
	</form>
	<?php endif; ?>
</div>
