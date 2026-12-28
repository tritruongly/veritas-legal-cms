<?php $status = sanitize_key( $_GET['tu-van'] ?? '' ); ?>
<div class="lead" id="tu-van">
	<h2><?php echo esc_html( vl_t( 'Gửi yêu cầu tư vấn' ) ); ?></h2>
	<?php if ( 'ok' === $status ) : ?>
	<p class="lead__note" role="status"><?php echo esc_html( sprintf( vl_t( 'Cảm ơn bạn. Chúng tôi đã nhận được yêu cầu và sẽ liên hệ lại. Nếu cần gấp, vui lòng gọi %s.' ), vl_opt( 'hotline' ) ) ); ?></p>
	<?php else : ?>
	<?php if ( 'loi' === $status ) : ?><p class="lead__note lead__note--error" role="alert"><?php echo esc_html( sprintf( vl_t( 'Chưa gửi được. Bạn kiểm tra lại số điện thoại và nội dung, hoặc gọi trực tiếp %s.' ), vl_opt( 'hotline' ) ) ); ?></p><?php endif; ?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="vl_lead" />
		<input type="hidden" name="lang_code" value="<?php echo esc_attr( vl_lang() ); ?>" />
		<?php wp_nonce_field( 'vl_lead', '_vllead' ); ?>
		<input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" />
		<label><?php echo esc_html( vl_t( 'Họ và tên' ) ); ?><input type="text" name="name" maxlength="100" autocomplete="name" /></label>
		<label><?php echo esc_html( vl_t( 'Số điện thoại *' ) ); ?><input type="tel" name="phone" required maxlength="20" autocomplete="tel" /></label>
		<label class="lead__wide">Email<input type="email" name="email" maxlength="150" autocomplete="email" /></label>
		<label class="lead__wide"><?php echo esc_html( vl_t( 'Nội dung cần tư vấn *' ) ); ?><textarea name="message" rows="4" required maxlength="3000"></textarea></label>
		<button class="btn btn--gold lead__wide"><?php echo esc_html( vl_t( 'Gửi yêu cầu' ) ); ?></button>
		<p class="lead__hint lead__wide"><?php echo esc_html( vl_t( 'Thông tin bạn gửi chỉ dùng để liên hệ và tư vấn.' ) ); ?></p>
	</form>
	<?php endif; ?>
</div>
