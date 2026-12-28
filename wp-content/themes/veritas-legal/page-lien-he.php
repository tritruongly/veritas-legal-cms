<?php
/** Trang Liên hệ: lấy thông tin từ Giao diện > Tùy biến > Thông tin công ty. */
get_header();
the_post();
?>
<section class="page-head">
	<div class="container">
		<h1><?php echo esc_html( vl_t( 'Liên hệ với chúng tôi' ) ); ?></h1>
		<p class="page-head__lead"><?php echo esc_html( vl_t( 'Gọi điện, nhắn Zalo, gửi email hoặc để lại yêu cầu bên dưới.' ) ); ?></p>
	</div>
</section>
<div class="container contact">
	<div class="contact__main">
		<h2><?php echo esc_html( vl_t( 'Thông tin liên hệ' ) ); ?></h2>
		<?php get_template_part( 'template-parts/contact-info' ); ?>
	</div>
	<?php foreach ( array( 'address' => vl_t( 'Trụ sở chính' ), 'mail_addr' => vl_t( 'Địa chỉ gửi thư' ) ) as $key => $label ) : ?>
	<?php if ( vl_opt( $key ) ) : ?>
	<div class="contact__card"><h2><?php echo esc_html( $label ); ?></h2><p><?php echo vl_icon( 'pin' ) . esc_html( vl_opt( $key ) ); // phpcs:ignore ?></p></div>
	<?php endif; ?>
	<?php endforeach; ?>
	<?php get_template_part( 'template-parts/lead-form' ); ?>
	<?php vl_map( vl_opt_raw( 'address' ) ); ?>
	<?php if ( trim( get_the_content() ) ) : ?><div class="contact__main prose"><?php the_content(); ?></div><?php endif; ?>
</div>
<?php get_footer(); ?>
