<?php
/**
 * Class CyrSlugs
 *
 * Transliterates Cyrillic letters in post permalinks to their phonetic equivalent
 * in the Latin alphabet. Handles posts, pages, and optionally WooCommerce products.
 *
 * @package CyrSlugs
 * @version 2.1.0
 * @since 2.0.0
 * @author Petko Bossakov
 * @license GPL-3.0-or-later https://www.gnu.org/licenses/gpl.txt
 */
class CyrSlugs {

	/**
	 * @var WordPressSettingsFramework Instance of WordPress Settings Framework.
	 */
	protected $wpsf;

	/**
	 * @var array Array of Cyrillic characters.
	 */
	protected $cyrillic;

	/**
	 * @var array Array of corresponding Latin characters.
	 */
	protected $latin;

	/**
	 * CyrSlugs constructor.
	 *
	 * Initializes the plugin and sets up necessary hooks and settings.
	 */
	function __construct() {
		// Include necessary files
		require_once 'class-cyrslugsdata.php';
		require_once 'wp-settings-framework/class-wordpresssettingsframework.php';

		// Set Cyrillic and Latin character mappings
		$this->cyrillic    = CyrSlugsData::CYRILLIC;
		$this->latin       = CyrSlugsData::LATIN;
		$this->latin['SR'] = $this->latin['BS'];

		$this->wpsf = new WordPressSettingsFramework(
			plugin_dir_path( __FILE__ ) . 'settings/settings-general.php',
			'cyr_slugs_settings_general'
		);
		add_action( 'admin_menu', array( $this, 'settings_page' ), 20 );
		add_action(
			'wpsf_after_settings_cyr_slugs_settings_general',
			array( $this, 'output_button' )
		);
		add_action(
			'wp_ajax_cyr_slugs_update_existing',
			array( $this, 'update_existing' )
		);

		add_filter(
			'plugin_action_links_' . plugin_basename( __FILE__ ),
			array( $this, 'plugin_action_links' )
		);
		add_filter(
			'wp_insert_post_data',
			array( $this, 'filter_post_data' ),
			10,
			2
		);
	}

	/**
	 * Adds settings page for CyrSlugs plugin to WordPress admin menu.
	 */
	public function settings_page() {
		$this->wpsf->add_settings_page(
			array(
				'parent_slug' => 'options-general.php',
				'page_title'  => __( 'Cyrillic Permalinks', 'cyrillic-slugs' ),
				'menu_title'  => __( 'Cyrillic Permalinks', 'cyrillic-slugs' ),
				'capability'  => 'manage_options',
			)
		);
	}

	/**
	 * Outputs the "Romanize all existing permalinks" button in plugin settings page.
	 */
	public function output_button() {
		$warning = __(
			'WARNING: this will change post/category URLs and break any existing links',
			'cyrillic-slugs'
		);
		?>
		<p class="submit">
			<input
				type="button"
				class="button-primary"
				id="romanize-all"
				value="
				<?php
				esc_attr_e( 'Romanize all existing permalinks', 'cyrillic-slugs' );
				?>
				"
				onclick="if (confirm(<?php echo esc_attr( json_encode( $warning ) ); ?>)) {
					var oldvalue = jQuery(this).attr('value');
					jQuery(this).attr('value', 
					<?php
						echo esc_attr( json_encode( __( 'Please wait...', 'cyrillic-slugs' ) ) );
					?>
					);
					jQuery(this).prop('disabled', true);
					jQuery.post(
						ajaxurl,
						{'action': 'cyr_slugs_update_existing'},
						function(response) {
							alert(response);
							jQuery('#romanize-all').attr('value', oldvalue);
							jQuery('#romanize-all').prop('disabled', false);
						}
					).fail(function() {
						alert('An unexpected error occurred.')
					});
				}"><br>
			<strong><?php echo esc_html( $warning ); ?></strong>
		</p>
		<?php
	}

	/**
	 * Filters post data to transliterate the post name (slug) for posts and pages.
	 *
	 * @param array $data    Array of slashed post data.
	 * @param array $postarr Array of sanitized post data.
	 * @return array Modified post data.
	 */
	public function filter_post_data( $data, $postarr ) {
		// Skip draft and auto-draft posts
		if ( 'draft' === $data['post_status'] || 'auto-draft' === $data['post_status'] ) {
			return $data;
		}

		// Transliterate post name (slug) if it contains Cyrillic characters
		$data['post_name'] = wp_slash(
			$this->convert(
				$postarr['post_name'],
				$postarr['post_title']
			)
		);

		return $data;
	}

	/**
	 * Converts Cyrillic characters in a string to their Latin phonetic equivalent.
	 *
	 * @param string $name       Original string to convert (post slug).
	 * @param string $post_title Post title for fallback conversion.
	 * @param bool   $force      Whether to force conversion regardless of existing characters.
	 * @return string Converted string (transliterated slug).
	 */
	public function convert( $name, $post_title = '', $force = false ) {

		if ( $force ) {
			if ( ! $this->has_cyrillic( $post_title ) && ! $this->has_cyrillic( $name ) ) {
				return $name;
			}
		} elseif ( ! empty( $name ) && ! $this->has_cyrillic( $name ) ) {
			return $name;
		}

		$language = strtoupper(
			wpsf_get_setting(
				'cyr_slugs_settings_general',
				'general',
				'language'
			)
		);
		if ( empty( $language ) || ! isset( $this->latin[ $language ] ) ) {
			$language = 'RU';
		}
		$cyr_slug = $this->has_cyrillic( $name ) ?
			$name :
			stripslashes( $post_title );
		$cyr_slug = str_replace(
			$this->cyrillic,
			$this->latin[ $language ],
			$cyr_slug
		);
		$cyr_slug = preg_replace( '/[^a-z0-9]+/', '-', strtolower( $cyr_slug ) );
		$cyr_slug = preg_replace( '/\-+$/', '', $cyr_slug );
		return $cyr_slug;
	}

	/**
	 * Checks if a string contains Cyrillic characters.
	 *
	 * @param string $str String to check.
	 * @return bool True if string contains Cyrillic characters, false otherwise.
	 */
	public function has_cyrillic( $str ) {
		// Unicode-safe split string to characters
		preg_match_all( '`.`u', $str, $arr );
		if ( empty( $arr ) || empty( $arr[0] ) ) {
			return false;
		}
		$arr = $arr[0];

		foreach ( $arr as $char ) {
			if ( in_array( $char, $this->cyrillic, true ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Updates existing posts, pages, and WooCommerce products with transliterated slugs.
	 * Outputs the number of items updated.
	 */
	public function update_existing() {
		global $wpdb;

		// Define the post types to update
		$post_types = array( 'post', 'page', 'product' );

		// Retrieve all posts of specified types
		$posts = get_posts(
			array(
				'post_type'      => $post_types,
				'posts_per_page' => -1,
				'post_status'    => array( 'publish', 'private', 'pending', 'draft', 'future' ),
				'fields'         => 'ids',
			)
		);

		$updated_count = 0;

		foreach ( $posts as $post_id ) {
			$post = get_post( $post_id );
			if ( ! $post ) {
				continue;
			}

			$old_slug = $post->post_name;
			$new_slug = $this->convert( $old_slug, $post->post_title, true );

			if ( $new_slug !== $old_slug ) {
				wp_update_post(
					array(
						'ID'        => $post->ID,
						'post_name' => $new_slug,
					)
				);
				$updated_count++;
			}
		}

		echo sprintf(
			/* translators: 1: number of updated permalinks. */
			esc_html__( '%d permalink(s) were updated.', 'cyrillic-slugs' ),
			intval( $updated_count )
		);

		wp_die();
	}


	/**
	 * Adds settings link to plugin action links on plugins page.
	 *
	 * @param array $links Array of existing action links.
	 * @return array Modified array of action links.
	 */
	public function plugin_action_links( $links ) {
		$links[] = '<a href="' . esc_url(
			menu_page_url( 'cyr-slugs-settings-general-settings', false )
		) . '">Settings</a>';
		return $links;
	}
}
