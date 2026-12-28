<article class="card">
	<?php vl_thumb(); ?>
	<div class="card__body">
		<?php vl_tag(); ?>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( empty( $args['compact'] ) ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
		<div class="meta"><span><?php echo esc_html( get_the_date( vl_date_format() ) ); ?></span><span><?php echo esc_html( vl_reading_time() ); ?></span></div>
	</div>
</article>
