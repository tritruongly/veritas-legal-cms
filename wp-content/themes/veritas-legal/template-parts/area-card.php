<?php $area = $args['area']; ?>
<a class="area" href="<?php echo esc_url( get_permalink( $area ) ); ?>">
	<span class="area__icon"><?php echo vl_area_icon( vl_base_slug( $area ) ); // phpcs:ignore ?></span>
	<h3><?php echo esc_html( get_the_title( $area ) ); ?></h3>
	<p><?php echo esc_html( $area->post_excerpt ); ?></p>
</a>
