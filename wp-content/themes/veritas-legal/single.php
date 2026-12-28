<?php
/** Chi tiết bài viết: thẻ nội dung bên trái, liên hệ và bài liên quan bên phải. */
get_header();
the_post();

list( $content, $toc ) = vl_toc_content( apply_filters( 'the_content', get_the_content() ) );

$cats   = get_the_category();
$author = get_the_author();
$job    = get_the_author_meta( 'vl_title' );
$bio    = get_the_author_meta( 'description' );
$url    = rawurlencode( get_permalink() );
$prev   = get_previous_post();
$next   = get_next_post();

$base    = array( 'numberposts' => 5, 'exclude' => array( get_the_ID() ) );
$related = $cats ? get_posts( $base + array( 'category__in' => wp_list_pluck( $cats, 'term_id' ) ) ) : array();
if ( count( $related ) < 3 ) {
	$related = get_posts( $base ); // Chuyên mục ít bài: lấy bài mới nhất.
}
?>
<div class="container detail">
	<article class="detail__card">
		<p class="breadcrumb"><a href="<?php echo esc_url( vl_home() ); ?>"><?php echo esc_html( vl_t( 'Trang chủ' ) ); ?></a> <span>/</span> <a href="<?php echo esc_url( vl_news_url() ); ?>"><?php echo esc_html( vl_t( 'Tin tức' ) ); ?></a></p>
		<h1><?php the_title(); ?></h1>
		<div class="detail__meta">
			<strong><?php echo esc_html( $author ); ?></strong>
			<?php if ( $job ) : ?><span><?php echo esc_html( $job ); ?></span><?php endif; ?>
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( vl_date_format() ) ); ?></time>
			<span><?php echo esc_html( vl_reading_time() ); ?></span>
			<?php if ( $cats ) : ?><a class="chip" href="<?php echo esc_url( get_category_link( $cats[0] ) ); ?>"><?php echo esc_html( $cats[0]->name ); ?></a><?php endif; ?>
		</div>
		<?php if ( has_excerpt() ) : ?><p class="detail__sapo"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
		<?php if ( has_post_thumbnail() ) : ?>
		<figure class="detail__image">
			<?php the_post_thumbnail( 'vl-hero', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
			<?php if ( get_the_post_thumbnail_caption() ) : ?><figcaption><?php echo esc_html( get_the_post_thumbnail_caption() ); ?></figcaption><?php endif; ?>
		</figure>
		<?php endif; ?>

		<?php if ( count( $toc ) > 1 ) : ?>
		<details class="toc-box" open>
			<summary><?php echo esc_html( vl_t( 'Nội dung bài viết' ) ); ?></summary>
			<ol class="toc">
				<?php foreach ( $toc as $id => $label ) : ?><li><a href="#<?php echo esc_attr( $id ); ?>"><?php echo esc_html( html_entity_decode( $label, ENT_QUOTES, 'UTF-8' ) ); ?></a></li><?php endforeach; ?>
			</ol>
		</details>
		<?php endif; ?>

		<div class="prose">
			<?php echo $content; // phpcs:ignore -- đã qua the_content. ?>
			<?php the_tags( '<div class="article-tags"><span>' . esc_html( vl_t( 'Từ khóa:' ) ) . '</span>', '', '</div>' ); ?>
		</div>

		<div class="share">
			<span><?php echo esc_html( vl_t( 'Chia sẻ' ) ); ?></span>
			<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_attr( $url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( vl_t( 'Chia sẻ Facebook' ) ); ?>">f</a>
			<a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo esc_attr( $url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( vl_t( 'Chia sẻ LinkedIn' ) ); ?>">in</a>
			<button type="button" data-copy-link aria-label="<?php echo esc_attr( vl_t( 'Sao chép liên kết' ) ); ?>">⧉</button>
		</div>

		<?php if ( $bio ) : ?>
		<div class="author-box">
			<div class="avatar avatar--lg" aria-hidden="true"><?php echo esc_html( vl_initials( $author ) ); ?></div>
			<div>
				<span class="tag"><?php echo esc_html( vl_t( 'Tác giả' ) ); ?></span>
				<h4><?php echo esc_html( $author ); ?></h4>
				<p><?php echo esc_html( $bio ); ?></p>
				<a href="<?php echo esc_url( get_author_posts_url( (int) get_the_author_meta( 'ID' ) ) ); ?>" class="link-gold"><?php echo esc_html( vl_t( 'Xem các bài viết →' ) ); ?></a>
			</div>
		</div>
		<?php endif; ?>

		<?php if ( $prev || $next ) : ?>
		<nav class="prev-next" aria-label="<?php echo esc_attr( vl_t( 'Bài trước và bài tiếp' ) ); ?>">
			<?php if ( $prev ) : ?><a href="<?php echo esc_url( get_permalink( $prev ) ); ?>"><span><?php echo esc_html( vl_t( '‹ Bài trước' ) ); ?></span><strong><?php echo esc_html( get_the_title( $prev ) ); ?></strong></a><?php endif; ?>
			<?php if ( $next ) : ?><a class="is-next" href="<?php echo esc_url( get_permalink( $next ) ); ?>"><span><?php echo esc_html( vl_t( 'Bài tiếp ›' ) ); ?></span><strong><?php echo esc_html( get_the_title( $next ) ); ?></strong></a><?php endif; ?>
		</nav>
		<?php endif; ?>

		<?php get_template_part( 'template-parts/lead-form' ); ?>
	</article>

	<aside class="detail__side">
		<?php get_template_part( 'template-parts/contact-box' ); ?>
		<?php if ( $related ) : ?>
		<div class="widget">
			<h4 class="widget__title"><?php echo esc_html( vl_t( 'Bài viết liên quan' ) ); ?></h4>
			<ul class="related-list">
				<?php foreach ( $related as $r ) : ?><li><a href="<?php echo esc_url( get_permalink( $r ) ); ?>"><?php echo esc_html( get_the_title( $r ) ); ?></a><time><?php echo esc_html( get_the_date( vl_date_format(), $r ) ); ?></time></li><?php endforeach; ?>
			</ul>
			<a class="btn btn--gold" href="<?php echo esc_url( vl_news_url() ); ?>"><?php echo esc_html( vl_t( 'Xem thêm bài viết' ) ); ?></a>
		</div>
		<?php endif; ?>
	</aside>
</div>
<?php get_footer(); ?>
