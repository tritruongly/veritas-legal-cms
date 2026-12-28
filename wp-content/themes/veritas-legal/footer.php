	<section class="cta">
		<div class="container cta__inner">
			<div>
				<h2>Bạn cần tư vấn pháp lý?</h2>
				<p>Đội ngũ luật sư Veritas Legal sẵn sàng đồng hành cùng bạn.</p>
			</div>
			<a href="<?php echo esc_url( vl_cta_url() ); ?>" class="btn btn--gold">Liên hệ luật sư</a>
		</div>
	</section>
</main>

<footer class="footer">
	<div class="container footer__grid">
		<div class="footer__brand">
			<div class="footer__name"><?php bloginfo( 'name' ); ?></div>
			<p class="footer__tagline"><?php bloginfo( 'description' ); ?></p>
			<?php if ( vl_opt( 'address' ) ) : ?><p><?php echo esc_html( vl_opt( 'address' ) ); ?></p><?php endif; ?>
		</div>
		<div>
			<h5>Lĩnh vực</h5>
			<?php wp_nav_menu( array( 'theme_location' => 'footer_areas', 'container' => false, 'depth' => 1, 'fallback_cb' => false ) ); ?>
		</div>
		<div>
			<h5>Công ty</h5>
			<?php wp_nav_menu( array( 'theme_location' => 'footer_company', 'container' => false, 'depth' => 1, 'fallback_cb' => false ) ); ?>
		</div>
		<div>
			<h5>Liên hệ</h5>
			<ul>
				<?php if ( vl_opt( 'hotline' ) ) : ?><li><a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', vl_opt( 'hotline' ) ) ); ?>"><?php echo esc_html( vl_opt( 'hotline' ) ); ?></a></li><?php endif; ?>
				<?php if ( vl_opt( 'email' ) ) : ?><li><a href="mailto:<?php echo esc_attr( vl_opt( 'email' ) ); ?>"><?php echo esc_html( vl_opt( 'email' ) ); ?></a></li><?php endif; ?>
				<?php if ( vl_opt( 'hours' ) ) : ?><li><?php echo esc_html( vl_opt( 'hours' ) ); ?></li><?php endif; ?>
				<li><a href="<?php echo esc_url( vl_cta_url() ); ?>">Trang liên hệ</a></li>
			</ul>
		</div>
	</div>
	<div class="container footer__bottom">© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. Bảo lưu mọi quyền.</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
