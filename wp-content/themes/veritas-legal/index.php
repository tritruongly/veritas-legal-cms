<?php
/** Danh sách tin: trang tin tức, chuyên mục, thẻ, tác giả, tìm kiếm. */
get_header();

$is_front  = is_home() && ! is_paged();
$published = (int) ( new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 1, 'fields' => 'ids' ) ) )->found_posts;
$show_filters = $published > 0 || is_search() || is_category() || is_tag();
if ( is_search() ) {
	$heading = sprintf( vl_t( 'Kết quả cho “%s”' ), get_search_query( false ) );
	$lead    = sprintf( vl_t( '%d bài viết phù hợp.' ), $wp_query->found_posts );
} elseif ( is_archive() ) {
	$heading = is_author() ? get_the_author_meta( 'display_name', get_queried_object_id() ) : single_term_title( '', false );
	$heading = $heading ?: wp_strip_all_tags( get_the_archive_title() );
	$lead    = wp_strip_all_tags( get_the_archive_description() );
} else {
	$heading = vl_t( 'Tin tức & Ấn phẩm pháp lý' );
	$lead    = vl_opt( 'news_lead' );
}
?>
<section class="page-head">
	<div class="container">
		<?php if ( ! is_home() ) : ?>
			<p class="breadcrumb"><a href="<?php echo esc_url( vl_news_url() ); ?>"><?php echo esc_html( vl_t( 'Tin tức' ) ); ?></a> <span>/</span> <?php echo is_search() ? vl_t( 'Tìm kiếm' ) : esc_html( $heading ); ?></p>
		<?php endif; ?>
		<h1><?php echo esc_html( $heading ); ?></h1>
		<div class="divider"><span>✦</span></div>
		<?php if ( $lead ) : ?><p class="page-head__lead"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
	</div>
</section>

<div class="container">
	<?php if ( $show_filters ) : ?>
	<div class="filters">
		<nav class="chips" aria-label="<?php echo esc_attr( vl_t( 'Chuyên mục' ) ); ?>">
			<a class="chip <?php echo is_home() ? 'is-active' : ''; ?>" href="<?php echo esc_url( vl_news_url() ); ?>"><?php echo esc_html( vl_t( 'Tất cả' ) ); ?></a>
			<?php foreach ( get_categories( array( 'orderby' => 'term_id' ) ) as $cat ) : ?>
				<a class="chip <?php echo is_category( $cat->term_id ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_category_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
			<?php endforeach; ?>
		</nav>
		<?php get_search_form(); ?>
	</div>
	<?php endif; ?>

	<?php if ( $is_front && have_posts() ) : the_post(); ?>
	<section class="featured">
		<article class="featured__main">
			<?php vl_thumb( 'thumb--lg', 'vl-hero' ); ?>
			<div class="featured__body">
				<?php vl_tag(); ?>
				<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<p><?php echo esc_html( get_the_excerpt() ); ?></p>
				<div class="meta"><span><?php the_author(); ?></span><span><?php echo esc_html( get_the_date( vl_date_format() ) ); ?></span><span><?php echo esc_html( vl_reading_time() ); ?></span></div>
			</div>
		</article>
		<div class="featured__side">
			<?php for ( $i = 0; $i < 3 && have_posts(); $i++ ) : the_post(); ?>
			<article class="mini">
				<?php vl_thumb( 'thumb--sm' ); ?>
				<div>
					<?php vl_tag(); ?>
					<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<div class="meta"><span><?php echo esc_html( get_the_date( vl_date_format() ) ); ?></span></div>
				</div>
			</article>
			<?php endfor; ?>
		</div>
	</section>
	<?php endif; ?>

	<div class="content <?php echo $is_front ? '' : 'content--archive'; ?>">
		<section class="latest">
			<?php if ( $is_front ) : ?>
				<div class="section-title"><h2><?php echo esc_html( vl_t( 'Bài viết mới nhất' ) ); ?></h2><span class="section-title__line"></span></div>
			<?php endif; ?>
			<?php if ( have_posts() ) : ?>
				<div class="grid">
					<?php while ( have_posts() ) { the_post(); get_template_part( 'template-parts/card' ); } ?>
				</div>
			<?php elseif ( is_search() ) : ?>
				<p class="empty"><?php echo esc_html( vl_t( 'Không tìm thấy bài viết phù hợp. Bạn thử từ khóa khác.' ) ); ?></p>
			<?php elseif ( ! $published ) : ?>
				<p class="empty"><?php echo esc_html( vl_t( 'Hiện chưa có bài viết. Bạn có thể xem câu hỏi thường gặp theo từng lĩnh vực.' ) ); ?>
					<?php $areas = vl_page( 'linh-vuc' ); if ( $areas ) : ?><a href="<?php echo esc_url( get_permalink( $areas ) ); ?>"><?php echo esc_html( vl_t( 'Xem lĩnh vực hành nghề' ) ); ?></a><?php endif; ?>
				</p>
			<?php else : ?>
				<p class="empty"><?php echo esc_html( vl_t( 'Chuyên mục này chưa có bài viết.' ) ); ?></p>
			<?php endif; ?>
			<?php $links = paginate_links( array( 'prev_text' => '‹', 'next_text' => '›' ) ); ?>
			<?php if ( $links ) : ?><nav class="pagination" aria-label="<?php echo esc_attr( vl_t( 'Phân trang' ) ); ?>"><?php echo wp_kses_post( $links ); ?></nav><?php endif; ?>
		</section>
		<?php get_sidebar(); ?>
	</div>
</div>
<?php get_footer(); ?>
