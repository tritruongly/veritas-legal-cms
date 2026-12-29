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
$news  = new WP_Query( array( 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
$why   = array(
	array( vl_t( 'Tôn trọng sự thật' ), vl_t( 'Nói rõ cả thuận lợi lẫn rủi ro của vụ việc.' ) ),
	array( vl_t( 'Chi phí minh bạch' ), vl_t( 'Thống nhất phạm vi và chi phí trước khi làm.' ) ),
	array( vl_t( 'Cập nhật tiến độ' ), vl_t( 'Bạn luôn biết việc đang ở bước nào.' ) ),
	array( vl_t( 'Bảo mật' ), vl_t( 'Giữ kín thông tin và hồ sơ khách hàng.' ) ),
);
$steps = array(
	array( vl_t( 'Tiếp nhận' ), vl_t( 'Ghi nhận nhu cầu, hồ sơ ban đầu.' ) ),
	array( vl_t( 'Đánh giá' ), vl_t( 'Xem xét vấn đề, điều kiện và rủi ro.' ) ),
	array( vl_t( 'Đề xuất' ), vl_t( 'Thống nhất phương án, phạm vi và chi phí.' ) ),
	array( vl_t( 'Thực hiện' ), vl_t( 'Triển khai, cập nhật tiến độ đến khi hoàn tất.' ) ),
);
?>
<section class="hero">
	<div class="container hero__grid">
		<div>
			<span class="badge"><?php echo esc_html( vl_t( 'Vững Tâm, Vươn Tầm.' ) ); ?></span>
			<h1><?php echo esc_html( vl_t( 'Công ty Luật Veritas' ) ); ?></h1>
			<p class="hero__lead"><?php echo esc_html( vl_t( 'Veritas trong tiếng Latin mang ý nghĩa “Sự thật”. Chúng tôi lấy sự chính trực làm nền tảng, sự tận tâm làm cam kết và tính chuyên nghiệp làm chuẩn mực trong mọi giải pháp pháp lý.' ) ); ?></p>
			<div class="actions">
				<a class="btn btn--gold" href="#tu-van"><?php echo esc_html( vl_t( 'Gửi yêu cầu tư vấn' ) ); ?></a>
				<a class="text-link" href="<?php echo esc_attr( vl_tel( vl_opt( 'hotline' ) ) ); ?>"><?php echo esc_html( vl_phone( vl_opt( 'hotline' ) ) ); ?></a>
				<?php if ( vl_zalo_url() ) : ?><a class="text-link" href="<?php echo esc_url( vl_zalo_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( vl_t( 'Tư vấn Zalo' ) ); ?></a><?php endif; ?>
			</div>
			<p class="hero__note"><?php echo esc_html( vl_t( 'Bạn chỉ cần mô tả ngắn nhu cầu. Vui lòng chưa gửi số giấy tờ, thông tin tài khoản hoặc hồ sơ mật.' ) ); ?></p>
		</div>
		<div class="hero__art">
			<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'full', array( 'loading' => 'eager' ) ); else : ?>
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/hero.jpg' ); ?>" width="1024" height="768" alt="" fetchpriority="high" />
			<?php endif; ?>
		</div>
	</div>
</section>

<?php if ( $areas ) : ?>
<section class="section">
	<div class="container split">
		<div>
			<div class="head head--left"><h2><?php echo esc_html( vl_t( 'Lĩnh vực hành nghề' ) ); ?></h2><p><?php echo esc_html( vl_t( 'Chọn lĩnh vực gần nhất với vấn đề của bạn để xem phạm vi hỗ trợ và hồ sơ cần chuẩn bị.' ) ); ?></p></div>
			<div class="actions"><a class="btn btn--light" href="#tu-van"><?php echo esc_html( vl_t( 'Gửi yêu cầu tư vấn' ) ); ?></a></div>
		</div>
		<div class="rows">
			<?php foreach ( $areas as $area ) : ?>
			<a class="row" href="<?php echo esc_url( get_permalink( $area ) ); ?>">
				<?php echo vl_area_icon( vl_base_slug( $area ) ); // phpcs:ignore ?>
				<h3><?php echo esc_html( get_the_title( $area ) ); ?></h3>
				<p><?php echo esc_html( $area->post_excerpt ); ?></p>
				<span class="row__go" aria-hidden="true">→</span>
			</a>
			<?php endforeach; ?>
			<a class="row row--ask" href="#tu-van" data-lead-unsure>
				<?php echo vl_icon( 'chat' ); // phpcs:ignore ?>
				<h3><?php echo esc_html( vl_t( 'Chưa rõ lĩnh vực?' ) ); ?></h3>
				<p><?php echo esc_html( vl_t( 'Bạn muốn Veritas hỗ trợ việc gì?' ) ); ?></p>
				<span class="row__go" aria-hidden="true">→</span>
			</a>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="section section--tint" id="gui-yeu-cau">
	<div class="container ask">
		<div>
			<h2><?php echo esc_html( vl_t( 'Bạn cần tư vấn pháp lý?' ) ); ?></h2>
			<p><?php echo esc_html( vl_t( 'Mô tả ngắn gọn vấn đề, Veritas Legal sẽ liên hệ lại với bạn.' ) ); ?></p>
			<?php get_template_part( 'template-parts/contact-info' ); ?>
		</div>
		<?php get_template_part( 'template-parts/lead-form' ); ?>
	</div>
</section>

<section class="section section--tint">
	<div class="container about">
		<div class="about__media">
			<?php if ( $about && has_post_thumbnail( $about ) ) : echo get_the_post_thumbnail( $about, 'large' ); else : ?>
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/consult.jpg' ); ?>" width="1024" height="1024" alt="" loading="lazy" />
			<?php endif; ?>
		</div>
		<div>
			<h2><?php echo esc_html( vl_t( 'Vì sao chọn Veritas?' ) ); ?></h2>
			<p><?php echo esc_html( vl_t( 'Một lời khuyên pháp lý chỉ có giá trị khi dựa trên sự thật. Vì vậy chúng tôi bắt đầu bằng việc lắng nghe, xem xét hồ sơ và nói rõ cả thuận lợi lẫn rủi ro.' ) ); ?></p>
			<div class="why">
				<?php foreach ( $why as $w ) : ?><div><h3><?php echo esc_html( $w[0] ); ?></h3><p><?php echo esc_html( $w[1] ); ?></p></div><?php endforeach; ?>
			</div>
			<?php if ( $about ) : ?><a class="btn btn--light" href="<?php echo esc_url( get_permalink( $about ) ); ?>"><?php echo esc_html( vl_t( 'Tìm hiểu thêm' ) ); ?></a><?php endif; ?>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="head"><h2><?php echo esc_html( vl_t( 'Quy trình làm việc' ) ); ?></h2><p><?php echo esc_html( vl_t( 'Bốn bước rõ ràng, từ lúc tiếp nhận đến khi hoàn tất.' ) ); ?></p></div>
		<ol class="process">
			<?php foreach ( $steps as $s ) : ?><li><h3><?php echo esc_html( $s[0] ); ?></h3><p><?php echo esc_html( $s[1] ); ?></p></li><?php endforeach; ?>
		</ol>
		<p class="process__note"><?php echo esc_html( vl_t( 'Chi phí được báo trước khi thực hiện. Nếu bước đánh giá ban đầu có phí, Veritas sẽ xác nhận riêng trước khi đánh giá.' ) ); ?></p>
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
