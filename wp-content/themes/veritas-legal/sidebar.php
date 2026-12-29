<?php
$popular = get_posts( array( 'numberposts' => 5, 'meta_key' => '_vl_views', 'orderby' => 'meta_value_num' ) );
$tags    = get_tags( array( 'orderby' => 'count', 'order' => 'DESC', 'number' => 12 ) );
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

	<?php if ( $tags ) : ?>
	<div class="widget">
		<h4 class="widget__title"><?php echo esc_html( vl_t( 'Chủ đề' ) ); ?></h4>
		<div class="tags">
			<?php foreach ( $tags as $tag ) : ?><a href="<?php echo esc_url( get_tag_link( $tag ) ); ?>"><?php echo esc_html( $tag->name ); ?></a><?php endforeach; ?>
		</div>
	</div>
	<?php endif; ?>
</aside>
