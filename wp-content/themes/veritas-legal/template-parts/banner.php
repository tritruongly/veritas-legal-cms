<?php
/** Banner đầu trang con. Args: icon (HTML), actions (bool), lead (string). */
$parent = wp_get_post_parent_id();
$lead   = $args['lead'] ?? ( has_excerpt() ? get_the_excerpt() : '' );
?>
<section class="banner">
	<div class="container banner__grid">
		<div>
			<?php if ( $parent ) : ?><a class="badge" href="<?php echo esc_url( get_permalink( $parent ) ); ?>"><?php echo esc_html( get_the_title( $parent ) ); ?></a><?php else : ?><span class="badge">Veritas Legal</span><?php endif; ?>
			<h1><?php the_title(); ?></h1>
			<?php if ( $lead ) : ?><p class="hero__lead"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
			<?php if ( ! empty( $args['actions'] ) ) : ?>
			<div class="actions">
				<a class="btn btn--gold" href="<?php echo esc_attr( vl_tel( vl_opt( 'hotline' ) ) ); ?>"><?php echo vl_icon( 'phone' ) . esc_html( vl_phone( vl_opt( 'hotline' ) ) ); // phpcs:ignore ?></a>
				<a class="btn btn--light" href="#tu-van"><?php echo esc_html( vl_t( 'Gửi yêu cầu tư vấn' ) ); ?></a>
			</div>
			<?php endif; ?>
		</div>
		<div class="banner__art">
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'large', array( 'loading' => 'eager' ) );
			} else {
				echo $args['icon'] ?? vl_icon( 'scale' ); // phpcs:ignore -- SVG tĩnh của theme.
			}
			?>
		</div>
	</div>
</section>
