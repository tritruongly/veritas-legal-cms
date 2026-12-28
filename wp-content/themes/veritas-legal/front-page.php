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
$about = vl_page( 'gioi-thieu' );
$news  = new WP_Query( array( 'posts_per_page' => 6, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
$why   = array(
	array( 'scale', vl_t( 'Tôn trọng sự thật' ), vl_t( 'Nói rõ cả thuận lợi lẫn rủi ro của vụ việc.' ) ),
	array( 'wallet', vl_t( 'Chi phí minh bạch' ), vl_t( 'Thống nhất phạm vi và chi phí trước khi làm.' ) ),
	array( 'chat', vl_t( 'Dễ hiểu' ), vl_t( 'Giải thích bằng ngôn ngữ đời thường.' ) ),
	array( 'clock', vl_t( 'Cập nhật tiến độ' ), vl_t( 'Bạn luôn biết việc đang ở bước nào.' ) ),
	array( 'shield', vl_t( 'Bảo mật' ), vl_t( 'Giữ kín thông tin và hồ sơ khách hàng.' ) ),
);
$steps = array(
	array( vl_t( 'Tiếp nhận' ), vl_t( 'Lắng nghe vấn đề và xem xét hồ sơ bạn đang có.' ) ),
	array( vl_t( 'Đánh giá' ), vl_t( 'Phân tích thuận lợi, rủi ro và các lựa chọn.' ) ),
	array( vl_t( 'Đề xuất' ), vl_t( 'Thống nhất phương án, phạm vi công việc và chi phí.' ) ),
	array( vl_t( 'Thực hiện' ), vl_t( 'Triển khai và cập nhật tiến độ cho đến khi hoàn tất.' ) ),
);
?>
<section class="hero">
	<div class="container hero__grid">
		<div>
			<span class="badge"><?php echo esc_html( vl_t( 'Đồng hành pháp lý' ) ); ?></span>
			<h1><?php echo preg_replace( '/\*(.+?)\*/u', '<em>$1</em>', esc_html( vl_t( 'Công ty Luật *Veritas*' ) ) ); // phpcs:ignore ?></h1>
			<p class="hero__lead"><?php echo esc_html( vl_t( 'Veritas nghĩa là “Sự thật”. Chúng tôi giúp doanh nghiệp và cá nhân hiểu rõ quyền lợi, rủi ro và các lựa chọn trước khi quyết định.' ) ); ?></p>
			<div class="actions">
				<a class="btn btn--gold" href="<?php echo esc_attr( vl_tel( vl_opt( 'hotline' ) ) ); ?>"><?php echo vl_icon( 'phone' ); // phpcs:ignore ?><?php echo esc_html( vl_t( 'Liên hệ ngay' ) ); ?></a>
				<?php if ( vl_zalo_url() ) : ?><a class="btn btn--light" href="<?php echo esc_url( vl_zalo_url() ); ?>" target="_blank" rel="noopener"><?php echo vl_icon( 'chat' ); // phpcs:ignore ?><?php echo esc_html( vl_t( 'Tư vấn Zalo' ) ); ?></a><?php endif; ?>
			</div>
			<dl class="facts">
				<div><dt>2026</dt><dd><?php echo esc_html( vl_t( 'Năm thành lập' ) ); ?></dd></div>
				<div><dt><?php echo count( $areas ); ?></dt><dd><?php echo esc_html( vl_t( 'Lĩnh vực hành nghề' ) ); ?></dd></div>
				<div><dt><?php echo esc_html( vl_t( 'TP.HCM' ) ); ?></dt><dd><?php echo esc_html( vl_t( 'Trụ sở chính' ) ); ?></dd></div>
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
		<div class="head"><h2><?php echo esc_html( vl_t( 'Dịch vụ pháp lý' ) ); ?></h2><p><?php echo esc_html( vl_t( 'Chọn lĩnh vực gần nhất với vấn đề của bạn để xem phạm vi hỗ trợ và hồ sơ cần chuẩn bị.' ) ); ?></p></div>
		<div class="areas">
			<?php foreach ( $areas as $area ) { get_template_part( 'template-parts/area-card', null, array( 'area' => $area ) ); } ?>
			<a class="area area--ask" href="<?php echo esc_url( vl_cta_url() ); ?>">
				<span class="area__icon"><?php echo vl_icon( 'chat' ); // phpcs:ignore ?></span>
				<h3><?php echo esc_html( vl_t( 'Chưa rõ thuộc lĩnh vực nào?' ) ); ?></h3>
				<p><?php echo esc_html( vl_t( 'Mô tả tình huống của bạn, chúng tôi sẽ giúp xác định hướng xử lý.' ) ); ?></p>
			</a>
		</div>
		<div class="actions actions--center">
			<a class="btn btn--gold" href="<?php echo esc_url( vl_cta_url() ); ?>"><?php echo esc_html( vl_t( 'Gửi yêu cầu tư vấn' ) ); ?></a>
			<a class="btn btn--light" href="<?php echo esc_url( get_permalink( $areas[0]->post_parent ) ); ?>"><?php echo esc_html( vl_t( 'Xem tất cả lĩnh vực' ) ); ?></a>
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
			<figcaption><strong><?php echo esc_html( vl_t( 'Minh bạch & Tận tâm' ) ); ?></strong><?php echo esc_html( vl_t( 'Mọi lời khuyên đều bắt đầu từ sự thật của vụ việc.' ) ); ?></figcaption>
		</figure>
		<div>
			<h2><?php echo esc_html( vl_t( 'Giới thiệu về chúng tôi' ) ); ?></h2>
			<p><?php echo esc_html( vl_t( 'Một lời khuyên pháp lý chỉ có giá trị khi dựa trên sự thật. Vì vậy chúng tôi bắt đầu bằng việc lắng nghe, xem xét hồ sơ và nói rõ cả thuận lợi lẫn rủi ro.' ) ); ?></p>
			<ul class="ticks">
				<?php foreach ( array( vl_t( 'Tư vấn dựa trên quy định đang có hiệu lực và hồ sơ thực tế.' ), vl_t( 'Phạm vi công việc rõ ràng trước khi bắt đầu.' ), vl_t( 'Chi phí được trao đổi và thống nhất trước.' ), vl_t( 'Phục vụ cả doanh nghiệp và cá nhân.' ) ) as $tick ) : ?>
				<li><?php echo vl_icon( 'check' ) . esc_html( $tick ); // phpcs:ignore ?></li>
				<?php endforeach; ?>
			</ul>
			<?php if ( $about ) : ?><a class="btn btn--gold" href="<?php echo esc_url( get_permalink( $about ) ); ?>"><?php echo esc_html( vl_t( 'Tìm hiểu thêm' ) ); ?></a><?php endif; ?>
		</div>
	</div>
</section>

<section class="section section--tint">
	<div class="container">
		<div class="head"><h2><?php echo esc_html( vl_t( 'Vì sao chọn Veritas?' ) ); ?></h2><p><?php echo esc_html( vl_t( 'Những nguyên tắc chúng tôi giữ trong mọi vụ việc.' ) ); ?></p></div>
		<div class="why">
			<?php foreach ( $why as $w ) : ?>
			<div class="why__item"><span class="area__icon"><?php echo vl_icon( $w[0] ); // phpcs:ignore ?></span><h3><?php echo esc_html( $w[1] ); ?></h3><p><?php echo esc_html( $w[2] ); ?></p></div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="head"><h2><?php echo esc_html( vl_t( 'Quy trình làm việc' ) ); ?></h2><p><?php echo esc_html( vl_t( 'Bốn bước rõ ràng, từ lúc tiếp nhận đến khi hoàn tất.' ) ); ?></p></div>
		<ol class="process">
			<?php foreach ( $steps as $s ) : ?><li><h3><?php echo esc_html( $s[0] ); ?></h3><p><?php echo esc_html( $s[1] ); ?></p></li><?php endforeach; ?>
		</ol>
	</div>
</section>

<?php if ( $news->have_posts() ) : ?>
<section class="section section--tint">
	<div class="container">
		<div class="head head--left"><h2><?php echo esc_html( vl_t( 'Tin tức mới nhất' ) ); ?></h2><p><?php echo esc_html( vl_t( 'Cập nhật kiến thức pháp lý và hoạt động của Veritas Legal.' ) ); ?></p></div>
		<div class="grid news-grid">
			<?php while ( $news->have_posts() ) { $news->the_post(); get_template_part( 'template-parts/card' ); } wp_reset_postdata(); ?>
		</div>
		<div class="actions actions--right"><a class="btn btn--light" href="<?php echo esc_url( vl_news_url() ); ?>"><?php echo esc_html( vl_t( 'Xem tất cả tin tức' ) ); ?></a></div>
	</div>
</section>
<?php endif; ?>

<section class="section">
	<div class="container">
		<div class="head"><h2><?php echo esc_html( vl_t( 'Văn phòng' ) ); ?></h2><p><?php echo esc_html( vl_t( 'Vui lòng gọi trước khi đến để được sắp xếp thời gian.' ) ); ?></p></div>
		<?php get_template_part( 'template-parts/office' ); ?>
	</div>
</section>
<?php get_footer(); ?>
