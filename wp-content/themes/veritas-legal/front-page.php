<?php
/**
 * Trang chủ. Lĩnh vực lấy từ các trang con của "Lĩnh vực hành nghề".
 * Đặt Ảnh đại diện cho trang "Trang chủ" / "Giới thiệu" để thay hình minh họa.
 */
if ( 'page' !== get_option( 'show_on_front' ) ) {
	require __DIR__ . '/index.php';
	return;
}
get_header();

$areas = vl_areas();
$about = get_page_by_path( 'gioi-thieu' );
$news  = new WP_Query( array( 'posts_per_page' => 6, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
$why   = array(
	array( 'scale', 'Tôn trọng sự thật', 'Nói rõ cả thuận lợi lẫn rủi ro của vụ việc.' ),
	array( 'wallet', 'Chi phí minh bạch', 'Thống nhất phạm vi và chi phí trước khi làm.' ),
	array( 'chat', 'Dễ hiểu', 'Giải thích bằng ngôn ngữ đời thường.' ),
	array( 'clock', 'Cập nhật tiến độ', 'Bạn luôn biết việc đang ở bước nào.' ),
	array( 'shield', 'Bảo mật', 'Giữ kín thông tin và hồ sơ khách hàng.' ),
);
$steps = array(
	array( 'Tiếp nhận', 'Lắng nghe vấn đề và xem xét hồ sơ bạn đang có.' ),
	array( 'Đánh giá', 'Phân tích thuận lợi, rủi ro và các lựa chọn.' ),
	array( 'Đề xuất', 'Thống nhất phương án, phạm vi công việc và chi phí.' ),
	array( 'Thực hiện', 'Triển khai và cập nhật tiến độ cho đến khi hoàn tất.' ),
);
?>
<section class="hero">
	<div class="container hero__grid">
		<div>
			<span class="badge">Đồng hành pháp lý</span>
			<h1>Công ty Luật <em>Veritas</em></h1>
			<p class="hero__lead">Veritas nghĩa là “Sự thật”. Chúng tôi giúp doanh nghiệp và cá nhân hiểu rõ quyền lợi, rủi ro và các lựa chọn trước khi quyết định.</p>
			<div class="actions">
				<a class="btn btn--gold" href="<?php echo esc_attr( vl_tel( vl_opt( 'hotline' ) ) ); ?>"><?php echo vl_icon( 'phone' ); // phpcs:ignore ?>Liên hệ ngay</a>
				<?php if ( vl_zalo_url() ) : ?><a class="btn btn--light" href="<?php echo esc_url( vl_zalo_url() ); ?>" target="_blank" rel="noopener"><?php echo vl_icon( 'chat' ); // phpcs:ignore ?>Tư vấn Zalo</a><?php endif; ?>
			</div>
			<dl class="facts">
				<div><dt>2026</dt><dd>Năm thành lập</dd></div>
				<div><dt><?php echo count( $areas ); ?></dt><dd>Lĩnh vực hành nghề</dd></div>
				<div><dt>TP.HCM</dt><dd>Trụ sở chính</dd></div>
			</dl>
		</div>
		<div class="hero__art">
			<?php has_post_thumbnail() ? the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ) : get_template_part( 'template-parts/scales' ); ?>
		</div>
	</div>
</section>

<?php if ( $areas ) : ?>
<section class="section section--tint">
	<div class="container">
		<div class="head"><h2>Dịch vụ pháp lý</h2><p>Chọn lĩnh vực gần nhất với vấn đề của bạn để xem phạm vi hỗ trợ và hồ sơ cần chuẩn bị.</p></div>
		<div class="areas">
			<?php foreach ( $areas as $area ) { get_template_part( 'template-parts/area-card', null, array( 'area' => $area ) ); } ?>
			<a class="area area--ask" href="<?php echo esc_url( vl_cta_url() ); ?>">
				<span class="area__icon"><?php echo vl_icon( 'chat' ); // phpcs:ignore ?></span>
				<h3>Chưa rõ thuộc lĩnh vực nào?</h3>
				<p>Mô tả tình huống của bạn, chúng tôi sẽ giúp xác định hướng xử lý.</p>
			</a>
		</div>
		<div class="actions actions--center">
			<a class="btn btn--gold" href="<?php echo esc_url( vl_cta_url() ); ?>">Gửi yêu cầu tư vấn</a>
			<a class="btn btn--light" href="<?php echo esc_url( get_permalink( $areas[0]->post_parent ) ); ?>">Xem tất cả lĩnh vực</a>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="section">
	<div class="container about">
		<figure class="about__media">
			<?php
			if ( $about && has_post_thumbnail( $about ) ) {
				echo get_the_post_thumbnail( $about, 'large' );
			} else {
				get_template_part( 'template-parts/scales' );
			}
			?>
			<figcaption><strong>Minh bạch &amp; Tận tâm</strong>Mọi lời khuyên đều bắt đầu từ sự thật của vụ việc.</figcaption>
		</figure>
		<div>
			<h2>Giới thiệu về chúng tôi</h2>
			<p>Một lời khuyên pháp lý chỉ có giá trị khi dựa trên sự thật. Vì vậy chúng tôi bắt đầu bằng việc lắng nghe, xem xét hồ sơ và nói rõ cả thuận lợi lẫn rủi ro.</p>
			<ul class="ticks">
				<?php foreach ( array( 'Tư vấn dựa trên quy định đang có hiệu lực và hồ sơ thực tế.', 'Phạm vi công việc rõ ràng trước khi bắt đầu.', 'Chi phí được trao đổi và thống nhất trước.', 'Phục vụ cả doanh nghiệp và cá nhân.' ) as $tick ) : ?>
				<li><?php echo vl_icon( 'check' ) . esc_html( $tick ); // phpcs:ignore ?></li>
				<?php endforeach; ?>
			</ul>
			<?php if ( $about ) : ?><a class="btn btn--gold" href="<?php echo esc_url( get_permalink( $about ) ); ?>">Tìm hiểu thêm</a><?php endif; ?>
		</div>
	</div>
</section>

<section class="section section--tint">
	<div class="container">
		<div class="head"><h2>Vì sao chọn Veritas?</h2><p>Những nguyên tắc chúng tôi giữ trong mọi vụ việc.</p></div>
		<div class="why">
			<?php foreach ( $why as $w ) : ?>
			<div class="why__item"><span class="area__icon"><?php echo vl_icon( $w[0] ); // phpcs:ignore ?></span><h3><?php echo esc_html( $w[1] ); ?></h3><p><?php echo esc_html( $w[2] ); ?></p></div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="head"><h2>Quy trình làm việc</h2><p>Bốn bước rõ ràng, từ lúc tiếp nhận đến khi hoàn tất.</p></div>
		<ol class="process">
			<?php foreach ( $steps as $s ) : ?><li><h3><?php echo esc_html( $s[0] ); ?></h3><p><?php echo esc_html( $s[1] ); ?></p></li><?php endforeach; ?>
		</ol>
	</div>
</section>

<?php if ( $news->have_posts() ) : ?>
<section class="section section--tint">
	<div class="container">
		<div class="head head--left"><h2>Tin tức mới nhất</h2><p>Cập nhật kiến thức pháp lý và hoạt động của Veritas Legal.</p></div>
		<div class="grid news-grid">
			<?php while ( $news->have_posts() ) { $news->the_post(); get_template_part( 'template-parts/card' ); } wp_reset_postdata(); ?>
		</div>
		<div class="actions actions--right"><a class="btn btn--light" href="<?php echo esc_url( vl_news_url() ); ?>">Xem tất cả tin tức</a></div>
	</div>
</section>
<?php endif; ?>

<section class="section">
	<div class="container">
		<div class="head"><h2>Văn phòng</h2><p>Vui lòng gọi trước khi đến để được sắp xếp thời gian.</p></div>
		<?php get_template_part( 'template-parts/office' ); ?>
	</div>
</section>
<?php get_footer(); ?>
