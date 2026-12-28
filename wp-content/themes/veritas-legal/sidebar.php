<?php
$popular = get_posts( array( 'numberposts' => 5, 'meta_key' => '_vl_views', 'orderby' => 'meta_value_num' ) );
$tags    = get_tags( array( 'orderby' => 'count', 'order' => 'DESC', 'number' => 12 ) );
$status  = sanitize_key( $_GET['dang-ky'] ?? '' );
?>
<aside class="sidebar">
	<?php get_template_part( 'template-parts/contact-box' ); ?>
	<?php if ( $popular ) : ?>
	<div class="widget">
		<h4 class="widget__title"><?php echo esc_html( vl_t( 'Đọc nhiều nhất' ) ); ?></h4>
		<ol class="popular">
			<?php foreach ( $popular as $p ) : ?>
				<li><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></li>
			<?php endforeach; ?>
		</ol>
	</div>
	<?php endif; ?>

	<div class="widget widget--dark" id="ban-tin">
		<span class="widget__star">✦</span>
		<h4><?php echo esc_html( vl_t( 'Bản tin pháp lý hàng tuần' ) ); ?></h4>
		<?php if ( 'ok' === $status ) : ?>
			<p role="status"><?php echo esc_html( vl_t( 'Cảm ơn bạn đã đăng ký nhận bản tin.' ) ); ?></p>
		<?php else : ?>
			<p<?php echo 'loi' === $status ? ' role="alert"' : ''; ?>><?php echo 'loi' === $status ? vl_t( 'Email chưa hợp lệ, vui lòng thử lại.' ) : vl_t( 'Nhận tóm tắt văn bản pháp luật mới qua email mỗi thứ Hai.' ); ?></p>
			<form class="newsletter" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="vl_subscribe" />
				<?php wp_nonce_field( 'vl_subscribe', '_vlnonce' ); ?>
				<input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" />
				<input type="email" name="email" required placeholder="<?php echo esc_attr( vl_t( 'Email của bạn' ) ); ?>" aria-label="<?php echo esc_attr( vl_t( 'Email của bạn' ) ); ?>" />
				<button class="btn btn--gold"><?php echo esc_html( vl_t( 'Đăng ký' ) ); ?></button>
			</form>
		<?php endif; ?>
	</div>

	<?php if ( $tags ) : ?>
	<div class="widget">
		<h4 class="widget__title"><?php echo esc_html( vl_t( 'Chủ đề' ) ); ?></h4>
		<div class="tags">
			<?php foreach ( $tags as $tag ) : ?><a href="<?php echo esc_url( get_tag_link( $tag ) ); ?>"><?php echo esc_html( $tag->name ); ?></a><?php endforeach; ?>
		</div>
	</div>
	<?php endif; ?>
</aside>
