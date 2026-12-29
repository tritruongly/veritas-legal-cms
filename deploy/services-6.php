<?php
/**
 * Đổi 5 lĩnh vực cũ thành 6 nhóm trong banner Veritas ngày 29.12.2026.
 * Chạy lại được. Không xóa trang cũ: trang không còn nhóm tương ứng được chuyển hướng.
 *   wp eval-file deploy/services-6.php
 */

if ( get_option( 'vl_services_6' ) ) {
	WP_CLI::success( 'Sáu nhóm dịch vụ đã được cập nhật, bỏ qua.' );
	return;
}

$p    = fn( $t ) => "<!-- wp:paragraph -->\n<p>$t</p>\n<!-- /wp:paragraph -->";
$h    = fn( $t ) => "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$t</h2>\n<!-- /wp:heading -->";
$list = fn( $items ) => "<!-- wp:list -->\n<ul class=\"wp-block-list\">" . implode( '', array_map( fn( $i ) => "<!-- wp:list-item -->\n<li>$i</li>\n<!-- /wp:list-item -->", $items ) ) . "</ul>\n<!-- /wp:list -->";
$faq  = fn( $q, $a ) => "<!-- wp:details -->\n<details class=\"wp-block-details\"><summary>$q</summary>" . $p( $a ) . "</details>\n<!-- /wp:details -->";
$step = fn( $t, $d ) => "<!-- wp:column -->\n<div class=\"wp-block-column\">" . $p( "<strong>$t</strong>" ) . "\n\n" . $p( $d ) . "</div>\n<!-- /wp:column -->";

$steps = array(
	'vi' => array( array( 'Tiếp nhận', 'Ghi nhận nhu cầu, hồ sơ ban đầu.' ), array( 'Đánh giá', 'Xem xét vấn đề, điều kiện và rủi ro.' ), array( 'Đề xuất', 'Thống nhất phương án, phạm vi và chi phí.' ), array( 'Thực hiện', 'Triển khai, cập nhật tiến độ đến khi hoàn tất.' ) ),
	'en' => array( array( 'Intake', 'We record your needs and initial documents.' ), array( 'Assessment', 'We review the matter, the conditions and the risks.' ), array( 'Proposal', 'We agree on the approach, scope and fees.' ), array( 'Execution', 'We carry out the work and update progress until it is complete.' ) ),
	'zh' => array( array( '受理', '记录您的需求与初步材料。' ), array( '评估', '审查问题、条件与风险。' ), array( '方案', '确定方案、范围与费用。' ), array( '执行', '开展工作并更新进度，直至完成。' ) ),
);
$heads = array(
	'vi' => array( 'Tình huống thường gặp', 'Veritas có thể hỗ trợ', 'Quy trình làm việc', 'Hồ sơ nên chuẩn bị', 'Câu hỏi thường gặp' ),
	'en' => array( 'Common situations', 'How Veritas can help', 'How we work', 'Documents to prepare', 'Frequently asked questions' ),
	'zh' => array( '常见情况', 'Veritas 可以提供的协助', '工作流程', '建议准备的材料', '常见问题' ),
);
$fee = array(
	'vi' => 'Chi phí được báo trước khi thực hiện. Nếu bước đánh giá ban đầu có phí, Veritas sẽ xác nhận riêng trước khi đánh giá.',
	'en' => 'Fees are confirmed before work begins. If the initial assessment has a fee, Veritas will confirm it separately before the assessment.',
	'zh' => '费用在开展工作前告知。如初步评估需要收费，Veritas 会在评估前另行确认。',
);
$note = array(
	'vi' => 'Thông tin trên mang tính tham khảo chung, không thay thế ý kiến tư vấn cho từng vụ việc cụ thể.',
	'en' => 'This information is for general reference only and does not replace advice on a specific matter.',
	'zh' => '以上信息仅供一般参考，不能替代针对具体案件的咨询意见。',
);
$docs = array(
	'vi' => array( 'Giấy tờ liên quan đến tình huống bạn đang gặp.', 'Hợp đồng, thông báo hoặc dự thảo nếu đã có.', 'Veritas sẽ nói rõ giấy tờ cần bổ sung sau khi tiếp nhận.' ),
	'en' => array( 'Documents related to the situation you are facing.', 'Any contract, notice or draft you already have.', 'Veritas will say which further documents are needed after intake.' ),
	'zh' => array( '与您当前情况相关的材料。', '已有的合同、通知或草案。', '受理后，Veritas 会说明还需要补充哪些材料。' ),
);

$groups = array(
	array(
		'order' => 1,
		'vi' => array( 'doanh-nghiep', 'Doanh nghiệp & Đầu tư', 'Thành lập, thay đổi đăng ký, đầu tư và chuyển nhượng vốn.', 'Tư vấn doanh nghiệp và đầu tư | Veritas', 'Xem hỗ trợ thành lập công ty, hộ kinh doanh, đầu tư FDI và chuyển nhượng vốn, cùng cách gửi yêu cầu tới Veritas.',
			array( 'Tôi muốn thành lập công ty hoặc hộ kinh doanh.', 'Tôi cần thay đổi giấy phép hoặc giải thể.', 'Tôi cần đăng ký đầu tư hoặc thành lập công ty FDI.', 'Tôi cần chuyển nhượng vốn hoặc mua bán doanh nghiệp.' ),
			array( 'Thành lập công ty, hộ kinh doanh.', 'Thay đổi giấy phép kinh doanh, giải thể.', 'Đăng ký đầu tư, thành lập công ty FDI.', 'Chuyển nhượng vốn, mua bán doanh nghiệp.' ),
			array( 'Nên bắt đầu từ việc thành lập hay từ giấy phép?', 'Veritas ghi nhận nhu cầu và hồ sơ ban đầu, rồi đề xuất phạm vi việc cần làm.' ) ),
		'en' => array( 'corporate', 'Corporate & Investment', 'Formation, registration changes, investment and capital transfers.', 'Corporate and investment advice | Veritas', 'See support for company formation, household businesses, foreign investment and capital transfers, and how to send a request to Veritas.',
			array( 'I want to set up a company or household business.', 'I need to change a business license or dissolve a business.', 'I need investment registration or to set up a foreign-invested company.', 'I need to transfer capital or buy or sell a business.' ),
			array( 'Setting up a company or household business.', 'Changing a business license, or dissolution.', 'Investment registration and setting up a foreign-invested company.', 'Capital transfer and buying or selling a business.' ),
			array( 'Should I start with formation or with the license?', 'Veritas records the need and initial documents, then proposes the scope of work.' ) ),
		'zh' => array( 'qiye', '企业与投资', '设立、变更登记、投资与股权转让。', '企业与投资咨询 | Veritas', '查看公司及个体户设立、外商投资和股权转让方面的协助，以及如何向 Veritas 提交请求。',
			array( '我想设立公司或个体户。', '我需要变更营业执照或解散企业。', '我需要办理投资登记或设立外资企业。', '我需要转让股权或买卖企业。' ),
			array( '设立公司、个体户。', '变更营业执照、解散。', '投资登记、设立外资企业。', '股权转让、买卖企业。' ),
			array( '应先办理设立还是先办理许可？', 'Veritas 会先记录需求和初步材料，再提出工作范围。' ) ),
	),
	array(
		'order' => 2,
		'vi' => array( 'hop-dong-tu-van-phap-ly', 'Hợp đồng & Tư vấn pháp lý', 'Soạn thảo, rà soát hợp đồng và tư vấn thường xuyên.', 'Hợp đồng và tư vấn pháp lý | Veritas', 'Xem hỗ trợ soạn thảo, rà soát, đàm phán hợp đồng và tư vấn thường xuyên, cùng cách gửi yêu cầu tới Veritas.',
			array( 'Tôi cần rà soát hợp đồng trước khi ký.', 'Tôi cần tư vấn dân sự, thương mại hoặc lao động.', 'Tôi cần tư vấn pháp lý thường xuyên.', 'Tôi cần tư vấn quản trị và tuân thủ.' ),
			array( 'Soạn thảo, rà soát, đàm phán hợp đồng.', 'Tư vấn dân sự, thương mại, lao động.', 'Tư vấn pháp lý thường xuyên.', 'Tư vấn quản trị và tuân thủ pháp luật.' ),
			array( 'Có nên rà soát hợp đồng trước khi ký không?', 'Nên gửi dự thảo trước khi ký để Veritas xem phạm vi và các điểm cần trao đổi.' ) ),
		'en' => array( 'contracts-legal-advice', 'Contracts & Legal Advice', 'Drafting, reviewing contracts and ongoing advice.', 'Contracts and legal advice | Veritas', 'See support for drafting, reviewing and negotiating contracts and ongoing advice, and how to send a request to Veritas.',
			array( 'I need a contract reviewed before signing.', 'I need civil, commercial or employment advice.', 'I need ongoing legal advice.', 'I need governance and compliance advice.' ),
			array( 'Drafting, reviewing and negotiating contracts.', 'Civil, commercial and employment advice.', 'Ongoing legal advice.', 'Governance and legal compliance advice.' ),
			array( 'Should a contract be reviewed before signing?', 'Send the draft before signing so Veritas can review the scope and the points to discuss.' ) ),
		'zh' => array( 'hetong-falv-zixun', '合同与法律咨询', '合同起草、审查与日常法律咨询。', '合同与法律咨询 | Veritas', '查看合同起草、审查、谈判及日常咨询方面的协助，以及如何向 Veritas 提交请求。',
			array( '我需要在签署前审查合同。', '我需要民事、商事或劳动方面的咨询。', '我需要日常法律咨询。', '我需要治理与合规咨询。' ),
			array( '起草、审查、谈判合同。', '民事、商事、劳动咨询。', '日常法律咨询。', '治理与法律合规咨询。' ),
			array( '签署前是否应审查合同？', '请在签署前发送草案，以便 Veritas 查看范围和需要讨论的要点。' ) ),
	),
	array(
		'order' => 3,
		'vi' => array( 'giay-phep-thu-tuc', 'Giấy phép & Thủ tục', 'Giấy phép, cư trú, hộ tịch và sở hữu trí tuệ.', 'Giấy phép và thủ tục | Veritas', 'Xem hỗ trợ giấy phép, visa, hộ tịch và đăng ký nhãn hiệu, cùng cách gửi yêu cầu tới Veritas.',
			array( 'Tôi cần giấy phép kinh doanh hoặc giấy phép chuyên ngành.', 'Tôi cần visa, thẻ tạm trú hoặc giấy phép lao động.', 'Tôi cần làm thủ tục hộ tịch, quốc tịch hoặc lý lịch tư pháp.', 'Tôi cần đăng ký nhãn hiệu hoặc quyền tác giả.' ),
			array( 'Giấy phép kinh doanh, giấy phép chuyên ngành.', 'Visa, thẻ tạm trú, giấy phép lao động.', 'Thủ tục hộ tịch, quốc tịch, lý lịch tư pháp.', 'Đăng ký nhãn hiệu, quyền tác giả và sở hữu trí tuệ.' ),
			array( 'Đăng ký tên công ty có thay cho đăng ký nhãn hiệu không?', 'Không. Đây là hai thủ tục khác nhau. Veritas sẽ xem nhu cầu cụ thể của bạn.' ) ),
		'en' => array( 'licenses-procedures', 'Licenses & Procedures', 'Licenses, residence, civil status and intellectual property.', 'Licenses and procedures | Veritas', 'See support for licenses, visas, civil status and trademark registration, and how to send a request to Veritas.',
			array( 'I need a business license or a sector license.', 'I need a visa, temporary residence card or work permit.', 'I need civil status, nationality or criminal record procedures.', 'I need to register a trademark or copyright.' ),
			array( 'Business licenses and sector licenses.', 'Visas, temporary residence cards and work permits.', 'Civil status, nationality and criminal record procedures.', 'Trademark, copyright and intellectual property registration.' ),
			array( 'Does registering a company name replace trademark registration?', 'No. These are two different procedures. Veritas will review your specific need.' ) ),
		'zh' => array( 'xuke-shouxu', '许可与手续', '许可、居留、户籍与知识产权。', '许可与手续 | Veritas', '查看许可、签证、户籍和商标注册方面的协助，以及如何向 Veritas 提交请求。',
			array( '我需要营业执照或行业许可。', '我需要签证、暂住证或工作许可。', '我需要办理户籍、国籍或无犯罪记录手续。', '我需要注册商标或著作权。' ),
			array( '营业执照、行业许可。', '签证、暂住证、工作许可。', '户籍、国籍、无犯罪记录手续。', '商标、著作权及知识产权注册。' ),
			array( '登记公司名称是否等于注册商标？', '不等于。这是两项不同的手续。Veritas 会根据您的具体需求进行查看。' ) ),
	),
	array(
		'order' => 4,
		'vi' => array( 'dat-dai-bat-dong-san', 'Đất đai', 'Chuyển nhượng, cấp giấy, tách thửa và thừa kế nhà đất.', 'Tư vấn đất đai | Veritas', 'Xem hỗ trợ chuyển nhượng, cấp giấy chứng nhận, tách thửa và thừa kế nhà đất, cùng cách gửi yêu cầu tới Veritas.',
			array( 'Tôi cần chuyển nhượng, đăng ký biến động hoặc tặng cho nhà đất.', 'Tôi cần cấp giấy chứng nhận lần đầu.', 'Tôi cần tách thửa, hợp thửa hoặc chuyển mục đích sử dụng đất.', 'Tôi cần khai nhận và phân chia di sản thừa kế.' ),
			array( 'Chuyển nhượng, đăng ký biến động, tặng cho nhà đất.', 'Cấp giấy chứng nhận quyền sử dụng đất lần đầu.', 'Tách thửa, hợp thửa, chuyển mục đích sử dụng đất.', 'Khai nhận và phân chia di sản thừa kế.' ),
			array( 'Cần chuẩn bị gì trước khi chuyển nhượng?', 'Gửi giấy tờ nhà đất và dự thảo nếu đã có. Veritas sẽ xem hồ sơ ban đầu trước khi đề xuất việc cần làm.' ) ),
		'en' => array( 'land-real-estate', 'Land', 'Transfers, first certificates, land subdivision and inheritance.', 'Land advice | Veritas', 'See support for transfers, first land certificates, subdivision and inheritance, and how to send a request to Veritas.',
			array( 'I need to transfer, update or gift land or housing.', 'I need a first land use certificate.', 'I need to subdivide, merge or change the use of land.', 'I need to declare and divide an inheritance.' ),
			array( 'Transfer, registration of changes, and gifts of land and housing.', 'First issuance of a land use certificate.', 'Subdivision, merger and change of land use.', 'Declaration and division of inherited property.' ),
			array( 'What should I prepare before a transfer?', 'Send the land documents and any draft you already have. Veritas will review the initial file before proposing the work.' ) ),
		'zh' => array( 'tudi-fangdichan', '土地', '转让、首次登记、分割与继承。', '土地咨询 | Veritas', '查看土地转让、首次登记、分割与继承方面的协助，以及如何向 Veritas 提交请求。',
			array( '我需要转让、变更登记或赠与房地产。', '我需要首次办理土地使用权证。', '我需要分割、合并土地或变更土地用途。', '我需要申报并分割遗产。' ),
			array( '房地产转让、变更登记、赠与。', '首次办理土地使用权证。', '土地分割、合并、用途变更。', '申报并分割遗产。' ),
			array( '转让前需要准备什么？', '请发送房地产材料和已有草案。Veritas 会先查看初步材料，再提出需要开展的工作。' ) ),
	),
	array(
		'order' => 5,
		'vi' => array( 'giai-quyet-tranh-chap', 'Giải quyết tranh chấp', 'Thương lượng, hòa giải và tranh chấp hợp đồng, lao động.', 'Giải quyết tranh chấp | Veritas', 'Xem hỗ trợ thương lượng, hòa giải, tranh chấp hợp đồng, công nợ và lao động, cùng cách gửi yêu cầu tới Veritas.',
			array( 'Tôi cần thương lượng hoặc hòa giải một tranh chấp.', 'Tôi có tranh chấp hợp đồng hoặc cần thu hồi công nợ.', 'Tôi có tranh chấp kinh doanh thương mại.', 'Tôi có tranh chấp lao động hoặc yêu cầu bồi thường.' ),
			array( 'Thương lượng, hòa giải tranh chấp.', 'Tranh chấp hợp đồng, thu hồi công nợ.', 'Tranh chấp kinh doanh thương mại.', 'Tranh chấp lao động, bồi thường thiệt hại.' ),
			array( 'Nên thương lượng trước hay khởi kiện ngay?', 'Veritas xem hồ sơ ban đầu rồi trao đổi các hướng xử lý. Việc khởi kiện thuộc nhóm hỗ trợ tố tụng.' ) ),
		'en' => array( 'dispute-resolution', 'Dispute Resolution', 'Negotiation, mediation and contract or employment disputes.', 'Dispute resolution | Veritas', 'See support for negotiation, mediation, contract, debt and employment disputes, and how to send a request to Veritas.',
			array( 'I need to negotiate or mediate a dispute.', 'I have a contract dispute or need to recover a debt.', 'I have a commercial dispute.', 'I have an employment dispute or a damages claim.' ),
			array( 'Negotiation and mediation of disputes.', 'Contract disputes and debt recovery.', 'Commercial disputes.', 'Employment disputes and damages.' ),
			array( 'Should I negotiate first or start a claim immediately?', 'Veritas reviews the initial file and discusses the options. Starting a claim is handled under litigation support.' ) ),
		'zh' => array( 'jiufen-jiejue', '争议解决', '协商、调解以及合同与劳动争议。', '争议解决 | Veritas', '查看协商、调解、合同、债务与劳动争议方面的协助，以及如何向 Veritas 提交请求。',
			array( '我需要协商或调解一项争议。', '我有合同争议或需要追讨债务。', '我有商事争议。', '我有劳动争议或赔偿请求。' ),
			array( '争议协商、调解。', '合同争议、追讨债务。', '商事争议。', '劳动争议、损害赔偿。' ),
			array( '应先协商还是直接起诉？', 'Veritas 会先查看初步材料并讨论处理方向。起诉属于诉讼协助范围。' ) ),
	),
	array(
		'order' => 6,
		'vi' => array( 'ho-tro-to-tung', 'Hỗ trợ tố tụng', 'Tư vấn khởi kiện và soạn đơn trong các vụ việc tố tụng.', 'Hỗ trợ tố tụng | Veritas', 'Xem hỗ trợ tư vấn khởi kiện, soạn đơn và tranh chấp đất đai, nhà ở, cùng cách gửi yêu cầu tới Veritas.',
			array( 'Tôi cần tư vấn phương án khởi kiện.', 'Tôi cần soạn đơn khởi kiện, khiếu nại hoặc tố cáo.', 'Tôi có tranh chấp đất đai, nhà ở hoặc bất động sản cần đưa ra giải quyết.' ),
			array( 'Tư vấn phương án khởi kiện, giải quyết tranh chấp dân sự, hình sự, hành chính, hôn nhân và gia đình.', 'Soạn thảo đơn khởi kiện, khiếu nại, tố cáo, tư vấn pháp luật khác.', 'Giải quyết tranh chấp đất đai, nhà ở, bất động sản.' ),
			array( 'Tôi nên gửi những gì khi cần hỗ trợ tố tụng?', 'Gửi mô tả ngắn và giấy tờ đang có. Chưa gửi giấy tờ gốc hoặc tài liệu mật qua biểu mẫu.' ) ),
		'en' => array( 'litigation-support', 'Litigation Support', 'Advice on claims and drafting submissions.', 'Litigation support | Veritas', 'See support for advice on claims, drafting submissions and land or housing disputes, and how to send a request to Veritas.',
			array( 'I need advice on whether and how to start a claim.', 'I need a claim, complaint or denunciation drafted.', 'I have a land, housing or real estate dispute to resolve.' ),
			array( 'Advice on claims in civil, criminal, administrative, marriage and family matters.', 'Drafting claims, complaints and denunciations, and other legal advice.', 'Resolving land, housing and real estate disputes.' ),
			array( 'What should I send if I need litigation support?', 'Send a short description and the documents you have. Do not send original papers or confidential files through the form.' ) ),
		'zh' => array( 'susong-zhichi', '诉讼协助', '起诉咨询与文书起草。', '诉讼协助 | Veritas', '查看起诉咨询、文书起草以及土地房屋争议方面的协助，以及如何向 Veritas 提交请求。',
			array( '我需要咨询起诉方案。', '我需要起草起诉状、申诉或控告材料。', '我有土地、房屋或房地产争议需要处理。' ),
			array( '民事、刑事、行政、婚姻家庭案件的起诉方案咨询。', '起草起诉状、申诉、控告及其他法律咨询。', '处理土地、房屋、房地产争议。' ),
			array( '需要诉讼协助时应发送什么？', '请发送简要说明和现有材料。请勿通过表单发送原件或保密文件。' ) ),
	),
);

$find_page = function ( $slug ) {
	$found = get_posts( array( 'post_type' => 'page', 'name' => $slug, 'post_status' => 'any', 'lang' => '', 'numberposts' => 1 ) );
	return $found[0] ?? null;
};
$parent = array(
	'vi' => $find_page( 'linh-vuc' ),
	'en' => $find_page( 'practice-areas' ),
	'zh' => $find_page( 'yewu-lingyu' ),
);
foreach ( $parent as $lang => $page ) {
	if ( ! $page ) {
		WP_CLI::error( "Thiếu trang lĩnh vực $lang" );
	}
}

$ids = array();
foreach ( $groups as $group ) {
	$vi = $group['vi'];
	foreach ( array( 'vi', 'en', 'zh' ) as $lang ) {
		$row     = $group[ $lang ];
		$content = implode( "\n\n", array(
			$h( $heads[ $lang ][0] ), $list( $row[5] ),
			$h( $heads[ $lang ][1] ), $list( $row[6] ),
			$h( $heads[ $lang ][2] ),
			"<!-- wp:columns {\"className\":\"steps-wp\"} -->\n<div class=\"wp-block-columns steps-wp\">" . implode( '', array_map( fn( $s ) => $step( $s[0], $s[1] ), $steps[ $lang ] ) ) . "</div>\n<!-- /wp:columns -->",
			$p( $fee[ $lang ] ),
			$h( $heads[ $lang ][3] ), $list( $docs[ $lang ] ),
			$h( $heads[ $lang ][4] ), $faq( $row[7][0], $row[7][1] ),
			$p( '<em>' . $note[ $lang ] . '</em>' ),
		) );
		$found    = get_posts( array( 'post_type' => 'page', 'name' => $row[0], 'post_parent' => $parent[ $lang ]->ID, 'post_status' => 'any', 'lang' => '', 'numberposts' => 1 ) );
		$existing = $found[0] ?? null;
		$id = wp_insert_post( wp_slash( array(
			'ID'           => $existing ? $existing->ID : 0,
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $row[0],
			'post_title'   => $row[1],
			'post_excerpt' => $row[4],
			'post_content' => $content,
			'post_parent'  => $parent[ $lang ]->ID,
			'menu_order'   => $group['order'],
		) ), true );
		if ( is_wp_error( $id ) ) {
			WP_CLI::error( $id );
		}
		update_post_meta( $id, '_vl_seo_title', $row[3] );
		if ( function_exists( 'pll_set_post_language' ) ) {
			pll_set_post_language( $id, $lang );
		}
		$ids[ $vi[0] ][ $lang ] = $id;
	}
	if ( function_exists( 'pll_save_post_translations' ) ) {
		pll_save_post_translations( $ids[ $vi[0] ] );
	}
}

$redirects = array();
$gone      = array(
	'vi' => array( 'so-huu-tri-tue' => 'giay-phep-thu-tuc', 'lao-dong' => 'giai-quyet-tranh-chap', 'thue' => '' ),
	'en' => array( 'intellectual-property' => 'licenses-procedures', 'labour' => 'dispute-resolution', 'tax' => '' ),
	'zh' => array( 'zhishi-chanquan' => 'xuke-shouxu', 'laodong' => 'jiufen-jiejue', 'shuiwu' => '' ),
);
$base = array( 'vi' => 'linh-vuc', 'en' => 'practice-areas', 'zh' => 'yewu-lingyu' );
foreach ( $gone as $lang => $map ) {
	foreach ( $map as $old => $new ) {
		$found = get_posts( array( 'post_type' => 'page', 'name' => $old, 'post_parent' => $parent[ $lang ]->ID, 'post_status' => 'any', 'lang' => '', 'numberposts' => 1 ) );
		$page  = $found[0] ?? null;
		if ( $page ) {
			wp_update_post( array( 'ID' => $page->ID, 'post_status' => 'draft' ) );
		}
		$prefix = 'vi' === $lang ? '' : "/$lang";
		$from   = "$prefix/{$base[$lang]}/$old/";
		$redirects[ $from ] = $new ? "$prefix/{$base[$lang]}/$new/" : '410';
	}
}
update_option( 'vl_redirects', $redirects );

$privacy = array(
	'vi' => array( 'su-dung-thong-tin', 'Cách sử dụng thông tin', 'Thông tin bạn gửi chỉ dùng để liên hệ và tư vấn. Veritas không yêu cầu gửi số giấy tờ, thông tin tài khoản hoặc tài liệu mật qua biểu mẫu. Khi cần hỗ trợ, bạn gọi văn phòng hoặc dùng trang Liên hệ. Chi phí được báo trước khi thực hiện.' ),
	'en' => array( 'how-we-use-information', 'How we use your information', 'The details you send are used only to contact and advise you. Veritas does not ask you to send ID numbers, account details or confidential files through the form. If you need help, call the office or use the Contact page. Fees are confirmed before work begins.' ),
	'zh' => array( 'xinxi-shiyong', '信息使用说明', '您提交的信息仅用于联系和咨询。Veritas 不会要求您通过表单发送证件号码、账户信息或保密文件。如需协助，请致电办公室或使用联系页面。费用在开展工作前告知。' ),
);
$privacy_ids = array();
foreach ( $privacy as $lang => $row ) {
	$existing = $find_page( $row[0] );
	$id = wp_insert_post( wp_slash( array(
		'ID'           => $existing ? $existing->ID : 0,
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_name'    => $row[0],
		'post_title'   => $row[1],
		'post_content' => $p( $row[2] ),
	) ), true );
	if ( function_exists( 'pll_set_post_language' ) ) {
		pll_set_post_language( $id, $lang );
	}
	$privacy_ids[ $lang ] = $id;
}
if ( function_exists( 'pll_save_post_translations' ) ) {
	pll_save_post_translations( $privacy_ids );
}
update_option( 'vl_privacy_page', $privacy_ids );

if ( function_exists( 'PLL' ) ) {
	$menus = PLL()->options->get( 'nav_menus' );
	$theme = get_stylesheet();
	foreach ( array( 'vi', 'en', 'zh' ) as $lang ) {
		$menu_id = (int) ( $menus[ $theme ]['footer_areas'][ $lang ] ?? 0 );
		if ( ! $menu_id ) {
			continue;
		}
		foreach ( wp_get_nav_menu_items( $menu_id ) ?: array() as $item ) {
			wp_delete_post( $item->ID, true );
		}
		foreach ( $groups as $group ) {
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-type'      => 'post_type',
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $ids[ $group['vi'][0] ][ $lang ],
				'menu-item-status'    => 'publish',
			) );
		}
	}
}

update_option( 'vl_services_6', 1 );
WP_CLI::success( 'Đã cập nhật 6 nhóm dịch vụ.' );
