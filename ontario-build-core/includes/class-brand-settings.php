<?php
/**
 * Centralized Brand, Theme Identity & Editable Content Settings.
 *
 * Stores all customizable company identity, colors, typography, social links,
 * contact details, and page section copy in a single WordPress option (`ob_brand_settings`)
 * editable from WP Admin -> Brand & Construction, as well as Appearance -> Customize.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class OB_Brand_Settings {

	const OPTION_KEY = 'ob_brand_settings';

	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'admin_menu', array( $this, 'register_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
	}

	/**
	 * Default configurable settings matching project specifications.
	 */
	public static function get_defaults() {
		return array(
			// 1. Company Identity & Contact
			'company_name'              => '[YOUR COMPANY NAME]',
			'company_tagline'           => 'Commercial & Residential Construction — Ontario, Canada',
			'logo_id'                   => 0,
			'logo_light_id'             => 0,
			'favicon_id'                => 0,
			'website_url'               => '[YOUR WEBSITE URL]',
			'phone'                     => '[YOUR PHONE NUMBER]',
			'email'                     => '[YOUR BUSINESS EMAIL]',
			'office_address'            => '[YOUR OFFICE ADDRESS]',
			'service_area'              => 'Ontario, Canada',
			'business_hours'            => 'Monday – Friday: 8:00 AM – 6:00 PM | Saturday: By Appointment',
			'google_maps_query'         => 'Ontario, Canada',
			'google_maps_embed_url'     => '',

			// 2. Colors & Typography
			'color_primary'             => '#17232D',
			'color_secondary'           => '#293943',
			'color_accent'              => '#B69A68',
			'color_bg'                  => '#F5F5F1',
			'color_white'               => '#FFFFFF',
			'font_heading'              => 'Manrope',
			'font_body'                 => 'Inter',
			'font_size_h1'              => '56',
			'font_size_body'            => '16',

			// 3. Social Media
			'social_linkedin'           => '',
			'social_instagram'          => '',
			'social_facebook'           => '',
			'social_youtube'            => '',

			// 4. Header & Footer
			'header_cta_label'          => 'Request a Quote',
			'footer_intro'              => 'A dedicated residential and commercial construction partner serving clients across Ontario with disciplined project management and lasting craftsmanship.',
			'footer_copyright'          => '© {year} [YOUR COMPANY NAME]. All rights reserved.',
			'privacy_policy_url'        => '',
			'terms_url'                 => '',

			// 5. Homepage Hero
			'hero_eyebrow'              => 'Ontario Construction Specialists',
			'hero_headline'             => 'Building Excellence. Creating Lasting Value.',
			'hero_description'          => 'Delivering exceptional residential and commercial construction solutions through quality craftsmanship, professional project management and a commitment to excellence.',
			'hero_cta_primary'          => 'Explore Our Projects',
			'hero_cta_secondary'        => 'Request a Quote',
			'hero_image_id'             => 0,

			// 6. Homepage Company Introduction
			'intro_eyebrow'             => 'Our Company',
			'intro_headline'            => 'Built on Integrity, Precision & Architectural Discipline',
			'intro_overview'            => 'We deliver residential and commercial construction projects across Ontario with structured planning, transparent communication, and dependable execution from pre-construction through handover.',
			'intro_expertise'           => 'Our capabilities span custom residences, multi-phase renovations, corporate offices, retail interiors, and commercial-industrial builds.',
			'intro_quality'             => 'Every site is governed by strict Ontario building code compliance, proactive safety protocols, and thorough quality inspections at every milestone.',
			'intro_cta_label'           => 'About Our Company',
			'intro_image_id'            => 0,

			// 7. Homepage Services Overview
			'services_eyebrow'          => 'Our Services',
			'services_headline'         => 'Comprehensive Construction Across Two Core Divisions',
			'res_card_title'            => 'Residential Construction',
			'res_card_desc'             => 'Bespoke custom homes, major structural renovations, seamless additions, and refined interior and exterior craftsmanship tailored to Ontario homeowners.',
			'res_card_cta'              => 'Explore Residential',
			'res_card_image_id'         => 0,
			'com_card_title'            => 'Commercial Construction',
			'com_card_desc'             => 'Ground-up commercial builds, corporate offices, retail environments, industrial facilities, and turnkey commercial renovations delivered on schedule.',
			'com_card_cta'              => 'Explore Commercial',
			'com_card_image_id'         => 0,

			// 8. Homepage Featured Projects & Why Choose Us & Process & Testimonials & Bottom CTA
			'projects_eyebrow'          => 'Featured Projects',
			'projects_headline'         => 'Selected Residential & Commercial Works',
			'why_eyebrow'               => 'Why Choose Us',
			'why_headline'              => 'Standards That Protect Your Investment',
			'why_items'                 => "Quality Craftsmanship|Experienced trades, vetted materials, and exacting finishing standards across every structural and architectural detail.\nProfessional Project Management|Structured scheduling, cost control, and milestone accountability from initial permits to final completion.\nReliable Communication|Clear, proactive reporting and a single dedicated point of contact throughout every phase of construction.\nAttention to Detail|Disciplined site coordination that respects architectural intent, tolerances, and long-term building performance.\nSafety & Quality Standards|Strict job-site safety practices and documented multi-stage inspections aligned with Ontario regulations.\nClient-Focused Approach|Tailored solutions built around your operational goals, lifestyle, timeline, and budget parameters.",
			'process_eyebrow'           => 'Our Construction Process',
			'process_headline'          => 'A Structured Path From Concept to Handover',
			'process_intro'             => 'Our six-stage methodology brings predictability, transparency, and technical clarity to every build.',
			'process_steps'             => "Initial Consultation|We review your site, vision, operational requirements, and preliminary scope to align on goals and feasibility.\nPlanning and Design|Coordinating architectural concepts, engineering requirements, schedules, and Ontario permitting pathways.\nProject Estimation|Detailed, transparent cost breakdowns, material specifications, and value-engineering options before work begins.\nConstruction|Disciplined site execution led by experienced project managers, qualified trades, and rigorous safety oversight.\nQuality Inspection|Comprehensive milestone walkthroughs, building systems testing, and deficiency resolution prior to occupancy.\nProject Handover|Organized closeout documentation, warranty orientation, and seamless transition into your completed space.",
			'testimonials_eyebrow'      => 'Client Voices',
			'testimonials_headline'     => 'Trusted Across Ontario Projects',
			'cta_eyebrow'               => 'Start Your Project',
			'cta_headline'              => "Let's Build Something Exceptional Together.",
			'cta_description'           => 'Speak with our construction team to discuss your upcoming residential or commercial build anywhere in Ontario.',
			'cta_button_label'          => 'Request a Consultation',
			'cta_image_id'              => 0,

			// 9. Residential Page Editable Copy
			'res_hero_eyebrow'          => 'Residential Division',
			'res_hero_headline'         => 'Custom Homes & Refined Residential Construction',
			'res_hero_desc'             => 'Thoughtfully engineered residences, architectural additions, and whole-home renovations built with precision across Ontario.',
			'res_intro_heading'         => 'Tailored Residential Building Without Compromise',
			'res_intro_body'            => 'Building or transforming a home requires trust, clear budgeting, and meticulous execution. Our residential team coordinates design integration, permitting, structural work, and fine interior finishes under one accountable framework.',
			'res_why_items'             => "Dedicated Site Supervision|Consistent daily oversight ensuring trades, materials, and schedules stay aligned.\nTransparent Cost Tracking|Clear allowances, documented change protocols, and milestone billing.\nArchitectural Precision|Respect for structural lines, custom millwork, glazing, and envelope performance.\nClean, Respectful Sites|Organized job sites designed to protect existing structures and neighboring properties.",
			'res_faqs'                  => "How do I start a custom home or renovation project?|Begin by requesting a consultation through our Contact page. We review your location, goals, preliminary drawings or ideas, and timeline to outline practical next steps.\nDo you handle permits and architectural coordination in Ontario?|Yes. We work alongside your architect or connect you with qualified Ontario design and engineering partners to manage permit submissions and municipal approvals.\nHow are residential project budgets structured?|Following initial planning and design review, we provide an itemized project estimate detailing construction phases, allowances, and projected schedules.\nWhat areas of Ontario do you serve for residential builds?|We serve residential clients across Ontario. Contact our office with your property location to confirm availability and scheduling.",

			// 10. Commercial Page Editable Copy
			'com_hero_eyebrow'          => 'Commercial Division',
			'com_hero_headline'         => 'High-Performance Commercial & Industrial Construction',
			'com_hero_desc'             => 'Disciplined general contracting, corporate interiors, retail build-outs, and commercial developments engineered for schedule and budget certainty.',
			'com_intro_heading'         => 'Commercial Delivery Built for Business Continuity',
			'com_intro_body'            => 'Commercial construction demands rigorous scheduling, code compliance, and minimal disruption. We partner with business owners, developers, landlords, and institutional teams across Ontario to deliver durable, functional commercial facilities.',
			'com_safety_heading'        => 'Safety & Quality Standards',
			'com_safety_body'           => 'Every commercial project operates under site-specific safety plans, OHSA-aligned practices, trade pre-qualification, and documented quality-assurance checkpoints from excavation through commissioning.',
			'com_safety_items'          => "Site-Specific Safety Plans|Proactive hazard assessments, toolbox talks, and strict PPE and access controls on every active site.\nOntario Building Code Compliance|Full coordination with municipal inspectors, structural engineers, and fire-life-safety requirements.\nSchedule & Critical-Path Control|Milestone tracking and procurement planning to keep tenant fit-outs and ground-up builds on target.\nQuality Assurance & Commissioning|Systematic verification of MEP systems, envelope integrity, and architectural finishes before occupancy.",
			'com_faqs'                  => "What commercial project delivery models do you offer?|We support general contracting, construction management, and coordinated design-build delivery depending on your project's scope and design readiness.\nCan you execute renovations within occupied commercial buildings?|Yes. We plan phasing, acoustic/dust containment, after-hours work when needed, and clear egress routes to protect ongoing operations.\nWhat types of commercial spaces do you construct?|Our commercial scope covers ground-up commercial buildings, corporate offices, retail storefronts, light industrial facilities, and structural building upgrades.\nHow do we request a commercial tender or budget estimate?|Use our Request a Quote form or contact our commercial estimating desk with your project location, drawings (if available), and target occupancy date.",

			// 11. About Page Editable Copy (No invented history/awards/years)
			'about_hero_eyebrow'        => 'About Us',
			'about_hero_headline'       => 'Construction Leadership Rooted in Craft & Accountability',
			'about_hero_desc'           => 'An Ontario commercial and residential construction company focused on quality execution, transparent partnerships, and enduring structures.',
			'about_story_heading'       => 'Our Story',
			'about_story_body'          => '[Editable Company Story] Use this section in WordPress Admin -> Brand & Construction -> Pages Content to share your company background, founding principles, and areas of focus across Ontario. Replace this placeholder text with your verified company history.',
			'about_mission'             => 'To deliver residential and commercial construction projects across Ontario with uncompromising craftsmanship, clear communication, and disciplined project management.',
			'about_vision'              => 'To set a lasting benchmark for reliability, architectural respect, and client trust in every community we build.',
			'about_values'              => "Integrity|Honest estimating, transparent scheduling, and doing what we commit to.\nCraftsmanship|Pride in structural quality and refined finishes that endure over time.\nSafety|Unwavering commitment to safe job sites for trades, clients, and the public.\nAccountability|Clear ownership of outcomes from pre-construction planning through handover.",
			'about_approach_heading'    => 'Construction Expertise & Our Approach',
			'about_approach_body'       => 'We bridge architectural vision and field execution. By integrating pre-construction planning, accurate estimating, vetted trade partnerships, and consistent site supervision, we reduce surprises and protect project value.',
			'about_safety_heading'      => 'Quality & Safety Commitment',
			'about_safety_body'         => 'Quality and safety are built into daily site operations—not treated as afterthoughts. Our teams enforce structured inspections, clean work environments, and documented closeout standards.',

			// 12. Contact Page Copy
			'contact_hero_eyebrow'      => 'Contact Us',
			'contact_hero_headline'     => 'Discuss Your Ontario Construction Project',
			'contact_hero_desc'         => 'Reach out to request a project consultation, commercial estimate, or custom residential quote.',
			'contact_form_heading'      => 'Request a Project Quote',
			'contact_form_intro'        => 'Share your project scope, location in Ontario, and timeline. Our team will review your details and respond promptly.',
		);
	}

	/**
	 * Retrieve merged settings.
	 */
	public static function get_all() {
		$saved    = get_option( self::OPTION_KEY, array() );
		$defaults = self::get_defaults();
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		return wp_parse_args( $saved, $defaults );
	}

	/**
	 * Retrieve a single setting value.
	 */
	public static function get( $key, $fallback = '' ) {
		$all = self::get_all();
		if ( isset( $all[ $key ] ) && '' !== $all[ $key ] ) {
			return $all[ $key ];
		}
		return $fallback;
	}

	/**
	 * Seed defaults on activation without overwriting existing custom values.
	 */
	public function seed_defaults() {
		$existing = get_option( self::OPTION_KEY, false );
		if ( false === $existing ) {
			add_option( self::OPTION_KEY, self::get_defaults() );
		}
	}

	/**
	 * Register WP Admin Menu.
	 */
	public function register_admin_menu() {
		add_menu_page(
			__( 'Brand & Construction', 'ontario-build-core' ),
			__( 'Brand & Construction', 'ontario-build-core' ),
			'manage_options',
			'ob-brand-settings',
			array( $this, 'render_admin_page' ),
			'dashicons-building',
			25
		);

		add_submenu_page(
			'ob-brand-settings',
			__( 'Brand & Site Settings', 'ontario-build-core' ),
			__( 'Brand & Site Settings', 'ontario-build-core' ),
			'manage_options',
			'ob-brand-settings',
			array( $this, 'render_admin_page' )
		);
	}

	/**
	 * Register setting group with sanitization.
	 */
	public function register_settings() {
		register_setting(
			'ob_brand_settings_group',
			self::OPTION_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_settings' ),
			)
		);
	}

	/**
	 * Enqueue media uploader and color picker in admin.
	 */
	public function enqueue_admin_assets( $hook ) {
		if ( false === strpos( $hook, 'ob-brand-settings' ) && 'post.php' !== $hook && 'post-new.php' !== $hook ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker' );
		wp_enqueue_script(
			'ob-admin-settings',
			OB_CORE_URL . 'assets/admin-settings.js',
			array( 'jquery', 'wp-color-picker' ),
			OB_CORE_VERSION,
			true
		);
		wp_enqueue_style(
			'ob-admin-settings',
			OB_CORE_URL . 'assets/admin-settings.css',
			array(),
			OB_CORE_VERSION
		);
	}

	/**
	 * Sanitize settings while preserving fields from tabs not currently submitted.
	 */
	public function sanitize_settings( $input ) {
		$current  = self::get_all();
		$defaults = self::get_defaults();

		if ( ! is_array( $input ) ) {
			return $current;
		}

		$color_keys = array( 'color_primary', 'color_secondary', 'color_accent', 'color_bg', 'color_white' );
		$id_keys    = array( 'logo_id', 'logo_light_id', 'favicon_id', 'hero_image_id', 'intro_image_id', 'res_card_image_id', 'com_card_image_id', 'cta_image_id', 'font_size_h1', 'font_size_body' );
		$url_keys   = array( 'social_linkedin', 'social_instagram', 'social_facebook', 'social_youtube', 'privacy_policy_url', 'terms_url', 'google_maps_embed_url' );
		$text_area_keys = array(
			'footer_intro', 'hero_description', 'intro_overview', 'intro_expertise', 'intro_quality',
			'res_card_desc', 'com_card_desc', 'why_items', 'process_intro', 'process_steps',
			'cta_description', 'res_hero_desc', 'res_intro_body', 'res_why_items', 'res_faqs',
			'com_hero_desc', 'com_intro_body', 'com_safety_body', 'com_safety_items', 'com_faqs',
			'about_hero_desc', 'about_story_body', 'about_mission', 'about_vision', 'about_values',
			'about_approach_body', 'about_safety_body', 'contact_hero_desc', 'contact_form_intro',
		);

		foreach ( $input as $key => $val ) {
			if ( ! array_key_exists( $key, $defaults ) ) {
				continue;
			}
			if ( in_array( $key, $color_keys, true ) ) {
				$hex = sanitize_hex_color( $val );
				$current[ $key ] = $hex ? $hex : $defaults[ $key ];
			} elseif ( in_array( $key, $id_keys, true ) ) {
				$current[ $key ] = absint( $val );
			} elseif ( in_array( $key, $url_keys, true ) ) {
				$current[ $key ] = esc_url_raw( trim( $val ) );
			} elseif ( in_array( $key, $text_area_keys, true ) ) {
				$current[ $key ] = sanitize_textarea_field( $val );
			} else {
				$current[ $key ] = sanitize_text_field( $val );
			}
		}

		// Sync logo_id with WP custom_logo and favicon_id with site_icon if updated
		if ( ! empty( $input['logo_id'] ) ) {
			set_theme_mod( 'custom_logo', absint( $input['logo_id'] ) );
		}
		if ( ! empty( $input['favicon_id'] ) ) {
			update_option( 'site_icon', absint( $input['favicon_id'] ) );
		}

		return $current;
	}

	/**
	 * Render a media picker row.
	 */
	private function render_media_field( $key, $label, $desc, $val ) {
		$id      = absint( $val );
		$preview = $id ? wp_get_attachment_image_url( $id, 'medium' ) : '';
		?>
		<tr>
			<th scope="row"><label for="ob_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
			<td>
				<div class="ob-media-picker">
					<input type="hidden" id="ob_<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( self::OPTION_KEY . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( $id ); ?>" class="ob-media-id" />
					<div class="ob-media-preview">
						<?php if ( $preview ) : ?>
							<img src="<?php echo esc_url( $preview ); ?>" alt="" />
						<?php else : ?>
							<span class="ob-media-empty"><?php esc_html_e( 'No image selected (using theme default architectural asset)', 'ontario-build-core' ); ?></span>
						<?php endif; ?>
					</div>
					<button type="button" class="button ob-upload-btn"><?php esc_html_e( 'Select / Upload Image', 'ontario-build-core' ); ?></button>
					<button type="button" class="button ob-remove-btn" <?php echo $id ? '' : 'style="display:none;"'; ?>><?php esc_html_e( 'Clear', 'ontario-build-core' ); ?></button>
				</div>
				<?php if ( $desc ) : ?><p class="description"><?php echo esc_html( $desc ); ?></p><?php endif; ?>
			</td>
		</tr>
		<?php
	}

	/**
	 * Render text/textarea/color/select helpers.
	 */
	private function render_text_field( $key, $label, $desc, $val, $type = 'text' ) {
		?>
		<tr>
			<th scope="row"><label for="ob_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
			<td>
				<input type="<?php echo esc_attr( $type ); ?>" id="ob_<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( self::OPTION_KEY . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( $val ); ?>" class="regular-text <?php echo 'color' === $type ? 'ob-color-field' : ''; ?>" />
				<?php if ( $desc ) : ?><p class="description"><?php echo esc_html( $desc ); ?></p><?php endif; ?>
			</td>
		</tr>
		<?php
	}

	private function render_textarea_field( $key, $label, $desc, $val, $rows = 4 ) {
		?>
		<tr>
			<th scope="row"><label for="ob_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
			<td>
				<textarea id="ob_<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( self::OPTION_KEY . '[' . $key . ']' ); ?>" rows="<?php echo esc_attr( $rows ); ?>" class="large-text"><?php echo esc_textarea( $val ); ?></textarea>
				<?php if ( $desc ) : ?><p class="description"><?php echo esc_html( $desc ); ?></p><?php endif; ?>
			</td>
		</tr>
		<?php
	}

	/**
	 * Render the centralized Brand & Site Settings Admin Page.
	 */
	public function render_admin_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$active_tab = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'identity';
		$settings   = self::get_all();
		$tabs       = array(
			'identity'   => __( 'Brand & Contact', 'ontario-build-core' ),
			'appearance' => __( 'Colors & Typography', 'ontario-build-core' ),
			'home'       => __( 'Homepage Sections', 'ontario-build-core' ),
			'pages'      => __( 'Division & Page Copy', 'ontario-build-core' ),
			'setup'      => __( 'Setup & Sample Content', 'ontario-build-core' ),
		);
		?>
		<div class="wrap ob-admin-wrap">
			<h1><?php esc_html_e( 'Brand & Construction Settings', 'ontario-build-core' ); ?></h1>
			<p class="ob-admin-subtitle"><?php esc_html_e( 'Centralized branding, contact details, colors, typography, and editable page sections. Changes apply across the entire website immediately.', 'ontario-build-core' ); ?></p>

			<nav class="nav-tab-wrapper">
				<?php foreach ( $tabs as $slug => $title ) : ?>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=ob-brand-settings&tab=' . $slug ) ); ?>" class="nav-tab <?php echo $active_tab === $slug ? 'nav-tab-active' : ''; ?>">
						<?php echo esc_html( $title ); ?>
					</a>
				<?php endforeach; ?>
			</nav>

			<?php if ( 'setup' === $active_tab ) : ?>
				<div class="ob-admin-card">
					<h2><?php esc_html_e( 'Starter Pages, Navigation & Sample Content Installer', 'ontario-build-core' ); ?></h2>
					<p><?php esc_html_e( 'Click below to create or repair the required pages (Home, Residential, Commercial, Projects, About, Contact, Privacy Policy, Terms), assign the Primary Menu in exact order, and populate clearly-labeled sample services, demonstration projects, sample testimonials, and team placeholders.', 'ontario-build-core' ); ?></p>
					<?php if ( isset( $_GET['ob_installed'] ) ) : ?>
						<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Starter pages, navigation menu, and clearly-labeled sample content have been installed!', 'ontario-build-core' ); ?></p></div>
					<?php endif; ?>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="ob_run_demo_installer" />
						<?php wp_nonce_field( 'ob_demo_install_nonce', 'ob_nonce' ); ?>
						<?php submit_button( __( 'Install / Refresh Starter Pages & Sample Content', 'ontario-build-core' ), 'primary' ); ?>
					</form>
					<hr />
					<h3><?php esc_html_e( 'Quick Links to Edit Content', 'ontario-build-core' ); ?></h3>
					<ul class="ob-quick-links">
						<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=ob_project' ) ); ?>"><?php esc_html_e( 'Manage Projects (Portfolio & Galleries)', 'ontario-build-core' ); ?></a></li>
						<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=ob_service' ) ); ?>"><?php esc_html_e( 'Manage Services (Residential & Commercial)', 'ontario-build-core' ); ?></a></li>
						<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=ob_testimonial' ) ); ?>"><?php esc_html_e( 'Manage Testimonials', 'ontario-build-core' ); ?></a></li>
						<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=ob_team' ) ); ?>"><?php esc_html_e( 'Manage Team Members', 'ontario-build-core' ); ?></a></li>
						<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=ob_inquiry' ) ); ?>"><?php esc_html_e( 'View Submitted Quote Inquiries', 'ontario-build-core' ); ?></a></li>
						<li><a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><?php esc_html_e( 'Open Live WordPress Customizer', 'ontario-build-core' ); ?></a></li>
					</ul>
				</div>
			<?php else : ?>
				<form method="post" action="options.php" class="ob-admin-form">
					<?php settings_fields( 'ob_brand_settings_group' ); ?>
					<table class="form-table" role="presentation">
						<?php
						if ( 'identity' === $active_tab ) {
							$this->render_text_field( 'company_name', __( 'Company Name', 'ontario-build-core' ), __( 'Displayed across header, hero watermark, footer, and emails.', 'ontario-build-core' ), $settings['company_name'] );
							$this->render_text_field( 'company_tagline', __( 'Company Tagline', 'ontario-build-core' ), '', $settings['company_tagline'] );
							$this->render_media_field( 'logo_id', __( 'Company Logo (Dark / Standard)', 'ontario-build-core' ), __( 'Used on light scrolled header and light backgrounds.', 'ontario-build-core' ), $settings['logo_id'] );
							$this->render_media_field( 'logo_light_id', __( 'Company Logo (Light / Inverted)', 'ontario-build-core' ), __( 'Optional light/white logo for the dark hero overlay header and dark footer.', 'ontario-build-core' ), $settings['logo_light_id'] );
							$this->render_media_field( 'favicon_id', __( 'Favicon / Site Icon', 'ontario-build-core' ), __( 'Recommended 512x512 PNG.', 'ontario-build-core' ), $settings['favicon_id'] );
							$this->render_text_field( 'website_url', __( 'Website URL', 'ontario-build-core' ), '', $settings['website_url'] );
							$this->render_text_field( 'phone', __( 'Phone Number', 'ontario-build-core' ), '', $settings['phone'] );
							$this->render_text_field( 'email', __( 'Business Email', 'ontario-build-core' ), __( 'Contact & Quote form inquiries will be sent to this email address.', 'ontario-build-core' ), $settings['email'] );
							$this->render_text_field( 'office_address', __( 'Office Address', 'ontario-build-core' ), '', $settings['office_address'] );
							$this->render_text_field( 'service_area', __( 'Service Area', 'ontario-build-core' ), '', $settings['service_area'] );
							$this->render_text_field( 'business_hours', __( 'Business Hours', 'ontario-build-core' ), '', $settings['business_hours'] );
							$this->render_text_field( 'google_maps_query', __( 'Google Maps Location Query', 'ontario-build-core' ), __( 'Address or city in Ontario (e.g., "100 King St W, Toronto, ON") used to render the embedded map on the Contact page.', 'ontario-build-core' ), $settings['google_maps_query'] );
							$this->render_text_field( 'google_maps_embed_url', __( 'Custom Google Maps Embed URL (Optional)', 'ontario-build-core' ), __( 'Paste a Google Maps iframe src URL to override the automatic query map.', 'ontario-build-core' ), $settings['google_maps_embed_url'], 'url' );
							$this->render_text_field( 'social_linkedin', __( 'LinkedIn URL', 'ontario-build-core' ), '', $settings['social_linkedin'], 'url' );
							$this->render_text_field( 'social_instagram', __( 'Instagram URL', 'ontario-build-core' ), '', $settings['social_instagram'], 'url' );
							$this->render_text_field( 'social_facebook', __( 'Facebook URL', 'ontario-build-core' ), '', $settings['social_facebook'], 'url' );
							$this->render_text_field( 'social_youtube', __( 'YouTube URL', 'ontario-build-core' ), '', $settings['social_youtube'], 'url' );
							$this->render_text_field( 'header_cta_label', __( 'Header CTA Button Label', 'ontario-build-core' ), '', $settings['header_cta_label'] );
							$this->render_textarea_field( 'footer_intro', __( 'Footer Company Introduction', 'ontario-build-core' ), '', $settings['footer_intro'], 3 );
							$this->render_text_field( 'footer_copyright', __( 'Footer Copyright Text', 'ontario-build-core' ), __( 'Use {year} for automatic current year.', 'ontario-build-core' ), $settings['footer_copyright'] );
							$this->render_text_field( 'privacy_policy_url', __( 'Privacy Policy URL (Optional)', 'ontario-build-core' ), __( 'Leave blank to automatically link to the WordPress Privacy Policy page.', 'ontario-build-core' ), $settings['privacy_policy_url'], 'url' );
							$this->render_text_field( 'terms_url', __( 'Terms & Conditions URL (Optional)', 'ontario-build-core' ), __( 'Leave blank to automatically link to the Terms & Conditions page.', 'ontario-build-core' ), $settings['terms_url'], 'url' );
						} elseif ( 'appearance' === $active_tab ) {
							$this->render_text_field( 'color_primary', __( 'Primary Color', 'ontario-build-core' ), __( 'Default: #17232D (Deep Architectural Slate)', 'ontario-build-core' ), $settings['color_primary'], 'color' );
							$this->render_text_field( 'color_secondary', __( 'Secondary Color', 'ontario-build-core' ), __( 'Default: #293943', 'ontario-build-core' ), $settings['color_secondary'], 'color' );
							$this->render_text_field( 'color_accent', __( 'Accent Color', 'ontario-build-core' ), __( 'Default: #B69A68 (Warm Architectural Brass/Gold)', 'ontario-build-core' ), $settings['color_accent'], 'color' );
							$this->render_text_field( 'color_bg', __( 'Background Color', 'ontario-build-core' ), __( 'Default: #F5F5F1 (Warm Alabaster Stone)', 'ontario-build-core' ), $settings['color_bg'], 'color' );
							$this->render_text_field( 'color_white', __( 'White / Card Surface Color', 'ontario-build-core' ), __( 'Default: #FFFFFF', 'ontario-build-core' ), $settings['color_white'], 'color' );
							?>
							<tr>
								<th scope="row"><label for="ob_font_heading"><?php esc_html_e( 'Heading Font', 'ontario-build-core' ); ?></label></th>
								<td>
									<select id="ob_font_heading" name="<?php echo esc_attr( self::OPTION_KEY . '[font_heading]' ); ?>">
										<?php foreach ( array( 'Manrope', 'Montserrat', 'Plus Jakarta Sans', 'DM Sans', 'Syne' ) as $font ) : ?>
											<option value="<?php echo esc_attr( $font ); ?>" <?php selected( $settings['font_heading'], $font ); ?>><?php echo esc_html( $font ); ?></option>
										<?php endforeach; ?>
									</select>
								</td>
							</tr>
							<tr>
								<th scope="row"><label for="ob_font_body"><?php esc_html_e( 'Body Font', 'ontario-build-core' ); ?></label></th>
								<td>
									<select id="ob_font_body" name="<?php echo esc_attr( self::OPTION_KEY . '[font_body]' ); ?>">
										<?php foreach ( array( 'Inter', 'DM Sans', 'Work Sans', 'Plus Jakarta Sans' ) as $font ) : ?>
											<option value="<?php echo esc_attr( $font ); ?>" <?php selected( $settings['font_body'], $font ); ?>><?php echo esc_html( $font ); ?></option>
										<?php endforeach; ?>
									</select>
								</td>
							</tr>
							<?php
							$this->render_text_field( 'font_size_h1', __( 'Desktop Hero H1 Size (px)', 'ontario-build-core' ), __( 'Default: 56', 'ontario-build-core' ), $settings['font_size_h1'], 'number' );
							$this->render_text_field( 'font_size_body', __( 'Base Body Font Size (px)', 'ontario-build-core' ), __( 'Default: 16', 'ontario-build-core' ), $settings['font_size_body'], 'number' );
						} elseif ( 'home' === $active_tab ) {
							$this->render_text_field( 'hero_eyebrow', __( 'Hero Eyebrow Badge', 'ontario-build-core' ), '', $settings['hero_eyebrow'] );
							$this->render_text_field( 'hero_headline', __( 'Hero Headline', 'ontario-build-core' ), '', $settings['hero_headline'] );
							$this->render_textarea_field( 'hero_description', __( 'Hero Description', 'ontario-build-core' ), '', $settings['hero_description'], 3 );
							$this->render_text_field( 'hero_cta_primary', __( 'Hero Primary CTA', 'ontario-build-core' ), '', $settings['hero_cta_primary'] );
							$this->render_text_field( 'hero_cta_secondary', __( 'Hero Secondary CTA', 'ontario-build-core' ), '', $settings['hero_cta_secondary'] );
							$this->render_media_field( 'hero_image_id', __( 'Hero Background Image', 'ontario-build-core' ), '', $settings['hero_image_id'] );

							$this->render_text_field( 'intro_eyebrow', __( 'Intro Eyebrow', 'ontario-build-core' ), '', $settings['intro_eyebrow'] );
							$this->render_text_field( 'intro_headline', __( 'Intro Headline', 'ontario-build-core' ), '', $settings['intro_headline'] );
							$this->render_textarea_field( 'intro_overview', __( 'Intro Overview', 'ontario-build-core' ), '', $settings['intro_overview'], 3 );
							$this->render_textarea_field( 'intro_expertise', __( 'Intro Construction Expertise', 'ontario-build-core' ), '', $settings['intro_expertise'], 2 );
							$this->render_textarea_field( 'intro_quality', __( 'Intro Quality Commitment', 'ontario-build-core' ), '', $settings['intro_quality'], 2 );
							$this->render_text_field( 'intro_cta_label', __( 'Intro CTA Label', 'ontario-build-core' ), '', $settings['intro_cta_label'] );
							$this->render_media_field( 'intro_image_id', __( 'Intro Center Portrait Image', 'ontario-build-core' ), '', $settings['intro_image_id'] );

							$this->render_text_field( 'services_eyebrow', __( 'Services Eyebrow', 'ontario-build-core' ), '', $settings['services_eyebrow'] );
							$this->render_text_field( 'services_headline', __( 'Services Headline', 'ontario-build-core' ), '', $settings['services_headline'] );
							$this->render_text_field( 'res_card_title', __( 'Residential Card Title', 'ontario-build-core' ), '', $settings['res_card_title'] );
							$this->render_textarea_field( 'res_card_desc', __( 'Residential Card Description', 'ontario-build-core' ), '', $settings['res_card_desc'], 2 );
							$this->render_media_field( 'res_card_image_id', __( 'Residential Card Image', 'ontario-build-core' ), '', $settings['res_card_image_id'] );
							$this->render_text_field( 'com_card_title', __( 'Commercial Card Title', 'ontario-build-core' ), '', $settings['com_card_title'] );
							$this->render_textarea_field( 'com_card_desc', __( 'Commercial Card Description', 'ontario-build-core' ), '', $settings['com_card_desc'], 2 );
							$this->render_media_field( 'com_card_image_id', __( 'Commercial Card Image', 'ontario-build-core' ), '', $settings['com_card_image_id'] );

							$this->render_text_field( 'projects_eyebrow', __( 'Featured Projects Eyebrow', 'ontario-build-core' ), '', $settings['projects_eyebrow'] );
							$this->render_text_field( 'projects_headline', __( 'Featured Projects Headline', 'ontario-build-core' ), '', $settings['projects_headline'] );

							$this->render_text_field( 'why_eyebrow', __( 'Why Choose Us Eyebrow', 'ontario-build-core' ), '', $settings['why_eyebrow'] );
							$this->render_text_field( 'why_headline', __( 'Why Choose Us Headline', 'ontario-build-core' ), '', $settings['why_headline'] );
							$this->render_textarea_field( 'why_items', __( 'Why Choose Us Items (one per line: Title|Description)', 'ontario-build-core' ), '', $settings['why_items'], 6 );

							$this->render_text_field( 'process_eyebrow', __( 'Process Eyebrow', 'ontario-build-core' ), '', $settings['process_eyebrow'] );
							$this->render_text_field( 'process_headline', __( 'Process Headline', 'ontario-build-core' ), '', $settings['process_headline'] );
							$this->render_textarea_field( 'process_intro', __( 'Process Intro Copy', 'ontario-build-core' ), '', $settings['process_intro'], 2 );
							$this->render_textarea_field( 'process_steps', __( '6 Construction Process Steps (one per line: Title|Description)', 'ontario-build-core' ), '', $settings['process_steps'], 6 );

							$this->render_text_field( 'testimonials_eyebrow', __( 'Testimonials Eyebrow', 'ontario-build-core' ), '', $settings['testimonials_eyebrow'] );
							$this->render_text_field( 'testimonials_headline', __( 'Testimonials Headline', 'ontario-build-core' ), '', $settings['testimonials_headline'] );

							$this->render_text_field( 'cta_eyebrow', __( 'Bottom CTA Eyebrow', 'ontario-build-core' ), '', $settings['cta_eyebrow'] );
							$this->render_text_field( 'cta_headline', __( 'Bottom CTA Headline', 'ontario-build-core' ), '', $settings['cta_headline'] );
							$this->render_textarea_field( 'cta_description', __( 'Bottom CTA Description', 'ontario-build-core' ), '', $settings['cta_description'], 2 );
							$this->render_text_field( 'cta_button_label', __( 'Bottom CTA Button Label', 'ontario-build-core' ), '', $settings['cta_button_label'] );
							$this->render_media_field( 'cta_image_id', __( 'Bottom CTA Background Image', 'ontario-build-core' ), '', $settings['cta_image_id'] );
						} elseif ( 'pages' === $active_tab ) {
							$this->render_text_field( 'res_hero_headline', __( 'Residential Hero Headline', 'ontario-build-core' ), '', $settings['res_hero_headline'] );
							$this->render_textarea_field( 'res_hero_desc', __( 'Residential Hero Description', 'ontario-build-core' ), '', $settings['res_hero_desc'], 2 );
							$this->render_text_field( 'res_intro_heading', __( 'Residential Intro Heading', 'ontario-build-core' ), '', $settings['res_intro_heading'] );
							$this->render_textarea_field( 'res_intro_body', __( 'Residential Intro Body', 'ontario-build-core' ), '', $settings['res_intro_body'], 3 );
							$this->render_textarea_field( 'res_why_items', __( 'Why Choose Residential (Title|Description per line)', 'ontario-build-core' ), '', $settings['res_why_items'], 4 );
							$this->render_textarea_field( 'res_faqs', __( 'Residential FAQs (Question|Answer per line)', 'ontario-build-core' ), '', $settings['res_faqs'], 5 );

							$this->render_text_field( 'com_hero_headline', __( 'Commercial Hero Headline', 'ontario-build-core' ), '', $settings['com_hero_headline'] );
							$this->render_textarea_field( 'com_hero_desc', __( 'Commercial Hero Description', 'ontario-build-core' ), '', $settings['com_hero_desc'], 2 );
							$this->render_text_field( 'com_intro_heading', __( 'Commercial Intro Heading', 'ontario-build-core' ), '', $settings['com_intro_heading'] );
							$this->render_textarea_field( 'com_intro_body', __( 'Commercial Intro Body', 'ontario-build-core' ), '', $settings['com_intro_body'], 3 );
							$this->render_text_field( 'com_safety_heading', __( 'Commercial Safety Heading', 'ontario-build-core' ), '', $settings['com_safety_heading'] );
							$this->render_textarea_field( 'com_safety_body', __( 'Commercial Safety Intro', 'ontario-build-core' ), '', $settings['com_safety_body'], 2 );
							$this->render_textarea_field( 'com_safety_items', __( 'Commercial Safety Standards (Title|Description per line)', 'ontario-build-core' ), '', $settings['com_safety_items'], 4 );
							$this->render_textarea_field( 'com_faqs', __( 'Commercial FAQs (Question|Answer per line)', 'ontario-build-core' ), '', $settings['com_faqs'], 5 );

							$this->render_text_field( 'about_hero_headline', __( 'About Hero Headline', 'ontario-build-core' ), '', $settings['about_hero_headline'] );
							$this->render_textarea_field( 'about_hero_desc', __( 'About Hero Description', 'ontario-build-core' ), '', $settings['about_hero_desc'], 2 );
							$this->render_text_field( 'about_story_heading', __( 'About Story Heading', 'ontario-build-core' ), '', $settings['about_story_heading'] );
							$this->render_textarea_field( 'about_story_body', __( 'About Our Story', 'ontario-build-core' ), '', $settings['about_story_body'], 3 );
							$this->render_textarea_field( 'about_mission', __( 'Our Mission', 'ontario-build-core' ), '', $settings['about_mission'], 2 );
							$this->render_textarea_field( 'about_vision', __( 'Our Vision', 'ontario-build-core' ), '', $settings['about_vision'], 2 );
							$this->render_textarea_field( 'about_values', __( 'Our Values (Title|Description per line)', 'ontario-build-core' ), '', $settings['about_values'], 4 );
							$this->render_text_field( 'about_approach_heading', __( 'About Approach Heading', 'ontario-build-core' ), '', $settings['about_approach_heading'] );
							$this->render_textarea_field( 'about_approach_body', __( 'About Approach Body', 'ontario-build-core' ), '', $settings['about_approach_body'], 3 );
							$this->render_text_field( 'about_safety_heading', __( 'About Safety Heading', 'ontario-build-core' ), '', $settings['about_safety_heading'] );
							$this->render_textarea_field( 'about_safety_body', __( 'About Safety Body', 'ontario-build-core' ), '', $settings['about_safety_body'], 3 );

							$this->render_text_field( 'contact_hero_headline', __( 'Contact Hero Headline', 'ontario-build-core' ), '', $settings['contact_hero_headline'] );
							$this->render_textarea_field( 'contact_hero_desc', __( 'Contact Hero Description', 'ontario-build-core' ), '', $settings['contact_hero_desc'], 2 );
							$this->render_text_field( 'contact_form_heading', __( 'Contact Form Heading', 'ontario-build-core' ), '', $settings['contact_form_heading'] );
							$this->render_textarea_field( 'contact_form_intro', __( 'Contact Form Intro', 'ontario-build-core' ), '', $settings['contact_form_intro'], 2 );
						}
						?>
					</table>
					<?php submit_button( __( 'Save Brand & Site Settings', 'ontario-build-core' ) ); ?>
				</form>
			<?php endif; ?>
		</div>
		<?php
	}
}
