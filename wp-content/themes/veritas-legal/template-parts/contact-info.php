<?php
$phones = array_values( array_filter( array( vl_opt( 'hotline' ), vl_opt( 'hotline2' ) ) ) );
$labels = 2 === count( $phones ) ? array( vl_t( 'Số chính' ), vl_t( 'Số dự phòng' ) ) : array( vl_t( 'Điện thoại' ) );
$email  = vl_opt( 'email' );
$at     = strpos( $email, '@' );
?>
<ul class="info">
	<?php foreach ( $phones as $i => $number ) : ?>
	<li><?php echo vl_icon( 'phone' ); // phpcs:ignore ?><span><small><?php echo esc_html( $labels[ $i ] ?? vl_t( 'Điện thoại' ) ); ?></small><a href="<?php echo esc_attr( vl_tel( $number ) ); ?>"><?php echo esc_html( vl_phone( $number ) ); ?></a><?php if ( 'vi' !== vl_lang() ) : ?> <button type="button" class="copy-btn" data-copy="<?php echo esc_attr( vl_phone( $number ) ); ?>" data-done="<?php echo esc_attr( vl_t( 'Đã sao chép' ) ); ?>"><?php echo esc_html( vl_t( 'Sao chép' ) ); ?></button><?php endif; ?></span></li>
	<?php endforeach; ?>
	<?php if ( vl_zalo_url() ) : ?><li><?php echo vl_icon( 'chat' ); // phpcs:ignore ?><span><small>Zalo</small><a href="<?php echo esc_url( vl_zalo_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( vl_opt( 'zalo' ) ); ?></a></span></li><?php endif; ?>
	<?php if ( $email ) : ?><li class="info__email"><?php echo vl_icon( 'mail' ); // phpcs:ignore ?><span><small>Email</small><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo false === $at ? esc_html( $email ) : esc_html( substr( $email, 0, $at + 1 ) ) . '<wbr>' . esc_html( substr( $email, $at + 1 ) ); // phpcs:ignore ?></a> <button type="button" class="copy-btn" data-copy="<?php echo esc_attr( $email ); ?>" data-done="<?php echo esc_attr( vl_t( 'Đã sao chép' ) ); ?>"><?php echo esc_html( vl_t( 'Sao chép' ) ); ?></button></span></li><?php endif; ?>
	<?php if ( vl_opt( 'hours' ) ) : ?><li><?php echo vl_icon( 'clock' ); // phpcs:ignore ?><span><small><?php echo esc_html( vl_t( 'Giờ làm việc' ) ); ?></small><?php echo esc_html( vl_opt( 'hours' ) ); ?></span></li><?php endif; ?>
</ul>
