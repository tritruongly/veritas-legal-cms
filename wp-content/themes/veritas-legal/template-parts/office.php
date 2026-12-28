<div class="office">
	<div class="office__info">
		<?php foreach ( array( 'address' => vl_t( 'Trụ sở chính' ), 'mail_addr' => vl_t( 'Địa chỉ gửi thư' ) ) as $key => $label ) : ?>
		<?php if ( vl_opt( $key ) ) : ?>
		<div class="office__item"><?php echo vl_icon( 'pin' ); // phpcs:ignore ?><div><h3><?php echo esc_html( $label ); ?></h3><p><?php echo esc_html( vl_opt( $key ) ); ?></p></div></div>
		<?php endif; ?>
		<?php endforeach; ?>
		<?php get_template_part( 'template-parts/contact-info' ); ?>
	</div>
	<?php vl_map( vl_opt_raw( 'address' ) ); ?>
</div>
