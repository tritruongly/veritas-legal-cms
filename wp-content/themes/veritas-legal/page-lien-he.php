<?php
/** Trang Liên hệ: lấy thông tin từ Giao diện > Tùy biến > Thông tin công ty. */
get_header();
the_post();

$link = fn( $url, $text ) => sprintf( '<a href="%s">%s</a>', esc_url( $url, array( 'http', 'https', 'tel', 'mailto' ) ), esc_html( $text ) );
$tels = array_map( fn( $n ) => $link( vl_tel( $n ), $n ), array_filter( array( vl_opt( 'hotline' ), vl_opt( 'hotline2' ) ) ) );
$rows = array_filter( array(
	'Điện thoại'      => implode( ' – ', $tels ),
	'Zalo'            => vl_zalo_url() ? $link( vl_zalo_url(), vl_opt( 'zalo' ) ) : '',
	'Email'           => vl_opt( 'email' ) ? $link( 'mailto:' . vl_opt( 'email' ), vl_opt( 'email' ) ) : '',
	'Địa chỉ trụ sở'  => esc_html( vl_opt( 'address' ) ),
	'Địa chỉ gửi thư' => esc_html( vl_opt( 'mail_addr' ) ),
	'Giờ làm việc'    => esc_html( vl_opt( 'hours' ) ),
) );
?>
<section class="page-head">
	<div class="container">
		<h1><?php the_title(); ?></h1>
		<div class="divider"><span>✦</span></div>
		<p class="page-head__lead">Gọi điện, nhắn Zalo hoặc gửi email. Bạn nên mô tả ngắn gọn vấn đề và chuẩn bị sẵn giấy tờ liên quan.</p>
	</div>
</section>
<div class="container container--narrow" style="padding-bottom:72px">
	<?php the_content(); ?>
	<?php if ( $rows ) : ?>
	<dl class="contact-list">
		<?php foreach ( $rows as $label => $html ) : ?><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo $html; // phpcs:ignore -- đã escape ở trên. ?></dd><?php endforeach; ?>
	</dl>
	<?php else : ?>
	<p>Thông tin liên hệ đang được cập nhật.</p>
	<?php endif; ?>
</div>
<?php get_footer(); ?>
