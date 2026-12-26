<?php
/**
 * Starter Pages, Navigation Menu & Clearly-Labeled Sample Content Installer.
 *
 * Automatically creates required WordPress pages, assigns templates, creates
 * the Primary Navigation menu in exact order (Home, Residential, Commercial,
 * Projects, About, Contact), and seeds clearly-labeled demonstration content.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class OB_Demo_Installer {

	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'admin_post_ob_run_demo_installer', array( $this, 'handle_manual_install' ) );
	}

	/**
	 * Install starter site if not yet initialized.
	 */
	public function maybe_install_starter_site() {
		if ( ! get_option( 'ob_starter_installed' ) ) {
			$this->install_all();
			update_option( 'ob_starter_installed', '1' );
		}
	}

	/**
	 * Handle admin manual install button.
	 */
	public function handle_manual_install() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized.', 'ontario-build-core' ) );
		}
		check_admin_referer( 'ob_demo_install_nonce', 'ob_nonce' );
		$this->install_all();
		update_option( 'ob_starter_installed', '1' );
		wp_safe_redirect( admin_url( 'admin.php?page=ob-brand-settings&tab=setup&ob_installed=1' ) );
		exit;
	}

	/**
	 * Create pages, menu, taxonomies, and clearly-labeled sample posts.
	 */
	public function install_all() {
		$pages = array(
			'home'       => array( 'title' => 'Home', 'template' => '' ),
			'residential'=> array( 'title' => 'Residential', 'template' => 'page-residential.php' ),
			'commercial' => array( 'title' => 'Commercial', 'template' => 'page-commercial.php' ),
			'projects'   => array( 'title' => 'Projects', 'template' => 'page-projects.php' ),
			'about'      => array( 'title' => 'About', 'template' => 'page-about.php' ),
			'contact'    => array( 'title' => 'Contact', 'template' => 'page-contact.php' ),
			'privacy-policy'       => array( 'title' => 'Privacy Policy', 'template' => '' ),
			'terms-and-conditions' => array( 'title' => 'Terms and Conditions', 'template' => '' ),
		);

		$page_ids = array();
		foreach ( $pages as $slug => $cfg ) {
			$existing = get_page_by_path( $slug );
			if ( $existing ) {
				$page_id = $existing->ID;
			} else {
				$content = '';
				if ( 'privacy-policy' === $slug ) {
					$content = '<p>Placeholder Privacy Policy page. Please update this content in WordPress Pages to reflect your company privacy practices under Canadian PIPEDA and Ontario standards.</p>';
				} elseif ( 'terms-and-conditions' === $slug ) {
					$content = '<p>Placeholder Terms and Conditions page. Please update this content in WordPress Pages with your legal terms.</p>';
				}
				$page_id = wp_insert_post(
					array(
						'post_type'    => 'page',
						'post_title'   => $cfg['title'],
						'post_name'    => $slug,
						'post_status'  => 'publish',
						'post_content' => $content,
					)
				);
			}
			if ( $page_id && ! is_wp_error( $page_id ) ) {
				if ( ! empty( $cfg['template'] ) ) {
					update_post_meta( $page_id, '_wp_page_template', $cfg['template'] );
				}
				$page_ids[ $slug ] = $page_id;
			}
		}

		// Set static front page.
		if ( ! empty( $page_ids['home'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $page_ids['home'] );
		}

		// Create & assign Primary Menu in exact required order.
		$menu_name = 'Primary Navigation';
		$menu_obj  = wp_get_nav_menu_object( $menu_name );
		if ( ! $menu_obj ) {
			$menu_id = wp_create_nav_menu( $menu_name );
			if ( ! is_wp_error( $menu_id ) ) {
				$ordered_slugs = array( 'home', 'residential', 'commercial', 'projects', 'about', 'contact' );
				foreach ( $ordered_slugs as $pos => $slug ) {
					if ( ! empty( $page_ids[ $slug ] ) ) {
						wp_update_nav_menu_item(
							$menu_id,
							0,
							array(
								'menu-item-title'     => $pages[ $slug ]['title'],
								'menu-item-object-id' => $page_ids[ $slug ],
								'menu-item-object'    => 'page',
								'menu-item-type'      => 'post_type',
								'menu-item-status'    => 'publish',
								'menu-item-position'  => $pos + 1,
							)
						);
					}
				}
				$locations            = get_theme_mod( 'nav_menu_locations', array() );
				$locations['primary'] = $menu_id;
				set_theme_mod( 'nav_menu_locations', $locations );
			}
		}

		// Seed Taxonomies.
		$project_cats = array( 'Residential', 'Commercial', 'Renovations', 'New Construction' );
		foreach ( $project_cats as $cat ) {
			if ( ! term_exists( $cat, 'ob_project_category' ) ) {
				wp_insert_term( $cat, 'ob_project_category' );
			}
		}

		$service_divs = array( 'Residential', 'Commercial' );
		foreach ( $service_divs as $div ) {
			if ( ! term_exists( $div, 'ob_service_division' ) ) {
				wp_insert_term( $div, 'ob_service_division' );
			}
		}

		// Seed Services if none exist.
		if ( 0 === (int) wp_count_posts( 'ob_service' )->publish ) {
			$this->seed_services();
		}

		// Seed Demonstration Projects if none exist.
		if ( 0 === (int) wp_count_posts( 'ob_project' )->publish ) {
			$this->seed_projects();
		}

		// Seed Sample Testimonials if none exist.
		if ( 0 === (int) wp_count_posts( 'ob_testimonial' )->publish ) {
			$this->seed_testimonials();
		}

		// Seed Editable Team Placeholders if none exist.
		if ( 0 === (int) wp_count_posts( 'ob_team' )->publish ) {
			$this->seed_team();
		}
	}

	private function seed_services() {
		$services = array(
			// Residential
			array(
				'title'      => 'Custom Home Construction',
				'division'   => 'Residential',
				'order'      => 1,
				'image'      => 'residential-custom-home.jpg',
				'excerpt'    => 'Ground-up architectural residences tailored to your lot, lifestyle, and Ontario building standards.',
				'highlights' => "Lot feasibility & pre-construction planning\nArchitectural & structural coordination\nHigh-efficiency building envelopes\nCustom millwork & luxury interior finishing",
			),
			array(
				'title'      => 'Home Renovations',
				'division'   => 'Residential',
				'order'      => 2,
				'image'      => 'project-addition.jpg',
				'excerpt'    => 'Comprehensive structural and interior transformations that modernize layout, light, and long-term value.',
				'highlights' => "Whole-home structural remodeling\nOpen-concept beam & load-bearing retrofits\nKitchens, primary suites & custom cabinetry\nMechanical, electrical & insulation upgrades",
			),
			array(
				'title'      => 'Home Additions',
				'division'   => 'Residential',
				'order'      => 3,
				'image'      => 'project-addition.jpg',
				'excerpt'    => 'Seamless second-storey, rear, and architectural glass-and-timber additions integrated with existing homes.',
				'highlights' => "Foundation underpinning & tie-ins\nSecond-storey & rear structural expansions\nExterior cladding & roofline integration\nPermit & committee of adjustment coordination",
			),
			array(
				'title'      => 'Interior and Exterior Construction',
				'division'   => 'Residential',
				'order'      => 4,
				'image'      => 'hero-architecture.jpg',
				'excerpt'    => 'Complete architectural finishes inside and out—from natural stone facades and cedar soffits to custom interiors.',
				'highlights' => "Natural stone, brick & architectural siding\nCustom glazing, decks & outdoor living structures\nArchitectural millwork, flooring & ceilings\nCoordinated lighting & finish carpentry",
			),
			// Commercial
			array(
				'title'      => 'Commercial Building Construction',
				'division'   => 'Commercial',
				'order'      => 5,
				'image'      => 'commercial-building.jpg',
				'excerpt'    => 'Turnkey ground-up commercial developments built for structural durability, code compliance, and asset value.',
				'highlights' => "Site servicing, foundations & structural steel\nPrecast, masonry & curtain-wall envelopes\nBase-building MEP commissioning\nStrict schedule & budget governance",
			),
			array(
				'title'      => 'Office and Corporate Construction',
				'division'   => 'Commercial',
				'order'      => 6,
				'image'      => 'hero-architecture.jpg',
				'excerpt'    => 'Modern corporate headquarters, collaborative offices, and executive suites engineered for productivity.',
				'highlights' => "Tenant improvements & turnkey fit-outs\nAcoustic glazing & boardroom environments\nData, lighting & HVAC integration\nPhased delivery minimizing downtime",
			),
			array(
				'title'      => 'Retail and Commercial Spaces',
				'division'   => 'Commercial',
				'order'      => 7,
				'image'      => 'commercial-building.jpg',
				'excerpt'    => 'High-impact flagship retail stores, showrooms, hospitality venues, and mixed-use commercial spaces.',
				'highlights' => "Custom storefront & facade glazing\nBrand-aligned architectural millwork\nCode-compliant accessibility & egress\nFast-track opening coordination",
			),
			array(
				'title'      => 'Industrial Construction',
				'division'   => 'Commercial',
				'order'      => 8,
				'image'      => 'project-industrial.jpg',
				'excerpt'    => 'Functional warehouse, logistics, light-manufacturing, and flex-industrial buildings across Ontario.',
				'highlights' => "High-bay steel & precast concrete construction\nLoading docks, heavy slabs & yard paving\nIntegrated office & administrative wings\nSafety-first industrial site execution",
			),
			array(
				'title'      => 'Building Renovations',
				'division'   => 'Commercial',
				'order'      => 9,
				'image'      => 'project-addition.jpg',
				'excerpt'    => 'Capital improvements, facade modernizations, lobby upgrades, and adaptive reuse for commercial properties.',
				'highlights' => "Occupied-building phased construction\nEnvelope & lobby modernization\nAccessibility & life-safety retrofits\nEnergy performance upgrades",
			),
			array(
				'title'      => 'Project Planning and Management',
				'division'   => 'Commercial',
				'order'      => 10,
				'image'      => 'process-planning.jpg',
				'excerpt'    => 'Pre-construction budgeting, value engineering, permitting, and dedicated construction management.',
				'highlights' => "Detailed quantity takeoffs & cost estimating\nCritical-path scheduling & procurement\nTrade tendering & contract administration\nTransparent weekly owner reporting",
			),
		);

		foreach ( $services as $item ) {
			$pid = wp_insert_post(
				array(
					'post_type'    => 'ob_service',
					'post_title'   => $item['title'],
					'post_content' => $item['excerpt'],
					'post_excerpt' => $item['excerpt'],
					'post_status'  => 'publish',
					'menu_order'   => $item['order'],
				)
			);
			if ( $pid && ! is_wp_error( $pid ) ) {
				wp_set_object_terms( $pid, $item['division'], 'ob_service_division' );
				update_post_meta( $pid, '_ob_cta_label', 'Request a Quote' );
				update_post_meta( $pid, '_ob_highlights', $item['highlights'] );
				update_post_meta( $pid, '_ob_fallback_image', $item['image'] );
			}
		}
	}

	private function seed_projects() {
		$projects = array(
			array(
				'title'    => 'Sample Demonstration: Modern Timber & Steel Residence',
				'cats'     => array( 'Residential', 'New Construction' ),
				'location' => 'Oakville, Ontario',
				'status'   => 'Sample Demonstration',
				'size'     => '4,800 sq. ft. (Sample)',
				'timeline' => 'Editable Timeline',
				'delivery' => 'Design-Build',
				'featured' => '1',
				'image'    => 'residential-custom-home.jpg',
				'excerpt'  => 'Demonstration project showcasing custom residential construction with natural stone, architectural glazing, and cedar soffits.',
				'scope'    => "Full site excavation and poured concrete foundation\nStructural steel and engineered timber framing\nTriple-glazed curtain wall and cedar soffit envelope\nCustom architectural millwork and hydronic heating",
			),
			array(
				'title'    => 'Sample Demonstration: Mid-Rise Commercial Office & Retail Plaza',
				'cats'     => array( 'Commercial', 'New Construction' ),
				'location' => 'Toronto, Ontario',
				'status'   => 'Sample Demonstration',
				'size'     => '32,000 sq. ft. (Sample)',
				'timeline' => 'Editable Timeline',
				'delivery' => 'General Contracting',
				'featured' => '1',
				'image'    => 'commercial-building.jpg',
				'excerpt'  => 'Demonstration project illustrating a contemporary limestone and steel commercial development for office and ground-floor retail tenants.',
				'scope'    => "Deep foundation and structural steel superstructure\nArchitectural limestone cladding and high-efficiency curtain wall\nBase-building mechanical, electrical, and life-safety systems\nHardscaped pedestrian plaza and accessible main lobby",
			),
			array(
				'title'    => 'Sample Demonstration: Architectural Glass & Brick Home Addition',
				'cats'     => array( 'Residential', 'Renovations' ),
				'location' => 'Ottawa, Ontario',
				'status'   => 'Sample Demonstration',
				'size'     => '1,950 sq. ft. Addition (Sample)',
				'timeline' => 'Editable Timeline',
				'delivery' => 'Construction Management',
				'featured' => '1',
				'image'    => 'project-addition.jpg',
				'excerpt'  => 'Demonstration project showing a two-storey contemporary glass and timber expansion seamlessly tied into a classic Ontario brick home.',
				'scope'    => "Structural underpinning and heritage-sensitive masonry tie-in\nCantilevered steel framing for expansive rear glazing\nFull interior kitchen, family room, and primary suite remodel\nExterior terrace and architectural site lighting",
			),
			array(
				'title'    => 'Sample Demonstration: Precast Industrial & Logistics Facility',
				'cats'     => array( 'Commercial', 'New Construction' ),
				'location' => 'Mississauga, Ontario',
				'status'   => 'Sample Demonstration',
				'size'     => '65,000 sq. ft. (Sample)',
				'timeline' => 'Editable Timeline',
				'delivery' => 'Design-Build',
				'featured' => '1',
				'image'    => 'project-industrial.jpg',
				'excerpt'  => 'Demonstration project illustrating a clean precast concrete industrial facility paired with an integrated glass corporate office wing.',
				'scope'    => "Site grading, stormwater management, and heavy-duty paving\nInsulated architectural precast panels and long-span steel roof\nMulti-bay loading docks and high-tolerance warehouse slab\nTwo-storey glazed administrative office build-out",
			),
			array(
				'title'    => 'Sample Demonstration: Mixed-Use Architectural Retrofit',
				'cats'     => array( 'Commercial', 'Renovations' ),
				'location' => 'Hamilton, Ontario',
				'status'   => 'Sample Demonstration',
				'size'     => '18,500 sq. ft. (Sample)',
				'timeline' => 'Editable Timeline',
				'delivery' => 'General Contracting',
				'featured' => '0',
				'image'    => 'hero-architecture.jpg',
				'excerpt'  => 'Demonstration project depicting comprehensive structural modernization, facade glazing upgrade, and interior commercial fit-out.',
				'scope'    => "Structural reinforcement and seismic/code compliance upgrades\nNew dark-anodized curtain wall and warm interior lighting\nTurnkey commercial suite partitioning and MEP distribution\nPhased site logistics in an active urban corridor",
			),
			array(
				'title'    => 'Sample Demonstration: Pre-Construction & Interior Fit-Out',
				'cats'     => array( 'Residential', 'Renovations' ),
				'location' => 'London, Ontario',
				'status'   => 'Sample Demonstration',
				'size'     => '3,100 sq. ft. (Sample)',
				'timeline' => 'Editable Timeline',
				'delivery' => 'Construction Management',
				'featured' => '0',
				'image'    => 'process-planning.jpg',
				'excerpt'  => 'Demonstration project highlighting detailed architectural material coordination, structural reconfiguration, and custom interior finishing.',
				'scope'    => "Architectural blueprint coordination and value engineering\nLoad-bearing wall removal with concealed flush steel beams\nCustom white oak millwork and natural stone surfaces\nComprehensive commissioning and final handover inspection",
			),
		);

		foreach ( $projects as $idx => $p ) {
			$pid = wp_insert_post(
				array(
					'post_type'    => 'ob_project',
					'post_title'   => $p['title'],
					'post_content' => $p['excerpt'] . "\n\n[Note: This is a clearly labeled demonstration project included as a layout placeholder. Replace it in WordPress Admin -> Projects with your verified project portfolio details and photography.]",
					'post_excerpt' => $p['excerpt'],
					'post_status'  => 'publish',
					'menu_order'   => $idx + 1,
				)
			);
			if ( $pid && ! is_wp_error( $pid ) ) {
				wp_set_object_terms( $pid, $p['cats'], 'ob_project_category' );
				update_post_meta( $pid, '_ob_location', $p['location'] );
				update_post_meta( $pid, '_ob_status', $p['status'] );
				update_post_meta( $pid, '_ob_size', $p['size'] );
				update_post_meta( $pid, '_ob_timeline', $p['timeline'] );
				update_post_meta( $pid, '_ob_delivery', $p['delivery'] );
				update_post_meta( $pid, '_ob_scope', $p['scope'] );
				update_post_meta( $pid, '_ob_featured', $p['featured'] );
				update_post_meta( $pid, '_ob_is_demo', '1' );
				update_post_meta( $pid, '_ob_fallback_image', $p['image'] );
			}
		}
	}

	private function seed_testimonials() {
		$items = array(
			array(
				'title' => 'Sample Commercial Client Feedback',
				'name'  => '[Sample Client Name — Commercial]',
				'role'  => 'Commercial Office Build-Out • Editable Sample',
				'quote' => 'Sample Testimonial Placeholder: Replace this text in WordPress Admin -> Testimonials with verified feedback regarding your schedule discipline, budget transparency, and site coordination.',
				'dark'  => '1',
			),
			array(
				'title' => 'Sample Custom Home Client Feedback',
				'name'  => '[Sample Homeowner — Residential]',
				'role'  => 'Custom Home Project • Editable Sample',
				'quote' => 'Sample Testimonial Placeholder: Highlight how your project management team communicates through design, permitting, framing, and final handover.',
				'dark'  => '0',
			),
			array(
				'title' => 'Sample Renovation Client Feedback',
				'name'  => '[Sample Property Owner — Renovation]',
				'role'  => 'Major Structural Renovation • Editable Sample',
				'quote' => 'Sample Testimonial Placeholder: Share an authentic client quote here once approved for publication. You can add, edit, or remove testimonials anytime from the dashboard.',
				'dark'  => '0',
			),
		);

		foreach ( $items as $idx => $item ) {
			$pid = wp_insert_post(
				array(
					'post_type'    => 'ob_testimonial',
					'post_title'   => $item['title'],
					'post_content' => $item['quote'],
					'post_status'  => 'publish',
					'menu_order'   => $idx + 1,
				)
			);
			if ( $pid && ! is_wp_error( $pid ) ) {
				update_post_meta( $pid, '_ob_client_name', $item['name'] );
				update_post_meta( $pid, '_ob_client_role', $item['role'] );
				update_post_meta( $pid, '_ob_dark_card', $item['dark'] );
				update_post_meta( $pid, '_ob_is_sample', '1' );
			}
		}
	}

	private function seed_team() {
		$members = array(
			array(
				'name'      => '[Team Member Name — Leadership]',
				'role'      => 'Principal / Director of Construction (Editable)',
				'specialty' => 'Pre-Construction & Executive Oversight',
				'bio'       => 'Editable leadership profile placeholder. Update this team member name, title, photo, and bio in WordPress Admin -> Team Members.',
			),
			array(
				'name'      => '[Team Member Name — Commercial]',
				'role'      => 'Senior Commercial Project Manager (Editable)',
				'specialty' => 'Commercial, Retail & Industrial Delivery',
				'bio'       => 'Editable commercial management profile placeholder. Update in WordPress Admin -> Team Members.',
			),
			array(
				'name'      => '[Team Member Name — Residential]',
				'role'      => 'Residential Construction Lead (Editable)',
				'specialty' => 'Custom Homes & Major Renovations',
				'bio'       => 'Editable residential division profile placeholder. Update in WordPress Admin -> Team Members.',
			),
		);

		foreach ( $members as $idx => $m ) {
			$pid = wp_insert_post(
				array(
					'post_type'    => 'ob_team',
					'post_title'   => $m['name'],
					'post_content' => $m['bio'],
					'post_status'  => 'publish',
					'menu_order'   => $idx + 1,
				)
			);
			if ( $pid && ! is_wp_error( $pid ) ) {
				update_post_meta( $pid, '_ob_team_role', $m['role'] );
				update_post_meta( $pid, '_ob_team_specialty', $m['specialty'] );
			}
		}
	}
}
