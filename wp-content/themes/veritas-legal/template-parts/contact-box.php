<div class="contact-box">
	<h4><?php echo esc_html( vl_t( 'Liên hệ với chúng tôi' ) ); ?></h4>
	<?php foreach ( array_filter( array( vl_opt( 'hotline' ), vl_opt( 'hotline2' ) ) ) as $number ) : ?>
	<a class="contact-box__tel" href="<?php echo esc_attr( vl_tel( $number ) ); ?>"><?php echo vl_icon( 'phone' ) . esc_html( vl_phone( $number ) ); // phpcs:ignore ?></a>
	<?php endforeach; ?>
	<div class="contact-box__row">
		<?php if ( vl_zalo_url() ) : ?><a href="<?php echo esc_url( vl_zalo_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( vl_t( 'Tư vấn Zalo' ) ); ?></a><?php endif; ?>
		<a href="<?php echo esc_url( is_single() ? '#tu-van' : vl_cta_url() ); ?>"><?php echo esc_html( vl_t( 'Gửi yêu cầu' ) ); ?></a>
	</div>
</div>
