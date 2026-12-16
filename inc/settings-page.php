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
		'homepage'   => __( 'Homepage', 'fetchfolio-next' ),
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

		<?php if ( isset( $_GET['ffn_error'] ) ) : ?>
			<div class="notice notice-error is-dismissible"><p><?php echo esc_html( ffn_import_error_message( sanitize_key( wp_unslash( $_GET['ffn_error'] ) ) ) ); ?></p></div>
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
		} elseif ( 'homepage' === $current ) {
			ffn_render_settings_homepage();
		} elseif ( 'profile' === $current ) {
			ffn_render_settings_profile();
		} elseif ( 'ascii' === $current ) {
			ffn_render_settings_ascii();
		} elseif ( 'colors' === $current ) {
			ffn_render_settings_colors();
		} elseif ( 'ansi' === $current ) {
			ffn_render_settings_ansi();
		} elseif ( 'typography' === $current ) {
			ffn_render_settings_typography();
		} elseif ( 'io' === $current ) {
			ffn_render_settings_io();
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
 * Render the Homepage tab form: section rows and the blog row.
 *
 * @return void
 */
function ffn_render_settings_homepage(): void {
	$strings = ffn_get_option( 'strings' );
	$strings = is_array( $strings ) ? $strings : array();
	$nav     = is_array( $strings['nav'] ?? null ) ? $strings['nav'] : array();
	$items   = ffn_home_nav_items();
	$blog_id = (int) get_option( 'page_for_posts' );
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="ffn_save_settings">
		<?php wp_nonce_field( 'ffn_save_settings' ); ?>
		<input type="hidden" name="ffn_tab" value="homepage">

		<h2><?php esc_html_e( 'Section rows', 'fetchfolio-next' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Every row of the homepage list: the label before the colon and the text after it. Leave a field empty to use the automatic text shown as a placeholder.', 'fetchfolio-next' ); ?></p>

		<table class="form-table ffn-nav-table" role="presentation"><tbody>
			<?php foreach ( $items as $ffn_item ) : ?>
				<?php if ( $blog_id && (int) $ffn_item['page']->ID === $blog_id ) : ?>
					<?php continue; ?>
				<?php endif; ?>
				<?php
				$ffn_key      = 'page-' . (int) $ffn_item['page']->ID;
				$ffn_override = is_array( $nav[ $ffn_key ] ?? null ) ? $nav[ $ffn_key ] : array();
				$ffn_auto     = wp_trim_words( wp_strip_all_tags( $ffn_item['page']->post_content ), 7, '…' );
				?>
				<tr>
					<th scope="row"><?php echo esc_html( get_the_title( $ffn_item['page'] ) ); ?></th>
					<td>
						<label class="ffn-nav-field">
							<span><?php esc_html_e( 'Label', 'fetchfolio-next' ); ?></span>
							<input type="text" name="nav_label[<?php echo esc_attr( $ffn_key ); ?>]"
								value="<?php echo esc_attr( (string) ( $ffn_override['label'] ?? '' ) ); ?>"
								placeholder="<?php echo esc_attr( get_the_title( $ffn_item['page'] ) ); ?>">
						</label>
						<label class="ffn-nav-field">
							<span><?php esc_html_e( 'Text', 'fetchfolio-next' ); ?></span>
							<input type="text" class="regular-text" name="nav_value[<?php echo esc_attr( $ffn_key ); ?>]"
								value="<?php echo esc_attr( (string) ( $ffn_override['value'] ?? '' ) ); ?>"
								placeholder="<?php echo esc_attr( $ffn_auto ); ?>">
						</label>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody></table>

		<h2><?php esc_html_e( 'Blog row', 'fetchfolio-next' ); ?></h2>
		<table class="form-table" role="presentation"><tbody>
			<tr>
				<th scope="row"><label for="ffn_blog_label"><?php esc_html_e( 'Label', 'fetchfolio-next' ); ?></label></th>
				<td><input class="regular-text" type="text" id="ffn_blog_label" name="blog_label" value="<?php echo esc_attr( (string) ( $strings['blog_label'] ?? '' ) ); ?>" placeholder="<?php esc_attr_e( 'Blog', 'fetchfolio-next' ); ?>"></td>
			</tr>
			<tr>
				<th scope="row"><label for="ffn_blog_description"><?php esc_html_e( 'Description', 'fetchfolio-next' ); ?></label></th>
				<td><input class="regular-text" type="text" id="ffn_blog_description" name="blog_description" value="<?php echo esc_attr( (string) ( $strings['blog_description'] ?? '' ) ); ?>" placeholder="<?php esc_attr_e( 'Notes, guides & updates', 'fetchfolio-next' ); ?>"></td>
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
					<span class="ffn-row-label"><?php esc_html_e( 'Label', 'fetchfolio-next' ); ?></span>
					<input type="text" name="social_label[INDEX]">
				</label>
				<label>
					<span class="ffn-row-label"><?php esc_html_e( 'URL', 'fetchfolio-next' ); ?></span>
					<input type="text" name="social_url[INDEX]">
				</label>
				<label class="ffn-row-visible">
					<input type="hidden" name="social_visible[INDEX]" value="0">
					<input type="checkbox" name="social_visible[INDEX]" value="1" checked>
					<?php esc_html_e( 'Visible', 'fetchfolio-next' ); ?>
				</label>
				<button type="button" class="button ffn-social-remove"><?php esc_html_e( 'Remove', 'fetchfolio-next' ); ?></button>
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
 * Render the Profile tab form.
 *
 * Ordered, repeatable rows: label, value, visibility. Rows with an empty
 * label and value are dropped on save. Rows can be reordered with the
 * move buttons (JavaScript); the alignment setting applies to the whole
 * profile block.
 *
 * @return void
 */
function ffn_render_settings_profile(): void {
	$fields = ffn_get_option( 'profile' );
	if ( ! is_array( $fields ) ) {
		$fields = array();
	}
	$align = ffn_profile_layout()['align'];
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="ffn_save_settings">
		<?php wp_nonce_field( 'ffn_save_settings' ); ?>
		<input type="hidden" name="ffn_tab" value="profile">

		<h2><?php esc_html_e( 'Profile fields', 'fetchfolio-next' ); ?></h2>
		<p class="description"><?php esc_html_e( 'The key/value rows shown on the homepage under your terminal identity. Reorder them with the arrow buttons; uncheck Visible to hide a row without deleting it.', 'fetchfolio-next' ); ?></p>

		<div class="ffn-social-rows" id="ffn-profile-rows">
			<?php foreach ( $fields as $ffn_i => $field ) : ?>
				<?php if ( ! is_array( $field ) ) : ?>
					<?php continue; ?>
				<?php endif; ?>
				<div class="ffn-social-row">
					<label>
						<span class="ffn-row-label"><?php esc_html_e( 'Label', 'fetchfolio-next' ); ?></span>
						<input type="text" name="profile_label[<?php echo (int) $ffn_i; ?>]"
							value="<?php echo esc_attr( (string) ( $field['label'] ?? '' ) ); ?>" maxlength="32">
					</label>
					<label>
						<span class="ffn-row-label"><?php esc_html_e( 'Value', 'fetchfolio-next' ); ?></span>
						<input type="text" name="profile_value[<?php echo (int) $ffn_i; ?>]"
							value="<?php echo esc_attr( (string) ( $field['value'] ?? '' ) ); ?>">
					</label>
					<label class="ffn-row-visible">
						<input type="hidden" name="profile_visible[<?php echo (int) $ffn_i; ?>]" value="0">
						<input type="checkbox" name="profile_visible[<?php echo (int) $ffn_i; ?>]" value="1" <?php checked( ! isset( $field['visible'] ) || $field['visible'] ); ?>>
						<?php esc_html_e( 'Visible', 'fetchfolio-next' ); ?>
					</label>
					<span class="ffn-row-move">
						<button type="button" class="button ffn-row-up" aria-label="<?php esc_attr_e( 'Move up', 'fetchfolio-next' ); ?>">&uarr;</button>
						<button type="button" class="button ffn-row-down" aria-label="<?php esc_attr_e( 'Move down', 'fetchfolio-next' ); ?>">&darr;</button>
					</span>
					<button type="button" class="button ffn-social-remove"><?php esc_html_e( 'Remove', 'fetchfolio-next' ); ?></button>
				</div>
			<?php endforeach; ?>
		</div>

		<template id="ffn-profile-row-template">
			<div class="ffn-social-row">
				<label>
					<span class="ffn-row-label"><?php esc_html_e( 'Label', 'fetchfolio-next' ); ?></span>
					<input type="text" name="profile_label[INDEX]" maxlength="32">
				</label>
				<label>
					<span class="ffn-row-label"><?php esc_html_e( 'Value', 'fetchfolio-next' ); ?></span>
					<input type="text" name="profile_value[INDEX]">
				</label>
				<label class="ffn-row-visible">
					<input type="hidden" name="profile_visible[INDEX]" value="0">
					<input type="checkbox" name="profile_visible[INDEX]" value="1" checked>
					<?php esc_html_e( 'Visible', 'fetchfolio-next' ); ?>
				</label>
				<span class="ffn-row-move">
					<button type="button" class="button ffn-row-up" aria-label="<?php esc_attr_e( 'Move up', 'fetchfolio-next' ); ?>">&uarr;</button>
					<button type="button" class="button ffn-row-down" aria-label="<?php esc_attr_e( 'Move down', 'fetchfolio-next' ); ?>">&darr;</button>
				</span>
				<button type="button" class="button ffn-social-remove"><?php esc_html_e( 'Remove', 'fetchfolio-next' ); ?></button>
			</div>
		</template>

		<p>
			<button type="button" class="button" id="ffn-profile-add"><?php esc_html_e( 'Add field', 'fetchfolio-next' ); ?></button>
		</p>

		<h2><?php esc_html_e( 'Layout', 'fetchfolio-next' ); ?></h2>
		<table class="form-table" role="presentation"><tbody>
			<tr>
				<th scope="row"><label for="ffn_profile_align"><?php esc_html_e( 'Alignment', 'fetchfolio-next' ); ?></label></th>
				<td>
					<select id="ffn_profile_align" name="profile_align">
						<option value="left" <?php selected( $align, 'left' ); ?>><?php esc_html_e( 'Left', 'fetchfolio-next' ); ?></option>
						<option value="center" <?php selected( $align, 'center' ); ?>><?php esc_html_e( 'Center', 'fetchfolio-next' ); ?></option>
						<option value="right" <?php selected( $align, 'right' ); ?>><?php esc_html_e( 'Right', 'fetchfolio-next' ); ?></option>
					</select>
					<p class="description"><?php esc_html_e( 'Applies to the whole profile block. Mobile screens always stay left-aligned.', 'fetchfolio-next' ); ?></p>
				</td>
			</tr>
		</tbody></table>

		<?php submit_button( __( 'Save Settings', 'fetchfolio-next' ) ); ?>
	</form>
	<?php
}

/**
 * Render the ASCII Art tab form.
 *
 * The textarea stores the art verbatim: newlines and ANSI escapes are
 * preserved. Empty means the bundled default art is used.
 *
 * @return void
 */
function ffn_render_settings_ascii(): void {
	$ascii = (string) ffn_get_option( 'ascii' );
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="ffn_save_settings">
		<?php wp_nonce_field( 'ffn_save_settings' ); ?>
		<input type="hidden" name="ffn_tab" value="ascii">

		<h2><?php esc_html_e( 'ASCII Art', 'fetchfolio-next' ); ?></h2>
		<p class="description">
			<?php
			printf(
				/* translators: %s: example ANSI escape sequence */
				esc_html__( 'Any ASCII Art works: the homepage scales it to fit without scrolling or distortion. ANSI color codes such as %s are rendered with the ANSI Colors palette. Leave the field empty to use the bundled default art.', 'fetchfolio-next' ),
				'<code>\x1b[31m</code>'
			);
			?>
		</p>

		<textarea id="ffn_ascii" name="ascii" rows="18" class="large-text code" spellcheck="false" wrap="off"><?php echo esc_textarea( $ascii ); ?></textarea>

		<p>
			<label>
				<input type="checkbox" name="ascii_reset" value="1">
				<?php esc_html_e( 'Reset to the bundled default art', 'fetchfolio-next' ); ?>
			</label>
		</p>

		<p class="description">
			<a href="<?php echo esc_url( home_url( '/home' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Preview on the homepage', 'fetchfolio-next' ); ?></a>
		</p>

		<?php submit_button( __( 'Save Settings', 'fetchfolio-next' ) ); ?>
	</form>
	<?php
}

/**
 * Render the color inputs for one appearance.
 *
 * @param string                $mode    `dark` or `light`.
 * @param array<string, string> $palette Effective palette.
 * @return void
 */
function ffn_render_color_fields( string $mode, array $palette ): void {
	echo '<div class="ffn-color-grid">';
	foreach ( ffn_color_keys() as $key => $label ) {
		printf(
			'<label class="ffn-color-field"><span>%1$s</span><input type="color" name="colors_%2$s[%3$s]" value="%4$s"></label>',
			esc_html( $label ),
			esc_attr( $mode ),
			esc_attr( $key ),
			esc_attr( $palette[ $key ] ?? '#000000' )
		);
	}
	echo '</div>';
}

/**
 * Render the Colors tab form.
 *
 * @return void
 */
function ffn_render_settings_colors(): void {
	$colors  = ffn_get_option( 'colors' );
	$presets = ffn_color_presets();
	$preset  = is_array( $colors ) ? sanitize_key( (string) ( $colors['preset'] ?? 'terminal' ) ) : 'terminal';
	if ( 'custom' !== $preset && ! isset( $presets[ $preset ] ) ) {
		$preset = 'terminal';
	}
	$mode = is_array( $colors ) && 'light' === ( $colors['mode'] ?? 'dark' ) ? 'light' : 'dark';
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="ffn_save_settings">
		<?php wp_nonce_field( 'ffn_save_settings' ); ?>
		<input type="hidden" name="ffn_tab" value="colors">

		<h2><?php esc_html_e( 'Color palette', 'fetchfolio-next' ); ?></h2>
		<table class="form-table" role="presentation"><tbody>
			<tr>
				<th scope="row"><label for="ffn_color_preset"><?php esc_html_e( 'Preset', 'fetchfolio-next' ); ?></label></th>
				<td>
					<select id="ffn_color_preset" name="color_preset">
						<?php foreach ( $presets as $slug => $preset_data ) : ?>
							<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $preset, $slug ); ?>><?php echo esc_html( $preset_data['label'] ); ?></option>
						<?php endforeach; ?>
						<option value="custom" <?php selected( $preset, 'custom' ); ?>><?php esc_html_e( 'Custom', 'fetchfolio-next' ); ?></option>
					</select>
					<p class="description"><?php esc_html_e( 'Choosing a preset and saving loads its colors. Editing any color below switches the palette to Custom.', 'fetchfolio-next' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Default appearance', 'fetchfolio-next' ); ?></th>
				<td>
					<fieldset>
						<label><input type="radio" name="color_mode" value="dark" <?php checked( $mode, 'dark' ); ?>> <?php esc_html_e( 'Dark', 'fetchfolio-next' ); ?></label>
						<label><input type="radio" name="color_mode" value="light" <?php checked( $mode, 'light' ); ?>> <?php esc_html_e( 'Light', 'fetchfolio-next' ); ?></label>
					</fieldset>
					<p class="description"><?php esc_html_e( 'Visitors can still switch appearances with the title-bar toggle.', 'fetchfolio-next' ); ?></p>
				</td>
			</tr>
		</tbody></table>

		<h2><?php esc_html_e( 'Dark appearance', 'fetchfolio-next' ); ?></h2>
		<?php ffn_render_color_fields( 'dark', ffn_color_palette( 'dark' ) ); ?>

		<h2><?php esc_html_e( 'Light appearance', 'fetchfolio-next' ); ?></h2>
		<?php ffn_render_color_fields( 'light', ffn_color_palette( 'light' ) ); ?>

		<?php submit_button( __( 'Save Settings', 'fetchfolio-next' ) ); ?>
	</form>
	<?php
}

/**
 * Render the ANSI Colors tab form.
 *
 * @return void
 */
function ffn_render_settings_ansi(): void {
	$palette = ffn_ansi_palette();
	$labels  = array(
		'black'          => __( 'Black', 'fetchfolio-next' ),
		'red'            => __( 'Red', 'fetchfolio-next' ),
		'green'          => __( 'Green', 'fetchfolio-next' ),
		'yellow'         => __( 'Yellow', 'fetchfolio-next' ),
		'blue'           => __( 'Blue', 'fetchfolio-next' ),
		'magenta'        => __( 'Magenta', 'fetchfolio-next' ),
		'cyan'           => __( 'Cyan', 'fetchfolio-next' ),
		'white'          => __( 'White', 'fetchfolio-next' ),
		'bright-black'   => __( 'Bright black', 'fetchfolio-next' ),
		'bright-red'     => __( 'Bright red', 'fetchfolio-next' ),
		'bright-green'   => __( 'Bright green', 'fetchfolio-next' ),
		'bright-yellow'  => __( 'Bright yellow', 'fetchfolio-next' ),
		'bright-blue'    => __( 'Bright blue', 'fetchfolio-next' ),
		'bright-magenta' => __( 'Bright magenta', 'fetchfolio-next' ),
		'bright-cyan'    => __( 'Bright cyan', 'fetchfolio-next' ),
		'bright-white'   => __( 'Bright white', 'fetchfolio-next' ),
	);
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="ffn_save_settings">
		<?php wp_nonce_field( 'ffn_save_settings' ); ?>
		<input type="hidden" name="ffn_tab" value="ansi">

		<h2><?php esc_html_e( 'ANSI colors', 'fetchfolio-next' ); ?></h2>
		<p class="description"><?php esc_html_e( 'The 16 standard terminal colors used by ANSI color codes in ASCII Art. They are independent from the interface palette.', 'fetchfolio-next' ); ?></p>

		<div class="ffn-color-grid">
			<?php foreach ( $labels as $ffn_key => $ffn_label ) : ?>
				<label class="ffn-color-field">
					<span><?php echo esc_html( $ffn_label ); ?></span>
					<input type="color" name="ansi[<?php echo esc_attr( $ffn_key ); ?>]" value="<?php echo esc_attr( $palette[ $ffn_key ] ); ?>">
				</label>
			<?php endforeach; ?>
		</div>

		<p>
			<label>
				<input type="checkbox" name="ansi_reset" value="1">
				<?php esc_html_e( 'Reset to the default ANSI colors', 'fetchfolio-next' ); ?>
			</label>
		</p>

		<?php submit_button( __( 'Save Settings', 'fetchfolio-next' ) ); ?>
	</form>
	<?php
}

/**
 * Render the Typography tab form.
 *
 * @return void
 */
function ffn_render_settings_typography(): void {
	$typography = ffn_typography();
	$stacks     = ffn_font_stacks();
	$fonts      = array(
		'heading_font'  => __( 'Headings', 'fetchfolio-next' ),
		'body_font'     => __( 'Body text', 'fetchfolio-next' ),
		'terminal_font' => __( 'Terminal and ASCII Art', 'fetchfolio-next' ),
	);
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="ffn_save_settings">
		<?php wp_nonce_field( 'ffn_save_settings' ); ?>
		<input type="hidden" name="ffn_tab" value="typography">

		<h2><?php esc_html_e( 'Fonts', 'fetchfolio-next' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Only fonts already installed on the visitor device are used; no external font service is loaded.', 'fetchfolio-next' ); ?></p>
		<table class="form-table" role="presentation"><tbody>
			<?php foreach ( $fonts as $ffn_key => $ffn_label ) : ?>
				<tr>
					<th scope="row"><label for="ffn_<?php echo esc_attr( $ffn_key ); ?>"><?php echo esc_html( $ffn_label ); ?></label></th>
					<td>
						<select id="ffn_<?php echo esc_attr( $ffn_key ); ?>" name="<?php echo esc_attr( $ffn_key ); ?>">
							<?php foreach ( $stacks as $ffn_slug => $ffn_stack ) : ?>
								<option value="<?php echo esc_attr( $ffn_slug ); ?>" <?php selected( $typography[ $ffn_key ], $ffn_slug ); ?>><?php echo esc_html( $ffn_stack['label'] ); ?></option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody></table>

		<h2><?php esc_html_e( 'Size', 'fetchfolio-next' ); ?></h2>
		<table class="form-table" role="presentation"><tbody>
			<tr>
				<th scope="row"><label for="ffn_font_size"><?php esc_html_e( 'Font size', 'fetchfolio-next' ); ?></label></th>
				<td>
					<input type="number" id="ffn_font_size" name="font_size" min="12" max="22" step="1" value="<?php echo esc_attr( (string) (int) $typography['font_size'] ); ?>"> px
					<p class="description"><?php esc_html_e( 'Base size of the terminal text (12–22 px).', 'fetchfolio-next' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="ffn_line_height"><?php esc_html_e( 'Line height', 'fetchfolio-next' ); ?></label></th>
				<td>
					<input type="number" id="ffn_line_height" name="line_height" min="1.2" max="2.4" step="0.1" value="<?php echo esc_attr( (string) $typography['line_height'] ); ?>">
					<p class="description"><?php esc_html_e( 'Spacing between lines (1.2–2.4).', 'fetchfolio-next' ); ?></p>
				</td>
			</tr>
		</tbody></table>

		<?php submit_button( __( 'Save Settings', 'fetchfolio-next' ) ); ?>
	</form>
	<?php
}

/**
 * Render the Import / Export tab.
 *
 * @return void
 */
function ffn_render_settings_io(): void {
	?>
	<h2><?php esc_html_e( 'Export', 'fetchfolio-next' ); ?></h2>
	<p class="description"><?php esc_html_e( 'Download every theme setting as one JSON file: colors, ANSI colors, typography, profile, homepage texts, ASCII Art, social links and layout.', 'fetchfolio-next' ); ?></p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="ffn_export_settings">
		<?php wp_nonce_field( 'ffn_export_settings' ); ?>
		<?php submit_button( __( 'Download JSON', 'fetchfolio-next' ), 'secondary', '', false ); ?>
	</form>

	<h2><?php esc_html_e( 'Import', 'fetchfolio-next' ); ?></h2>
	<p class="description"><?php esc_html_e( 'Upload a JSON file exported from this theme. Only settings present in the file are replaced; invalid files are rejected without changing anything.', 'fetchfolio-next' ); ?></p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
		<input type="hidden" name="action" value="ffn_save_settings">
		<?php wp_nonce_field( 'ffn_save_settings' ); ?>
		<input type="hidden" name="ffn_tab" value="io">
		<p><input type="file" name="ffn_import" accept="application/json,.json" required></p>
		<?php submit_button( __( 'Import settings', 'fetchfolio-next' ), 'secondary', '', false ); ?>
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

	$import_error = '';
	if ( 'social' === $tab ) {
		ffn_save_social_settings( $input );
	} elseif ( 'homepage' === $tab ) {
		ffn_save_homepage_settings( $input );
	} elseif ( 'profile' === $tab ) {
		ffn_save_profile_settings( $input );
	} elseif ( 'ascii' === $tab ) {
		ffn_save_ascii_settings( $input );
	} elseif ( 'colors' === $tab ) {
		ffn_save_colors_settings( $input );
	} elseif ( 'ansi' === $tab ) {
		ffn_save_ansi_settings( $input );
	} elseif ( 'typography' === $tab ) {
		ffn_save_typography_settings( $input );
	} elseif ( 'io' === $tab ) {
		$import = isset( $_FILES['ffn_import'] ) && is_array( $_FILES['ffn_import'] ) ? $_FILES['ffn_import'] : array();
		$import_error = ffn_import_settings( $import );
	} else {
		ffn_save_general_settings( $input );
	}

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'      => 'fetchfolio-next',
				'tab'       => $tab,
				'updated'   => '' === $import_error ? '1' : null,
				'ffn_error' => '' !== $import_error ? $import_error : null,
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
 * Save the Homepage tab: per-page row overrides and the blog row texts.
 *
 * Empty fields mean "use the automatic text", so they are not stored.
 * Only keys shaped like `page-<id>` are accepted.
 *
 * @param array<string, mixed> $input Unslashed request data.
 * @return void
 */
function ffn_save_homepage_settings( array $input ): void {
	$strings = ffn_get_option( 'strings' );
	$strings = is_array( $strings ) ? $strings : array();

	$labels = is_array( $input['nav_label'] ?? null ) ? $input['nav_label'] : array();
	$values = is_array( $input['nav_value'] ?? null ) ? $input['nav_value'] : array();

	$nav = array();
	foreach ( $labels as $key => $raw_label ) {
		$key = sanitize_key( (string) $key );
		if ( ! preg_match( '/^page-\d+$/', $key ) ) {
			continue;
		}
		$label = sanitize_text_field( (string) $raw_label );
		$value = sanitize_text_field( (string) ( $values[ $key ] ?? '' ) );
		if ( '' === $label && '' === $value ) {
			continue;
		}
		$nav[ $key ] = array(
			'label' => $label,
			'value' => $value,
		);
	}
	$strings['nav'] = $nav;

	$strings['blog_label']       = sanitize_text_field( (string) ( $input['blog_label'] ?? '' ) );
	$strings['blog_description'] = sanitize_text_field( (string) ( $input['blog_description'] ?? '' ) );

	ffn_update_option( 'strings', $strings );
}

/**
 * Normalize social link rows: label, URL, visibility.
 *
 * Shared by the Social Links form and the settings importer.
 *
 * @param array<mixed> $rows Rows with label, url and visible keys.
 * @return array<int, array{label: string, url: string, visible: bool}>
 */
function ffn_normalize_social_links( array $rows ): array {
	$links = array();
	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$label = sanitize_text_field( (string) ( $row['label'] ?? '' ) );
		$url   = trim( (string) ( $row['url'] ?? '' ) );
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
			'visible' => ! empty( $row['visible'] ),
		);
	}
	// Hard cap: the homepage shows at most 6 social links.
	return array_slice( $links, 0, 6 );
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

	$rows = array();
	foreach ( $labels as $index => $label ) {
		$rows[] = array(
			'label'   => $label,
			'url'     => $urls[ $index ] ?? '',
			'visible' => $visible[ $index ] ?? false,
		);
	}

	ffn_update_option( 'social', ffn_normalize_social_links( $rows ) );
}

/**
 * Normalize ordered profile rows: label, value, visibility.
 *
 * Shared by the Profile form and the settings importer. Completely empty
 * rows are dropped; a row with only one of label/value filled is kept so
 * nothing typed is lost.
 *
 * @param array<mixed> $rows Rows with label, value and visible keys.
 * @return array<int, array{label: string, value: string, visible: bool}>
 */
function ffn_normalize_profile_fields( array $rows ): array {
	$fields = array();
	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$label = sanitize_text_field( (string) ( $row['label'] ?? '' ) );
		$value = sanitize_text_field( (string) ( $row['value'] ?? '' ) );

		// Skip rows the user left completely empty.
		if ( '' === $label && '' === $value ) {
			continue;
		}

		$fields[] = array(
			'label'   => $label,
			'value'   => $value,
			'visible' => ! empty( $row['visible'] ),
		);
	}

	return $fields;
}

/**
 * Save the Profile tab: ordered fields and block alignment.
 *
 * Rows arrive in display order (the move buttons reorder the DOM), so the
 * POST order is the stored order.
 *
 * @param array<string, mixed> $input Unslashed request data.
 * @return void
 */
function ffn_save_profile_settings( array $input ): void {
	$labels  = ( isset( $input['profile_label'] ) && is_array( $input['profile_label'] ) ) ? $input['profile_label'] : array();
	$values  = ( isset( $input['profile_value'] ) && is_array( $input['profile_value'] ) ) ? $input['profile_value'] : array();
	$visible = ( isset( $input['profile_visible'] ) && is_array( $input['profile_visible'] ) ) ? $input['profile_visible'] : array();

	$rows = array();
	foreach ( $labels as $index => $label ) {
		$rows[] = array(
			'label'   => $label,
			'value'   => $values[ $index ] ?? '',
			'visible' => $visible[ $index ] ?? false,
		);
	}

	ffn_update_option( 'profile', ffn_normalize_profile_fields( $rows ) );

	$layout          = ffn_get_option( 'profile_layout' );
	$align           = sanitize_key( $input['profile_align'] ?? 'left' );
	$layout['align'] = in_array( $align, array( 'left', 'center', 'right' ), true ) ? $align : 'left';
	ffn_update_option( 'profile_layout', $layout );
}

/**
 * Save the ASCII Art tab.
 *
 * Art is stored verbatim: only line endings are normalized and NUL bytes
 * removed. It is escaped on output and never evaluated, so angle brackets,
 * backslashes and other characters common in ASCII art survive untouched.
 *
 * @param array<string, mixed> $input Unslashed request data.
 * @return void
 */
function ffn_save_ascii_settings( array $input ): void {
	$ascii = (string) ( $input['ascii'] ?? '' );
	$ascii = wp_check_invalid_utf8( $ascii );
	$ascii = str_replace( array( "\r\n", "\r", "\0" ), array( "\n", "\n", '' ), $ascii );

	if ( ! empty( $input['ascii_reset'] ) ) {
		$ascii = '';
	}

	ffn_update_option( 'ascii', $ascii );
}

/**
 * Save the Colors tab: preset, default appearance and both palettes.
 *
 * Picking a different preset adopts its colors and ignores the posted
 * fields (they still show the previous palette). With the same preset,
 * any edited color switches the stored palette to `custom`.
 *
 * @param array<string, mixed> $input Unslashed request data.
 * @return void
 */
function ffn_save_colors_settings( array $input ): void {
	$colors  = ffn_get_option( 'colors' );
	$current = is_array( $colors ) ? sanitize_key( (string) ( $colors['preset'] ?? 'terminal' ) ) : 'terminal';
	$posted  = sanitize_key( (string) ( $input['color_preset'] ?? 'custom' ) );
	$presets = ffn_color_presets();
	if ( 'custom' !== $posted && ! isset( $presets[ $posted ] ) ) {
		$posted = 'custom';
	}

	$mode = 'light' === ( $input['color_mode'] ?? 'dark' ) ? 'light' : 'dark';

	$dark  = ffn_sanitize_palette( $input['colors_dark'] ?? array(), 'dark' );
	$light = ffn_sanitize_palette( $input['colors_light'] ?? array(), 'light' );

	if ( $posted !== $current && isset( $presets[ $posted ] ) ) {
		// The user switched preset: adopt it as-is.
		$dark   = $presets[ $posted ]['dark'];
		$light  = $presets[ $posted ]['light'];
		$preset = $posted;
	} elseif ( 'custom' !== $posted && isset( $presets[ $posted ] ) && ( $dark !== $presets[ $posted ]['dark'] || $light !== $presets[ $posted ]['light'] ) ) {
		// Preset kept but a color was edited.
		$preset = 'custom';
	} else {
		$preset = $posted;
	}

	ffn_update_option(
		'colors',
		array(
			'preset' => $preset,
			'mode'   => $mode,
			'dark'   => $dark,
			'light'  => $light,
		)
	);
}

/**
 * Normalize the 16 ANSI colors, falling back per key.
 *
 * Shared by the ANSI Colors form and the settings importer.
 *
 * @param mixed                $posted   Raw color values.
 * @param array<string, string> $fallback Colors used for missing or invalid entries.
 * @return array<string, string>
 */
function ffn_normalize_ansi_colors( $posted, array $fallback ): array {
	$defaults = ffn_option_defaults()['ansi'];
	$palette  = array();

	foreach ( $defaults as $key => $default ) {
		$color           = is_array( $posted ) ? sanitize_hex_color( (string) ( $posted[ $key ] ?? '' ) ) : null;
		$palette[ $key ] = $color ? $color : ( $fallback[ $key ] ?? $default );
	}

	return $palette;
}

/**
 * Save the ANSI Colors tab: one hex value per standard color.
 *
 * Invalid values fall back to the current color so a typo never wipes a
 * palette entry.
 *
 * @param array<string, mixed> $input Unslashed request data.
 * @return void
 */
function ffn_save_ansi_settings( array $input ): void {
	$palette = ffn_normalize_ansi_colors( $input['ansi'] ?? array(), ffn_ansi_palette() );

	if ( ! empty( $input['ansi_reset'] ) ) {
		$palette = ffn_option_defaults()['ansi'];
	}

	ffn_update_option( 'ansi', $palette );
}

/**
 * Normalize typography fields against a fallback.
 *
 * Shared by the Typography form and the settings importer. Unknown font
 * keys are ignored and numbers are clamped to the supported ranges.
 *
 * @param array<string, mixed> $input    Raw fields.
 * @param array<string, mixed> $fallback Current values.
 * @return array<string, mixed>
 */
function ffn_normalize_typography( array $input, array $fallback ): array {
	$stacks = ffn_font_stacks();

	foreach ( array( 'heading_font', 'body_font', 'terminal_font' ) as $key ) {
		$font = sanitize_key( (string) ( $input[ $key ] ?? '' ) );
		if ( isset( $stacks[ $font ] ) ) {
			$fallback[ $key ] = $font;
		}
	}

	$fallback['font_size'] = is_numeric( $input['font_size'] ?? null )
		? max( 12, min( 22, (float) $input['font_size'] ) )
		: $fallback['font_size'];

	$fallback['line_height'] = is_numeric( $input['line_height'] ?? null )
		? max( 1.2, min( 2.4, (float) $input['line_height'] ) )
		: $fallback['line_height'];

	return $fallback;
}

/**
 * Save the Typography tab: three font choices, base size and line height.
 *
 * @param array<string, mixed> $input Unslashed request data.
 * @return void
 */
function ffn_save_typography_settings( array $input ): void {
	ffn_update_option( 'typography', ffn_normalize_typography( $input, ffn_typography() ) );
}
