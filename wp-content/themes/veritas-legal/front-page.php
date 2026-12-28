<?php
/** Trang chủ. Lĩnh vực lấy từ các trang con của "Lĩnh vực hành nghề". */
if ( 'page' !== get_option( 'show_on_front' ) ) {
	require __DIR__ . '/index.php';
	return;
}
get_header();

$areas    = get_page_by_path( 'linh-vuc' );
$services = $areas ? get_pages( array( 'parent' => $areas->ID, 'sort_column' => 'menu_order' ) ) : array();
$about    = get_page_by_path( 'gioi-thieu' );
$news     = new WP_Query( array( 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
?>
<section class="hero">
	<div class="container">
		<div class="hero__inner">
			<p class="hero__eyebrow">Veritas nghĩa là “Sự thật”</p>
			<h1>Đồng hành pháp lý cùng doanh nghiệp và cá nhân</h1>
			<p class="hero__lead">Chúng tôi giúp bạn hiểu rõ quyền lợi, rủi ro và các lựa chọn của mình trước khi quyết định, bằng sự minh bạch, tận tâm và chuyên nghiệp.</p>
			<div class="hero__actions">
				<a class="btn btn--gold" href="<?php echo esc_url( vl_cta_url() ); ?>">Đặt lịch tư vấn</a>
				<?php if ( vl_zalo_url() ) : ?><a class="btn btn--light" href="<?php echo esc_url( vl_zalo_url() ); ?>" target="_blank" rel="noopener">Nhắn Zalo</a><?php endif; ?>
			</div>
		</div>
	</div>
</section>

<?php if ( $services ) : ?>
<section class="section">
	<div class="container">
		<div class="section__head">
			<h2>Lĩnh vực hành nghề</h2>
			<p>Chọn lĩnh vực gần nhất với vấn đề của bạn để xem phạm vi hỗ trợ và hồ sơ cần chuẩn bị.</p>
		</div>
		<div class="services">
			<?php foreach ( $services as $service ) : ?>
			<article class="service">
				<h3><a href="<?php echo esc_url( get_permalink( $service ) ); ?>"><?php echo esc_html( get_the_title( $service ) ); ?></a></h3>
				<p><?php echo esc_html( $service->post_excerpt ); ?></p>
				<a class="link-gold" href="<?php echo esc_url( get_permalink( $service ) ); ?>" aria-label="Xem chi tiết <?php echo esc_attr( get_the_title( $service ) ); ?>">Xem chi tiết →</a>
			</article>
			<?php endforeach; ?>
			<article class="service service--cta">
				<h3>Chưa rõ vấn đề thuộc lĩnh vực nào?</h3>
				<p>Mô tả ngắn gọn tình huống của bạn, chúng tôi sẽ giúp xác định hướng xử lý phù hợp.</p>
				<a class="link-gold" href="<?php echo esc_url( vl_cta_url() ); ?>">Liên hệ →</a>
			</article>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="section section--tint">
	<div class="container about">
		<div>
			<h2>Bắt đầu từ sự thật</h2>
			<p>Một lời khuyên pháp lý chỉ có giá trị khi dựa trên sự thật của vụ việc. Vì vậy chúng tôi bắt đầu bằng việc lắng nghe, xem xét hồ sơ và nói rõ cả thuận lợi lẫn rủi ro.</p>
			<p>Veritas Legal được thành lập năm 2026 tại Thành phố Hồ Chí Minh, phục vụ khách hàng doanh nghiệp và cá nhân.</p>
			<?php if ( $about ) : ?><a class="link-gold" href="<?php echo esc_url( get_permalink( $about ) ); ?>">Về chúng tôi →</a><?php endif; ?>
		</div>
		<div class="values">
			<div class="value"><h3>Minh bạch</h3><p>Phạm vi công việc và chi phí được trao đổi rõ trước khi bắt đầu.</p></div>
			<div class="value"><h3>Tận tâm</h3><p>Giải thích bằng ngôn ngữ dễ hiểu và cập nhật tiến độ trong suốt quá trình.</p></div>
			<div class="value"><h3>Chuyên nghiệp</h3><p>Ý kiến tư vấn dựa trên quy định đang có hiệu lực và hồ sơ thực tế.</p></div>
		</div>
	</div>
</section>

<?php if ( $news->have_posts() ) : ?>
<section class="section">
	<div class="container">
		<div class="section-title"><h2>Tin tức mới nhất</h2><span class="section-title__line"></span><a class="link-gold" href="<?php echo esc_url( vl_news_url() ); ?>">Xem tất cả →</a></div>
		<div class="grid grid--3">
			<?php while ( $news->have_posts() ) { $news->the_post(); get_template_part( 'template-parts/card' ); } wp_reset_postdata(); ?>
		</div>
	</div>
</section>
<?php endif; ?>
<?php get_footer(); ?>
