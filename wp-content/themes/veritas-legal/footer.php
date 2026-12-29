	<?php if ( is_front_page() || ! ( is_page() || is_single() ) ) : // Trang con và bài viết đã có form riêng. ?>
	<section class="cta">
		<div class="container cta__inner">
			<div>
				<h2><?php echo esc_html( vl_t( 'Bạn cần tư vấn pháp lý?' ) ); ?></h2>
				<p><?php echo esc_html( vl_t( 'Mô tả ngắn gọn vấn đề, Veritas Legal sẽ liên hệ lại với bạn.' ) ); ?></p>
			</div>
			<a href="<?php echo esc_url( is_front_page() ? '#tu-van' : vl_cta_url() ); ?>" class="btn btn--gold"><?php echo esc_html( vl_t( 'Gửi yêu cầu tư vấn' ) ); ?></a>
		</div>
	</section>
	<?php endif; ?>
</main>

<footer class="footer">
	<div class="container footer__grid">
		<div class="footer__brand">
			<img class="footer__logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-navy.png?v=' . filemtime( get_template_directory() . '/assets/img/logo-navy.png' ) ); ?>" width="1059" height="1048" alt="<?php bloginfo( 'name' ); ?>" loading="lazy" />
			<p><?php echo esc_html( vl_t( 'Veritas – trong tiếng Latin nghĩa là “Sự thật”. Chúng tôi đồng hành pháp lý cùng doanh nghiệp và cá nhân bằng sự minh bạch, tận tâm và chuyên nghiệp.' ) ); ?></p>
		</div>
		<div>
			<h5><?php echo esc_html( vl_t( 'Liên hệ' ) ); ?></h5>
			<?php get_template_part( 'template-parts/contact-info' ); ?>
		</div>
		<div>
			<h5><?php echo esc_html( vl_t( 'Văn phòng' ) ); ?></h5>
			<ul class="info">
				<?php foreach ( array( 'address' => vl_t( 'Trụ sở' ), 'mail_addr' => vl_t( 'Địa chỉ gửi thư' ) ) as $key => $label ) : ?>
				<?php if ( vl_opt( $key ) ) : ?><li><?php echo vl_icon( 'pin' ); // phpcs:ignore ?><span><small><?php echo esc_html( $label ); ?></small><?php echo esc_html( vl_opt( $key ) ); ?></span></li><?php endif; ?>
				<?php endforeach; ?>
			</ul>
		</div>
		<div>
			<h5><?php echo esc_html( vl_t( 'Lĩnh vực' ) ); ?></h5>
			<?php wp_nav_menu( array( 'theme_location' => 'footer_areas', 'container' => false, 'depth' => 1, 'fallback_cb' => false ) ); ?>
		</div>
	</div>
	<div class="container footer__bottom">© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php echo esc_html( vl_t( 'Bảo lưu mọi quyền.' ) ); ?></div>
</footer>
<div class="quick-contact" data-contact-panel>
	<button type="button" class="quick-contact__toggle" data-contact-open aria-expanded="false" aria-controls="contact-channels"><?php echo esc_html( vl_t( 'Liên hệ' ) ); ?></button>
	<div class="quick-contact__panel" id="contact-channels" hidden>
		<div class="quick-contact__head">
			<strong><?php echo esc_html( vl_t( 'Liên hệ' ) ); ?></strong>
			<button type="button" data-contact-close><?php echo esc_html( vl_t( 'Đóng' ) ); ?></button>
		</div>
		<?php if ( vl_opt( 'hotline' ) ) : ?><a href="<?php echo esc_attr( vl_tel( vl_opt( 'hotline' ) ) ); ?>" data-contact-channel="call"><?php echo esc_html( vl_t( 'Gọi điện' ) ); ?> · <?php echo esc_html( vl_phone( vl_opt( 'hotline' ) ) ); ?></a><?php endif; ?>
		<?php if ( vl_zalo_url() ) : ?><a href="<?php echo esc_url( vl_zalo_url() ); ?>" target="_blank" rel="noopener" data-contact-channel="zalo"><?php echo esc_html( vl_t( 'Tư vấn Zalo' ) ); ?></a><?php endif; ?>
		<?php if ( vl_opt( 'email' ) ) : ?><a href="mailto:<?php echo esc_attr( vl_opt( 'email' ) ); ?>" data-contact-channel="email"><?php echo esc_html( vl_t( 'Gửi email' ) ); ?></a><?php endif; ?>
		<?php if ( vl_opt( 'hotline' ) ) : ?><button type="button" class="copy-btn" data-copy="<?php echo esc_attr( vl_phone( vl_opt( 'hotline' ) ) ); ?>" data-done="<?php echo esc_attr( vl_t( 'Đã sao chép' ) ); ?>"><?php echo esc_html( vl_t( 'Sao chép số điện thoại' ) ); ?></button><?php endif; ?>
		<?php if ( vl_opt( 'email' ) ) : ?><button type="button" class="copy-btn" data-copy="<?php echo esc_attr( vl_opt( 'email' ) ); ?>" data-done="<?php echo esc_attr( vl_t( 'Đã sao chép' ) ); ?>"><?php echo esc_html( vl_t( 'Sao chép email' ) ); ?></button><?php endif; ?>
	</div>
</div>
<?php wp_footer(); ?>
</body>
</html>
