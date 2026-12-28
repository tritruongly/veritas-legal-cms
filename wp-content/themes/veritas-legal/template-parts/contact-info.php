<?php
$tel = array_filter( array( vl_opt( 'hotline' ), vl_opt( 'hotline2' ) ) );
?>
<ul class="info">
	<?php foreach ( $tel as $number ) : ?>
	<li><?php echo vl_icon( 'phone' ); // phpcs:ignore ?><span><small><?php echo esc_html( vl_t( 'Điện thoại' ) ); ?></small><a href="<?php echo esc_attr( vl_tel( $number ) ); ?>"><?php echo esc_html( $number ); ?></a></span></li>
	<?php endforeach; ?>
	<?php if ( vl_zalo_url() ) : ?><li><?php echo vl_icon( 'chat' ); // phpcs:ignore ?><span><small>Zalo</small><a href="<?php echo esc_url( vl_zalo_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( vl_opt( 'zalo' ) ); ?></a></span></li><?php endif; ?>
	<?php if ( vl_opt( 'email' ) ) : ?><li><?php echo vl_icon( 'mail' ); // phpcs:ignore ?><span><small>Email</small><a href="mailto:<?php echo esc_attr( vl_opt( 'email' ) ); ?>"><?php echo esc_html( vl_opt( 'email' ) ); ?></a></span></li><?php endif; ?>
	<?php if ( vl_opt( 'hours' ) ) : ?><li><?php echo vl_icon( 'clock' ); // phpcs:ignore ?><span><small><?php echo esc_html( vl_t( 'Giờ làm việc' ) ); ?></small><?php echo esc_html( vl_opt( 'hours' ) ); ?></span></li><?php endif; ?>
</ul>
