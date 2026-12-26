<?php
/**
 * Custom Post Types, Taxonomies, and Admin Meta Boxes.
 *
 * Registers:
 * - ob_project (with ob_project_category taxonomy + Gallery & Project Details metabox)
 * - ob_service (with ob_service_division taxonomy + CTA & Highlights metabox)
 * - ob_testimonial (with Client / Sample Flag metabox)
 * - ob_team (with Role / Bio metabox)
 * - ob_inquiry (with Admin Inbox Columns, Status Management, and CSV Export)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class OB_Post_Types {

	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'init', array( $this, 'register_post_types' ) );
		add_action( 'init', array( $this, 'register_taxonomies' ) );
		add_action( 'add_meta_boxes', array( $this, 'register_meta_boxes' ) );
		add_action( 'save_post', array( $this, 'save_meta_boxes' ) );
		add_filter( 'manage_ob_inquiry_posts_columns', array( $this, 'inquiry_columns' ) );
		add_action( 'manage_ob_inquiry_posts_custom_column', array( $this, 'inquiry_column_content' ), 10, 2 );
		add_action( 'restrict_manage_posts', array( $this, 'inquiry_export_button' ) );
		add_action( 'admin_init', array( $this, 'handle_inquiry_csv_export' ) );
	}

	/**
	 * Register all Custom Post Types.
	 */
	public function register_post_types() {
		register_post_type(
			'ob_project',
			array(
				'labels'       => array(
					'name'          => __( 'Projects', 'ontario-build-core' ),
					'singular_name' => __( 'Project', 'ontario-build-core' ),
					'add_new_item'  => __( 'Add New Project', 'ontario-build-core' ),
					'edit_item'     => __( 'Edit Project', 'ontario-build-core' ),
				),
				'public'       => true,
				'has_archive'  => true,
				'rewrite'      => array( 'slug' => 'portfolio' ),
				'menu_icon'    => 'dashicons-portfolio',
				'menu_position'=> 26,
				'show_in_rest' => true,
				'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'page-attributes' ),
			)
		);

		register_post_type(
			'ob_service',
			array(
				'labels'       => array(
					'name'          => __( 'Services', 'ontario-build-core' ),
					'singular_name' => __( 'Service', 'ontario-build-core' ),
					'add_new_item'  => __( 'Add New Service', 'ontario-build-core' ),
					'edit_item'     => __( 'Edit Service', 'ontario-build-core' ),
				),
				'public'       => true,
				'has_archive'  => false,
				'menu_icon'    => 'dashicons-hammer',
				'menu_position'=> 27,
				'show_in_rest' => true,
				'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			)
		);

		register_post_type(
			'ob_testimonial',
			array(
				'labels'             => array(
					'name'          => __( 'Testimonials', 'ontario-build-core' ),
					'singular_name' => __( 'Testimonial', 'ontario-build-core' ),
					'add_new_item'  => __( 'Add New Testimonial', 'ontario-build-core' ),
					'edit_item'     => __( 'Edit Testimonial', 'ontario-build-core' ),
				),
				'public'             => false,
				'show_ui'            => true,
				'menu_icon'          => 'dashicons-format-quote',
				'menu_position'      => 28,
				'show_in_rest'       => true,
				'supports'           => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			)
		);

		register_post_type(
			'ob_team',
			array(
				'labels'             => array(
					'name'          => __( 'Team Members', 'ontario-build-core' ),
					'singular_name' => __( 'Team Member', 'ontario-build-core' ),
					'add_new_item'  => __( 'Add Team Member', 'ontario-build-core' ),
					'edit_item'     => __( 'Edit Team Member', 'ontario-build-core' ),
				),
				'public'             => false,
				'show_ui'            => true,
				'menu_icon'          => 'dashicons-groups',
				'menu_position'      => 29,
				'show_in_rest'       => true,
				'supports'           => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			)
		);

		register_post_type(
			'ob_inquiry',
			array(
				'labels'             => array(
					'name'          => __( 'Quote Inquiries', 'ontario-build-core' ),
					'singular_name' => __( 'Quote Inquiry', 'ontario-build-core' ),
					'edit_item'     => __( 'Inspect Quote Inquiry', 'ontario-build-core' ),
				),
				'public'             => false,
				'show_ui'            => true,
				'menu_icon'          => 'dashicons-email-alt',
				'menu_position'      => 30,
				'capabilities'       => array(
					'create_posts' => 'do_not_allow',
				),
				'map_meta_cap'       => true,
				'supports'           => array( 'title' ),
			)
		);
	}

	/**
	 * Register Taxonomies.
	 */
	public function register_taxonomies() {
		register_taxonomy(
			'ob_project_category',
			array( 'ob_project' ),
			array(
				'labels'       => array(
					'name'          => __( 'Project Categories', 'ontario-build-core' ),
					'singular_name' => __( 'Project Category', 'ontario-build-core' ),
				),
				'hierarchical' => true,
				'show_in_rest' => true,
				'rewrite'      => array( 'slug' => 'project-category' ),
			)
		);

		register_taxonomy(
			'ob_service_division',
			array( 'ob_service' ),
			array(
				'labels'       => array(
					'name'          => __( 'Service Divisions', 'ontario-build-core' ),
					'singular_name' => __( 'Service Division', 'ontario-build-core' ),
				),
				'hierarchical' => true,
				'show_in_rest' => true,
			)
		);
	}

	/**
	 * Register Meta Boxes.
	 */
	public function register_meta_boxes() {
		add_meta_box(
			'ob_project_meta_box',
			__( 'Project Details & Image Gallery', 'ontario-build-core' ),
			array( $this, 'render_project_meta_box' ),
			'ob_project',
			'normal',
			'high'
		);

		add_meta_box(
			'ob_service_meta_box',
			__( 'Service Configuration', 'ontario-build-core' ),
			array( $this, 'render_service_meta_box' ),
			'ob_service',
			'normal',
			'high'
		);

		add_meta_box(
			'ob_testimonial_meta_box',
			__( 'Testimonial Details', 'ontario-build-core' ),
			array( $this, 'render_testimonial_meta_box' ),
			'ob_testimonial',
			'normal',
			'high'
		);

		add_meta_box(
			'ob_team_meta_box',
			__( 'Team Member Role', 'ontario-build-core' ),
			array( $this, 'render_team_meta_box' ),
			'ob_team',
			'normal',
			'high'
		);

		add_meta_box(
			'ob_inquiry_meta_box',
			__( 'Submitted Quote Inquiry Details', 'ontario-build-core' ),
			array( $this, 'render_inquiry_meta_box' ),
			'ob_inquiry',
			'normal',
			'high'
		);
	}

	public function render_project_meta_box( $post ) {
		wp_nonce_field( 'ob_save_meta_nonce', 'ob_meta_nonce' );
		$location    = get_post_meta( $post->ID, '_ob_location', true );
		$status      = get_post_meta( $post->ID, '_ob_status', true );
		$size        = get_post_meta( $post->ID, '_ob_size', true );
		$timeline    = get_post_meta( $post->ID, '_ob_timeline', true );
		$delivery    = get_post_meta( $post->ID, '_ob_delivery', true );
		$scope       = get_post_meta( $post->ID, '_ob_scope', true );
		$featured    = get_post_meta( $post->ID, '_ob_featured', true );
		$is_demo     = get_post_meta( $post->ID, '_ob_is_demo', true );
		$gallery_ids = get_post_meta( $post->ID, '_ob_gallery_ids', true );
		$fallback    = get_post_meta( $post->ID, '_ob_fallback_image', true );
		?>
		<table class="form-table">
			<tr>
				<th><label for="ob_location"><?php esc_html_e( 'Location (Ontario)', 'ontario-build-core' ); ?></label></th>
				<td><input type="text" id="ob_location" name="ob_location" value="<?php echo esc_attr( $location ); ?>" class="regular-text" placeholder="e.g. Oakville, Ontario" /></td>
			</tr>
			<tr>
				<th><label for="ob_status"><?php esc_html_e( 'Completion Status', 'ontario-build-core' ); ?></label></th>
				<td>
					<select id="ob_status" name="ob_status">
						<?php foreach ( array( 'Completed', 'In Progress', 'Pre-Construction', 'Sample Demonstration' ) as $opt ) : ?>
							<option value="<?php echo esc_attr( $opt ); ?>" <?php selected( $status, $opt ); ?>><?php echo esc_html( $opt ); ?></option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
			<tr>
				<th><label for="ob_size"><?php esc_html_e( 'Project Scale / Area', 'ontario-build-core' ); ?></label></th>
				<td><input type="text" id="ob_size" name="ob_size" value="<?php echo esc_attr( $size ); ?>" class="regular-text" placeholder="e.g. 5,400 sq. ft." /></td>
			</tr>
			<tr>
				<th><label for="ob_timeline"><?php esc_html_e( 'Project Timeline', 'ontario-build-core' ); ?></label></th>
				<td><input type="text" id="ob_timeline" name="ob_timeline" value="<?php echo esc_attr( $timeline ); ?>" class="regular-text" placeholder="e.g. Editable Schedule" /></td>
			</tr>
			<tr>
				<th><label for="ob_delivery"><?php esc_html_e( 'Delivery Method', 'ontario-build-core' ); ?></label></th>
				<td><input type="text" id="ob_delivery" name="ob_delivery" value="<?php echo esc_attr( $delivery ); ?>" class="regular-text" placeholder="e.g. Design-Build / General Contracting" /></td>
			</tr>
			<tr>
				<th><label for="ob_scope"><?php esc_html_e( 'Scope of Work (one item per line)', 'ontario-build-core' ); ?></label></th>
				<td><textarea id="ob_scope" name="ob_scope" rows="5" class="large-text"><?php echo esc_textarea( $scope ); ?></textarea></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Homepage & Demonstration Flags', 'ontario-build-core' ); ?></th>
				<td>
					<label><input type="checkbox" name="ob_featured" value="1" <?php checked( $featured, '1' ); ?> /> <?php esc_html_e( 'Feature on Homepage', 'ontario-build-core' ); ?></label><br />
					<label><input type="checkbox" name="ob_is_demo" value="1" <?php checked( $is_demo, '1' ); ?> /> <?php esc_html_e( 'Label as Demonstration Sample (uncheck when replaced with real project)', 'ontario-build-core' ); ?></label>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Project Image Gallery', 'ontario-build-core' ); ?></th>
				<td>
					<input type="hidden" id="ob_gallery_ids" name="ob_gallery_ids" value="<?php echo esc_attr( $gallery_ids ); ?>" />
					<input type="hidden" name="ob_fallback_image" value="<?php echo esc_attr( $fallback ); ?>" />
					<div id="ob_gallery_preview" class="ob-gallery-thumbs">
						<?php
						if ( $gallery_ids ) {
							foreach ( array_filter( array_map( 'absint', explode( ',', $gallery_ids ) ) ) as $att_id ) {
								$src = wp_get_attachment_image_url( $att_id, 'thumbnail' );
								if ( $src ) {
									echo '<span class="ob-gal-item" data-id="' . esc_attr( $att_id ) . '"><img src="' . esc_url( $src ) . '" alt="" /></span>';
								}
							}
						}
						?>
					</div>
					<button type="button" class="button ob-gallery-add"><?php esc_html_e( 'Select Gallery Images', 'ontario-build-core' ); ?></button>
					<button type="button" class="button ob-gallery-clear"><?php esc_html_e( 'Clear Gallery', 'ontario-build-core' ); ?></button>
				</td>
			</tr>
		</table>
		<?php
	}

	public function render_service_meta_box( $post ) {
		wp_nonce_field( 'ob_save_meta_nonce', 'ob_meta_nonce' );
		$cta_label  = get_post_meta( $post->ID, '_ob_cta_label', true );
		$cta_url    = get_post_meta( $post->ID, '_ob_cta_url', true );
		$highlights = get_post_meta( $post->ID, '_ob_highlights', true );
		$fallback   = get_post_meta( $post->ID, '_ob_fallback_image', true );
		?>
		<table class="form-table">
			<tr>
				<th><label for="ob_cta_label"><?php esc_html_e( 'CTA Button Label', 'ontario-build-core' ); ?></label></th>
				<td><input type="text" id="ob_cta_label" name="ob_cta_label" value="<?php echo esc_attr( $cta_label ? $cta_label : 'Request a Quote' ); ?>" class="regular-text" /></td>
			</tr>
			<tr>
				<th><label for="ob_cta_url"><?php esc_html_e( 'CTA Destination URL (optional)', 'ontario-build-core' ); ?></label></th>
				<td><input type="url" id="ob_cta_url" name="ob_cta_url" value="<?php echo esc_attr( $cta_url ); ?>" class="regular-text" placeholder="Defaults to Contact Quote Form" /></td>
			</tr>
			<tr>
				<th><label for="ob_highlights"><?php esc_html_e( 'Key Deliverables (one per line)', 'ontario-build-core' ); ?></label></th>
				<td><textarea id="ob_highlights" name="ob_highlights" rows="4" class="large-text"><?php echo esc_textarea( $highlights ); ?></textarea></td>
			</tr>
		</table>
		<input type="hidden" name="ob_fallback_image" value="<?php echo esc_attr( $fallback ); ?>" />
		<?php
	}

	public function render_testimonial_meta_box( $post ) {
		wp_nonce_field( 'ob_save_meta_nonce', 'ob_meta_nonce' );
		$client_name = get_post_meta( $post->ID, '_ob_client_name', true );
		$client_role = get_post_meta( $post->ID, '_ob_client_role', true );
		$dark_card   = get_post_meta( $post->ID, '_ob_dark_card', true );
		$is_sample   = get_post_meta( $post->ID, '_ob_is_sample', true );
		?>
		<table class="form-table">
			<tr>
				<th><label for="ob_client_name"><?php esc_html_e( 'Client / Label Name', 'ontario-build-core' ); ?></label></th>
				<td><input type="text" id="ob_client_name" name="ob_client_name" value="<?php echo esc_attr( $client_name ); ?>" class="regular-text" /></td>
			</tr>
			<tr>
				<th><label for="ob_client_role"><?php esc_html_e( 'Project / Role Context', 'ontario-build-core' ); ?></label></th>
				<td><input type="text" id="ob_client_role" name="ob_client_role" value="<?php echo esc_attr( $client_role ); ?>" class="regular-text" /></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Display Options', 'ontario-build-core' ); ?></th>
				<td>
					<label><input type="checkbox" name="ob_dark_card" value="1" <?php checked( $dark_card, '1' ); ?> /> <?php esc_html_e( 'Use Featured Dark Photo Card Style', 'ontario-build-core' ); ?></label><br />
					<label><input type="checkbox" name="ob_is_sample" value="1" <?php checked( $is_sample, '1' ); ?> /> <?php esc_html_e( 'Display as Editable Sample Placeholder (uncheck once replaced with real client review)', 'ontario-build-core' ); ?></label>
				</td>
			</tr>
		</table>
		<?php
	}

	public function render_team_meta_box( $post ) {
		wp_nonce_field( 'ob_save_meta_nonce', 'ob_meta_nonce' );
		$role      = get_post_meta( $post->ID, '_ob_team_role', true );
		$specialty = get_post_meta( $post->ID, '_ob_team_specialty', true );
		?>
		<table class="form-table">
			<tr>
				<th><label for="ob_team_role"><?php esc_html_e( 'Title / Position', 'ontario-build-core' ); ?></label></th>
				<td><input type="text" id="ob_team_role" name="ob_team_role" value="<?php echo esc_attr( $role ); ?>" class="regular-text" /></td>
			</tr>
			<tr>
				<th><label for="ob_team_specialty"><?php esc_html_e( 'Area of Focus', 'ontario-build-core' ); ?></label></th>
				<td><input type="text" id="ob_team_specialty" name="ob_team_specialty" value="<?php echo esc_attr( $specialty ); ?>" class="regular-text" /></td>
			</tr>
		</table>
		<?php
	}

	public function render_inquiry_meta_box( $post ) {
		wp_nonce_field( 'ob_save_meta_nonce', 'ob_meta_nonce' );
		$fields = array(
			'_ob_inq_name'     => __( 'Full Name', 'ontario-build-core' ),
			'_ob_inq_email'    => __( 'Email Address', 'ontario-build-core' ),
			'_ob_inq_phone'    => __( 'Phone Number', 'ontario-build-core' ),
			'_ob_inq_type'     => __( 'Project Type', 'ontario-build-core' ),
			'_ob_inq_location' => __( 'Project Location', 'ontario-build-core' ),
			'_ob_inq_budget'   => __( 'Estimated Budget', 'ontario-build-core' ),
			'_ob_inq_details'  => __( 'Project Details', 'ontario-build-core' ),
		);
		$status = get_post_meta( $post->ID, '_ob_inq_status', true );
		if ( ! $status ) {
			$status = 'New';
		}
		?>
		<table class="form-table">
			<?php foreach ( $fields as $meta_key => $label ) : ?>
				<tr>
					<th><?php echo esc_html( $label ); ?></th>
					<td>
						<?php
						$val = get_post_meta( $post->ID, $meta_key, true );
						echo nl2br( esc_html( $val ? $val : '—' ) );
						?>
					</td>
				</tr>
			<?php endforeach; ?>
			<tr>
				<th><label for="ob_inq_status"><?php esc_html_e( 'Inquiry Status', 'ontario-build-core' ); ?></label></th>
				<td>
					<select id="ob_inq_status" name="ob_inq_status">
						<?php foreach ( array( 'New', 'Reviewed', 'Contacted', 'Quoted', 'Archived' ) as $opt ) : ?>
							<option value="<?php echo esc_attr( $opt ); ?>" <?php selected( $status, $opt ); ?>><?php echo esc_html( $opt ); ?></option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
		</table>
		<?php
	}

	/**
	 * Save Meta Box Data.
	 */
	public function save_meta_boxes( $post_id ) {
		if ( ! isset( $_POST['ob_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ob_meta_nonce'] ) ), 'ob_save_meta_nonce' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$post_type = get_post_type( $post_id );

		if ( 'ob_project' === $post_type ) {
			$text_fields = array(
				'ob_location'       => '_ob_location',
				'ob_status'         => '_ob_status',
				'ob_size'           => '_ob_size',
				'ob_timeline'       => '_ob_timeline',
				'ob_delivery'       => '_ob_delivery',
				'ob_gallery_ids'    => '_ob_gallery_ids',
				'ob_fallback_image' => '_ob_fallback_image',
			);
			foreach ( $text_fields as $post_key => $meta_key ) {
				if ( isset( $_POST[ $post_key ] ) ) {
					update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $post_key ] ) ) );
				}
			}
			if ( isset( $_POST['ob_scope'] ) ) {
				update_post_meta( $post_id, '_ob_scope', sanitize_textarea_field( wp_unslash( $_POST['ob_scope'] ) ) );
			}
			update_post_meta( $post_id, '_ob_featured', isset( $_POST['ob_featured'] ) ? '1' : '0' );
			update_post_meta( $post_id, '_ob_is_demo', isset( $_POST['ob_is_demo'] ) ? '1' : '0' );
		} elseif ( 'ob_service' === $post_type ) {
			if ( isset( $_POST['ob_cta_label'] ) ) {
				update_post_meta( $post_id, '_ob_cta_label', sanitize_text_field( wp_unslash( $_POST['ob_cta_label'] ) ) );
			}
			if ( isset( $_POST['ob_cta_url'] ) ) {
				update_post_meta( $post_id, '_ob_cta_url', esc_url_raw( wp_unslash( $_POST['ob_cta_url'] ) ) );
			}
			if ( isset( $_POST['ob_highlights'] ) ) {
				update_post_meta( $post_id, '_ob_highlights', sanitize_textarea_field( wp_unslash( $_POST['ob_highlights'] ) ) );
			}
			if ( isset( $_POST['ob_fallback_image'] ) ) {
				update_post_meta( $post_id, '_ob_fallback_image', sanitize_text_field( wp_unslash( $_POST['ob_fallback_image'] ) ) );
			}
		} elseif ( 'ob_testimonial' === $post_type ) {
			if ( isset( $_POST['ob_client_name'] ) ) {
				update_post_meta( $post_id, '_ob_client_name', sanitize_text_field( wp_unslash( $_POST['ob_client_name'] ) ) );
			}
			if ( isset( $_POST['ob_client_role'] ) ) {
				update_post_meta( $post_id, '_ob_client_role', sanitize_text_field( wp_unslash( $_POST['ob_client_role'] ) ) );
			}
			update_post_meta( $post_id, '_ob_dark_card', isset( $_POST['ob_dark_card'] ) ? '1' : '0' );
			update_post_meta( $post_id, '_ob_is_sample', isset( $_POST['ob_is_sample'] ) ? '1' : '0' );
		} elseif ( 'ob_team' === $post_type ) {
			if ( isset( $_POST['ob_team_role'] ) ) {
				update_post_meta( $post_id, '_ob_team_role', sanitize_text_field( wp_unslash( $_POST['ob_team_role'] ) ) );
			}
			if ( isset( $_POST['ob_team_specialty'] ) ) {
				update_post_meta( $post_id, '_ob_team_specialty', sanitize_text_field( wp_unslash( $_POST['ob_team_specialty'] ) ) );
			}
		} elseif ( 'ob_inquiry' === $post_type ) {
			if ( isset( $_POST['ob_inq_status'] ) ) {
				update_post_meta( $post_id, '_ob_inq_status', sanitize_text_field( wp_unslash( $_POST['ob_inq_status'] ) ) );
			}
		}
	}

	/**
	 * Customize Inquiry Admin List Columns.
	 */
	public function inquiry_columns( $columns ) {
		return array(
			'cb'           => $columns['cb'],
			'title'        => __( 'Applicant', 'ontario-build-core' ),
			'inq_type'     => __( 'Project Type', 'ontario-build-core' ),
			'inq_location' => __( 'Location', 'ontario-build-core' ),
			'inq_contact'  => __( 'Contact', 'ontario-build-core' ),
			'inq_budget'   => __( 'Budget', 'ontario-build-core' ),
			'inq_status'   => __( 'Status', 'ontario-build-core' ),
			'date'         => __( 'Received', 'ontario-build-core' ),
		);
	}

	public function inquiry_column_content( $column, $post_id ) {
		switch ( $column ) {
			case 'inq_type':
				echo esc_html( get_post_meta( $post_id, '_ob_inq_type', true ) );
				break;
			case 'inq_location':
				echo esc_html( get_post_meta( $post_id, '_ob_inq_location', true ) );
				break;
			case 'inq_contact':
				$email = get_post_meta( $post_id, '_ob_inq_email', true );
				$phone = get_post_meta( $post_id, '_ob_inq_phone', true );
				echo esc_html( $email ) . '<br><small>' . esc_html( $phone ) . '</small>';
				break;
			case 'inq_budget':
				$budget = get_post_meta( $post_id, '_ob_inq_budget', true );
				echo esc_html( $budget ? $budget : '—' );
				break;
			case 'inq_status':
				$status = get_post_meta( $post_id, '_ob_inq_status', true );
				echo '<span class="ob-status-pill">' . esc_html( $status ? $status : 'New' ) . '</span>';
				break;
		}
	}

	public function inquiry_export_button( $post_type ) {
		if ( 'ob_inquiry' !== $post_type ) {
			return;
		}
		$url = wp_nonce_url( admin_url( 'edit.php?post_type=ob_inquiry&ob_export_inquiries=1' ), 'ob_export_inquiries_nonce' );
		echo '<a href="' . esc_url( $url ) . '" class="button button-secondary" style="margin-left:8px;">' . esc_html__( 'Export Inquiries CSV', 'ontario-build-core' ) . '</a>';
	}

	public function handle_inquiry_csv_export() {
		if ( ! isset( $_GET['ob_export_inquiries'] ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		check_admin_referer( 'ob_export_inquiries_nonce' );

		$inquiries = get_posts(
			array(
				'post_type'      => 'ob_inquiry',
				'posts_per_page' => -1,
				'post_status'    => 'any',
			)
		);

		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=ontario-construction-inquiries-' . gmdate( 'Y-m-d' ) . '.csv' );

		$out = fopen( 'php://output', 'w' );
		fputcsv( $out, array( 'Date', 'Full Name', 'Email', 'Phone', 'Project Type', 'Location', 'Estimated Budget', 'Status', 'Details' ) );
		foreach ( $inquiries as $item ) {
			fputcsv(
				$out,
				array(
					get_the_date( 'Y-m-d H:i', $item ),
					get_post_meta( $item->ID, '_ob_inq_name', true ),
					get_post_meta( $item->ID, '_ob_inq_email', true ),
					get_post_meta( $item->ID, '_ob_inq_phone', true ),
					get_post_meta( $item->ID, '_ob_inq_type', true ),
					get_post_meta( $item->ID, '_ob_inq_location', true ),
					get_post_meta( $item->ID, '_ob_inq_budget', true ),
					get_post_meta( $item->ID, '_ob_inq_status', true ),
					get_post_meta( $item->ID, '_ob_inq_details', true ),
				)
			);
		}
		fclose( $out );
		exit;
	}
}
