<?php
/**
 * Dữ liệu mẫu cho bản local: wp eval-file /local/seed.php --user=admin
 * Toàn bộ nội dung pháp lý ở đây là VÍ DỤ, không dùng cho website thật.
 */

if ( get_option( 'vl_seeded' ) ) {
	WP_CLI::success( 'Đã có dữ liệu mẫu, bỏ qua.' );
	return;
}

function vl_seed_pattern( $name ) {
	ob_start();
	include get_theme_file_path( "patterns/$name.php" );
	return trim( ob_get_clean() );
}

function vl_seed_p( $text ) {
	return "<!-- wp:paragraph -->\n<p>$text</p>\n<!-- /wp:paragraph -->";
}

function vl_seed_h( $text ) {
	return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$text</h2>\n<!-- /wp:heading -->";
}

wp_delete_post( 1, true );
wp_delete_post( 2, true );

$author = wp_insert_user( array(
	'user_login'   => 'nguyenminhan',
	'user_pass'    => wp_generate_password( 24 ),
	'user_email'   => 'an@example.test',
	'display_name' => 'LS. Nguyễn Minh An',
	'role'         => 'author',
	'description'  => 'Luật sư thành viên, tư vấn doanh nghiệp, M&A và đầu tư nước ngoài. (Hồ sơ mẫu)',
) );
update_user_meta( $author, 'vl_title', 'Luật sư thành viên' );

$cats = array();
foreach ( array( 'Doanh nghiệp', 'Đất đai & BĐS', 'Sở hữu trí tuệ', 'Lao động', 'Thuế', 'Hoạt động công ty' ) as $name ) {
	$cats[ $name ] = wp_insert_term( $name, 'category' )['term_id'];
}

$table = '<!-- wp:table --><figure class="wp-block-table"><table><thead><tr><th>Nội dung</th><th>Quy định cũ</th><th>Quy định mới</th></tr></thead><tbody><tr><td>Chủ sở hữu hưởng lợi</td><td>Chưa quy định</td><td>Phải kê khai</td></tr><tr><td>Thời hạn đăng ký thay đổi</td><td>3 ngày làm việc</td><td>2 ngày làm việc</td></tr><tr><td>Góp vốn bằng tài sản số</td><td>Chưa quy định</td><td>Phải định giá</td></tr></tbody></table></figure><!-- /wp:table -->';
$quote = '<!-- wp:quote --><blockquote class="wp-block-quote"><!-- wp:paragraph --><p>Minh bạch về chủ sở hữu không chỉ là nghĩa vụ tuân thủ, mà còn là lợi thế khi doanh nghiệp gọi vốn.</p><!-- /wp:paragraph --><cite>LS. Nguyễn Minh An, Veritas Legal</cite></blockquote><!-- /wp:quote -->';
$list  = '<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li>Rà soát thông tin cổ đông, thành viên góp vốn.</li><!-- /wp:list-item --><!-- wp:list-item --><li>Cập nhật khi có thay đổi.</li><!-- /wp:list-item --><!-- wp:list-item --><li>Lưu giữ hồ sơ tại trụ sở.</li><!-- /wp:list-item --></ul><!-- /wp:list -->';

$full = implode( "\n\n", array(
	vl_seed_p( '<em>Đây là nội dung mẫu để xem giao diện, không phải thông tin pháp lý.</em>' ),
	vl_seed_h( '1. Bối cảnh sửa đổi' ),
	vl_seed_p( 'Sau một thời gian thi hành, nhiều quy định đã bộc lộ hạn chế trong việc minh bạch hóa cơ cấu sở hữu, đặc biệt là xác định <strong>chủ sở hữu hưởng lợi</strong>.' ),
	$quote,
	vl_seed_h( '2. Thay đổi trọng tâm' ),
	vl_seed_p( 'Doanh nghiệp cần thu thập, lưu giữ và cung cấp thông tin về cá nhân sở hữu thực tế hoặc có quyền chi phối.' ),
	$list,
	vl_seed_pattern( 'callout' ),
	vl_seed_h( '3. So sánh quy định cũ và mới' ),
	$table,
	vl_seed_h( '4. Doanh nghiệp cần làm gì?' ),
	vl_seed_pattern( 'steps' ),
	vl_seed_h( '5. Câu hỏi thường gặp' ),
	vl_seed_pattern( 'faq' ),
) );

$posts = array(
	array( 'Luật Doanh nghiệp sửa đổi: những thay đổi doanh nghiệp cần biết', 'Doanh nghiệp', '2026-11-25', 'Phân tích các quy định về chủ sở hữu hưởng lợi, thủ tục đăng ký và trách nhiệm của người quản lý doanh nghiệp.', 'Hợp đồng,Đầu tư' ),
	array( 'Bảng giá đất mới và tác động đến giao dịch chuyển nhượng', 'Đất đai & BĐS', '2026-11-22', 'Những điểm người mua và người bán cần kiểm tra trước khi ký hợp đồng.', 'Hợp đồng' ),
	array( 'Hướng dẫn quyết toán thuế TNDN cho doanh nghiệp FDI', 'Thuế', '2026-11-20', 'Hồ sơ, thời hạn và những sai sót thường gặp khi quyết toán.', 'FDI,Đầu tư' ),
	array( 'Veritas Legal khai trương văn phòng mới', 'Hoạt động công ty', '2026-11-18', 'Không gian làm việc mới phục vụ khách hàng tốt hơn.', '' ),
	array( 'Bảo hộ nhãn hiệu khi mở rộng thị trường ASEAN', 'Sở hữu trí tuệ', '2026-11-15', 'Lộ trình đăng ký theo hệ thống Madrid và những rủi ro thường gặp.', 'Bản quyền,Thương mại' ),
	array( 'Chấm dứt hợp đồng lao động đúng luật: checklist cho HR', 'Lao động', '2026-11-12', 'Các bước giúp hạn chế tranh chấp khi cho người lao động nghỉ việc.', 'Hợp đồng,Tranh tụng' ),
	array( 'M&A tại Việt Nam: thẩm định pháp lý cần những gì?', 'Doanh nghiệp', '2026-11-08', 'Danh mục hồ sơ due diligence và các điểm nhà đầu tư cần lưu ý.', 'Đầu tư,FDI' ),
	array( 'Thuế tối thiểu toàn cầu: doanh nghiệp nào bị ảnh hưởng?', 'Thuế', '2026-11-05', 'Tổng quan quy định Pillar Two và nghĩa vụ kê khai bổ sung.', 'FDI' ),
	array( 'Góp vốn bằng quyền sử dụng đất: thủ tục và lưu ý', 'Đất đai & BĐS', '2026-11-01', 'Điều kiện, hồ sơ và nghĩa vụ tài chính khi góp vốn bằng tài sản đất đai.', 'Đầu tư,Hợp đồng' ),
	array( 'Hội thảo “Pháp lý cho startup” tại TP.HCM', 'Hoạt động công ty', '2026-10-28', 'Phiên chia sẻ dành cho nhà sáng lập cùng đội ngũ luật sư Veritas.', 'Đầu tư' ),
	array( 'Quyền thừa kế khi không có di chúc', 'Đất đai & BĐS', '2026-10-24', 'Hàng thừa kế và cách phân chia di sản theo pháp luật.', 'Thừa kế' ),
	array( 'Xử lý vi phạm bản quyền trên mạng xã hội', 'Sở hữu trí tuệ', '2026-10-20', 'Thu thập chứng cứ và các bước yêu cầu gỡ bỏ nội dung.', 'Bản quyền,Tranh tụng' ),
);
foreach ( $posts as $i => $p ) {
	$id = wp_insert_post( wp_slash( array(
		'post_title'    => $p[0],
		'post_excerpt'  => $p[3],
		'post_content'  => $full,
		'post_status'   => 'publish',
		'post_date'     => $p[2] . ' 09:00:00',
		'post_author'   => $author,
		'post_category' => array( $cats[ $p[1] ] ),
		'tags_input'    => array_filter( explode( ',', $p[4] ) ),
	) ), true );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id );
	}
	update_post_meta( $id, '_vl_views', ( $i * 7 ) % 12 );
}

set_theme_mod( 'vl_hotline', '1900 0000' );
set_theme_mod( 'vl_email', 'contact@example.test' );
set_theme_mod( 'vl_address', 'Địa chỉ mẫu, TP. Hồ Chí Minh' );
set_theme_mod( 'vl_hours', 'T2 – T6: 8:00 – 17:30' );

$pages = array();
foreach ( array( 've-chung-toi' => 'Về chúng tôi', 'linh-vuc' => 'Lĩnh vực hành nghề', 'luat-su' => 'Luật sư', 'lien-he' => 'Liên hệ' ) as $slug => $title ) {
	$body           = 'lien-he' === $slug ? '' : vl_seed_p( 'Nội dung đang được cập nhật.' );
	$pages[ $slug ] = wp_insert_post( array( 'post_type' => 'page', 'post_name' => $slug, 'post_title' => $title, 'post_content' => $body, 'post_status' => 'publish' ) );
}

function vl_seed_menu( $name, $items ) {
	$menu = wp_create_nav_menu( $name );
	foreach ( $items as $item ) {
		wp_update_nav_menu_item( $menu, 0, $item + array( 'menu-item-status' => 'publish' ) );
	}
	return $menu;
}
$page_item = fn( $slug ) => array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $pages[ $slug ] );
$cat_item  = fn( $name ) => array( 'menu-item-type' => 'taxonomy', 'menu-item-object' => 'category', 'menu-item-object-id' => $cats[ $name ] );
$news      = array( 'menu-item-type' => 'custom', 'menu-item-title' => 'Tin tức', 'menu-item-url' => home_url( '/' ) );

set_theme_mod( 'nav_menu_locations', array(
	'primary'        => vl_seed_menu( 'Menu chính', array( $news, $page_item( 've-chung-toi' ), $page_item( 'linh-vuc' ), $page_item( 'luat-su' ), $page_item( 'lien-he' ) ) ),
	'footer_areas'   => vl_seed_menu( 'Footer lĩnh vực', array_map( $cat_item, array( 'Doanh nghiệp', 'Đất đai & BĐS', 'Sở hữu trí tuệ', 'Lao động' ) ) ),
	'footer_company' => vl_seed_menu( 'Footer công ty', array( $page_item( 've-chung-toi' ), $page_item( 'luat-su' ), $news, $page_item( 'lien-he' ) ) ),
) );

update_option( 'vl_seeded', 1 );
WP_CLI::success( count( $posts ) . ' bài viết mẫu đã được tạo.' );
