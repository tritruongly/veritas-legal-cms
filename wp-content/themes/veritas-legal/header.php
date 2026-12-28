<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php $contact = array_filter( array( vl_opt( 'hotline' ) ? 'Hotline: ' . implode( ' – ', array_filter( array( vl_opt( 'hotline' ), vl_opt( 'hotline2' ) ) ) ) : '', vl_opt( 'email' ) ) ); ?>
<?php if ( $contact ) : ?>
<div class="topbar">
	<div class="container topbar__inner">
		<span><?php echo esc_html( implode( ' · ', $contact ) ); ?></span>
	</div>
</div>
<?php endif; ?>

<header class="header">
	<div class="container header__inner">
		<button class="header__menu" aria-label="Mở menu" aria-expanded="false" aria-controls="nav"><span></span><span></span><span></span></button>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="header__logo">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-navy.png' ); ?>" width="385" height="109" alt="<?php bloginfo( 'name' ); ?>" />
		</a>
		<a href="<?php echo esc_url( vl_cta_url() ); ?>" class="btn btn--outline header__cta">Đặt lịch tư vấn</a>
	</div>
	<nav class="nav" id="nav" aria-label="Menu chính">
		<div class="container">
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'nav__list', 'depth' => 1, 'fallback_cb' => false ) ); ?>
		</div>
	</nav>
</header>
<main>
