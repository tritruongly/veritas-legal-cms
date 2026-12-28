<?php
get_header();
the_post();
?>
<section class="page-head">
	<div class="container">
		<h1><?php the_title(); ?></h1>
		<div class="divider"><span>✦</span></div>
	</div>
</section>
<div class="container container--narrow">
	<article class="prose prose--page"><?php the_content(); ?></article>
</div>
<?php get_footer(); ?>
