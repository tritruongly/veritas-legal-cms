<?php
/** Trang nội dung và trang chi tiết lĩnh vực: mỗi tiêu đề H2 thành một phần riêng. */
get_header();
the_post();
$areas   = vl_page( 'linh-vuc' );
$is_area = $areas && wp_get_post_parent_id() === $areas->ID;

get_template_part( 'template-parts/banner', null, array(
	'actions' => true,
	'icon'    => $is_area ? vl_area_icon( vl_base_slug( get_the_ID() ) ) : null,
) );

foreach ( vl_sections( apply_filters( 'the_content', get_the_content() ) ) as $i => $part ) :
	?>
<section class="section part <?php echo $i % 2 ? 'section--tint' : ''; ?>">
	<div class="container prose"><?php echo $part; // phpcs:ignore -- đã qua the_content. ?></div>
</section>
<?php endforeach; ?>

<?php if ( $is_area ) : ?>
<section class="section">
	<div class="container">
		<div class="head"><h2><?php echo esc_html( vl_t( 'Lĩnh vực khác' ) ); ?></h2></div>
		<div class="areas areas--4">
			<?php
			foreach ( vl_areas() as $area ) {
				if ( $area->ID !== get_the_ID() ) {
					get_template_part( 'template-parts/area-card', null, array( 'area' => $area ) );
				}
			}
			?>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="section section--deep">
	<div class="container ask">
		<div>
			<h2><?php echo esc_html( vl_t( 'Trao đổi với Veritas Legal' ) ); ?></h2>
			<p><?php echo esc_html( vl_t( 'Gọi điện, nhắn Zalo hoặc để lại thông tin. Bạn nên mô tả ngắn gọn vấn đề và chuẩn bị sẵn giấy tờ liên quan.' ) ); ?></p>
			<?php get_template_part( 'template-parts/contact-info' ); ?>
		</div>
		<?php get_template_part( 'template-parts/lead-form' ); ?>
	</div>
</section>
<?php get_footer(); ?>
