<?php
/**
 * Theme settings screen: Appearance -> FetchFolio Next.
 *
 * Tabbed admin page. The General and Social Links tabs are functional;
 * the remaining tabs are placeholders until their modules land.
 *
 * @package fetchfolio-next
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Available settings tabs.
 *
 * @return array<string, string>
 */
function ffn_settings_tabs(): array {
	return array(
		'general'    => __( 'General', 'fetchfolio-next' ),
		'profile'    => __( 'Profile', 'fetchfolio-next' ),
		'ascii'      => __( 'ASCII Art', 'fetchfolio-next' ),
		'social'     => __( 'Social Links', 'fetchfolio-next' ),
		'colors'     => __( 'Colors', 'fetchfolio-next' ),
		'ansi'       => __( 'ANSI Colors', 'fetchfolio-next' ),
		'typography' => __( 'Typography', 'fetchfolio-next' ),
		'io'         => __( 'Import / Export', 'fetchfolio-next' ),
	);
}

/**
 * Register the settings submenu page.
 *
 * @return void
 */
function ffn_add_settings_page(): void {
	add_theme_page(
		__( 'FetchFolio Next', 'fetchfolio-next' ),
		__( 'FetchFolio Next', 'fetchfolio-next' ),
		'edit_theme_options',
		'fetchfolio-next',
		'ffn_render_settings_page'
	);
}
add_action( 'admin_menu', 'ffn_add_settings_page' );

/**
 * Enqueue settings screen assets.
 *
 * @param string $hook Current admin page hook.
 * @return void
 */
function ffn_settings_page_assets( string $hook ): void {
	if ( 'appearance_page_fetchfolio-next' !== $hook ) {
		return;
	}
	wp_enqueue_style( 'ffn-admin', get_theme_file_uri( '/css/admin.css' ), array(), FETCHFOLIO_NEXT_VERSION );
	wp_enqueue_script( 'ffn-settings', get_theme_file_uri( '/assets/js/settings.js' ), array(), FETCHFOLIO_NEXT_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'ffn_settings_page_assets' );

/**
 * Render the settings screen.
 *
 * @return void
 */
function ffn_render_settings_page(): void {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$tabs    = ffn_settings_tabs();
	$current = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general';
	if ( ! isset( $tabs[ $current ] ) ) {
		$current = 'general';
	}
	?>
	<div class="wrap ffn-settings">
		<h1><?php esc_html_e( 'FetchFolio Next', 'fetchfolio-next' ); ?></h1>

		<?php if ( isset( $_GET['updated'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'fetchfolio-next' ); ?></p></div>
		<?php endif; ?>

		<nav class="nav-tab-wrapper" aria-label="<?php esc_attr_e( 'Settings sections', 'fetchfolio-next' ); ?>">
			<?php foreach ( $tabs as $slug => $label ) : ?>
				<a class="nav-tab <?php echo $slug === $current ? 'nav-tab-active' : ''; ?>"
					href="<?php echo esc_url( add_query_arg( array( 'page' => 'fetchfolio-next', 'tab' => $slug ), admin_url( 'themes.php' ) ) ); ?>">
					<?php echo esc_html( $label ); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<?php
		if ( 'general' === $current ) {
			ffn_render_settings_general();
		} elseif ( 'social' === $current ) {
			ffn_render_settings_social();
		} else {
			ffn_render_settings_placeholder( $tabs[ $current ] );
		}
		?>
	</div>
	<?php
}

/**
 * Render the General tab form.
 *
 * @return void
 */
function ffn_render_settings_general(): void {
	$identity = ffn_get_option( 'identity' );
	$home     = ffn_get_option( 'home' );
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="ffn_save_settings">
		<?php wp_nonce_field( 'ffn_save_settings' ); ?>
		<input type="hidden" name="ffn_tab" value="general">

		<h2><?php esc_html_e( 'Terminal identity', 'fetchfolio-next' ); ?></h2>
		<table class="form-table" role="presentation"><tbody>
			<tr>
				<th scope="row"><label for="ffn_user"><?php esc_html_e( 'Terminal user', 'fetchfolio-next' ); ?></label></th>
				<td><input class="regular-text" id="ffn_user" name="user" value="<?php echo esc_attr( $identity['user'] ?? 'fetch' ); ?>"></td>
			</tr>
			<tr>
				<th scope="row"><label for="ffn_host"><?php esc_html_e( 'Terminal host', 'fetchfolio-next' ); ?></label></th>
				<td><input class="regular-text" id="ffn_host" name="host" value="<?php echo esc_attr( $identity['host'] ?? 'folio' ); ?>"></td>
			</tr>
		</tbody></table>

		<h2><?php esc_html_e( 'Homepage text', 'fetchfolio-next' ); ?></h2>
		<table class="form-table" role="presentation"><tbody>
			<tr>
				<th scope="row"><label for="ffn_about_label"><?php esc_html_e( 'About label', 'fetchfolio-next' ); ?></label></th>
				<td><input class="regular-text" id="ffn_about_label" name="about_label" value="<?php echo esc_attr( $home['about_label'] ?? 'about:' ); ?>"></td>
			</tr>
			<tr>
				<th scope="row"><label for="ffn_about_text"><?php esc_html_e( 'About text', 'fetchfolio-next' ); ?></label></th>
				<td>
					<textarea class="large-text" rows="4" id="ffn_about_text" name="about_text"><?php echo esc_textarea( $home['about_text'] ?? '' ); ?></textarea>
				</td>
			</tr>
		</tbody></table>

		<?php submit_button( __( 'Save Settings', 'fetchfolio-next' ) ); ?>
	</form>
	<?php
}

/**
 * Render the Social Links tab form.
 *
 * Repeatable rows: bracket label, target URL, and visibility. Rows with
 * an empty label and URL are dropped on save; rows with only a URL get
 * their label from the URL host.
 *
 * @return void
 */
function ffn_render_settings_social(): void {
	$links = ffn_get_option( 'social' );
	if ( ! is_array( $links ) ) {
		$links = array();
	}
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="ffn_save_settings">
		<?php wp_nonce_field( 'ffn_save_settings' ); ?>
		<input type="hidden" name="ffn_tab" value="social">

		<h2><?php esc_html_e( 'Social links', 'fetchfolio-next' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Shown on the homepage as text buttons like [gh]. The label is the text inside the brackets; leave the URL empty to hide a button. Nothing appears on the homepage until you add links here (maximum 6).', 'fetchfolio-next' ); ?></p>

		<div class="ffn-social-rows" id="ffn-social-rows">
			<?php foreach ( $links as $ffn_i => $link ) : ?>
				<div class="ffn-social-row">
					<label>
						<span class="ffn-row-label"><?php esc_html_e( 'Label', 'fetchfolio-next' ); ?></span>
						<input type="text" name="social_label[<?php echo (int) $ffn_i; ?>]"
							value="<?php echo esc_attr( (string) ( $link['label'] ?? '' ) ); ?>" maxlength="32">
					</label>
					<label>
						<span class="ffn-row-label"><?php esc_html_e( 'URL', 'fetchfolio-next' ); ?></span>
						<input type="text" name="social_url[<?php echo (int) $ffn_i; ?>]"
							value="<?php echo esc_attr( (string) ( $link['url'] ?? '' ) ); ?>">
					</label>
					<label class="ffn-row-visible">
						<input type="hidden" name="social_visible[<?php echo (int) $ffn_i; ?>]" value="0">
						<input type="checkbox" name="social_visible[<?php echo (int) $ffn_i; ?>]" value="1" <?php checked( ! isset( $link['visible'] ) || $link['visible'] ); ?>>
						<?php esc_html_e( 'Visible', 'fetchfolio-next' ); ?>
					</label>
					<button type="button" class="button ffn-social-remove"><?php esc_html_e( 'Remove', 'fetchfolio-next' ); ?></button>
				</div>
			<?php endforeach; ?>
		</div>

		<template id="ffn-social-row-template">
			<div class="ffn-social-row">
				<label>
					<span class="ffn-row-label">Label</span>
					<input type="text" name="social_label[INDEX]">
				</label>
				<label>
					<span class="ffn-row-label">URL</span>
					<input type="text" name="social_url[INDEX]">
				</label>
				<label class="ffn-row-visible">
					<input type="hidden" name="social_visible[INDEX]" value="0">
					<input type="checkbox" name="social_visible[INDEX]" value="1" checked>
					Visible
				</label>
				<button type="button" class="button ffn-social-remove">Remove</button>
			</div>
		</template>

		<p>
			<button type="button" class="button" id="ffn-social-add"><?php esc_html_e( 'Add link', 'fetchfolio-next' ); ?></button>
		</p>

		<?php submit_button( __( 'Save Settings', 'fetchfolio-next' ) ); ?>
	</form>
	<?php
}

/**
 * Render a placeholder notice for tabs whose module is not built yet.
 *
 * @param string $label Tab label.
 * @return void
 */
function ffn_render_settings_placeholder( string $label ): void {
	printf(
		'<div class="notice notice-info"><p>%s</p></div>',
		esc_html(
			sprintf(
				/* translators: %s: settings tab label */
				__( 'The %s panel is planned and will be added together with its module. Nothing is saved on this tab yet.', 'fetchfolio-next' ),
				$label
			)
		)
	);
}

/**
 * Save handler for the settings forms (one handler per tab via ffn_tab).
 *
 * @return void
 */
function ffn_save_settings(): void {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to change these settings.', 'fetchfolio-next' ) );
	}
	check_admin_referer( 'ffn_save_settings' );

	$input = wp_unslash( $_POST );
	$tab   = sanitize_key( $input['ffn_tab'] ?? 'general' );

	if ( 'social' === $tab ) {
		ffn_save_social_settings( $input );
	} else {
		ffn_save_general_settings( $input );
	}

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'    => 'fetchfolio-next',
				'tab'     => $tab,
				'updated' => '1',
			),
			admin_url( 'themes.php' )
		)
	);
	exit;
}
add_action( 'admin_post_ffn_save_settings', 'ffn_save_settings' );

/**
 * Save the General tab: terminal identity and homepage text.
 *
 * @param array<string, mixed> $input Unslashed request data.
 * @return void
 */
function ffn_save_general_settings( array $input ): void {
	$identity           = ffn_get_option( 'identity' );
	$identity['user']   = sanitize_text_field( $input['user'] ?? 'fetch' );
	$identity['host']   = sanitize_text_field( $input['host'] ?? 'folio' );
	ffn_update_option( 'identity', $identity );

	$home                = ffn_get_option( 'home' );
	$home['about_label'] = sanitize_text_field( $input['about_label'] ?? 'about:' );
	$home['about_text']  = sanitize_textarea_field( $input['about_text'] ?? '' );
	ffn_update_option( 'home', $home );
}

/**
 * Save the Social Links tab: label, URL, and visibility per row.
 *
 * @param array<string, mixed> $input Unslashed request data.
 * @return void
 */
function ffn_save_social_settings( array $input ): void {
	$labels  = ( isset( $input['social_label'] ) && is_array( $input['social_label'] ) ) ? $input['social_label'] : array();
	$urls    = ( isset( $input['social_url'] ) && is_array( $input['social_url'] ) ) ? $input['social_url'] : array();
	$visible = ( isset( $input['social_visible'] ) && is_array( $input['social_visible'] ) ) ? $input['social_visible'] : array();

	$links = array();
	foreach ( $labels as $index => $raw_label ) {
		$label = sanitize_text_field( (string) $raw_label );
		$url   = trim( (string) ( $urls[ $index ] ?? '' ) );
		if ( '' !== $url && ! preg_match( '~^https?://~i', $url ) ) {
			$url = 'https://' . $url;
		}
		$url = esc_url_raw( $url );

		// Skip rows the user left completely empty.
		if ( '' === $label && '' === $url ) {
			continue;
		}
		if ( '' === $url ) {
			continue;
		}
		// A URL without a label falls back to its host name.
		if ( '' === $label ) {
			$label = (string) wp_parse_url( $url, PHP_URL_HOST );
			$label = preg_replace( '/^www\./', '', $label );
		}

		$links[] = array(
			'label'   => $label,
			'url'     => $url,
			'visible' => ! empty( $visible[ $index ] ),
		);
	}
	// Hard cap: the homepage shows at most 6 social links.
	$links = array_slice( $links, 0, 6 );
	ffn_update_option( 'social', $links );
}
