<?php
/**
 * Main plugin class
 *
 * @package WP_Staff_Profiles
 */

defined( 'ABSPATH' ) || exit;

class WP_Staff_Profiles {

	/**
	 * Plugin instance
	 *
	 * @var WP_Staff_Profiles
	 */
	private static $instance = null;

	/**
	 * Custom user meta fields
	 *
	 * @var array
	 */
	private $custom_fields = array(
		'wsp_position'    => 'Position / Title',
		'wsp_bio'         => 'Professional Bio',
		'wsp_skills'      => 'Skills & Qualifications',
		'wsp_experience'  => 'Relevant Experience',
		'wsp_photo_id'    => 'Profile Photo',
		'wsp_linkedin'    => 'LinkedIn URL',
		'wsp_twitter'     => 'X (Twitter) URL',
		'wsp_facebook'    => 'Facebook URL',
		'wsp_instagram'   => 'Instagram URL',
		'wsp_github'      => 'GitHub URL',
		'wsp_website'     => 'Personal Website',
	);

	/**
	 * Social media icon SVGs
	 *
	 * @var array
	 */
	private $social_icons = array(
		'linkedin'  => '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>',
		'twitter'   => '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
		'facebook'  => '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
		'instagram' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.899 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.899-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678a6.162 6.162 0 100 12.324 6.162 6.162 0 100-12.324zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405a1.441 1.441 0 11-2.882 0 1.441 1.441 0 012.882 0z"/></svg>',
		'github'    => '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg>',
		'website'   => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
	);

	/**
	 * Get plugin instance
	 *
	 * @return WP_Staff_Profiles
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Initialize the plugin
	 */
	public function init() {
		add_action( 'init', array( $this, 'load_textdomain' ) );
		add_action( 'init', array( $this, 'register_blocks' ) );
		add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue_block_editor_assets' ) );

		// User profile fields
		add_action( 'show_user_profile', array( $this, 'render_user_profile_fields' ) );
		add_action( 'edit_user_profile', array( $this, 'render_user_profile_fields' ) );
		add_action( 'personal_options_update', array( $this, 'save_user_profile_fields' ) );
		add_action( 'edit_user_profile_update', array( $this, 'save_user_profile_fields' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );

		// REST API for editor
		add_action( 'rest_api_init', array( $this, 'register_rest_routes' ) );
	}

	/**
	 * Load plugin text domain
	 */
	public function load_textdomain() {
		load_plugin_textdomain(
			'wp-staff-profiles',
			false,
			dirname( plugin_basename( WSP_PLUGIN_FILE ) ) . '/languages/'
		);
	}

	/**
	 * Register Gutenberg blocks
	 */
	public function register_blocks() {
		if ( ! function_exists( 'register_block_type' ) ) {
			return;
		}

		// Single profile block — register from block.json for automatic asset handling
		register_block_type( WSP_PLUGIN_DIR . 'src/blocks/staff-profile', array(
			'render_callback' => array( $this, 'render_staff_profile_block' ),
			'attributes'      => array(
				'userId'         => array(
					'type'    => 'number',
					'default' => 0,
				),
				'layout'         => array(
					'type'    => 'string',
					'default' => 'horizontal',
				),
				'showBio'        => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showSkills'     => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showExperience' => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showSocial'     => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'enableSchema'   => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'companyName'    => array(
					'type'    => 'string',
					'default' => '',
				),
			),
		) );

		// Gallery block — register from block.json for automatic asset handling
		register_block_type( WSP_PLUGIN_DIR . 'src/blocks/staff-gallery', array(
			'render_callback' => array( $this, 'render_staff_gallery_block' ),
			'attributes'      => array(
				'userIds'        => array(
					'type'    => 'array',
					'default' => array(),
					'items'   => array(
						'type' => 'number',
					),
				),
				'columns'        => array(
					'type'    => 'number',
					'default' => 3,
				),
				'showBio'        => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'showSkills'     => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'showExperience' => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'showSocial'     => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'enableSchema'   => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'companyName'    => array(
					'type'    => 'string',
					'default' => '',
				),
				'sectionHeading' => array(
					'type'    => 'string',
					'default' => '',
				),
			),
		) );
	}

	/**
	 * Enqueue block editor assets
	 */
	public function enqueue_block_editor_assets() {
		// Single profile block
		$script_path = WSP_PLUGIN_DIR . 'build/staff-profile.js';
		$script_url  = WSP_PLUGIN_URL . 'build/staff-profile.js';

		if ( ! file_exists( $script_path ) ) {
			$script_url = WSP_PLUGIN_URL . 'src/blocks/staff-profile/index.js';
		}

		wp_enqueue_script(
			'wsp-staff-profile-block',
			$script_url,
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-data', 'wp-api-fetch' ),
			WSP_VERSION,
			true
		);

		wp_enqueue_style(
			'wsp-staff-profile-editor',
			WSP_PLUGIN_URL . 'src/blocks/staff-profile/editor.css',
			array( 'wp-edit-blocks' ),
			WSP_VERSION
		);

		// Gallery block
		$gallery_script_path = WSP_PLUGIN_DIR . 'build/staff-gallery.js';
		$gallery_script_url  = WSP_PLUGIN_URL . 'build/staff-gallery.js';

		if ( ! file_exists( $gallery_script_path ) ) {
			$gallery_script_url = WSP_PLUGIN_URL . 'src/blocks/staff-gallery/index.js';
		}

		wp_enqueue_script(
			'wsp-staff-gallery-block',
			$gallery_script_url,
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-data', 'wp-api-fetch' ),
			WSP_VERSION,
			true
		);

		wp_enqueue_style(
			'wsp-staff-gallery-editor',
			WSP_PLUGIN_URL . 'src/blocks/staff-gallery/editor.css',
			array( 'wp-edit-blocks' ),
			WSP_VERSION
		);

		wp_enqueue_media();
	}


	/**
	 * Enqueue admin assets for user profile page
	 *
	 * @param string $hook_suffix Current admin page.
	 */
	public function enqueue_admin_assets( $hook_suffix ) {
		if ( 'profile.php' !== $hook_suffix && 'user-edit.php' !== $hook_suffix ) {
			return;
		}

		wp_enqueue_media();

		wp_enqueue_style(
			'wsp-admin-profile',
			WSP_PLUGIN_URL . 'assets/css/admin-profile.css',
			array(),
			WSP_VERSION
		);

		wp_enqueue_script(
			'wsp-admin-profile',
			WSP_PLUGIN_URL . 'assets/js/admin-profile.js',
			array( 'jquery' ),
			WSP_VERSION,
			true
		);
	}

	/**
	 * Render custom fields on user profile page
	 *
	 * @param WP_User $user User object.
	 */
	public function render_user_profile_fields( $user ) {
		$position   = get_user_meta( $user->ID, 'wsp_position', true );
		$bio        = get_user_meta( $user->ID, 'wsp_bio', true );
		$skills     = get_user_meta( $user->ID, 'wsp_skills', true );
		$experience = get_user_meta( $user->ID, 'wsp_experience', true );
		$photo_id   = get_user_meta( $user->ID, 'wsp_photo_id', true );
		$photo_url  = $photo_id ? wp_get_attachment_image_url( absint( $photo_id ), 'medium' ) : '';

		$linkedin  = get_user_meta( $user->ID, 'wsp_linkedin', true );
		$twitter   = get_user_meta( $user->ID, 'wsp_twitter', true );
		$facebook  = get_user_meta( $user->ID, 'wsp_facebook', true );
		$instagram = get_user_meta( $user->ID, 'wsp_instagram', true );
		$github    = get_user_meta( $user->ID, 'wsp_github', true );
		$website   = get_user_meta( $user->ID, 'wsp_website', true );

		wp_nonce_field( 'wsp_save_profile_' . $user->ID, 'wsp_profile_nonce' );
		?>
		<h2><?php esc_html_e( 'Staff Profile', 'wp-staff-profiles' ); ?></h2>
		<table class="form-table" role="presentation">

			<tr class="wsp-field-photo">
				<th><label><?php esc_html_e( 'Profile Photo', 'wp-staff-profiles' ); ?></label></th>
				<td>
					<div class="wsp-photo-upload-wrap">
						<div class="wsp-photo-preview" id="wsp-photo-preview" style="<?php echo $photo_url ? '' : 'display:none;'; ?>">
							<img src="<?php echo esc_url( $photo_url ); ?>" alt="" id="wsp-photo-img" />
						</div>
						<input type="hidden" name="wsp_photo_id" id="wsp-photo-id" value="<?php echo esc_attr( $photo_id ); ?>" />
						<button type="button" class="button" id="wsp-upload-photo"><?php echo $photo_url ? esc_html__( 'Change Photo', 'wp-staff-profiles' ) : esc_html__( 'Upload Photo', 'wp-staff-profiles' ); ?></button>
						<button type="button" class="button wsp-remove-photo" id="wsp-remove-photo" style="<?php echo $photo_url ? '' : 'display:none;'; ?>"><?php esc_html_e( 'Remove', 'wp-staff-profiles' ); ?></button>
					</div>
					<p class="description"><?php esc_html_e( 'Upload a professional headshot photo. Recommended: square crop, minimum 400x400px.', 'wp-staff-profiles' ); ?></p>
				</td>
			</tr>

			<tr>
				<th><label for="wsp_position"><?php esc_html_e( 'Position / Title', 'wp-staff-profiles' ); ?></label></th>
				<td>
					<input type="text" name="wsp_position" id="wsp_position" value="<?php echo esc_attr( $position ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'e.g. Managing Partner', 'wp-staff-profiles' ); ?>" />
				</td>
			</tr>

			<tr>
				<th><label for="wsp_bio"><?php esc_html_e( 'Professional Bio', 'wp-staff-profiles' ); ?></label></th>
				<td>
					<textarea name="wsp_bio" id="wsp_bio" rows="8" class="large-text" placeholder="<?php esc_attr_e( 'Professional biography. Use double line breaks to separate paragraphs.', 'wp-staff-profiles' ); ?>"><?php echo esc_textarea( $bio ); ?></textarea>
					<p class="description wsp-char-count" data-wsp-field="wsp_bio" data-wsp-limit="200">
						<?php
						printf(
							/* translators: %d: character count */
							esc_html__( '%d characters entered. Gallery cards truncate bio at 200 characters. Full bio is shown on single profile cards.', 'wp-staff-profiles' ),
							mb_strlen( $bio )
						);
						?>
					</p>
					<p class="description"><?php esc_html_e( 'Use blank lines between paragraphs for proper formatting on the frontend.', 'wp-staff-profiles' ); ?></p>
				</td>
			</tr>

			<tr>
				<th><label for="wsp_skills"><?php esc_html_e( 'Skills & Qualifications', 'wp-staff-profiles' ); ?></label></th>
				<td>
					<textarea name="wsp_skills" id="wsp_skills" rows="5" class="large-text" placeholder="<?php esc_attr_e( 'One skill per line', 'wp-staff-profiles' ); ?>"><?php echo esc_textarea( $skills ); ?></textarea>
					<?php
					$skill_count = ! empty( $skills ) ? count( array_filter( array_map( 'trim', explode( "\n", $skills ) ) ) ) : 0;
					?>
					<p class="description wsp-line-count" data-wsp-field="wsp_skills" data-wsp-limit="5">
						<?php
						printf(
							/* translators: %d: number of skills entered */
							esc_html__( '%d skills entered. Gallery cards display a maximum of 5 skills. All skills are shown on single profile cards.', 'wp-staff-profiles' ),
							$skill_count
						);
						?>
					</p>
				</td>
			</tr>

			<tr>
				<th><label for="wsp_experience"><?php esc_html_e( 'Relevant Experience', 'wp-staff-profiles' ); ?></label></th>
				<td>
					<textarea name="wsp_experience" id="wsp_experience" rows="5" class="large-text" placeholder="<?php esc_attr_e( 'One experience item per line', 'wp-staff-profiles' ); ?>"><?php echo esc_textarea( $experience ); ?></textarea>
					<?php
					$exp_count = ! empty( $experience ) ? count( array_filter( array_map( 'trim', explode( "\n", $experience ) ) ) ) : 0;
					?>
					<p class="description wsp-line-count" data-wsp-field="wsp_experience" data-wsp-limit="3">
						<?php
						printf(
							/* translators: %d: number of experience items entered */
							esc_html__( '%d items entered. Gallery cards display a maximum of 3 experience items. All items are shown on single profile cards.', 'wp-staff-profiles' ),
							$exp_count
						);
						?>
					</p>
				</td>
			</tr>

		</table>

		<h3><?php esc_html_e( 'Social Media Links', 'wp-staff-profiles' ); ?></h3>
		<table class="form-table" role="presentation">

			<tr>
				<th><label for="wsp_linkedin"><?php esc_html_e( 'LinkedIn', 'wp-staff-profiles' ); ?></label></th>
				<td><input type="url" name="wsp_linkedin" id="wsp_linkedin" value="<?php echo esc_url( $linkedin ); ?>" class="regular-text" placeholder="https://linkedin.com/in/username" /></td>
			</tr>

			<tr>
				<th><label for="wsp_twitter"><?php esc_html_e( 'X (Twitter)', 'wp-staff-profiles' ); ?></label></th>
				<td><input type="url" name="wsp_twitter" id="wsp_twitter" value="<?php echo esc_url( $twitter ); ?>" class="regular-text" placeholder="https://x.com/username" /></td>
			</tr>

			<tr>
				<th><label for="wsp_facebook"><?php esc_html_e( 'Facebook', 'wp-staff-profiles' ); ?></label></th>
				<td><input type="url" name="wsp_facebook" id="wsp_facebook" value="<?php echo esc_url( $facebook ); ?>" class="regular-text" placeholder="https://facebook.com/username" /></td>
			</tr>

			<tr>
				<th><label for="wsp_instagram"><?php esc_html_e( 'Instagram', 'wp-staff-profiles' ); ?></label></th>
				<td><input type="url" name="wsp_instagram" id="wsp_instagram" value="<?php echo esc_url( $instagram ); ?>" class="regular-text" placeholder="https://instagram.com/username" /></td>
			</tr>

			<tr>
				<th><label for="wsp_github"><?php esc_html_e( 'GitHub', 'wp-staff-profiles' ); ?></label></th>
				<td><input type="url" name="wsp_github" id="wsp_github" value="<?php echo esc_url( $github ); ?>" class="regular-text" placeholder="https://github.com/username" /></td>
			</tr>

			<tr>
				<th><label for="wsp_website"><?php esc_html_e( 'Personal Website', 'wp-staff-profiles' ); ?></label></th>
				<td><input type="url" name="wsp_website" id="wsp_website" value="<?php echo esc_url( $website ); ?>" class="regular-text" placeholder="https://example.com" /></td>
			</tr>

		</table>
		<?php
	}

	/**
	 * Save custom user profile fields
	 *
	 * @param int $user_id User ID.
	 */
	public function save_user_profile_fields( $user_id ) {
		if ( ! current_user_can( 'edit_user', $user_id ) ) {
			return;
		}

		if ( ! isset( $_POST['wsp_profile_nonce'] ) || ! wp_verify_nonce( $_POST['wsp_profile_nonce'], 'wsp_save_profile_' . $user_id ) ) {
			return;
		}

		// Text fields
		$text_fields = array( 'wsp_position' );
		foreach ( $text_fields as $field ) {
			if ( isset( $_POST[ $field ] ) ) {
				update_user_meta( $user_id, $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
			}
		}

		// Textarea fields (preserve line breaks)
		$textarea_fields = array( 'wsp_bio', 'wsp_skills', 'wsp_experience' );
		foreach ( $textarea_fields as $field ) {
			if ( isset( $_POST[ $field ] ) ) {
				update_user_meta( $user_id, $field, sanitize_textarea_field( wp_unslash( $_POST[ $field ] ) ) );
			}
		}

		// Photo ID
		if ( isset( $_POST['wsp_photo_id'] ) ) {
			$photo_id = absint( $_POST['wsp_photo_id'] );
			if ( $photo_id ) {
				update_user_meta( $user_id, 'wsp_photo_id', $photo_id );
			} else {
				delete_user_meta( $user_id, 'wsp_photo_id' );
			}
		}

		// URL fields
		$url_fields = array( 'wsp_linkedin', 'wsp_twitter', 'wsp_facebook', 'wsp_instagram', 'wsp_github', 'wsp_website' );
		foreach ( $url_fields as $field ) {
			if ( isset( $_POST[ $field ] ) ) {
				$url = esc_url_raw( wp_unslash( $_POST[ $field ] ) );
				if ( ! empty( $url ) ) {
					update_user_meta( $user_id, $field, $url );
				} else {
					delete_user_meta( $user_id, $field );
				}
			}
		}
	}

	/**
	 * Register REST API routes
	 */
	public function register_rest_routes() {
		register_rest_route( 'wsp/v1', '/users', array(
			'methods'             => 'GET',
			'callback'            => array( $this, 'rest_get_users' ),
			'permission_callback' => function () {
				return current_user_can( 'edit_posts' );
			},
		) );

		register_rest_route( 'wsp/v1', '/user/(?P<id>\d+)', array(
			'methods'             => 'GET',
			'callback'            => array( $this, 'rest_get_user' ),
			'permission_callback' => function () {
				return current_user_can( 'edit_posts' );
			},
			'args'                => array(
				'id' => array(
					'validate_callback' => function ( $param ) {
						return is_numeric( $param );
					},
				),
			),
		) );
	}

	/**
	 * REST: Get all users for the selector
	 *
	 * @return WP_REST_Response
	 */
	public function rest_get_users() {
		$users = get_users( array(
			'orderby' => 'display_name',
			'order'   => 'ASC',
			'fields'  => array( 'ID', 'display_name' ),
		) );

		$result = array();
		foreach ( $users as $user ) {
			$result[] = array(
				'id'   => $user->ID,
				'name' => $user->display_name,
			);
		}

		return rest_ensure_response( $result );
	}

	/**
	 * REST: Get single user profile data
	 *
	 * @param WP_REST_Request $request REST request.
	 * @return WP_REST_Response
	 */
	public function rest_get_user( $request ) {
		$user_id = absint( $request['id'] );
		$user    = get_user_by( 'ID', $user_id );

		if ( ! $user ) {
			return new WP_Error( 'user_not_found', __( 'User not found.', 'wp-staff-profiles' ), array( 'status' => 404 ) );
		}

		return rest_ensure_response( $this->get_user_profile_data( $user_id ) );
	}

	/**
	 * Get all profile data for a user
	 *
	 * @param int $user_id User ID.
	 * @return array Profile data.
	 */
	private function get_user_profile_data( $user_id ) {
		$user = get_user_by( 'ID', $user_id );
		if ( ! $user ) {
			return array();
		}

		$photo_id  = get_user_meta( $user_id, 'wsp_photo_id', true );
		$photo_url = '';
		if ( $photo_id ) {
			$photo_url = wp_get_attachment_image_url( absint( $photo_id ), 'medium_large' );
		}
		if ( empty( $photo_url ) ) {
			$photo_url = get_avatar_url( $user_id, array( 'size' => 400 ) );
		}

		$skills_raw     = get_user_meta( $user_id, 'wsp_skills', true );
		$experience_raw = get_user_meta( $user_id, 'wsp_experience', true );

		$skills     = ! empty( $skills_raw ) ? array_filter( array_map( 'trim', explode( "\n", $skills_raw ) ) ) : array();
		$experience = ! empty( $experience_raw ) ? array_filter( array_map( 'trim', explode( "\n", $experience_raw ) ) ) : array();

		$social = array();
		$social_fields = array( 'wsp_linkedin', 'wsp_twitter', 'wsp_facebook', 'wsp_instagram', 'wsp_github', 'wsp_website' );
		foreach ( $social_fields as $field ) {
			$value = get_user_meta( $user_id, $field, true );
			if ( ! empty( $value ) ) {
				$key = str_replace( 'wsp_', '', $field );
				$social[ $key ] = $value;
			}
		}

		return array(
			'id'         => $user_id,
			'name'       => $user->display_name,
			'position'   => get_user_meta( $user_id, 'wsp_position', true ),
			'bio'        => get_user_meta( $user_id, 'wsp_bio', true ),
			'photoUrl'   => $photo_url,
			'skills'     => array_values( $skills ),
			'experience' => array_values( $experience ),
			'social'     => $social,
		);
	}

	/**
	 * Format bio text into proper paragraphs
	 *
	 * @param string $bio Raw bio text.
	 * @return string Formatted HTML.
	 */
	private function format_bio( $bio ) {
		if ( empty( $bio ) ) {
			return '';
		}

		// Normalize line endings
		$text = str_replace( "\r\n", "\n", $bio );
		$text = str_replace( "\r", "\n", $text );
		// Join lines not separated by a blank line (soft wraps)
		$text = preg_replace( '/(?<!\n)\n(?!\n)/', ' ', $text );
		return wpautop( $text );
	}

	/**
	 * Render social links HTML
	 *
	 * @param array  $social     Social media links.
	 * @param string $staff_name Staff member name for aria-label.
	 * @return string HTML output.
	 */
	private function render_social_links( $social, $staff_name = '' ) {
		if ( empty( $social ) ) {
			return '';
		}

		$aria_label = ! empty( $staff_name )
			? sprintf( __( 'Social links for %s', 'wp-staff-profiles' ), $staff_name )
			: __( 'Social links', 'wp-staff-profiles' );

		$html = '<nav class="wsp-staff-social" aria-label="' . esc_attr( $aria_label ) . '">';
		foreach ( $social as $platform => $url ) {
			if ( isset( $this->social_icons[ $platform ] ) ) {
				$html .= '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer" class="wsp-social-link wsp-social-' . esc_attr( $platform ) . '" title="' . esc_attr( ucfirst( $platform ) ) . '">';
				$html .= $this->social_icons[ $platform ];
				$html .= '<span class="screen-reader-text">' . esc_html( ucfirst( $platform ) ) . '</span>';
				$html .= '</a>';
			}
		}
		$html .= '</nav>';

		return $html;
	}

	/**
	 * Render staff profile block
	 *
	 * @param array $attributes Block attributes.
	 * @return string Block HTML output.
	 */
	public function render_staff_profile_block( $attributes ) {
		$user_id         = isset( $attributes['userId'] ) ? absint( $attributes['userId'] ) : 0;
		$show_bio        = isset( $attributes['showBio'] ) ? (bool) $attributes['showBio'] : true;
		$show_skills     = isset( $attributes['showSkills'] ) ? (bool) $attributes['showSkills'] : true;
		$show_experience = isset( $attributes['showExperience'] ) ? (bool) $attributes['showExperience'] : true;
		$show_social     = isset( $attributes['showSocial'] ) ? (bool) $attributes['showSocial'] : true;
		$enable_schema   = isset( $attributes['enableSchema'] ) ? (bool) $attributes['enableSchema'] : true;
		$company_name    = isset( $attributes['companyName'] ) ? sanitize_text_field( $attributes['companyName'] ) : '';
		$layout          = isset( $attributes['layout'] ) ? sanitize_key( $attributes['layout'] ) : 'horizontal';

		$allowed_layouts = array( 'horizontal', 'stacked', 'banner', 'compact-sidebar', 'minimal', 'compact-bio' );
		if ( ! in_array( $layout, $allowed_layouts, true ) ) {
			$layout = 'horizontal';
		}

		if ( ! $user_id ) {
			return '';
		}

		$profile = $this->get_user_profile_data( $user_id );
		if ( empty( $profile ) || empty( $profile['name'] ) ) {
			return '';
		}

		$staff_name = $profile['name'];
		$position   = $profile['position'];
		$bio        = $profile['bio'];
		$photo_url  = $profile['photoUrl'];
		$skills     = $profile['skills'];
		$experience = $profile['experience'];
		$social     = $profile['social'];

		$has_photo      = ! empty( $photo_url );
		$has_position   = ! empty( $position );
		$has_bio        = $show_bio && ! empty( $bio );
		$has_skills     = $show_skills && ! empty( $skills );
		$has_experience = $show_experience && ! empty( $experience );
		$has_social     = $show_social && ! empty( $social );

		$formatted_bio = $has_bio ? $this->format_bio( $bio ) : '';

		ob_start();
		?>
		<article class="wsp-staff-card wsp-layout-<?php echo esc_attr( $layout ); ?> wsp-fade-in" aria-label="<?php echo esc_attr( sprintf( __( 'Staff profile: %s', 'wp-staff-profiles' ), $staff_name ) ); ?>">

			<?php if ( 'banner' === $layout ) : ?>
				<div class="wsp-staff-banner"></div>
			<?php endif; ?>

			<div class="wsp-staff-card-inner">
				<?php if ( $has_photo ) : ?>
					<div class="wsp-staff-photo">
						<img
							src="<?php echo esc_url( $photo_url ); ?>"
							alt="<?php echo esc_attr( sprintf( __( 'Photo of %s', 'wp-staff-profiles' ), $staff_name ) ); ?>"
							loading="lazy"
							decoding="async"
							class="wsp-staff-img"
							width="200"
							height="200"
						/>
					</div>
				<?php endif; ?>

				<header class="wsp-staff-header">
					<h3 class="wsp-staff-name"><?php echo esc_html( $staff_name ); ?></h3>
					<?php if ( $has_position ) : ?>
						<p class="wsp-staff-position"><?php echo esc_html( $position ); ?></p>
					<?php endif; ?>

					<?php if ( $has_social ) : ?>
						<?php echo $this->render_social_links( $social, $staff_name ); ?>
					<?php endif; ?>
				</header>

				<div class="wsp-staff-content">
					<?php if ( $has_bio ) : ?>
						<div class="wsp-staff-bio">
							<?php echo $formatted_bio; ?>
						</div>
					<?php endif; ?>

					<?php if ( $has_skills ) : ?>
						<div class="wsp-staff-skills">
							<h4 class="wsp-staff-section-title"><?php esc_html_e( 'Skills & Qualifications', 'wp-staff-profiles' ); ?></h4>
							<ul class="wsp-staff-list">
								<?php foreach ( $skills as $skill ) : ?>
									<li><?php echo esc_html( $skill ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<?php if ( $has_experience ) : ?>
						<div class="wsp-staff-experience">
							<h4 class="wsp-staff-section-title"><?php esc_html_e( 'Relevant Experience', 'wp-staff-profiles' ); ?></h4>
							<ul class="wsp-staff-list">
								<?php foreach ( $experience as $item ) : ?>
									<li><?php echo esc_html( $item ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
				</div>
			</div>

		</article>

		<?php if ( $enable_schema ) : ?>
			<?php echo $this->render_person_schema( $staff_name, $position, $bio, $photo_url, $skills, $social, $company_name ); ?>
		<?php endif; ?>

		<?php
		return ob_get_clean();
	}

	/**
	 * Render staff gallery block
	 *
	 * @param array $attributes Block attributes.
	 * @return string Block HTML output.
	 */
	public function render_staff_gallery_block( $attributes ) {
		$user_ids        = isset( $attributes['userIds'] ) ? array_map( 'absint', $attributes['userIds'] ) : array();
		$columns         = isset( $attributes['columns'] ) ? absint( $attributes['columns'] ) : 3;
		$show_bio        = isset( $attributes['showBio'] ) ? (bool) $attributes['showBio'] : false;
		$show_skills     = isset( $attributes['showSkills'] ) ? (bool) $attributes['showSkills'] : false;
		$show_experience = isset( $attributes['showExperience'] ) ? (bool) $attributes['showExperience'] : false;
		$show_social     = isset( $attributes['showSocial'] ) ? (bool) $attributes['showSocial'] : true;
		$enable_schema   = isset( $attributes['enableSchema'] ) ? (bool) $attributes['enableSchema'] : true;
		$company_name    = isset( $attributes['companyName'] ) ? sanitize_text_field( $attributes['companyName'] ) : '';
		$heading         = isset( $attributes['sectionHeading'] ) ? sanitize_text_field( $attributes['sectionHeading'] ) : '';

		if ( empty( $user_ids ) ) {
			return '';
		}

		$profiles = array();
		foreach ( $user_ids as $uid ) {
			$data = $this->get_user_profile_data( $uid );
			if ( ! empty( $data ) && ! empty( $data['name'] ) ) {
				$profiles[] = $data;
			}
		}

		if ( empty( $profiles ) ) {
			return '';
		}

		ob_start();
		?>
		<section class="wsp-staff-gallery" style="--wsp-gallery-columns: <?php echo esc_attr( $columns ); ?>;" aria-label="<?php echo esc_attr( ! empty( $heading ) ? $heading : __( 'Staff profiles', 'wp-staff-profiles' ) ); ?>">

			<?php if ( ! empty( $heading ) ) : ?>
				<h2 class="wsp-gallery-heading wsp-fade-in"><?php echo esc_html( $heading ); ?></h2>
			<?php endif; ?>

			<div class="wsp-gallery-grid">
				<?php foreach ( $profiles as $index => $profile ) :
					$delay = $index * 100;
				?>
					<article class="wsp-gallery-card wsp-fade-in" data-wsp-delay="<?php echo esc_attr( $delay ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Staff profile: %s', 'wp-staff-profiles' ), $profile['name'] ) ); ?>">

						<?php if ( ! empty( $profile['photoUrl'] ) ) : ?>
							<div class="wsp-gallery-photo">
								<img
									src="<?php echo esc_url( $profile['photoUrl'] ); ?>"
									alt="<?php echo esc_attr( sprintf( __( 'Photo of %s', 'wp-staff-profiles' ), $profile['name'] ) ); ?>"
									loading="lazy"
									decoding="async"
									class="wsp-gallery-img"
									width="140"
									height="140"
								/>
							</div>
						<?php endif; ?>

						<div class="wsp-gallery-info">
							<h3 class="wsp-gallery-name"><?php echo esc_html( $profile['name'] ); ?></h3>

							<?php if ( ! empty( $profile['position'] ) ) : ?>
								<p class="wsp-gallery-position"><?php echo esc_html( $profile['position'] ); ?></p>
							<?php endif; ?>

							<?php if ( $show_social && ! empty( $profile['social'] ) ) : ?>
								<div class="wsp-gallery-social">
									<?php echo $this->render_social_links( $profile['social'], $profile['name'] ); ?>
								</div>
							<?php endif; ?>

							<?php if ( $show_bio && ! empty( $profile['bio'] ) ) : ?>
								<div class="wsp-gallery-bio">
									<?php
									// Truncate bio for gallery cards
									$bio_text = wp_strip_all_tags( $profile['bio'] );
									$bio_text = str_replace( array( "\r\n", "\r", "\n" ), ' ', $bio_text );
									// Count characters, not bytes, so an accented letter is never cut in half.
									if ( function_exists( 'mb_strlen' ) ) {
										if ( mb_strlen( $bio_text, 'UTF-8' ) > 200 ) {
											$bio_text = mb_substr( $bio_text, 0, 200, 'UTF-8' ) . '...';
										}
									} elseif ( strlen( $bio_text ) > 200 ) {
										$bio_text = wp_html_excerpt( $bio_text, 200, '...' );
									}
									?>
									<p><?php echo esc_html( $bio_text ); ?></p>
								</div>
							<?php endif; ?>

							<?php if ( $show_skills && ! empty( $profile['skills'] ) ) : ?>
								<div class="wsp-gallery-skills">
									<h4 class="wsp-staff-section-title"><?php esc_html_e( 'Skills', 'wp-staff-profiles' ); ?></h4>
									<ul class="wsp-staff-list">
										<?php foreach ( array_slice( $profile['skills'], 0, 5 ) as $skill ) : ?>
											<li><?php echo esc_html( $skill ); ?></li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endif; ?>

							<?php if ( $show_experience && ! empty( $profile['experience'] ) ) : ?>
								<div class="wsp-gallery-experience">
									<h4 class="wsp-staff-section-title"><?php esc_html_e( 'Experience', 'wp-staff-profiles' ); ?></h4>
									<ul class="wsp-staff-list">
										<?php foreach ( array_slice( $profile['experience'], 0, 3 ) as $item ) : ?>
											<li><?php echo esc_html( $item ); ?></li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endif; ?>
						</div>

					</article>
				<?php endforeach; ?>
			</div>

		</section>

		<?php if ( $enable_schema ) : ?>
			<?php foreach ( $profiles as $profile ) : ?>
				<?php echo $this->render_person_schema(
					$profile['name'],
					$profile['position'],
					$profile['bio'],
					$profile['photoUrl'],
					$profile['skills'],
					$profile['social'],
					$company_name
				); ?>
			<?php endforeach; ?>
		<?php endif; ?>

		<?php
		return ob_get_clean();
	}

	/**
	 * Generate JSON-LD Person schema
	 *
	 * @param string $name        Staff name.
	 * @param string $position    Job title.
	 * @param string $bio         Biography.
	 * @param string $photo_url   Photo URL.
	 * @param array  $skills      Skills list.
	 * @param array  $social      Social links.
	 * @param string $company     Company name.
	 * @return string Script tag with JSON-LD.
	 */
	private function render_person_schema( $name, $position, $bio, $photo_url, $skills, $social, $company ) {
		if ( empty( $name ) ) {
			return '';
		}

		$schema = array(
			'@context' => 'https://schema.org',
			'@type'    => 'Person',
			'name'     => $name,
		);

		if ( ! empty( $position ) ) {
			$schema['jobTitle'] = $position;
		}

		if ( ! empty( $bio ) ) {
			$schema['description'] = wp_strip_all_tags( $bio );
		}

		if ( ! empty( $photo_url ) ) {
			$schema['image'] = $photo_url;
		}

		if ( ! empty( $skills ) ) {
			$schema['knowsAbout'] = array_values( $skills );
		}

		if ( ! empty( $company ) ) {
			$schema['worksFor'] = array(
				'@type' => 'Organization',
				'name'  => $company,
			);
		}

		$same_as = array();
		if ( ! empty( $social ) ) {
			foreach ( $social as $url ) {
				$same_as[] = $url;
			}
		}
		if ( ! empty( $same_as ) ) {
			$schema['sameAs'] = $same_as;
		}

		return '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
	}

	/**
	 * Plugin activation
	 */
	public static function activate() {
		flush_rewrite_rules();
	}

	/**
	 * Plugin deactivation
	 */
	public static function deactivate() {
		flush_rewrite_rules();
	}
}
