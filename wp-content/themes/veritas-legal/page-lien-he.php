<?php
/** Trang Liên hệ: lấy thông tin từ Giao diện > Tùy biến > Thông tin công ty. */
get_header();
the_post();
$rows = array_filter( array(
	'Hotline'      => vl_opt( 'hotline' ),
	'Email'        => vl_opt( 'email' ),
	'Địa chỉ'      => vl_opt( 'address' ),
	'Giờ làm việc' => vl_opt( 'hours' ),
) );
?>
<section class="page-head">
	<div class="container">
		<h1><?php the_title(); ?></h1>
		<div class="divider"><span>✦</span></div>
	</div>
</section>
<div class="container container--narrow">
	<article class="prose prose--page">
		<?php the_content(); ?>
		<?php foreach ( $rows as $label => $value ) : ?>
			<p><strong><?php echo esc_html( $label ); ?>:</strong> <?php echo esc_html( $value ); ?></p>
		<?php endforeach; ?>
		<?php if ( ! $rows && '' === trim( get_the_content() ) ) : ?>
			<p>Thông tin liên hệ đang được cập nhật.</p>
		<?php endif; ?>
	</article>
</div>
<?php get_footer(); ?>
