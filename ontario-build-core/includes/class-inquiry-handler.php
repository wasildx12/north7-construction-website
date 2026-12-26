<?php
/**
 * Functional Contact & Quote Inquiry Handler.
 *
 * Supports AJAX and non-JS POST fallback with:
 * - WordPress Nonce verification
 * - Honeypot + minimum fill-time + IP rate-limiting spam protection
 * - Field and email validation
 * - Secure storage in WordPress (`ob_inquiry` post type)
 * - HTML email notification to the configured business email via `wp_mail()`
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class OB_Inquiry_Handler {

	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'wp_ajax_ob_submit_inquiry', array( $this, 'handle_ajax' ) );
		add_action( 'wp_ajax_nopriv_ob_submit_inquiry', array( $this, 'handle_ajax' ) );
		add_action( 'admin_post_ob_submit_inquiry', array( $this, 'handle_post_fallback' ) );
		add_action( 'admin_post_nopriv_ob_submit_inquiry', array( $this, 'handle_post_fallback' ) );
	}

	/**
	 * Allowed Project Type options matching Section 9 specification.
	 */
	public static function get_project_types() {
		return array(
			'Residential Construction',
			'Commercial Construction',
			'Renovation',
			'New Construction',
			'Other',
		);
	}

	/**
	 * Process submission and return structured result array.
	 */
	private function process_submission( $data ) {
		// 1. Nonce verification.
		$nonce = isset( $data['ob_inquiry_nonce'] ) ? sanitize_text_field( wp_unslash( $data['ob_inquiry_nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'ob_inquiry_submit' ) ) {
			return array(
				'ok'      => false,
				'message' => __( 'Security verification failed. Please reload the page and try again.', 'ontario-build-core' ),
				'errors'  => array(),
			);
		}

		// 2. Honeypot spam check.
		$honeypot = isset( $data['ob_website_hp'] ) ? trim( sanitize_text_field( wp_unslash( $data['ob_website_hp'] ) ) ) : '';
		if ( '' !== $honeypot ) {
			return array(
				'ok'      => false,
				'message' => __( 'Your submission could not be verified.', 'ontario-build-core' ),
				'errors'  => array(),
			);
		}

		// 3. Time-trap check (prevent instant bot posts < 2 seconds).
		$rendered_at = isset( $data['ob_form_ts'] ) ? absint( $data['ob_form_ts'] ) : 0;
		if ( $rendered_at > 0 && ( time() - $rendered_at ) < 2 ) {
			return array(
				'ok'      => false,
				'message' => __( 'Please take a moment to review your project details before submitting.', 'ontario-build-core' ),
				'errors'  => array(),
			);
		}

		// 4. Rate limit per IP (5 inquiries per 15 minutes).
		$ip_raw   = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
		$rate_key = 'ob_inq_rl_' . md5( $ip_raw );
		$hits     = absint( get_transient( $rate_key ) );
		if ( $hits >= 5 ) {
			return array(
				'ok'      => false,
				'message' => __( 'Too many submissions received from your connection. Please wait 15 minutes or call our office directly.', 'ontario-build-core' ),
				'errors'  => array(),
			);
		}

		// 5. Sanitize & validate fields.
		$full_name        = isset( $data['full_name'] ) ? sanitize_text_field( wp_unslash( $data['full_name'] ) ) : '';
		$email            = isset( $data['email'] ) ? sanitize_email( wp_unslash( $data['email'] ) ) : '';
		$phone            = isset( $data['phone'] ) ? sanitize_text_field( wp_unslash( $data['phone'] ) ) : '';
		$project_type     = isset( $data['project_type'] ) ? sanitize_text_field( wp_unslash( $data['project_type'] ) ) : '';
		$project_location = isset( $data['project_location'] ) ? sanitize_text_field( wp_unslash( $data['project_location'] ) ) : '';
		$estimated_budget = isset( $data['estimated_budget'] ) ? sanitize_text_field( wp_unslash( $data['estimated_budget'] ) ) : '';
		$project_details  = isset( $data['project_details'] ) ? sanitize_textarea_field( wp_unslash( $data['project_details'] ) ) : '';

		$errors = array();

		if ( strlen( $full_name ) < 2 ) {
			$errors['full_name'] = __( 'Please enter your full name.', 'ontario-build-core' );
		}
		if ( ! is_email( $email ) ) {
			$errors['email'] = __( 'Please enter a valid email address.', 'ontario-build-core' );
		}
		if ( strlen( preg_replace( '/[^0-9]/', '', $phone ) ) < 7 ) {
			$errors['phone'] = __( 'Please enter a valid contact phone number.', 'ontario-build-core' );
		}
		if ( ! in_array( $project_type, self::get_project_types(), true ) ) {
			$errors['project_type'] = __( 'Please select a valid project type.', 'ontario-build-core' );
		}
		if ( strlen( $project_location ) < 2 ) {
			$errors['project_location'] = __( 'Please provide your project city or address in Ontario.', 'ontario-build-core' );
		}
		if ( strlen( $project_details ) < 10 ) {
			$errors['project_details'] = __( 'Please provide a brief description of your project (at least 10 characters).', 'ontario-build-core' );
		}

		if ( ! empty( $errors ) ) {
			return array(
				'ok'      => false,
				'message' => __( 'Please correct the highlighted fields below and resubmit.', 'ontario-build-core' ),
				'errors'  => $errors,
			);
		}

		// 6. Store securely in WordPress (`ob_inquiry`).
		$post_id = wp_insert_post(
			array(
				'post_type'   => 'ob_inquiry',
				'post_status' => 'publish',
				'post_title'  => sprintf( '%s — %s (%s)', $full_name, $project_type, $project_location ),
			),
			true
		);

		if ( is_wp_error( $post_id ) ) {
			return array(
				'ok'      => false,
				'message' => __( 'Unable to record your inquiry right now. Please try again or contact us directly.', 'ontario-build-core' ),
				'errors'  => array(),
			);
		}

		update_post_meta( $post_id, '_ob_inq_name', $full_name );
		update_post_meta( $post_id, '_ob_inq_email', $email );
		update_post_meta( $post_id, '_ob_inq_phone', $phone );
		update_post_meta( $post_id, '_ob_inq_type', $project_type );
		update_post_meta( $post_id, '_ob_inq_location', $project_location );
		update_post_meta( $post_id, '_ob_inq_budget', $estimated_budget );
		update_post_meta( $post_id, '_ob_inq_details', $project_details );
		update_post_meta( $post_id, '_ob_inq_status', 'New' );
		update_post_meta( $post_id, '_ob_inq_ip', $ip_raw );

		set_transient( $rate_key, $hits + 1, 15 * MINUTE_IN_SECONDS );

		// 7. Send email notification to configured business email (or WP admin email fallback).
		$configured_email = OB_Brand_Settings::get( 'email', '' );
		$recipient        = is_email( $configured_email ) ? $configured_email : get_option( 'admin_email' );
		$company_name     = OB_Brand_Settings::get( 'company_name', get_bloginfo( 'name' ) );

		$subject = sprintf( '[%s] New Project Inquiry: %s — %s', $company_name, $project_type, $full_name );
		$body    = $this->build_email_html(
			array(
				'company_name' => $company_name,
				'full_name'    => $full_name,
				'email'        => $email,
				'phone'        => $phone,
				'type'         => $project_type,
				'location'     => $project_location,
				'budget'       => $estimated_budget ? $estimated_budget : __( 'Not specified', 'ontario-build-core' ),
				'details'      => $project_details,
				'admin_link'   => admin_url( 'post.php?post=' . $post_id . '&action=edit' ),
			)
		);

		$headers = array(
			'Content-Type: text/html; charset=UTF-8',
			'Reply-To: ' . $full_name . ' <' . $email . '>',
		);

		wp_mail( $recipient, $subject, $body, $headers );

		return array(
			'ok'      => true,
			'message' => __( 'Thank you. Your project inquiry has been received and logged with our estimating team. We will follow up with you promptly.', 'ontario-build-core' ),
			'errors'  => array(),
		);
	}

	/**
	 * Build clean HTML email notification.
	 */
	private function build_email_html( $d ) {
		ob_start();
		?>
		<div style="font-family:Inter,Arial,sans-serif;background:#F5F5F1;padding:32px;color:#17232D;">
			<div style="max-width:600px;margin:0 auto;background:#FFFFFF;border-radius:12px;overflow:hidden;border:1px solid #E5E5DF;">
				<div style="background:#17232D;color:#FFFFFF;padding:24px 28px;">
					<div style="font-size:12px;letter-spacing:0.12em;text-transform:uppercase;color:#B69A68;margin-bottom:6px;"><?php echo esc_html( $d['company_name'] ); ?></div>
					<h2 style="margin:0;font-size:20px;font-weight:600;">New Construction Inquiry</h2>
				</div>
				<div style="padding:28px;">
					<table style="width:100%;border-collapse:collapse;font-size:14px;">
						<tr><td style="padding:8px 0;color:#595959;width:150px;">Full Name:</td><td style="padding:8px 0;font-weight:600;"><?php echo esc_html( $d['full_name'] ); ?></td></tr>
						<tr><td style="padding:8px 0;color:#595959;">Email:</td><td style="padding:8px 0;"><?php echo esc_html( $d['email'] ); ?></td></tr>
						<tr><td style="padding:8px 0;color:#595959;">Phone:</td><td style="padding:8px 0;"><?php echo esc_html( $d['phone'] ); ?></td></tr>
						<tr><td style="padding:8px 0;color:#595959;">Project Type:</td><td style="padding:8px 0;font-weight:600;"><?php echo esc_html( $d['type'] ); ?></td></tr>
						<tr><td style="padding:8px 0;color:#595959;">Location:</td><td style="padding:8px 0;"><?php echo esc_html( $d['location'] ); ?></td></tr>
						<tr><td style="padding:8px 0;color:#595959;">Estimated Budget:</td><td style="padding:8px 0;"><?php echo esc_html( $d['budget'] ); ?></td></tr>
					</table>
					<div style="margin-top:18px;padding:16px;background:#F5F5F1;border-radius:8px;">
						<div style="font-size:12px;text-transform:uppercase;letter-spacing:0.08em;color:#595959;margin-bottom:6px;">Project Details</div>
						<div style="font-size:14px;line-height:1.6;"><?php echo nl2br( esc_html( $d['details'] ) ); ?></div>
					</div>
					<p style="margin-top:22px;font-size:13px;">
						<a href="<?php echo esc_url( $d['admin_link'] ); ?>" style="display:inline-block;background:#B69A68;color:#17232D;text-decoration:none;font-weight:600;padding:10px 18px;border-radius:8px;">View Inquiry in WordPress</a>
					</p>
				</div>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * AJAX endpoint.
	 */
	public function handle_ajax() {
		$result = $this->process_submission( $_POST );
		if ( $result['ok'] ) {
			wp_send_json_success( $result );
		} else {
			wp_send_json_error( $result, 422 );
		}
	}

	/**
	 * Non-JS fallback endpoint.
	 */
	public function handle_post_fallback() {
		$result   = $this->process_submission( $_POST );
		$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/contact/' );
		$status   = $result['ok'] ? 'success' : 'error';
		$url      = add_query_arg(
			array(
				'ob_inq'  => $status,
				'ob_msg'  => rawurlencode( $result['message'] ),
			),
			$redirect
		);
		wp_safe_redirect( $url . '#quote-form' );
		exit;
	}
}
