<?php
/**
 * Nội dung trang tĩnh, thông tin công ty và menu. Chạy một lần:
 *   wp eval-file deploy/content.php --user=<admin>
 * Sau đó mọi chỉnh sửa làm trong wp-admin, script sẽ không ghi đè.
 */

if ( get_option( 'vl_content_v2' ) ) {
	WP_CLI::success( 'Nội dung đã được tạo, bỏ qua.' );
	return;
}

foreach ( array(
	'hotline'   => '0346.597.697',
	'hotline2'  => '0583.199.181',
	'zalo'      => '0346597697',
	'email'     => 'info.veritasgroupvn@gmail.com',
	'address'   => '66/19/8/2 Trần Văn Quang, phường Bảy Hiền, Thành phố Hồ Chí Minh',
	'mail_addr' => '88 Phổ Quang, phường Tân Sơn Nhất, Thành phố Hồ Chí Minh',
) as $key => $value ) {
	set_theme_mod( "vl_$key", $value );
}

$p     = fn( $t ) => "<!-- wp:paragraph -->\n<p>$t</p>\n<!-- /wp:paragraph -->";
$h     = fn( $t ) => "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$t</h2>\n<!-- /wp:heading -->";
$list  = fn( $items ) => "<!-- wp:list -->\n<ul class=\"wp-block-list\">" . implode( '', array_map( fn( $i ) => "<!-- wp:list-item -->\n<li>$i</li>\n<!-- /wp:list-item -->", $items ) ) . "</ul>\n<!-- /wp:list -->";
$faq   = fn( $q, $a ) => "<!-- wp:details -->\n<details class=\"wp-block-details\"><summary>$q</summary>" . $p( $a ) . "</details>\n<!-- /wp:details -->";
$step  = fn( $t, $d ) => "<!-- wp:column -->\n<div class=\"wp-block-column\">" . $p( "<strong>$t</strong>" ) . "\n\n" . $p( $d ) . "</div>\n<!-- /wp:column -->";
$steps = "<!-- wp:columns {\"className\":\"steps-wp\"} -->\n<div class=\"wp-block-columns steps-wp\">"
	. $step( 'Tiếp nhận', 'Ghi nhận nhu cầu, hồ sơ ban đầu.' )
	. $step( 'Đánh giá', 'Xem xét vấn đề, điều kiện và rủi ro.' )
	. $step( 'Đề xuất', 'Thống nhất phương án, phạm vi và chi phí.' )
	. $step( 'Thực hiện', 'Triển khai, cập nhật tiến độ đến khi hoàn tất.' )
	. "</div>\n<!-- /wp:columns -->\n\n<!-- wp:paragraph -->\n<p>Chi phí được báo trước khi thực hiện. Nếu bước đánh giá ban đầu có phí, Veritas sẽ xác nhận riêng trước khi đánh giá.</p>\n<!-- /wp:paragraph -->";

$upsert = function ( $slug, $title, $excerpt, $content, $parent = 0, $order = 0 ) {
	$path = $parent ? get_page_uri( $parent ) . '/' . $slug : $slug;
	$old  = get_page_by_path( $path );
	$id   = wp_insert_post( wp_slash( array(
		'ID'           => $old ? $old->ID : 0,
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_name'    => $slug,
		'post_title'   => $title,
		'post_excerpt' => $excerpt,
		'post_content' => $content,
		'post_parent'  => $parent,
		'menu_order'   => $order,
	) ), true );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id );
	}
	return $id;
};

$home    = $upsert( 'trang-chu', 'Trang chủ', '', '' );
$news    = $upsert( 'tin-tuc', 'Tin tức', '', '' );
$contact = $upsert( 'lien-he', 'Liên hệ', '', '' );
$about   = $upsert( 'gioi-thieu', 'Giới thiệu', 'Đồng hành pháp lý bằng sự minh bạch, tận tâm và chuyên nghiệp.', implode( "\n\n", array(
	$h( 'Ý nghĩa tên gọi Veritas' ),
	$p( 'Veritas – trong tiếng Latin nghĩa là “Sự thật”. Chúng tôi chọn tên gọi này vì tin rằng mọi giải pháp pháp lý bền vững đều bắt đầu từ việc nhìn nhận đúng sự thật của vụ việc.' ),
	$p( 'Veritas Legal được thành lập năm 2026 tại Thành phố Hồ Chí Minh, đồng hành pháp lý cùng doanh nghiệp và cá nhân.' ),
	$h( 'Cách chúng tôi làm việc' ),
	$list( array(
		'<strong>Minh bạch:</strong> nói rõ thuận lợi, rủi ro, phạm vi công việc và chi phí trước khi bắt đầu.',
		'<strong>Tận tâm:</strong> giải thích bằng ngôn ngữ dễ hiểu và cập nhật tiến độ cho khách hàng.',
		'<strong>Chuyên nghiệp:</strong> tư vấn dựa trên quy định đang có hiệu lực và hồ sơ thực tế.',
	) ),
	$h( 'Quy trình làm việc' ),
	$steps,
) ) );
$areas = $upsert( 'linh-vuc', 'Lĩnh vực hành nghề', 'Chọn lĩnh vực gần nhất với vấn đề của bạn để xem phạm vi hỗ trợ và hồ sơ cần chuẩn bị.', '' );

$services = array(
	array( 'doanh-nghiep', 'Doanh nghiệp', 'Hỗ trợ pháp lý từ khi thành lập, vận hành đến tái cấu trúc doanh nghiệp.',
		array( 'Tư vấn lựa chọn loại hình và thủ tục thành lập doanh nghiệp.', 'Soạn thảo, rà soát điều lệ, quy chế nội bộ và thỏa thuận giữa các thành viên góp vốn.', 'Soạn thảo và rà soát hợp đồng thương mại.', 'Thay đổi nội dung đăng ký, tạm ngừng hoặc giải thể doanh nghiệp.', 'Hỗ trợ pháp lý trong giao dịch chuyển nhượng vốn, mua bán và sáp nhập.' ),
		array( 'Giấy tờ pháp lý của cá nhân, tổ chức góp vốn.', 'Giấy chứng nhận đăng ký doanh nghiệp và điều lệ, nếu đã thành lập.', 'Hợp đồng, biên bản hoặc dự thảo liên quan đến vấn đề cần tư vấn.' ),
		array( array( 'Nên chọn công ty TNHH hay công ty cổ phần?', 'Điều này phụ thuộc vào số người góp vốn, cách quản lý và kế hoạch gọi vốn. Chúng tôi sẽ so sánh từng phương án dựa trên nhu cầu cụ thể của bạn.' ), array( 'Có nên rà soát hợp đồng trước khi ký không?', 'Nên. Việc phát hiện điều khoản bất lợi trước khi ký thường đơn giản hơn nhiều so với xử lý tranh chấp về sau.' ) ) ),
	array( 'dat-dai-bat-dong-san', 'Đất đai & Bất động sản', 'Kiểm tra pháp lý, hỗ trợ giao dịch và giải quyết tranh chấp nhà đất.',
		array( 'Kiểm tra tình trạng pháp lý của nhà đất trước khi giao dịch.', 'Soạn thảo, rà soát hợp đồng đặt cọc, chuyển nhượng, thuê và góp vốn.', 'Hỗ trợ thủ tục cấp, đổi và đăng ký biến động giấy chứng nhận.', 'Tư vấn thừa kế, tặng cho nhà đất.', 'Tư vấn và hỗ trợ giải quyết tranh chấp đất đai.' ),
		array( 'Giấy chứng nhận quyền sử dụng đất, quyền sở hữu nhà.', 'Hợp đồng đặt cọc, mua bán hoặc giấy viết tay liên quan.', 'Giấy tờ về nguồn gốc đất và biên bản làm việc với cơ quan nhà nước, nếu có.' ),
		array( array( 'Cần kiểm tra gì trước khi đặt cọc mua nhà đất?', 'Nên kiểm tra người có quyền bán, tình trạng thế chấp hoặc tranh chấp, thông tin quy hoạch và sự phù hợp giữa giấy tờ với thực tế.' ), array( 'Mua bán bằng giấy tay có rủi ro không?', 'Có. Mức độ rủi ro phụ thuộc vào thời điểm giao dịch và hồ sơ còn lưu giữ, nên cần xem xét từng trường hợp.' ) ) ),
	array( 'so-huu-tri-tue', 'Sở hữu trí tuệ', 'Đăng ký, khai thác và bảo vệ nhãn hiệu, quyền tác giả và các tài sản trí tuệ khác.',
		array( 'Tra cứu và đánh giá khả năng đăng ký nhãn hiệu.', 'Hỗ trợ đăng ký nhãn hiệu, kiểu dáng công nghiệp và quyền tác giả.', 'Soạn thảo hợp đồng chuyển nhượng, chuyển quyền sử dụng.', 'Tư vấn và xử lý hành vi xâm phạm quyền.' ),
		array( 'Mẫu nhãn hiệu, tác phẩm hoặc thiết kế cần bảo hộ.', 'Danh mục sản phẩm, dịch vụ sử dụng nhãn hiệu.', 'Giấy tờ pháp lý của chủ sở hữu và tài liệu chứng minh quá trình sử dụng.' ),
		array( array( 'Khi nào nên đăng ký nhãn hiệu?', 'Nên thực hiện sớm, tốt nhất là trước khi đầu tư lớn cho thương hiệu, để giảm nguy cơ trùng hoặc bị người khác đăng ký trước.' ), array( 'Đăng ký tên công ty có đồng nghĩa với bảo hộ nhãn hiệu không?', 'Không. Đăng ký doanh nghiệp và đăng ký nhãn hiệu là hai thủ tục khác nhau.' ) ) ),
	array( 'lao-dong', 'Lao động', 'Xây dựng quan hệ lao động rõ ràng và xử lý tranh chấp cho doanh nghiệp, người lao động.',
		array( 'Soạn thảo, rà soát hợp đồng lao động và thỏa thuận bảo mật.', 'Xây dựng nội quy lao động và quy chế nội bộ.', 'Tư vấn xử lý kỷ luật và chấm dứt hợp đồng lao động.', 'Tư vấn quyền lợi về tiền lương, bảo hiểm và trợ cấp.', 'Hỗ trợ thương lượng và giải quyết tranh chấp lao động.' ),
		array( 'Hợp đồng lao động và các phụ lục.', 'Nội quy, quy chế và quyết định liên quan.', 'Bảng lương, email, tin nhắn hoặc biên bản về vụ việc.' ),
		array( array( 'Bị cho nghỉ việc đột ngột thì nên làm gì?', 'Hãy giữ lại hợp đồng, quyết định và các trao đổi liên quan, sau đó liên hệ tư vấn sớm vì yêu cầu giải quyết tranh chấp có thời hiệu.' ), array( 'Doanh nghiệp cần lưu ý gì khi chấm dứt hợp đồng?', 'Cần xem xét cả căn cứ chấm dứt lẫn trình tự thực hiện. Sai một trong hai yếu tố đều có thể dẫn đến tranh chấp.' ) ) ),
	array( 'thue', 'Thuế', 'Tư vấn nghĩa vụ thuế và hỗ trợ làm việc với cơ quan thuế.',
		array( 'Tư vấn nghĩa vụ thuế của doanh nghiệp và cá nhân.', 'Xem xét khía cạnh thuế của hợp đồng và giao dịch.', 'Rà soát rủi ro thuế trong hồ sơ, chứng từ.', 'Hỗ trợ giải trình, khiếu nại quyết định về thuế.' ),
		array( 'Tờ khai và báo cáo thuế liên quan.', 'Hợp đồng, hóa đơn và chứng từ của giao dịch.', 'Thông báo, biên bản hoặc quyết định của cơ quan thuế, nếu có.' ),
		array( array( 'Nhận được thông báo của cơ quan thuế thì nên làm gì?', 'Hãy kiểm tra thời hạn phản hồi ghi trên thông báo, tập hợp hồ sơ liên quan và trao đổi với người tư vấn trước khi giải trình.' ), array( 'Khi nào nên xem xét vấn đề thuế của một giao dịch?', 'Nên thực hiện trước khi ký hợp đồng, vì cấu trúc giao dịch có thể ảnh hưởng đến nghĩa vụ thuế của các bên.' ) ) ),
);
foreach ( $services as $i => $s ) {
	$upsert( $s[0], $s[1], $s[2], implode( "\n\n", array(
		$h( 'Phạm vi hỗ trợ' ), $list( $s[3] ),
		$h( 'Quy trình làm việc' ), $steps,
		$h( 'Hồ sơ nên chuẩn bị' ), $list( $s[4] ),
		$h( 'Câu hỏi thường gặp' ), $faq( ...$s[5][0] ), $faq( ...$s[5][1] ),
		$p( '<em>Thông tin trên mang tính tham khảo chung, không thay thế ý kiến tư vấn cho từng vụ việc cụ thể.</em>' ),
	) ), $areas, $i + 1 );
}

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );
update_option( 'page_for_posts', $news );

$menu = wp_get_nav_menu_object( 'Menu chính 2026' );
$menu = $menu ? $menu->term_id : wp_create_nav_menu( 'Menu chính 2026' );
foreach ( array( $home, $about, $areas, $news, $contact ) as $page ) {
	wp_update_nav_menu_item( $menu, 0, array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $page, 'menu-item-status' => 'publish' ) );
}
$foot = wp_create_nav_menu( 'Footer lĩnh vực 2026' );
foreach ( get_pages( array( 'parent' => $areas, 'sort_column' => 'menu_order' ) ) as $page ) {
	wp_update_nav_menu_item( $foot, 0, array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $page->ID, 'menu-item-status' => 'publish' ) );
}
set_theme_mod( 'nav_menu_locations', array( 'primary' => $menu, 'footer_areas' => $foot, 'footer_company' => $menu ) );

update_option( 'vl_content_v2', 1 );
flush_rewrite_rules();
WP_CLI::success( 'Đã tạo trang chủ, giới thiệu, lĩnh vực, liên hệ và menu.' );
