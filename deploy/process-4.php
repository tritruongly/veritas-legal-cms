<?php
/**
 * Đổi quy trình 3 bước thành 4 bước trên các trang đã có.
 * Chạy lại được: trang đã có bước Đánh giá / Assessment / 评估 thì bỏ qua.
 *   wp eval-file deploy/process-4.php
 */

$p = fn( $t ) => "<!-- wp:paragraph -->\n<p>$t</p>\n<!-- /wp:paragraph -->";
$steps = function ( $rows ) use ( $p ) {
	$html = "<!-- wp:columns {\"className\":\"steps-wp\"} -->\n<div class=\"wp-block-columns steps-wp\">";
	foreach ( $rows as $row ) {
		$html .= "<!-- wp:column -->\n<div class=\"wp-block-column\">" . $p( '<strong>' . $row[0] . '</strong>' ) . "\n\n" . $p( $row[1] ) . "</div>\n<!-- /wp:column -->";
	}
	return $html . "</div>\n<!-- /wp:columns -->";
};

$sets = array(
	'vi' => array(
		'rows' => array(
			array( 'Tiếp nhận', 'Ghi nhận nhu cầu, hồ sơ ban đầu.' ),
			array( 'Đánh giá', 'Xem xét vấn đề, điều kiện và rủi ro.' ),
			array( 'Đề xuất', 'Thống nhất phương án, phạm vi và chi phí.' ),
			array( 'Thực hiện', 'Triển khai, cập nhật tiến độ đến khi hoàn tất.' ),
		),
		'fee'  => 'Chi phí được báo trước khi thực hiện. Nếu bước đánh giá ban đầu có phí, Veritas sẽ xác nhận riêng trước khi đánh giá.',
		'done' => 'Ghi nhận nhu cầu, hồ sơ ban đầu.',
	),
	'en' => array(
		'rows' => array(
			array( 'Intake', 'We record your needs and initial documents.' ),
			array( 'Assessment', 'We review the matter, the conditions and the risks.' ),
			array( 'Proposal', 'We agree on the approach, scope and fees.' ),
			array( 'Execution', 'We carry out the work and update progress until it is complete.' ),
		),
		'fee'  => 'Fees are confirmed before work begins. If the initial assessment has a fee, Veritas will confirm it separately before the assessment.',
		'done' => 'We record your needs and initial documents.',
	),
	'zh' => array(
		'rows' => array(
			array( '受理', '记录您的需求与初步材料。' ),
			array( '评估', '审查问题、条件与风险。' ),
			array( '方案', '确定方案、范围与费用。' ),
			array( '执行', '开展工作并更新进度，直至完成。' ),
		),
		'fee'  => '费用在开展工作前告知。如初步评估需要收费，Veritas 会在评估前另行确认。',
		'done' => '记录您的需求与初步材料。',
	),
);

$updated = 0;
foreach ( get_posts( array( 'post_type' => 'page', 'post_status' => 'any', 'numberposts' => -1 ) ) as $page ) {
	if ( ! str_contains( $page->post_content, 'steps-wp' ) ) {
		continue;
	}
	$lang = function_exists( 'pll_get_post_language' ) ? ( pll_get_post_language( $page->ID ) ?: 'vi' ) : 'vi';
	$set  = $sets[ $lang ] ?? $sets['vi'];
	if ( str_contains( $page->post_content, $set['done'] ) ) {
		continue;
	}
	$next = preg_replace( '/<!-- wp:columns \{"className":"steps-wp"\} -->.*?<!-- \/wp:columns -->/s', $steps( $set['rows'] ), $page->post_content, 1, $count );
	if ( ! $count ) {
		WP_CLI::warning( "Không thay được quy trình: {$page->post_title}" );
		continue;
	}
	if ( ! str_contains( $next, $set['fee'] ) ) {
		$next .= "\n\n" . $p( $set['fee'] );
	}
	wp_update_post( wp_slash( array( 'ID' => $page->ID, 'post_content' => $next ) ) );
	++$updated;
	WP_CLI::log( "{$lang}: {$page->post_title}" );
}
WP_CLI::success( "Đã cập nhật $updated trang." );
