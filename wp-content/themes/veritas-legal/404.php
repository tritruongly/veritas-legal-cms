<?php get_header(); ?>
<section class="page-head page-head--404">
	<div class="container">
		<h1><?php echo esc_html( vl_t( 'Không tìm thấy trang' ) ); ?></h1>
		<div class="divider"><span>✦</span></div>
		<p class="page-head__lead"><?php echo esc_html( vl_t( 'Trang có thể đã được chuyển hoặc gỡ bỏ. Hãy tìm bài viết hoặc quay lại trang tin tức.' ) ); ?></p>
		<?php get_search_form(); ?>
		<p><a class="link-gold" href="<?php echo esc_url( vl_news_url() ); ?>"><?php echo esc_html( vl_t( 'Về trang tin tức →' ) ); ?></a></p>
	</div>
</section>
<?php get_footer(); ?>
