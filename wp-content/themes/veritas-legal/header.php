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
<header class="header">
	<div class="container header__inner">
		<button class="header__menu" aria-label="<?php echo esc_attr( vl_t( 'Mở menu' ) ); ?>" aria-expanded="false" aria-controls="nav"><span></span><span></span><span></span></button>
		<a href="<?php echo esc_url( vl_home() ); ?>" class="header__logo">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-light.png?v=' . filemtime( get_template_directory() . '/assets/img/logo-light.png' ) ); ?>" width="1059" height="1048" alt="<?php bloginfo( 'name' ); ?>" />
		</a>
		<nav class="nav" id="nav" aria-label="<?php echo esc_attr( vl_t( 'Menu chính' ) ); ?>">
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'nav__list', 'depth' => 2, 'fallback_cb' => false ) ); ?>
		</nav>
		<?php vl_lang_switcher(); ?>
		<?php if ( vl_opt( 'hotline' ) ) : ?>
		<a href="<?php echo esc_attr( vl_tel( vl_opt( 'hotline' ) ) ); ?>" class="header__cta"><?php echo vl_icon( 'phone' ) . esc_html( vl_phone( vl_opt( 'hotline' ) ) ); // phpcs:ignore ?></a>
		<?php endif; ?>
	</div>
</header>
<main>
