<?php get_header(); ?>
<section class="page-head page-head--404">
	<div class="container">
		<h1>Không tìm thấy trang</h1>
		<div class="divider"><span>✦</span></div>
		<p class="page-head__lead">Trang có thể đã được chuyển hoặc gỡ bỏ. Hãy tìm bài viết hoặc quay lại trang tin tức.</p>
		<?php get_search_form(); ?>
		<p><a class="link-gold" href="<?php echo esc_url( home_url( '/' ) ); ?>">Về trang tin tức →</a></p>
	</div>
</section>
<?php get_footer(); ?>
