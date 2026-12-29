<?php
/**
 * Thiết lập đa ngôn ngữ (Polylang). Chạy lại nhiều lần được, chỉ thêm phần còn thiếu:
 *   wp eval-file deploy/i18n.php languages
 *   wp eval-file deploy/i18n.php content
 * Phải chạy hai lượt riêng vì Polylang chỉ nạp đủ sau khi đã có ngôn ngữ.
 */

if ( ! function_exists( 'PLL' ) ) {
	WP_CLI::error( 'Chưa bật Polylang.' );
}
$model = PLL()->model;

if ( 'languages' === ( $args[0] ?? '' ) ) {
	delete_transient( 'pll_activation_redirect' );
	if ( get_option( 'vl_languages_ready' ) ) {
		WP_CLI::success( 'Ngôn ngữ đã được thiết lập, bỏ qua.' );
		return;
	}
	foreach ( array(
		array( 'name' => 'Tiếng Việt', 'slug' => 'vi', 'locale' => 'vi', 'rtl' => false, 'term_group' => 0, 'flag' => 'vn' ),
		array( 'name' => 'English', 'slug' => 'en', 'locale' => 'en_US', 'rtl' => false, 'term_group' => 1, 'flag' => 'us', 'no_default_cat' => true ),
		array( 'name' => '简体中文', 'slug' => 'zh', 'locale' => 'zh_CN', 'rtl' => false, 'term_group' => 2, 'flag' => 'cn', 'no_default_cat' => true ),
	) as $lang ) {
		if ( ! $model->languages->get( $lang['slug'] ) ) {
			$result = $model->languages->add( $lang );
			if ( is_wp_error( $result ) ) {
				WP_CLI::error( $result );
			}
		}
	}
	foreach ( array( 'force_lang' => 1, 'hide_default' => true, 'rewrite' => true, 'redirect_lang' => true, 'browser' => false, 'media_support' => false ) as $key => $value ) {
		PLL()->options->set( $key, $value );
	}
	PLL()->options->save();
	$model->set_language_in_mass( $model->languages->get( 'vi' ) );
	$model->languages->clean_cache();
	update_option( 'vl_languages_ready', 1 );
	WP_CLI::success( 'Đã thêm tiếng Việt, Anh, Trung.' );
	return;
}

/* ---------- Bản dịch chữ cố định: chỉ thêm chuỗi chưa có ---------- */

$strings = require get_template_directory() . '/inc/strings.php';
if ( defined( 'VLHS_VERSION' ) ) {
	$strings += require WP_PLUGIN_DIR . '/veritas-ho-so/inc/strings.php';
}
$strings += array(
	'66/19/8/2 Trần Văn Quang, phường Bảy Hiền, Thành phố Hồ Chí Minh' => array( '66/19/8/2 Tran Van Quang Street, Bay Hien Ward, Ho Chi Minh City, Vietnam', '越南胡志明市 Bảy Hiền 坊 Trần Văn Quang 街 66/19/8/2 号' ),
	'88 Phổ Quang, phường Tân Sơn Nhất, Thành phố Hồ Chí Minh' => array( '88 Pho Quang Street, Tan Son Nhat Ward, Ho Chi Minh City, Vietnam', '越南胡志明市 Tân Sơn Nhất 坊 Phổ Quang 街 88 号' ),
	'Cập nhật văn bản pháp luật, phân tích chuyên sâu và hoạt động của Veritas Legal.' => array( 'New legislation, in-depth analysis and updates from Veritas Legal.', '法规更新、深度分析与 Veritas Legal 动态。' ),
);
foreach ( array( 'en', 'zh' ) as $i => $slug ) {
	$lang = $model->languages->get( $slug );
	if ( ! $lang ) {
		continue; // Admin đã xóa ngôn ngữ này.
	}
	$mo = new PLL_MO();
	$mo->import_from_db( $lang );
	$added = 0;
	foreach ( $strings as $source => $texts ) {
		if ( '' === $mo->translate_if_any( $source ) ) {
			$mo->add_entry( $mo->make_entry( $source, $texts[ $i ] ) );
			++$added;
		}
	}
	if ( $added ) {
		$mo->export_to_db( $lang );
	}
	WP_CLI::log( "$slug: thêm $added chuỗi" );
}

if ( get_option( 'vl_i18n_content' ) ) {
	WP_CLI::success( 'Trang dịch đã được tạo, bỏ qua.' );
	return;
}

/* ---------- Trang ---------- */

$p     = fn( $t ) => "<!-- wp:paragraph -->\n<p>$t</p>\n<!-- /wp:paragraph -->";
$h     = fn( $t ) => "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$t</h2>\n<!-- /wp:heading -->";
$list  = fn( $items ) => "<!-- wp:list -->\n<ul class=\"wp-block-list\">" . implode( '', array_map( fn( $i ) => "<!-- wp:list-item -->\n<li>$i</li>\n<!-- /wp:list-item -->", $items ) ) . "</ul>\n<!-- /wp:list -->";
$faq   = fn( $q ) => "<!-- wp:details -->\n<details class=\"wp-block-details\"><summary>{$q[0]}</summary>" . $p( $q[1] ) . "</details>\n<!-- /wp:details -->";
$steps = fn( $rows ) => "<!-- wp:columns {\"className\":\"steps-wp\"} -->\n<div class=\"wp-block-columns steps-wp\">" . implode( '', array_map( fn( $s ) => "<!-- wp:column -->\n<div class=\"wp-block-column\">" . $p( "<strong>{$s[0]}</strong>" ) . "\n\n" . $p( $s[1] ) . "</div>\n<!-- /wp:column -->", $rows ) ) . "</div>\n<!-- /wp:columns -->";

$t = array(
	'en' => array(
		'heads' => array( 'What we can help with', 'How we work', 'Documents to prepare', 'Frequently asked questions' ),
		'steps' => array( array( 'Intake', 'We record your needs and initial documents.' ), array( 'Assessment', 'We review the matter, the conditions and the risks.' ), array( 'Proposal', 'We agree on the approach, scope and fees.' ), array( 'Execution', 'We carry out the work and update progress until it is complete.' ) ),
		'fee'   => 'Fees are confirmed before work begins. If the initial assessment has a fee, Veritas will confirm it separately before the assessment.',
		'note'  => 'This information is for general reference only and does not replace advice on a specific matter.',
		'pages' => array(
			'trang-chu'  => array( 'home', 'Home', '' ),
			'tin-tuc'    => array( 'news', 'News', '' ),
			'lien-he'    => array( 'contact', 'Contact', '' ),
			'linh-vuc'   => array( 'practice-areas', 'Practice areas', 'Choose the area closest to your matter to see how we can help and which documents to prepare.' ),
			'ho-so'      => array( 'track-your-file', 'Track your file', 'See which step your file has reached.' ),
			'gioi-thieu' => array( 'about-us', 'About us', 'Legal support that is transparent, dedicated and professional.' ),
		),
		'about' => array(
			'The meaning of Veritas',
			array( 'Veritas is Latin for “truth”. We chose this name because we believe every lasting legal solution starts with seeing the facts of a matter as they are.', 'Veritas Legal was founded in 2026 in Ho Chi Minh City to support businesses and individuals with their legal needs.' ),
			'Our approach',
			array( '<strong>Transparent:</strong> we explain the strengths, risks, scope of work and fees before we begin.', '<strong>Dedicated:</strong> we use plain language and keep clients updated on progress.', '<strong>Professional:</strong> our advice is based on the law in force and the actual documents.' ),
		),
		'areas' => array(
			'doanh-nghiep' => array( 'corporate', 'Corporate', 'Legal support from company formation and operation to restructuring.',
				array( 'Advice on choosing a business form and setting up a company.', 'Drafting and reviewing charters, internal rules and agreements between investors.', 'Drafting and reviewing commercial contracts.', 'Registration changes, temporary suspension or dissolution of a business.', 'Legal support for capital transfers, mergers and acquisitions.' ),
				array( 'Identity or legal documents of the individuals or organisations contributing capital.', 'The enterprise registration certificate and charter, if the company already exists.', 'Contracts, minutes or drafts related to the matter.' ),
				array( array( 'Should I choose a limited liability company or a joint stock company?', 'It depends on the number of investors, how you want to manage the company and your fundraising plans. We will compare the options based on your needs.' ), array( 'Should a contract be reviewed before signing?', 'Yes. Finding unfavourable terms before signing is usually much simpler than resolving a dispute later.' ) ) ),
			'dat-dai-bat-dong-san' => array( 'land-real-estate', 'Land & Real Estate', 'Legal checks, transaction support and dispute resolution for land and housing.',
				array( 'Checking the legal status of a property before a transaction.', 'Drafting and reviewing deposit, transfer, lease and capital contribution contracts.', 'Support with issuing, replacing and updating land and housing certificates.', 'Advice on inheritance and gifts of property.', 'Advice and support in resolving land disputes.' ),
				array( 'The certificate of land use rights and house ownership.', 'Deposit or sale contracts, or related handwritten documents.', 'Documents on the origin of the land and minutes of meetings with authorities, if any.' ),
				array( array( 'What should I check before paying a deposit on a property?', 'Check who has the right to sell, whether the property is mortgaged or disputed, the zoning information, and whether the documents match the actual property.' ), array( 'Is buying property with a handwritten agreement risky?', 'Yes. The level of risk depends on when the transaction took place and which documents were kept, so each case must be reviewed individually.' ) ) ),
			'so-huu-tri-tue' => array( 'intellectual-property', 'Intellectual Property', 'Registration, use and protection of trademarks, copyright and other intellectual property.',
				array( 'Trademark searches and assessment of registrability.', 'Support with registering trademarks, industrial designs and copyright.', 'Drafting assignment and licensing agreements.', 'Advice on and handling of infringements.' ),
				array( 'The trademark, work or design to be protected.', 'A list of the goods and services that use the trademark.', 'Legal documents of the owner and evidence of use.' ),
				array( array( 'When should I register a trademark?', 'As early as possible, ideally before investing heavily in the brand, to reduce the risk of conflict or of someone else registering it first.' ), array( 'Does registering a company name protect it as a trademark?', 'No. Business registration and trademark registration are two separate procedures.' ) ) ),
			'lao-dong' => array( 'labour', 'Labour & Employment', 'Clear employment relationships and dispute resolution for employers and employees.',
				array( 'Drafting and reviewing employment contracts and confidentiality agreements.', 'Preparing internal labour regulations and company policies.', 'Advice on disciplinary action and termination of employment.', 'Advice on wages, insurance and allowances.', 'Support with negotiation and labour dispute resolution.' ),
				array( 'The employment contract and its appendices.', 'Internal regulations, policies and related decisions.', 'Payslips, emails, messages or minutes about the matter.' ),
				array( array( 'What should I do if I am dismissed suddenly?', 'Keep the contract, decision and related messages, then seek advice early because time limits apply to dispute claims.' ), array( 'What should an employer note when terminating a contract?', 'Both the grounds for termination and the procedure matter. A mistake in either can lead to a dispute.' ) ) ),
			'thue' => array( 'tax', 'Tax', 'Advice on tax obligations and support in working with tax authorities.',
				array( 'Advice on the tax obligations of businesses and individuals.', 'Reviewing the tax aspects of contracts and transactions.', 'Reviewing tax risks in files and supporting documents.', 'Support with explanations to tax authorities and complaints against tax decisions.' ),
				array( 'Related tax returns and reports.', 'Contracts, invoices and supporting documents of the transaction.', 'Notices, minutes or decisions of the tax authority, if any.' ),
				array( array( 'What should I do when I receive a notice from the tax authority?', 'Check the response deadline in the notice, gather the related documents and speak to an adviser before responding.' ), array( 'When should the tax aspects of a transaction be considered?', 'Before signing the contract, because the structure of the transaction can affect the tax obligations of each party.' ) ) ),
		),
		'cats'  => array( 'Corporate', 'Land & Real Estate', 'Intellectual Property', 'Labour', 'Tax', 'Firm News' ),
	),
	'zh' => array(
		'heads' => array( '服务范围', '工作流程', '建议准备的材料', '常见问题' ),
		'steps' => array( array( '受理', '记录您的需求与初步材料。' ), array( '评估', '审查问题、条件与风险。' ), array( '方案', '确定方案、范围与费用。' ), array( '执行', '开展工作并更新进度，直至完成。' ) ),
		'fee'   => '费用在开展工作前告知。如初步评估需要收费，Veritas 会在评估前另行确认。',
		'note'  => '以上信息仅供一般参考，不能替代针对具体案件的咨询意见。',
		'pages' => array(
			'trang-chu'  => array( 'shouye', '首页', '' ),
			'tin-tuc'    => array( 'zixun', '新闻资讯', '' ),
			'lien-he'    => array( 'lianxi-women', '联系我们', '' ),
			'linh-vuc'   => array( 'yewu-lingyu', '业务领域', '请选择与您的问题最接近的领域，查看服务范围和需要准备的材料。' ),
			'ho-so'      => array( 'anjian-chaxun', '案件查询', '查看您的案件目前处于哪个步骤。' ),
			'gioi-thieu' => array( 'guanyu-women', '关于我们', '以透明、尽心和专业的态度提供法律服务。' ),
		),
		'about' => array(
			'Veritas 的含义',
			array( 'Veritas 在拉丁语中意为“真相”。我们选择这个名称，是因为我们相信，任何持久的法律解决方案都始于如实看待案件事实。', 'Veritas Legal 于 2026 年在胡志明市成立，为企业和个人提供法律服务。' ),
			'我们的工作方式',
			array( '<strong>透明：</strong>开始之前说明有利因素、风险、工作范围和费用。', '<strong>尽心：</strong>用通俗易懂的语言解释，并向客户更新进度。', '<strong>专业：</strong>依据现行法规和实际材料提供咨询。' ),
		),
		'areas' => array(
			'doanh-nghiep' => array( 'qiye', '企业法务', '从公司设立、运营到重组的法律支持。',
				array( '就企业类型选择和公司设立手续提供咨询。', '起草和审查公司章程、内部规章及出资人之间的协议。', '起草和审查商业合同。', '办理登记事项变更、暂停经营或解散企业。', '为股权转让和并购交易提供法律支持。' ),
				array( '出资个人或组织的身份或法律文件。', '企业登记证书和公司章程（如公司已成立）。', '与咨询事项相关的合同、会议记录或草案。' ),
				array( array( '应选择有限责任公司还是股份公司？', '这取决于出资人数、管理方式和融资计划。我们会根据您的具体需求比较各种方案。' ), array( '签署合同前是否应先审查？', '应当。签署前发现不利条款，通常比日后处理纠纷简单得多。' ) ) ),
			'dat-dai-bat-dong-san' => array( 'tudi-fangdichan', '土地与房地产', '房地产法律核查、交易支持和纠纷解决。',
				array( '交易前核查房地产的法律状况。', '起草和审查定金、转让、租赁及出资合同。', '协助办理权属证书的颁发、更换和变更登记。', '就房地产继承和赠与提供咨询。', '就土地纠纷提供咨询并协助解决。' ),
				array( '土地使用权和房屋所有权证书。', '定金合同、买卖合同或相关手写文件。', '土地来源证明及与国家机关的工作记录（如有）。' ),
				array( array( '支付购房定金前应核查什么？', '应核查卖方是否有权出售、是否存在抵押或纠纷、规划信息，以及文件与实际情况是否一致。' ), array( '以手写协议买卖房地产有风险吗？', '有。风险程度取决于交易时间和保存的材料，因此需要逐案审查。' ) ) ),
			'so-huu-tri-tue' => array( 'zhishi-chanquan', '知识产权', '商标、著作权及其他知识产权的注册、使用与保护。',
				array( '商标检索和可注册性评估。', '协助注册商标、工业品外观设计和著作权。', '起草转让和许可使用合同。', '就侵权行为提供咨询并协助处理。' ),
				array( '需要保护的商标、作品或设计样本。', '使用该商标的商品和服务清单。', '权利人的法律文件及使用证明材料。' ),
				array( array( '何时应注册商标？', '应尽早注册，最好在对品牌进行大量投资之前，以降低冲突或被他人抢先注册的风险。' ), array( '登记公司名称是否等于商标受到保护？', '不等于。企业登记与商标注册是两个不同的程序。' ) ) ),
			'lao-dong' => array( 'laodong', '劳动法', '为企业和劳动者建立清晰的劳动关系并处理纠纷。',
				array( '起草和审查劳动合同及保密协议。', '制定劳动规章和内部制度。', '就纪律处分和终止劳动合同提供咨询。', '就工资、保险和补贴权益提供咨询。', '协助协商和解决劳动争议。' ),
				array( '劳动合同及附件。', '相关规章、制度和决定。', '工资单、电子邮件、信息或相关记录。' ),
				array( array( '突然被辞退怎么办？', '请保留合同、决定和相关沟通记录，并尽早咨询，因为提出争议请求有时效限制。' ), array( '企业终止劳动合同应注意什么？', '应同时考虑终止依据和执行程序，任何一方面出错都可能引发争议。' ) ) ),
			'thue' => array( 'shuiwu', '税务', '提供税务义务咨询，并协助与税务机关沟通。',
				array( '就企业和个人的税务义务提供咨询。', '审查合同和交易的税务问题。', '审查档案和凭证中的税务风险。', '协助向税务机关说明情况及对税务决定提出申诉。' ),
				array( '相关纳税申报表和税务报告。', '交易合同、发票和凭证。', '税务机关的通知、记录或决定（如有）。' ),
				array( array( '收到税务机关的通知怎么办？', '请查看通知中的回复期限，收集相关材料，并在答复前咨询顾问。' ), array( '何时应考虑交易的税务问题？', '应在签署合同之前，因为交易结构可能影响各方的税务义务。' ) ) ),
		),
		'cats'  => array( '企业法务', '土地与房地产', '知识产权', '劳动法', '税务', '本所动态' ),
	),
);

$vi_cats = array( 'Doanh nghiệp', 'Đất đai & BĐS', 'Sở hữu trí tuệ', 'Lao động', 'Thuế', 'Hoạt động công ty' );
$menus   = PLL()->options->get( 'nav_menus' );
$theme   = get_stylesheet();

/** Tạo bản dịch của một trang tiếng Việt nếu chưa có, trả về ID. */
$translate = function ( $path, $lang, $page, $content, $parent = 0 ) {
	$vi = get_page_by_path( $path );
	if ( ! $vi ) {
		WP_CLI::warning( "Không có trang $path" );
		return 0;
	}
	$id = pll_get_post( $vi->ID, $lang );
	if ( $id ) {
		return $id;
	}
	$id = wp_insert_post( wp_slash( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_name'    => $page[0],
		'post_title'   => $page[1],
		'post_excerpt' => $page[2],
		'post_content' => $content,
		'post_parent'  => $parent,
		'menu_order'   => $vi->menu_order,
	) ), true );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id );
	}
	pll_set_post_language( $id, $lang );
	pll_save_post_translations( array( $lang => $id ) + pll_get_post_translations( $vi->ID ) );
	return $id;
};

foreach ( $t as $lang => $d ) {
	if ( ! $model->languages->get( $lang ) ) {
		continue;
	}
	$ids = array();
	foreach ( $d['pages'] as $slug => $page ) {
		$content = '';
		if ( 'ho-so' === $slug ) {
			$content = '<!-- wp:shortcode -->[veritas_ho_so]<!-- /wp:shortcode -->';
		} elseif ( 'gioi-thieu' === $slug ) {
			$a       = $d['about'];
			$content = implode( "\n\n", array( $h( $a[0] ), $p( $a[1][0] ), $p( $a[1][1] ), $h( $a[2] ), $list( $a[3] ), $h( $d['heads'][1] ), $steps( $d['steps'] ), $p( $d['fee'] ) ) );
		}
		$ids[ $slug ] = $translate( $slug, $lang, $page, $content );
	}
	$area_ids = array();
	foreach ( $d['areas'] as $slug => $a ) {
		$area_ids[] = $translate( "linh-vuc/$slug", $lang, $a, implode( "\n\n", array(
			$h( $d['heads'][0] ), $list( $a[3] ),
			$h( $d['heads'][1] ), $steps( $d['steps'] ), $p( $d['fee'] ),
			$h( $d['heads'][2] ), $list( $a[4] ),
			$h( $d['heads'][3] ), $faq( $a[5][0] ), $faq( $a[5][1] ),
			$p( "<em>{$d['note']}</em>" ),
		) ), $ids['linh-vuc'] );
	}

	foreach ( $vi_cats as $i => $name ) {
		$term = get_term_by( 'name', esc_html( $name ), 'category' ) ?: get_term_by( 'name', $name, 'category' );
		if ( ! $term || pll_get_term( $term->term_id, $lang ) ) {
			continue;
		}
		$new = wp_insert_term( $d['cats'][ $i ], 'category', array( 'slug' => $term->slug . '-' . $lang ) );
		if ( is_wp_error( $new ) ) {
			WP_CLI::error( $new );
		}
		pll_set_term_language( $new['term_id'], $lang );
		pll_save_term_translations( array( $lang => $new['term_id'] ) + pll_get_term_translations( $term->term_id ) );
	}

	foreach ( array(
		'primary'      => array_map( fn( $slug ) => $ids[ $slug ], array( 'trang-chu', 'gioi-thieu', 'linh-vuc', 'tin-tuc', 'lien-he', 'ho-so' ) ),
		'footer_areas' => $area_ids,
	) as $location => $items ) {
		$name = "Menu $location ($lang)";
		if ( wp_get_nav_menu_object( $name ) ) {
			continue;
		}
		$menu = wp_create_nav_menu( $name );
		foreach ( array_filter( $items ) as $item ) {
			wp_update_nav_menu_item( $menu, 0, array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $item, 'menu-item-status' => 'publish' ) );
		}
		$menus[ $theme ][ $location ][ $lang ] = $menu;
	}
}
foreach ( array( 'primary', 'footer_areas' ) as $location ) {
	$menus[ $theme ][ $location ]['vi'] = $menus[ $theme ][ $location ]['vi'] ?? (int) ( get_theme_mod( 'nav_menu_locations' )[ $location ] ?? 0 );
}
PLL()->options->set( 'nav_menus', $menus );
PLL()->options->save();
$model->languages->clean_cache();
update_option( 'vl_i18n_content', 1 );
WP_CLI::success( 'Đã tạo trang, chuyên mục và menu tiếng Anh, tiếng Trung.' );
