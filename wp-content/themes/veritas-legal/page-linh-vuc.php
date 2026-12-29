<?php
/** Trang tổng hợp các lĩnh vực: tự liệt kê trang con. */
get_header();
the_post();
get_template_part( 'template-parts/banner' );
?>
<section class="section">
	<div class="container">
		<div class="areas">
			<?php foreach ( vl_areas() as $area ) { get_template_part( 'template-parts/area-card', null, array( 'area' => $area ) ); } ?>
			<a class="area area--ask" href="<?php echo esc_url( vl_cta_url() . '#tu-van' ); ?>">
				<span class="area__icon"><?php echo vl_icon( 'chat' ); // phpcs:ignore ?></span>
				<h3><?php echo esc_html( vl_t( 'Chưa rõ thuộc lĩnh vực nào?' ) ); ?></h3>
				<p><?php echo esc_html( vl_t( 'Mô tả tình huống của bạn, chúng tôi sẽ giúp xác định hướng xử lý.' ) ); ?></p>
			</a>
		</div>
	</div>
</section>
<?php get_footer(); ?>
