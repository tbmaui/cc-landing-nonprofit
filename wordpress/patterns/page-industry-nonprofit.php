<?php
/**
 * Title: Page — Industry: Nonprofit & Government
 * Slug: cc-modern/page-industry-nonprofit
 * Categories: cc-page-starters
 * Block Types: core/post-content
 * Post Types: page
 * Description: Nonprofit and government accounting landing page from the approved Lovable design: photo hero, responsibilities, nonprofit and government expertise, nine solutions, bank-balance insight, organizations served, HOA cross-link, six reasons, client feedback, four steps, FAQ, consultation form and closing call to action.
 * Keywords: nonprofit, non-profit, government, public sector, fund accounting, grants, industry, landing page, full page
 * Viewport Width: 1400
 *
 * @package cc-modern
 */

if ( ! function_exists( 'cc_modern_np_icon' ) ) {
	/**
	 * Outline icons used by the approved Nonprofit design (Lucide, ISC licence).
	 *
	 * @param string $name Icon key.
	 * @return string Inline SVG markup.
	 */
	function cc_modern_np_icon( $name ) {
		$paths = array(
			'Sprout'         => '<path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/>',
			'Landmark'       => '<line x1="3" x2="21" y1="22" y2="22"/><line x1="6" x2="6" y1="18" y2="11"/><line x1="10" x2="10" y1="18" y2="11"/><line x1="14" x2="14" y1="18" y2="11"/><line x1="18" x2="18" y1="18" y2="11"/><polygon points="12 2 20 7 4 7"/>',
			'BookOpen'       => '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
			'Scale'          => '<path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="M7 21h10"/><path d="M12 3v18"/><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"/>',
			'HandCoins'      => '<path d="M11 15h2a2 2 0 1 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 17"/><path d="m7 21 1.6-1.4c.3-.4.8-.6 1.4-.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a2 2 0 0 0-2.75-2.91l-4.2 3.9"/><path d="m2 16 6 6"/><circle cx="16" cy="9" r="2.9"/><circle cx="6" cy="5" r="3"/>',
			'LineChart'      => '<path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>',
			'FileBarChart'   => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M8 18v-2"/><path d="M12 18v-6"/><path d="M16 18v-4"/>',
			'Wallet'         => '<path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/>',
			'ShieldCheck'    => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
			'ClipboardCheck' => '<rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/>',
			'UserCheck'      => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="m16 11 2 2 4-4"/>',
			'Users'          => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
			'Target'         => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
			'HeartHandshake' => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M12 5 9.04 7.96a2.17 2.17 0 0 0 0 3.08c.82.82 2.13.85 3 .07l2.07-1.9a2.82 2.82 0 0 1 3.79 0l2.96 2.66"/><path d="m18 15-2-2"/><path d="m15 18-2-2"/>',
			'Cloud'          => '<path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"/>',
			'RefreshCcw'     => '<path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/>',
			'Building2'      => '<path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/>',
		);
		return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
	}

	/**
	 * A plain paragraph block.
	 *
	 * @param string $text  Paragraph text.
	 * @param string $class Optional class name.
	 * @return string Block markup.
	 */
	function cc_modern_np_p( $text, $class = '' ) {
		if ( '' === $class ) {
			return "<!-- wp:paragraph -->\n<p>" . esc_html( $text ) . "</p>\n<!-- /wp:paragraph -->\n";
		}
		return '<!-- wp:paragraph {"className":"' . $class . '"} -->' . "\n" . '<p class="' . $class . '">' . esc_html( $text ) . "</p>\n<!-- /wp:paragraph -->\n";
	}

	/**
	 * A heading block.
	 *
	 * @param string $text  Heading text.
	 * @param int    $level Heading level (2 or 3).
	 * @param string $class Optional class name (level 2 only).
	 * @return string Block markup.
	 */
	function cc_modern_np_h( $text, $level = 2, $class = '' ) {
		$text = esc_html( $text );
		if ( 3 === $level ) {
			return '<!-- wp:heading {"level":3} -->' . "\n<h3 class=\"wp-block-heading\">{$text}</h3>\n" . '<!-- /wp:heading -->' . "\n";
		}
		if ( '' !== $class ) {
			return '<!-- wp:heading {"className":"' . $class . '"} -->' . "\n<h2 class=\"wp-block-heading {$class}\">{$text}</h2>\n" . '<!-- /wp:heading -->' . "\n";
		}
		return '<!-- wp:heading -->' . "\n<h2 class=\"wp-block-heading\">{$text}</h2>\n" . '<!-- /wp:heading -->' . "\n";
	}

	/**
	 * A checked list.
	 *
	 * @param array  $items List items.
	 * @param string $extra Extra class names.
	 * @return string Block markup.
	 */
	function cc_modern_np_list( $items, $extra = '' ) {
		$class = trim( 'cc-np-checks ' . $extra );
		$inner = '';
		foreach ( $items as $item ) {
			$inner .= '<!-- wp:list-item -->' . "\n<li>" . esc_html( $item ) . "</li>\n" . '<!-- /wp:list-item -->' . "\n";
		}
		return '<!-- wp:list {"className":"' . $class . '"} -->' . "\n" . '<ul class="wp-block-list ' . $class . '">' . "\n" . $inner . "</ul>\n" . '<!-- /wp:list -->' . "\n";
	}

	/**
	 * One orange button. Quote buttons open the consultation form on this page.
	 *
	 * @param string $label Button label.
	 * @param string $href  Link target.
	 * @return string Block markup.
	 */
	function cc_modern_np_button( $label, $href = '#consultation' ) {
		return '<!-- wp:buttons {"className":"cc-actions"} -->' . "\n"
			. '<div class="wp-block-buttons cc-actions">' . "\n"
			. '<!-- wp:button {"className":"cc-btn cc-np-btn"} -->' . "\n"
			. '<div class="wp-block-button cc-btn cc-np-btn"><a class="wp-block-button__link wp-element-button" href="' . esc_attr( $href ) . '">' . esc_html( $label ) . "</a></div>\n"
			. '<!-- /wp:button -->' . "\n</div>\n" . '<!-- /wp:buttons -->' . "\n";
	}

	/**
	 * Wraps markup in a group block. Sections are content-locked like the other page starters.
	 *
	 * @param string $class Class names.
	 * @param string $tag   Tag name: div, section, article or figure.
	 * @param string $inner Inner block markup.
	 * @return string Block markup.
	 */
	function cc_modern_np_group( $class, $tag, $inner ) {
		if ( 'section' === $tag ) {
			return '<!-- wp:group {"tagName":"section","className":"' . $class . '","templateLock":"contentOnly","layout":{"type":"default"}} -->' . "\n<section class=\"wp-block-group {$class}\">\n{$inner}</section>\n" . '<!-- /wp:group -->' . "\n";
		}
		if ( 'article' === $tag ) {
			return '<!-- wp:group {"tagName":"article","className":"' . $class . '","layout":{"type":"default"}} -->' . "\n<article class=\"wp-block-group {$class}\">\n{$inner}</article>\n" . '<!-- /wp:group -->' . "\n";
		}
		if ( 'figure' === $tag ) {
			return '<!-- wp:group {"tagName":"figure","className":"' . $class . '","layout":{"type":"default"}} -->' . "\n<figure class=\"wp-block-group {$class}\">\n{$inner}</figure>\n" . '<!-- /wp:group -->' . "\n";
		}
		return '<!-- wp:group {"className":"' . $class . '","layout":{"type":"default"}} -->' . "\n<div class=\"wp-block-group {$class}\">\n{$inner}</div>\n" . '<!-- /wp:group -->' . "\n";
	}

	/**
	 * Starts collecting a group's inner markup; cc_modern_np_close() wraps and prints it.
	 *
	 * @param string $class Class names.
	 * @param string $tag   Tag name.
	 * @return string Always empty, so it can be echoed.
	 */
	function cc_modern_np_open( $class, $tag = 'div' ) {
		$GLOBALS['cc_modern_np_stack'][] = array( $class, $tag );
		ob_start();
		return '';
	}

	/**
	 * Finishes the innermost group started with cc_modern_np_open().
	 *
	 * @return string The wrapped group markup.
	 */
	function cc_modern_np_close() {
		$inner = ob_get_clean();
		list( $class, $tag ) = array_pop( $GLOBALS['cc_modern_np_stack'] );
		return cc_modern_np_group( $class, $tag, $inner );
	}

	/**
	 * An icon in a custom HTML block.
	 *
	 * @param string $name  Icon key.
	 * @param string $class Wrapper class.
	 * @return string Block markup.
	 */
	function cc_modern_np_iconblock( $name, $class ) {
		return '<!-- wp:html -->' . "\n<span class=\"{$class}\">" . cc_modern_np_icon( $name ) . "</span>\n" . '<!-- /wp:html -->' . "\n";
	}
}

$cc_np_nonprofit = array(
	__( 'Contribution and donation tracking', 'cc-modern' ),
	__( 'Restricted and unrestricted resource accounting', 'cc-modern' ),
	__( 'Grant expenditure tracking', 'cc-modern' ),
	__( 'Program and functional expense classification', 'cc-modern' ),
	__( 'Budget-to-actual reporting', 'cc-modern' ),
	__( 'Cash flow monitoring', 'cc-modern' ),
	__( 'Board-level financial reporting', 'cc-modern' ),
	__( 'Audit and Form 990 preparation support', 'cc-modern' ),
	__( 'Outsourced controller services', 'cc-modern' ),
);

$cc_np_government = array(
	__( 'Financial transaction recording and classification', 'cc-modern' ),
	__( 'Account reconciliations', 'cc-modern' ),
	__( 'Public funding and expenditure tracking', 'cc-modern' ),
	__( 'Fund accounting support', 'cc-modern' ),
	__( 'Budget monitoring and variance reporting', 'cc-modern' ),
	__( 'Grant-related financial recordkeeping', 'cc-modern' ),
	__( 'Vendor payment and expense tracking', 'cc-modern' ),
	__( 'Financial reporting for leadership and governing bodies', 'cc-modern' ),
	__( 'Accounting process and internal control support', 'cc-modern' ),
	__( 'Audit readiness and supporting documentation', 'cc-modern' ),
);

$cc_np_solutions = array(
	array( 'BookOpen', __( 'Professional Bookkeeping', 'cc-modern' ), __( 'Build a dependable financial foundation with accurate transaction recording, account reconciliations, expense classification, and organized financial records.', 'cc-modern' ) ),
	array( 'Scale', __( 'Fund Accounting Support', 'cc-modern' ), __( 'Maintain visibility into financial resources according to their designated purposes, restrictions, or fund classifications. Understand how resources are allocated and used within your organization\'s applicable accounting framework.', 'cc-modern' ) ),
	array( 'HandCoins', __( 'Grant Accounting Support', 'cc-modern' ), __( 'Track grant-related financial activity, expenditures, funding balances, and supporting documentation to assist with financial oversight and grant reporting responsibilities.', 'cc-modern' ) ),
	array( 'LineChart', __( 'Budget Monitoring & Financial Planning', 'cc-modern' ), __( 'Compare actual financial activity with approved budgets, identify spending variances, and recognize potential funding challenges before they disrupt operations.', 'cc-modern' ) ),
	array( 'FileBarChart', __( 'Financial Reporting', 'cc-modern' ), __( 'Provide executive leadership, board members, finance committees, and governing bodies with meaningful financial information that supports transparency, oversight, and informed decision-making.', 'cc-modern' ) ),
	array( 'Wallet', __( 'Cash Flow Management', 'cc-modern' ), __( 'Understand available operating resources, funding cycles, reimbursement timing, and upcoming financial commitments to support operational continuity.', 'cc-modern' ) ),
	array( 'ShieldCheck', __( 'Internal Controls & Financial Oversight', 'cc-modern' ), __( 'Strengthen accounting processes, establish clearer financial responsibilities, and identify opportunities to improve oversight and accountability.', 'cc-modern' ) ),
	array( 'ClipboardCheck', __( 'Audit & Financial Review Readiness', 'cc-modern' ), __( 'Maintain organized accounting records, reconciled accounts, and supporting documentation to assist independent auditors, tax professionals, and financial reviewers.', 'cc-modern' ) ),
	array( 'UserCheck', __( 'Outsourced Controller Services', 'cc-modern' ), __( 'Access experienced financial oversight, accounting process reviews, financial analysis, and reporting guidance without necessarily building a full internal accounting department.', 'cc-modern' ) ),
);

$cc_np_visibility = array(
	__( 'Available operating resources', 'cc-modern' ),
	__( 'Restricted and designated funding', 'cc-modern' ),
	__( 'Outstanding financial commitments', 'cc-modern' ),
	__( 'Program and project expenditures', 'cc-modern' ),
	__( 'Budget performance and spending variances', 'cc-modern' ),
	__( 'Upcoming funding and reimbursement cycles', 'cc-modern' ),
	__( 'Long-term financial obligations', 'cc-modern' ),
);

$cc_np_np_orgs = array(
	__( 'Charitable organizations', 'cc-modern' ),
	__( 'Foundations', 'cc-modern' ),
	__( 'Community development organizations', 'cc-modern' ),
	__( 'Educational and youth programs', 'cc-modern' ),
	__( 'Faith-based organizations', 'cc-modern' ),
	__( 'Animal welfare organizations', 'cc-modern' ),
	__( 'Arts and cultural organizations', 'cc-modern' ),
	__( 'Membership and professional associations', 'cc-modern' ),
	__( 'Advocacy organizations', 'cc-modern' ),
	__( 'Health and human service organizations', 'cc-modern' ),
);

$cc_np_gov_orgs = array(
	__( 'Government entities', 'cc-modern' ),
	__( 'Public service organizations', 'cc-modern' ),
	__( 'Government administrative operations', 'cc-modern' ),
	__( 'Publicly funded programs', 'cc-modern' ),
	__( 'Community development initiatives', 'cc-modern' ),
);

$cc_np_reasons = array(
	array( 'Users', __( 'Real People. Dedicated Expertise.', 'cc-modern' ), __( 'Work with professional accounting teams who take the time to understand your organization\'s financial structure, operational challenges, and goals.', 'cc-modern' ) ),
	array( 'Target', __( 'Industry-Informed Accounting', 'cc-modern' ), __( 'Benefit from our experience supporting organizations with complex funding structures, financial oversight responsibilities, and specialized reporting needs.', 'cc-modern' ) ),
	array( 'FileBarChart', __( 'Greater Financial Transparency', 'cc-modern' ), __( 'Gain meaningful visibility into funding activity, operating expenses, financial commitments, and organizational performance through dependable accounting records and reporting.', 'cc-modern' ) ),
	array( 'HeartHandshake', __( 'Flexible Financial Support', 'cc-modern' ), __( 'Whether you work with a volunteer treasurer, an internal bookkeeper, a finance director, or an established accounting department, our services can complement your existing resources.', 'cc-modern' ) ),
	array( 'Cloud', __( 'Cloud-Based Accounting Technology', 'cc-modern' ), __( 'Collaborate with your accounting team through cloud-based technology that supports accessibility, organized financial information, and efficient accounting processes.', 'cc-modern' ) ),
	array( 'RefreshCcw', __( 'Support That Evolves With You', 'cc-modern' ), __( 'As your funding sources, programs, reporting responsibilities, and operational needs change, your accounting support should evolve alongside them.', 'cc-modern' ) ),
);

$cc_np_quotes = array(
	array( __( 'The onboarding went awesome… I really like working with my Complete Controller team.', 'cc-modern' ), 'Libbey Sanford', __( 'Austin Recovery', 'cc-modern' ) ),
	array( __( 'My Complete Controller bookkeeper is wonderful, quick to respond… and has made this process really smooth.', 'cc-modern' ), 'Lydia Carroll', __( 'TX FCCLA', 'cc-modern' ) ),
);

$cc_np_steps = array(
	array( __( 'Tell Us About Your Organization', 'cc-modern' ), __( 'We begin by understanding your mission, funding structure, financial responsibilities, accounting challenges, and existing processes.', 'cc-modern' ) ),
	array( __( 'Find the Right Accounting Solution', 'cc-modern' ), __( 'Together, we identify the bookkeeping and controller services that align with your organization\'s needs, internal resources, and reporting responsibilities.', 'cc-modern' ) ),
	array( __( 'Build Dependable Financial Processes', 'cc-modern' ), __( 'Your accounting team works with you to organize financial information, establish consistent accounting processes, and support meaningful reporting.', 'cc-modern' ) ),
	array( __( 'Move Forward With Confidence', 'cc-modern' ), __( 'With dependable financial information and ongoing accounting support, your leadership team can focus on making informed decisions and fulfilling its responsibilities.', 'cc-modern' ) ),
);

$cc_np_faqs = array(
	array( __( 'What are nonprofit accounting services?', 'cc-modern' ), __( 'Nonprofit accounting services include bookkeeping, contribution tracking, fund accounting support, expense classification, account reconciliation, financial reporting, and financial oversight. These services help organizations manage resources responsibly and maintain transparency with leadership, donors, and funding partners.', 'cc-modern' ) ),
	array( __( 'How is nonprofit accounting different from traditional business accounting?', 'cc-modern' ), __( 'Nonprofit accounting emphasizes financial accountability, donor restrictions, program expenditures, and resource stewardship rather than generating profits for owners. Financial reporting helps leadership understand how resources are received, allocated, and used to fulfill the organization\'s mission.', 'cc-modern' ) ),
	array( __( 'What are government accounting services?', 'cc-modern' ), __( 'Government accounting services support the recording, tracking, management, and reporting of public financial resources. Services may include fund accounting, expenditure tracking, budget monitoring, account reconciliations, and financial reporting based on applicable accounting and reporting requirements.', 'cc-modern' ) ),
	array( __( 'Does Complete Controller provide accounting services for government entities?', 'cc-modern' ), __( 'Yes. Complete Controller provides outsourced bookkeeping and financial oversight for government entities. Services are structured around each organization\'s accounting requirements, reporting responsibilities, existing financial resources, and operational needs.', 'cc-modern' ) ),
	array( __( 'How is government accounting different from nonprofit accounting?', 'cc-modern' ), __( 'Government accounting focuses on public resource management, budgetary accountability, and applicable governmental reporting requirements. Nonprofit accounting focuses on mission-related financial activity, contributions, donor restrictions, and program expenditures. Each operates under distinct accounting frameworks and reporting responsibilities.', 'cc-modern' ) ),
	array( __( 'Can nonprofit and government organizations outsource their accounting?', 'cc-modern' ), __( 'Yes. Organizations can outsource bookkeeping, financial reporting support, and controller services while retaining appropriate internal oversight. Outsourced accounting can complement existing financial teams and provide additional expertise without necessarily expanding internal staffing.', 'cc-modern' ) ),
	array( __( 'What is fund accounting?', 'cc-modern' ), __( 'Fund accounting is an approach that tracks financial resources according to their designated purposes, restrictions, or fund classifications. Nonprofit and government organizations apply fund accounting practices differently based on their applicable accounting frameworks and reporting requirements.', 'cc-modern' ) ),
	array( __( 'What is the difference between restricted and unrestricted nonprofit funds?', 'cc-modern' ), __( 'Restricted funds are resources subject to donor-imposed limitations on their use or timing. Unrestricted funds are resources without donor-imposed restrictions, although they may still be subject to organizational commitments or other requirements. Tracking these resources appropriately helps leadership understand what funding is available for specific purposes.', 'cc-modern' ) ),
	array( __( 'Can Complete Controller help with grant accounting?', 'cc-modern' ), __( 'Yes. Complete Controller can support grant accounting through organized financial records, grant expenditure tracking, funding balance monitoring, and supporting documentation. Specific grant accounting and reporting responsibilities are determined by the organization\'s funding requirements and service agreement.', 'cc-modern' ) ),
	array( __( 'What financial reports should nonprofit boards review?', 'cc-modern' ), __( 'Nonprofit boards should regularly review the statement of financial position, statement of activities, budget-to-actual reports, cash flow information, and relevant restricted resource balances. Additional program and functional expense reports can support informed financial oversight.', 'cc-modern' ) ),
	array( __( 'How can government entities improve financial accountability?', 'cc-modern' ), __( 'Government entities can strengthen financial accountability through consistent account reconciliations, organized supporting documentation, budget monitoring, appropriate financial controls, and timely reporting. Clear accounting processes help leadership understand how public resources are allocated and used.', 'cc-modern' ) ),
	array( __( 'When should an organization consider outsourced controller services?', 'cc-modern' ), __( 'Organizations may benefit from controller services when funding structures become more complex, reporting requirements increase, internal controls need improvement, or leadership requires additional financial oversight. Outsourced controller services can complement existing accounting staff and administrative teams.', 'cc-modern' ) ),
	array( __( 'Can Complete Controller help our organization prepare for an audit?', 'cc-modern' ), __( 'Yes. Complete Controller supports audit readiness by maintaining organized accounting records, reconciling accounts, and preparing relevant supporting documentation. Independent auditors remain responsible for conducting audits and issuing audit opinions.', 'cc-modern' ) ),
	array( __( 'Does Complete Controller prepare Form 990?', 'cc-modern' ), __( 'Complete Controller can support Form 990 preparation by maintaining organized accounting records and providing relevant financial information to your tax professional. Specific tax preparation responsibilities should be confirmed as part of your service agreement.', 'cc-modern' ) ),
	array( __( 'Can Complete Controller work with our existing accounting team or volunteer treasurer?', 'cc-modern' ), __( 'Yes. Our services can complement internal bookkeepers, finance directors, administrative staff, volunteer treasurers, and other financial professionals. The level of support depends on your organization\'s existing resources and financial needs.', 'cc-modern' ) ),
	array( __( 'How much do outsourced nonprofit and government accounting services cost?', 'cc-modern' ), __( 'Pricing depends on transaction volume, organizational complexity, funding structure, reporting requirements, and the level of bookkeeping or controller support needed. Complete Controller provides personalized quotes based on your organization\'s specific financial responsibilities.', 'cc-modern' ) ),
);


$cc_np_hoa_url = 'https://www.completecontroller.com/info/hoa-bookkeeping-services/';
$cc_np_oo             = 'cc_modern_np_open';
$cc_np_cc             = 'cc_modern_np_close';
$cc_np_pp             = 'cc_modern_np_p';
$cc_np_hh             = 'cc_modern_np_h';

?>
<!-- wp:group {"className":"cc-starter-page cc-starter-page--nonprofit","layout":{"type":"default"}} -->
<div class="wp-block-group cc-starter-page cc-starter-page--nonprofit">

<?php
// 01 Hero.
echo $cc_np_oo( 'cc-section cc-np-hero', 'section' );
?>
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"cc-np-hero__media"} -->
<figure class="wp-block-image size-full cc-np-hero__media"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/nonprofit/nonprofit-hero.jpg' ); ?>" alt="<?php esc_attr_e( 'Nonprofit finance director reviewing records with volunteers', 'cc-modern' ); ?>" width="1920" height="1088"/></figure>
<!-- /wp:image -->
<?php
echo $cc_np_oo( 'cc-container cc-np-hero__copy' );
echo $cc_np_pp( __( 'Nonprofit & Government', 'cc-modern' ), 'cc-eyebrow cc-np-eyebrow--accent' );
?>
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Nonprofit & Government Accounting Services', 'cc-modern' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"cc-np-subhead"} -->
<p class="cc-np-subhead"><?php esc_html_e( 'Financial Clarity for Organizations That', 'cc-modern' ); ?> <em><?php esc_html_e( 'Serve Others', 'cc-modern' ); ?></em></p>
<!-- /wp:paragraph -->
<?php
echo $cc_np_pp( __( 'Audit-ready books, with grant and restricted funds tracked separately from your general funds. Every dollar has a purpose. Every financial decision has an impact. Complete Controller provides outsourced bookkeeping and controller services for nonprofit organizations and government entities. We help leadership teams manage resources responsibly, strengthen financial accountability, and make informed decisions that benefit the people and communities they serve.', 'cc-modern' ), 'cc-np-lead' );
echo $cc_np_pp( __( 'Your commitment is to others. Our commitment is to you.', 'cc-modern' ), 'cc-np-strong' );
echo cc_modern_np_button( __( 'Get Your Free Quote', 'cc-modern' ) );
echo $cc_np_cc();
echo $cc_np_cc();

// 02 Responsibilities.
echo $cc_np_oo( 'cc-section cc-np-resp', 'section' );
echo $cc_np_oo( 'cc-container cc-np-grid cc-np-grid--wide' );
echo $cc_np_oo( 'cc-np-copy' );
echo $cc_np_pp( __( 'The responsibility', 'cc-modern' ), 'cc-eyebrow' );
echo $cc_np_hh( __( 'Your Financial Responsibilities Go Beyond the Bottom Line', 'cc-modern' ) );
echo $cc_np_pp( __( 'Your mission drives your organization. Sound financial management helps sustain it.', 'cc-modern' ) );
echo $cc_np_pp( __( 'Managing restricted funds, complex budgets, reporting requirements, and stakeholder expectations requires more than traditional bookkeeping. It demands financial transparency, accurate reporting, and responsible stewardship of every dollar.', 'cc-modern' ) );
echo $cc_np_pp( __( 'Complete Controller combines professional bookkeeping, comprehensive financial reporting, and controller-level expertise to help your organization strengthen financial oversight, make informed decisions, and remain focused on its mission.', 'cc-modern' ) );
echo $cc_np_pp( __( 'Because the more clearly you understand your finances, the more effectively you can serve others.', 'cc-modern' ), 'cc-np-serif' );
echo $cc_np_cc();
echo $cc_np_oo( 'cc-np-stack' );
foreach ( array(
	array( 'Sprout', __( 'For nonprofit organizations', 'cc-modern' ), __( 'Success means advancing a mission, expanding programs, and making the most of every contribution.', 'cc-modern' ), '' ),
	array( 'Landmark', __( 'For government entities', 'cc-modern' ), __( 'It means delivering essential services, managing public resources responsibly, and maintaining financial transparency.', 'cc-modern' ), ' cc-np-panel--green' ),
) as $cc_np_panel ) {
	echo $cc_np_oo( 'cc-np-panel' . $cc_np_panel[3] );
	echo cc_modern_np_iconblock( $cc_np_panel[0], 'cc-np-panel__icon' );
	echo $cc_np_hh( $cc_np_panel[1], 3 );
	echo $cc_np_pp( $cc_np_panel[2] );
	echo $cc_np_cc();
}
echo $cc_np_cc();
echo $cc_np_cc();
echo $cc_np_cc();

// 03 Nonprofit expertise.
echo $cc_np_oo( 'cc-section cc-np-light', 'section' );
echo $cc_np_oo( 'cc-container cc-np-grid' );
echo $cc_np_oo( 'cc-np-copy' );
echo $cc_np_pp( __( 'Nonprofit expertise', 'cc-modern' ), 'cc-eyebrow' );
echo $cc_np_hh( __( 'Specialized Accounting for Nonprofit Organizations', 'cc-modern' ) );
echo $cc_np_pp( __( 'Protect your resources. Strengthen your mission. Expand your impact.', 'cc-modern' ), 'cc-np-tagline' );
echo $cc_np_pp( __( 'Nonprofit leaders must balance the needs of their communities with donor expectations, funding requirements, operating expenses, and long-term financial sustainability.', 'cc-modern' ) );
echo $cc_np_pp( __( "A healthy bank balance doesn't necessarily mean funding is available for everyday operations. Donor restrictions, reimbursement-based grants, and upcoming program commitments can complicate even the most carefully planned budgets.", 'cc-modern' ) );
echo $cc_np_pp( __( 'Complete Controller helps nonprofit organizations maintain accurate financial records and gain meaningful visibility into their financial resources.', 'cc-modern' ) );
echo $cc_np_cc();
echo $cc_np_oo( 'cc-np-copy' );
echo $cc_np_pp( __( 'Our nonprofit accounting support includes', 'cc-modern' ), 'cc-eyebrow cc-np-eyebrow--muted' );
echo cc_modern_np_list( $cc_np_nonprofit, 'cc-np-checks--ruled cc-np-checks--two' );
echo $cc_np_pp( __( 'With dependable financial information, your leadership team can better understand program costs, anticipate financial challenges, and direct resources where they can make the greatest difference.', 'cc-modern' ) );
echo cc_modern_np_button( __( "Let's Talk About Your Nonprofit", 'cc-modern' ) );
echo $cc_np_cc();
echo $cc_np_cc();
echo $cc_np_cc();

// 04 Government expertise.
echo $cc_np_oo( 'cc-section cc-section--dark cc-np-deep', 'section' );
echo $cc_np_oo( 'cc-container cc-np-grid' );
echo $cc_np_oo( 'cc-np-copy' );
echo $cc_np_pp( __( 'Government expertise', 'cc-modern' ), 'cc-eyebrow cc-np-eyebrow--accent' );
echo $cc_np_hh( __( 'Specialized Accounting for Government Entities', 'cc-modern' ) );
echo $cc_np_pp( __( 'Responsible financial management. Transparent reporting. Stronger communities.', 'cc-modern' ), 'cc-np-tagline' );
echo $cc_np_pp( __( 'Government entities are entrusted with managing public resources while balancing operational demands, approved budgets, reporting responsibilities, and community expectations.', 'cc-modern' ) );
echo $cc_np_pp( __( 'Reliable accounting processes are essential to understanding how public funds are received, allocated, and spent.', 'cc-modern' ) );
echo $cc_np_pp( __( 'Complete Controller provides outsourced bookkeeping and financial oversight that can complement existing government accounting teams and administrative operations.', 'cc-modern' ) );
echo $cc_np_pp( __( "We recognize that government accounting requirements differ from those of nonprofit organizations and commercial businesses. Our services are structured around each organization's specific financial responsibilities, accounting framework, and operational needs.", 'cc-modern' ) );
echo $cc_np_cc();
echo $cc_np_oo( 'cc-np-copy' );
echo $cc_np_pp( __( 'Our government accounting support may include', 'cc-modern' ), 'cc-eyebrow cc-np-eyebrow--muted' );
echo cc_modern_np_list( $cc_np_government, 'cc-np-checks--ruled cc-np-checks--two' );
echo $cc_np_pp( __( 'With organized financial records and meaningful reporting, leadership can make more informed decisions about the resources entrusted to them.', 'cc-modern' ) );
echo cc_modern_np_button( __( 'Discuss Your Government Accounting Needs', 'cc-modern' ) );
echo $cc_np_cc();
echo $cc_np_cc();
echo $cc_np_cc();

// 05 Solutions.
echo $cc_np_oo( 'cc-section cc-np-solutions', 'section' );
echo $cc_np_oo( 'cc-container' );
echo $cc_np_oo( 'cc-np-intro' );
echo $cc_np_pp( __( 'Accounting solutions', 'cc-modern' ), 'cc-eyebrow' );
echo $cc_np_hh( __( 'Financial Solutions Built Around Your Organization', 'cc-modern' ) );
echo $cc_np_pp( __( 'No two organizations operate exactly alike. Your funding sources, reporting requirements, internal resources, and financial responsibilities determine the type of accounting support you need. Complete Controller offers flexible bookkeeping and controller services designed to complement your existing team.', 'cc-modern' ) );
echo $cc_np_cc();
echo $cc_np_oo( 'cc-np-cards' );
foreach ( $cc_np_solutions as $cc_np_s ) {
	echo $cc_np_oo( 'cc-np-card', 'article' );
	echo cc_modern_np_iconblock( $cc_np_s[0], 'cc-np-card__icon' );
	echo $cc_np_hh( $cc_np_s[1], 3 );
	echo $cc_np_pp( $cc_np_s[2] );
	echo $cc_np_cc();
}
echo $cc_np_cc();
echo cc_modern_np_button( __( 'Find the Right Accounting Solution', 'cc-modern' ) );
echo $cc_np_cc();
echo $cc_np_cc();

// 06 Financial insight.
echo $cc_np_oo( 'cc-section cc-np-light', 'section' );
echo $cc_np_oo( 'cc-container cc-np-grid cc-np-grid--center' );
echo $cc_np_oo( 'cc-np-copy' );
echo $cc_np_pp( __( 'Financial insight', 'cc-modern' ), 'cc-eyebrow' );
echo $cc_np_hh( __( "Know More Than What's in Your Bank Account", 'cc-modern' ) );
echo $cc_np_pp( __( 'Having money in the bank and having money available to spend are not always the same thing.', 'cc-modern' ) );
echo $cc_np_pp( __( 'A nonprofit may have received a significant donation restricted to a future program. A government entity may have funding designated for a specific public project.', 'cc-modern' ) );
echo $cc_np_pp( __( "Without clear financial classifications and reporting, leadership may make decisions based on resources that aren't available for their intended use.", 'cc-modern' ) );
?>
<!-- wp:html -->
<div class="cc-np-balance" role="img" aria-label="<?php esc_attr_e( 'Example bank balance split into available operating funds, restricted or designated funds, and committed funds', 'cc-modern' ); ?>">
<div class="cc-np-balance__head"><span><?php esc_html_e( 'Bank balance', 'cc-modern' ); ?></span><span><?php esc_html_e( 'What it can fund', 'cc-modern' ); ?></span></div>
<div class="cc-np-balance__bar"><i class="is-operating"></i><i class="is-restricted"></i><i class="is-committed"></i></div>
<div class="cc-np-balance__key"><span><i class="is-operating"></i><?php esc_html_e( 'Available operating', 'cc-modern' ); ?></span><span><i class="is-restricted"></i><?php esc_html_e( 'Restricted / designated', 'cc-modern' ); ?></span><span><i class="is-committed"></i><?php esc_html_e( 'Committed', 'cc-modern' ); ?></span></div>
</div>
<!-- /wp:html -->
<?php
echo $cc_np_cc();
echo $cc_np_oo( 'cc-np-copy' );
echo $cc_np_pp( __( 'Gain greater visibility into', 'cc-modern' ), 'cc-eyebrow cc-np-eyebrow--muted' );
echo cc_modern_np_list( $cc_np_visibility, 'cc-np-checks--ruled' );
echo $cc_np_pp( __( 'Understanding these distinctions helps leadership make responsible decisions, protect financial resources, and maintain operational stability.', 'cc-modern' ) );
echo $cc_np_pp( __( "Because financial clarity isn't simply knowing how much money you have. It's understanding what that money can accomplish.", 'cc-modern' ), 'cc-np-serif' );
echo $cc_np_cc();
echo $cc_np_cc();
echo $cc_np_cc();

// 07 Who we serve.
echo $cc_np_oo( 'cc-section cc-np-serve', 'section' );
echo $cc_np_oo( 'cc-container' );
echo $cc_np_oo( 'cc-np-intro cc-np-centered' );
echo $cc_np_pp( __( 'Who we serve', 'cc-modern' ), 'cc-eyebrow' );
echo $cc_np_hh( __( 'Supporting Organizations That Make a Difference', 'cc-modern' ) );
echo $cc_np_pp( __( 'Complete Controller recognizes that mission-driven and public-serving organizations operate across a wide range of industries, funding structures, and financial environments.', 'cc-modern' ) );
echo $cc_np_cc();
echo $cc_np_oo( 'cc-np-orgs' );
foreach ( array(
	array( 'HeartHandshake', __( 'Nonprofit Organizations', 'cc-modern' ), $cc_np_np_orgs ),
	array( 'Building2', __( 'Government & Public Sector', 'cc-modern' ), $cc_np_gov_orgs ),
) as $cc_np_org ) {
	echo $cc_np_oo( 'cc-np-org' );
	echo $cc_np_oo( 'cc-np-org__head' );
	echo $cc_np_hh( $cc_np_org[1], 3 );
	echo cc_modern_np_iconblock( $cc_np_org[0], 'cc-np-org__icon' );
	echo $cc_np_cc();
	echo cc_modern_np_list( $cc_np_org[2], 'cc-np-checks--ruled cc-np-checks--two' );
	echo $cc_np_cc();
}
echo $cc_np_cc();
echo $cc_np_pp( __( "Whether your organization relies on donations, grants, public funding, membership dues, or program-generated revenue, dependable financial information is essential to fulfilling your responsibilities. Our accounting solutions are designed around your organization's needs, rather than a one-size-fits-all approach.", 'cc-modern' ), 'cc-np-outro cc-np-centered' );
echo $cc_np_cc();
echo $cc_np_cc();

// 08 Broader experience.
echo $cc_np_oo( 'cc-section cc-np-light', 'section' );
echo $cc_np_oo( 'cc-container cc-np-grid cc-np-grid--wide cc-np-grid--center' );
echo $cc_np_oo( 'cc-np-copy' );
echo $cc_np_pp( __( 'Broader experience', 'cc-modern' ), 'cc-eyebrow' );
echo $cc_np_hh( __( 'Experience Beyond Traditional Business Accounting', 'cc-modern' ) );
echo $cc_np_pp( __( 'Managing financial resources on behalf of others carries a distinct responsibility.', 'cc-modern' ) );
echo $cc_np_pp( __( "Complete Controller's experience supporting nonprofit organizations, government entities, and homeowners associations provides a broader understanding of the financial stewardship, accountability, and reporting challenges these organizations face.", 'cc-modern' ) );
echo $cc_np_pp( __( 'While each sector has different accounting requirements, they share a need for dependable financial records, responsible resource management, transparent reporting, and informed leadership.', 'cc-modern' ) );
echo $cc_np_pp( __( 'Our experience across these sectors informs how we approach accounting support while respecting the unique financial structure of each organization.', 'cc-modern' ) );
echo $cc_np_cc();
echo $cc_np_oo( 'cc-np-callout' );
echo $cc_np_pp( __( 'Community associations', 'cc-modern' ), 'cc-eyebrow cc-np-eyebrow--accent' );
echo $cc_np_hh( __( 'Serving a homeowners or community association?', 'cc-modern' ), 3 );
?>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Complete Controller also provides specialized', 'cc-modern' ); ?> <a href="<?php echo esc_url( $cc_np_hoa_url ); ?>"><?php esc_html_e( 'HOA accounting services', 'cc-modern' ); ?></a> <?php esc_html_e( 'designed around homeowner assessments, operating expenses, reserve funds, and community financial reporting.', 'cc-modern' ); ?></p>
<!-- /wp:paragraph -->
<?php
echo cc_modern_np_button( __( 'Explore Our HOA Accounting Services', 'cc-modern' ), $cc_np_hoa_url );
echo $cc_np_cc();
echo $cc_np_cc();
echo $cc_np_cc();

// 09 Why us.
echo $cc_np_oo( 'cc-section cc-np-why', 'section' );
echo $cc_np_oo( 'cc-container' );
echo $cc_np_oo( 'cc-np-intro' );
echo $cc_np_pp( __( 'Why us', 'cc-modern' ), 'cc-eyebrow' );
echo $cc_np_hh( __( 'Why Complete Controller?', 'cc-modern' ) );
echo $cc_np_pp( __( 'Financial expertise grounded in real relationships.', 'cc-modern' ), 'cc-np-tagline' );
echo $cc_np_pp( __( "We believe accounting should do more than document what happened. It should help leadership understand what's happening now and prepare for what comes next.", 'cc-modern' ) );
echo $cc_np_cc();
echo $cc_np_oo( 'cc-np-reasons' );
foreach ( $cc_np_reasons as $cc_np_i => $cc_np_r ) {
	echo $cc_np_oo( 'cc-np-reason' );
	echo cc_modern_np_iconblock( $cc_np_r[0], 'cc-np-reason__icon' );
	echo $cc_np_hh( $cc_np_r[1], 3 );
	echo $cc_np_pp( $cc_np_r[2] );
	echo "<!-- wp:html -->\n<span class=\"cc-np-reason__num\" aria-hidden=\"true\">0" . absint( $cc_np_i + 1 ) . "</span>\n<!-- /wp:html -->\n";
	echo $cc_np_cc();
}
echo $cc_np_cc();
echo $cc_np_pp( __( "At Complete Controller, we believe strong financial relationships are built on communication, accountability, expertise, and a shared commitment to your organization's success.", 'cc-modern' ), 'cc-np-outro' );
echo $cc_np_cc();
echo $cc_np_cc();

// 10 Client feedback.
echo $cc_np_oo( 'cc-section cc-np-light', 'section' );
echo $cc_np_oo( 'cc-container' );
echo $cc_np_oo( 'cc-np-intro cc-np-centered' );
echo $cc_np_pp( __( 'Client feedback', 'cc-modern' ), 'cc-eyebrow' );
echo $cc_np_hh( __( 'Trusted by Organizations That Serve Others', 'cc-modern' ) );
echo $cc_np_pp( __( "Behind every successful organization is a team of people committed to making a difference. We're proud to support organizations that dedicate their resources, expertise, and energy to improving lives and strengthening communities.", 'cc-modern' ) );
echo $cc_np_cc();
echo $cc_np_oo( 'cc-np-quotes' );
foreach ( $cc_np_quotes as $cc_np_q ) {
	echo $cc_np_oo( 'cc-np-quote', 'figure' );
	echo $cc_np_pp( $cc_np_q[0], 'cc-np-quote__text' );
	echo $cc_np_pp( $cc_np_q[1], 'cc-np-quote__name' );
	echo $cc_np_pp( $cc_np_q[2], 'cc-np-quote__org' );
	echo $cc_np_cc();
}
echo $cc_np_cc();
echo $cc_np_cc();
echo $cc_np_cc();

// 11 Getting started.
echo $cc_np_oo( 'cc-section cc-np-steps-section', 'section' );
echo $cc_np_oo( 'cc-container' );
echo $cc_np_pp( __( 'Getting started', 'cc-modern' ), 'cc-eyebrow' );
echo $cc_np_hh( __( 'Getting Started Is Simple', 'cc-modern' ) );
echo $cc_np_oo( 'cc-np-steps' );
foreach ( $cc_np_steps as $cc_np_i => $cc_np_s ) {
	echo $cc_np_oo( 'cc-np-step' );
	echo $cc_np_pp( '0' . ( $cc_np_i + 1 ), 'cc-np-step__num' );
	echo $cc_np_hh( $cc_np_s[0], 3 );
	echo $cc_np_pp( $cc_np_s[1] );
	echo $cc_np_cc();
}
echo $cc_np_cc();
echo cc_modern_np_button( __( 'Get Your Personalized Quote', 'cc-modern' ) );
echo $cc_np_cc();
echo $cc_np_cc();

// 12 FAQ.
echo $cc_np_oo( 'cc-section cc-np-light cc-np-faq', 'section' );
echo $cc_np_oo( 'cc-container cc-np-narrow' );
echo $cc_np_pp( __( 'FAQ', 'cc-modern' ), 'cc-eyebrow cc-np-centered' );
echo $cc_np_hh( __( 'Frequently Asked Questions', 'cc-modern' ), 2, 'cc-np-centered' );
echo $cc_np_oo( 'cc-np-faqs' );
foreach ( $cc_np_faqs as $cc_np_f ) {
	echo '<!-- wp:details {"className":"cc-np-faq__item"} -->' . "\n" . '<details class="wp-block-details cc-np-faq__item"><summary>' . esc_html( $cc_np_f[0] ) . "</summary>\n";
	echo $cc_np_pp( $cc_np_f[1] );
	echo "</details>\n<!-- /wp:details -->\n";
}
echo $cc_np_cc();
echo $cc_np_cc();
echo $cc_np_cc();
?>

<?php include CC_MODERN_DIR . '/patterns/contact-form.php'; ?>

<?php
// 13 Closing call to action.
echo $cc_np_oo( 'cc-section cc-section--dark cc-np-cta', 'section' );
echo $cc_np_oo( 'cc-container cc-np-narrow cc-np-centered' );
echo $cc_np_hh( __( 'Stronger Financials. Greater Impact.', 'cc-modern' ) );
echo $cc_np_pp( __( "Your work makes a difference. Your financial foundation should help you make an even greater one. Whether you're advancing a nonprofit mission, expanding community programs, or managing public resources, Complete Controller is here to support your financial responsibilities.", 'cc-modern' ) );
echo $cc_np_pp( __( 'Together, we can build dependable accounting processes, strengthen financial transparency, and help your organization move forward with greater confidence.', 'cc-modern' ) );
echo $cc_np_pp( __( 'You take care of the people who depend on you. Let us help take care of the numbers.', 'cc-modern' ), 'cc-np-serif' );
echo cc_modern_np_button( __( 'Get Your Free Quote Today', 'cc-modern' ) );
echo $cc_np_cc();
echo $cc_np_cc();

$cc_np_schema = array(
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'mainEntity' => array_map(
		function ( $f ) {
			return array(
				'@type'          => 'Question',
				'name'           => $f[0],
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ),
			);
		},
		$cc_np_faqs
	),
);
echo "<!-- wp:html -->\n<script type=\"application/ld+json\">" . str_replace( '</', '<\/', wp_json_encode( $cc_np_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ) . "</script>\n<!-- /wp:html -->\n";
?>
</div>
<!-- /wp:group -->
