<?php
/** Trang tổng hợp các lĩnh vực: tự liệt kê trang con. */
get_header();
the_post();
$services = get_pages( array( 'parent' => get_the_ID(), 'sort_column' => 'menu_order' ) );
?>
<section class="page-head">
	<div class="container">
		<h1><?php the_title(); ?></h1>
		<div class="divider"><span>✦</span></div>
		<?php if ( has_excerpt() ) : ?><p class="page-head__lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
	</div>
</section>
<div class="container" style="padding-bottom:72px">
	<div class="services">
		<?php foreach ( $services as $service ) : ?>
		<article class="service">
			<h3><a href="<?php echo esc_url( get_permalink( $service ) ); ?>"><?php echo esc_html( get_the_title( $service ) ); ?></a></h3>
			<p><?php echo esc_html( $service->post_excerpt ); ?></p>
			<a class="link-gold" href="<?php echo esc_url( get_permalink( $service ) ); ?>" aria-label="Xem chi tiết <?php echo esc_attr( get_the_title( $service ) ); ?>">Xem chi tiết →</a>
		</article>
		<?php endforeach; ?>
	</div>
</div>
<?php get_footer(); ?>
