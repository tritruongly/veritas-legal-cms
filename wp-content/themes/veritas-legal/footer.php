	<?php if ( is_front_page() || ! ( is_page() || is_single() ) ) : // Trang con và bài viết đã có form riêng. ?>
	<section class="cta">
		<div class="container cta__inner">
			<div>
				<h2>Bạn cần tư vấn pháp lý?</h2>
				<p>Mô tả ngắn gọn vấn đề, Veritas Legal sẽ liên hệ lại với bạn.</p>
			</div>
			<a href="<?php echo esc_url( vl_cta_url() ); ?>" class="btn btn--gold">Gửi yêu cầu tư vấn</a>
		</div>
	</section>
	<?php endif; ?>
</main>

<footer class="footer">
	<div class="container footer__grid">
		<div class="footer__brand">
			<img class="footer__logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-navy.png' ); ?>" width="385" height="109" alt="<?php bloginfo( 'name' ); ?>" loading="lazy" />
			<p>Veritas – trong tiếng Latin nghĩa là “Sự thật”. Chúng tôi đồng hành pháp lý cùng doanh nghiệp và cá nhân bằng sự minh bạch, tận tâm và chuyên nghiệp.</p>
		</div>
		<div>
			<h5>Liên hệ</h5>
			<?php get_template_part( 'template-parts/contact-info' ); ?>
		</div>
		<div>
			<h5>Văn phòng</h5>
			<ul class="info">
				<?php foreach ( array( 'address' => 'Trụ sở', 'mail_addr' => 'Địa chỉ gửi thư' ) as $key => $label ) : ?>
				<?php if ( vl_opt( $key ) ) : ?><li><?php echo vl_icon( 'pin' ); // phpcs:ignore ?><span><small><?php echo esc_html( $label ); ?></small><?php echo esc_html( vl_opt( $key ) ); ?></span></li><?php endif; ?>
				<?php endforeach; ?>
			</ul>
		</div>
		<div>
			<h5>Lĩnh vực</h5>
			<?php wp_nav_menu( array( 'theme_location' => 'footer_areas', 'container' => false, 'depth' => 1, 'fallback_cb' => false ) ); ?>
		</div>
	</div>
	<div class="container footer__bottom">© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. Bảo lưu mọi quyền.</div>
</footer>
<div class="quick-contact">
	<?php if ( vl_opt( 'hotline' ) ) : ?><a class="quick-contact__call" href="<?php echo esc_attr( vl_tel( vl_opt( 'hotline' ) ) ); ?>" aria-label="Gọi <?php echo esc_attr( vl_opt( 'hotline' ) ); ?>"><?php echo vl_icon( 'phone' ); // phpcs:ignore ?></a><?php endif; ?>
	<?php if ( vl_zalo_url() ) : ?><a class="quick-contact__zalo" href="<?php echo esc_url( vl_zalo_url() ); ?>" target="_blank" rel="noopener" aria-label="Nhắn Zalo">Zalo</a><?php endif; ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
