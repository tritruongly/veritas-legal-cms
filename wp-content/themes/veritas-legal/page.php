<?php
get_header();
the_post();
$parent = wp_get_post_parent_id();
?>
<section class="page-head">
	<div class="container">
		<?php if ( $parent ) : ?><p class="breadcrumb"><a href="<?php echo esc_url( get_permalink( $parent ) ); ?>"><?php echo esc_html( get_the_title( $parent ) ); ?></a> <span>/</span> <?php the_title(); ?></p><?php endif; ?>
		<h1><?php the_title(); ?></h1>
		<div class="divider"><span>✦</span></div>
		<?php if ( has_excerpt() ) : ?><p class="page-head__lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
	</div>
</section>
<div class="container container--narrow">
	<article class="prose prose--page"><?php the_content(); ?></article>
</div>
<?php get_footer(); ?>
