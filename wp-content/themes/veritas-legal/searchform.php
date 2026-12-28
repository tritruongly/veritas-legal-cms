<form class="search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<input type="search" name="s" value="<?php echo get_search_query(); ?>" placeholder="Tìm bài viết..." aria-label="Tìm bài viết" />
	<button aria-label="Tìm kiếm"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M20 20l-4-4" stroke="currentColor" stroke-width="1.6"/></svg></button>
</form>
