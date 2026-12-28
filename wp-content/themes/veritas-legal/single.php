<?php
get_header();
the_post();

list( $content, $toc ) = vl_toc_content( apply_filters( 'the_content', get_the_content() ) );

$cats       = get_the_category();
$author_id  = (int) get_the_author_meta( 'ID' );
$author     = get_the_author();
$job        = get_the_author_meta( 'vl_title' );
$bio        = get_the_author_meta( 'description' );
$author_url = get_author_posts_url( $author_id );
$url        = rawurlencode( get_permalink() );
$prev       = get_previous_post();
$next       = get_next_post();
?>
<section class="article-head">
	<div class="container container--narrow">
		<p class="breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Tin tức</a><?php if ( $cats ) : ?> <span>/</span> <a href="<?php echo esc_url( get_category_link( $cats[0] ) ); ?>"><?php echo esc_html( $cats[0]->name ); ?></a><?php endif; ?></p>
		<h1><?php the_title(); ?></h1>
		<?php if ( has_excerpt() ) : ?><p class="article-head__sapo"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
		<div class="byline">
			<div class="avatar" aria-hidden="true"><?php echo esc_html( vl_initials( $author ) ); ?></div>
			<div>
				<strong><?php echo esc_html( $author ); ?></strong>
				<div class="meta"><?php if ( $job ) : ?><span class="meta__job"><?php echo esc_html( $job ); ?></span><?php endif; ?><span><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></span><span><?php echo esc_html( vl_reading_time() ); ?></span></div>
			</div>
		</div>
	</div>
</section>

<div class="container">
	<?php if ( has_post_thumbnail() ) : ?>
	<figure class="article-hero">
		<div class="thumb thumb--hero has-img"><?php the_post_thumbnail( 'vl-hero', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?></div>
		<?php if ( get_the_post_thumbnail_caption() ) : ?><figcaption><?php echo esc_html( get_the_post_thumbnail_caption() ); ?></figcaption><?php endif; ?>
	</figure>
	<?php endif; ?>

	<div class="article-layout">
		<aside class="article-aside">
			<?php if ( count( $toc ) > 1 ) : ?>
			<details class="toc-box" open>
				<summary>Mục lục</summary>
				<ol class="toc">
					<?php foreach ( $toc as $id => $label ) : ?><li><a href="#<?php echo esc_attr( $id ); ?>"><?php echo esc_html( html_entity_decode( $label, ENT_QUOTES, 'UTF-8' ) ); ?></a></li><?php endforeach; ?>
				</ol>
			</details>
			<?php endif; ?>
			<div class="share">
				<span>Chia sẻ</span>
				<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_attr( $url ); ?>" target="_blank" rel="noopener" aria-label="Chia sẻ Facebook">f</a>
				<a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo esc_attr( $url ); ?>" target="_blank" rel="noopener" aria-label="Chia sẻ LinkedIn">in</a>
				<button type="button" data-copy-link aria-label="Sao chép liên kết">⧉</button>
			</div>
		</aside>

		<article class="prose">
			<?php echo $content; // phpcs:ignore -- đã qua the_content. ?>

			<?php the_tags( '<div class="article-tags"><span>Từ khóa:</span>', '', '</div>' ); ?>

			<?php if ( $bio ) : ?>
			<div class="author-box">
				<div class="avatar avatar--lg" aria-hidden="true"><?php echo esc_html( vl_initials( $author ) ); ?></div>
				<div>
					<span class="tag">Tác giả</span>
					<h4><?php echo esc_html( $author ); ?></h4>
					<p><?php echo esc_html( $bio ); ?></p>
					<a href="<?php echo esc_url( $author_url ); ?>" class="link-gold">Xem các bài viết →</a>
				</div>
			</div>
			<?php endif; ?>

			<?php if ( $prev || $next ) : ?>
			<nav class="prev-next" aria-label="Bài trước và bài tiếp">
				<?php if ( $prev ) : ?><a href="<?php echo esc_url( get_permalink( $prev ) ); ?>"><span>‹ Bài trước</span><strong><?php echo esc_html( get_the_title( $prev ) ); ?></strong></a><?php endif; ?>
				<?php if ( $next ) : ?><a class="is-next" href="<?php echo esc_url( get_permalink( $next ) ); ?>"><span>Bài tiếp ›</span><strong><?php echo esc_html( get_the_title( $next ) ); ?></strong></a><?php endif; ?>
			</nav>
			<?php endif; ?>
		</article>
	</div>
</div>

<?php
$base    = array( 'posts_per_page' => 3, 'post__not_in' => array( get_the_ID() ), 'ignore_sticky_posts' => true, 'no_found_rows' => true );
$related = new WP_Query( $base + array( 'category__in' => wp_list_pluck( $cats, 'term_id' ) ) );
if ( $related->post_count < 3 ) {
	$related = new WP_Query( $base ); // Chuyên mục ít bài: lấy bài mới nhất.
}
if ( $related->have_posts() ) :
	?>
<section class="related">
	<div class="container">
		<div class="section-title"><h2>Bài viết liên quan</h2><span class="section-title__line"></span></div>
		<div class="grid grid--3">
			<?php while ( $related->have_posts() ) { $related->the_post(); get_template_part( 'template-parts/card', null, array( 'compact' => true ) ); } wp_reset_postdata(); ?>
		</div>
	</div>
</section>
<?php endif; ?>
<?php get_footer(); ?>
