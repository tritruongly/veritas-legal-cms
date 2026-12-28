<?php
/** Trang tra cứu hồ sơ. Nội dung do plugin "Veritas – Theo dõi hồ sơ" hiển thị. */
get_header();
the_post();
?>
<section class="page-head">
	<div class="container">
		<h1><?php the_title(); ?></h1>
		<?php if ( has_excerpt() ) : ?><p class="page-head__lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
	</div>
</section>
<div class="container" style="padding-block:48px 80px"><?php the_content(); ?></div>
<?php get_footer(); ?>
