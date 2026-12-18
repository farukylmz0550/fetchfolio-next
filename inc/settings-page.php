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
		'ascii'      => __( 'ASCII Art', 'fetchfolio-next' ),
		'social'     => __( 'Social Links', 'fetchfolio-next' ),
		'colors'     => __( 'Colors', 'fetchfolio-next' ),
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

		<?php if ( isset( $_GET['restored'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings restored to the theme defaults.', 'fetchfolio-next' ); ?></p></div>
		<?php endif; ?>

		<?php if ( isset( $_GET['ffn_error'] ) ) : ?>
			<div class="notice notice-error is-dismissible"><p><?php echo esc_html( ffn_settings_error_message( sanitize_key( wp_unslash( $_GET['ffn_error'] ) ) ) ); ?></p></div>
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
		} elseif ( 'ascii' === $current ) {
			ffn_render_settings_ascii();
		} elseif ( 'colors' === $current ) {
			ffn_render_settings_colors();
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

		<h2><?php esc_html_e( 'Blog', 'fetchfolio-next' ); ?></h2>
		<table class="form-table" role="presentation"><tbody>
			<tr>
				<th scope="row"><label for="ffn_blog_layout"><?php esc_html_e( 'Blog list layout', 'fetchfolio-next' ); ?></label></th>
				<td>
					<?php $ffn_blog_layout = ffn_blog_layout(); ?>
					<select id="ffn_blog_layout" name="blog_layout">
						<option value="cards" <?php selected( $ffn_blog_layout, 'cards' ); ?>><?php esc_html_e( 'Cards', 'fetchfolio-next' ); ?></option>
						<option value="table" <?php selected( $ffn_blog_layout, 'table' ); ?>><?php esc_html_e( 'Table rows', 'fetchfolio-next' ); ?></option>
						<option value="compact" <?php selected( $ffn_blog_layout, 'compact' ); ?>><?php esc_html_e( 'Compact lines', 'fetchfolio-next' ); ?></option>
					</select>
					<p class="description"><?php esc_html_e( 'How posts are listed on the blog index and archives.', 'fetchfolio-next' ); ?></p>
				</td>
			</tr>
		</tbody></table>

		<?php ffn_settings_submit_buttons(); ?>
	</form>
	<?php
}

/**
 * Render one editable homepage section row.
 *
 * @param int|string            $index    Row index, or the INDEX placeholder for the template.
 * @param WP_Post|null          $selected Page currently shown in the row.
 * @param WP_Post[]             $choices  Pages available as targets.
 * @param array<string, string> $override Stored label/text override.
 * @return void
 */
function ffn_render_section_row( $index, ?WP_Post $selected, array $choices, array $override ): void {
	$index   = (string) $index;
	$blog_id = (int) get_option( 'page_for_posts' );
	?>
	<tr class="ffn-section-row">
		<th scope="row">
			<select class="ffn-section-page" name="section_page[<?php echo esc_attr( $index ); ?>]">
				<?php foreach ( $choices as $ffn_choice ) : ?>
					<?php
					$ffn_excerpt = (int) $ffn_choice->ID === $blog_id
						? __( 'Notes, guides & updates', 'fetchfolio-next' )
						: wp_trim_words( wp_strip_all_tags( $ffn_choice->post_content ), 7, '…' );
					?>
					<option value="<?php echo (int) $ffn_choice->ID; ?>"
						data-title="<?php echo esc_attr( get_the_title( $ffn_choice ) ); ?>"
						data-excerpt="<?php echo esc_attr( $ffn_excerpt ); ?>"
						<?php selected( $selected ? $selected->ID : 0, $ffn_choice->ID ); ?>>
						<?php echo esc_html( get_the_title( $ffn_choice ) ); ?>
					</option>
				<?php endforeach; ?>
			</select>
			<div class="ffn-row-move">
				<button type="button" class="button ffn-row-up" aria-label="<?php esc_attr_e( 'Move up', 'fetchfolio-next' ); ?>">↑</button>
				<button type="button" class="button ffn-row-down" aria-label="<?php esc_attr_e( 'Move down', 'fetchfolio-next' ); ?>">↓</button>
				<button type="button" class="button-link button-link-delete ffn-section-remove"><?php esc_html_e( 'Remove', 'fetchfolio-next' ); ?></button>
			</div>
		</th>
		<td>
			<label class="ffn-nav-field">
				<span><?php esc_html_e( 'Label', 'fetchfolio-next' ); ?></span>
				<input type="text" class="ffn-section-label" name="nav_label[<?php echo esc_attr( $index ); ?>]"
					value="<?php echo esc_attr( (string) ( $override['label'] ?? '' ) ); ?>"
					placeholder="<?php echo esc_attr( $selected ? get_the_title( $selected ) : '' ); ?>">
			</label>
			<label class="ffn-nav-field">
				<span><?php esc_html_e( 'Text', 'fetchfolio-next' ); ?></span>
				<input type="text" class="regular-text ffn-section-value" name="nav_value[<?php echo esc_attr( $index ); ?>]"
					value="<?php echo esc_attr( (string) ( $override['value'] ?? '' ) ); ?>"
					placeholder="<?php echo esc_attr( $selected && (int) $selected->ID === $blog_id ? __( 'Notes, guides & updates', 'fetchfolio-next' ) : ( $selected ? wp_trim_words( wp_strip_all_tags( $selected->post_content ), 7, '…' ) : '' ) ); ?>">
			</label>
		</td>
	</tr>
	<?php
}

/**
 * Render the Homepage tab form: layout and section rows.
 *
 * @return void
 */
function ffn_render_settings_homepage(): void {
	$strings = ffn_get_option( 'strings' );
	$strings = is_array( $strings ) ? $strings : array();
	$nav     = is_array( $strings['nav'] ?? null ) ? $strings['nav'] : array();
	$rows    = ffn_home_section_page_ids();
	$front   = (int) get_option( 'page_on_front' );

	$choices = array();
	foreach ( get_pages( array( 'sort_column' => 'menu_order,post_title' ) ) as $ffn_page ) {
		if ( (int) $ffn_page->ID !== $front ) {
			$choices[] = $ffn_page;
		}
	}

	$home     = ffn_get_option( 'home' );
	$position = 'right' === ( $home['ascii_position'] ?? 'left' ) ? 'right' : 'left';
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="ffn_save_settings">
		<?php wp_nonce_field( 'ffn_save_settings' ); ?>
		<input type="hidden" name="ffn_tab" value="homepage">
		<input type="hidden" name="section_rows_present" value="1">

		<h2><?php esc_html_e( 'Layout', 'fetchfolio-next' ); ?></h2>
		<table class="form-table" role="presentation"><tbody>
			<tr>
				<th scope="row"><label for="ffn_ascii_position"><?php esc_html_e( 'ASCII Art position', 'fetchfolio-next' ); ?></label></th>
				<td>
					<select id="ffn_ascii_position" name="ascii_position">
						<option value="left" <?php selected( $position, 'left' ); ?>><?php esc_html_e( 'Left of the info', 'fetchfolio-next' ); ?></option>
						<option value="right" <?php selected( $position, 'right' ); ?>><?php esc_html_e( 'Right of the info', 'fetchfolio-next' ); ?></option>
					</select>
					<p class="description"><?php esc_html_e( 'Desktop layout. On small screens the ASCII Art is always shown above the info.', 'fetchfolio-next' ); ?></p>
				</td>
			</tr>
		</tbody></table>

		<h2><?php esc_html_e( 'Section rows', 'fetchfolio-next' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Every row of the homepage list: which page it links to, its order, and the label before the colon and the text after it. Use the arrows to reorder rows and Remove to hide one. Leave a text field empty to use the automatic text shown as a placeholder.', 'fetchfolio-next' ); ?></p>

		<table class="form-table ffn-nav-table" role="presentation"><tbody id="ffn-section-rows">
			<?php
			$ffn_index = 0;
			foreach ( $rows as $ffn_id ) {
				$ffn_page = get_post( $ffn_id );
				if ( ! $ffn_page instanceof WP_Post || 'page' !== $ffn_page->post_type || (int) $ffn_id === $front ) {
					continue;
				}
				$ffn_override = is_array( $nav[ 'page-' . $ffn_id ] ?? null ) ? $nav[ 'page-' . $ffn_id ] : array();
				ffn_render_section_row( $ffn_index, $ffn_page, $choices, $ffn_override );
				$ffn_index++;
			}
			?>
		</tbody></table>

		<?php if ( array() !== $choices ) : ?>
			<p><button type="button" class="button" id="ffn-section-add"><?php esc_html_e( 'Add row', 'fetchfolio-next' ); ?></button></p>
			<template id="ffn-section-row-template">
				<?php ffn_render_section_row( 'INDEX', null, $choices, array() ); ?>
			</template>
		<?php endif; ?>

		<?php ffn_settings_submit_buttons(); ?>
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
		<p class="description"><?php esc_html_e( 'Shown on the homepage as text buttons like [gh]. The label is the text inside the brackets; leave the URL empty to hide a button. Both regular URLs and mailto: addresses are supported. Nothing appears on the homepage until you add links here (maximum 6).', 'fetchfolio-next' ); ?></p>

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

		<?php ffn_settings_submit_buttons(); ?>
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
	$ascii  = (string) ffn_get_option( 'ascii' );
	$ansi   = ffn_ansi_palette();
	$labels = ffn_ansi_color_labels();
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
				esc_html__( 'Any ASCII Art works: the homepage scales it to fit without scrolling or distortion. ANSI color codes such as %s are rendered with the ANSI Colors palette. You can also wrap text in color markers like {red}...{/}, or select text and pick a color below. Leave the field empty to use the bundled default art.', 'fetchfolio-next' ),
				'<code>\x1b[31m</code>'
			);
			?>
		</p>

		<div class="ffn-ascii-colors" id="ffn-ascii-colors">
			<span class="ffn-ascii-colors-label"><?php esc_html_e( 'Colors:', 'fetchfolio-next' ); ?></span>
			<?php foreach ( $labels as $ffn_key => $ffn_label ) : ?>
				<button type="button" class="ffn-ascii-color" data-color="<?php echo esc_attr( $ffn_key ); ?>" style="--ff-swatch:<?php echo esc_attr( $ansi[ $ffn_key ] ); ?>" title="<?php echo esc_attr( $ffn_label ); ?>"><span class="screen-reader-text"><?php echo esc_html( $ffn_label ); ?></span></button>
			<?php endforeach; ?>
			<button type="button" class="ffn-ascii-color ffn-ascii-color-reset" data-color="" title="<?php esc_attr_e( 'Reset color', 'fetchfolio-next' ); ?>"><?php esc_html_e( 'Reset', 'fetchfolio-next' ); ?></button>
		</div>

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

		<?php ffn_settings_submit_buttons(); ?>
	</form>

	<?php ffn_render_ansi_palette_form(); ?>
	<?php
}

/**
 * Render the color inputs.
 *
 * @param array<string, string> $palette Effective palette.
 * @return void
 */
function ffn_render_color_fields( array $palette ): void {
	echo '<div class="ffn-color-grid">';
	foreach ( ffn_color_keys() as $key => $label ) {
		printf(
			'<label class="ffn-color-field"><span>%1$s</span><input type="color" name="colors[%2$s]" value="%3$s"></label>',
			esc_html( $label ),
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

	ffn_render_settings_preview();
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
		</tbody></table>

		<h2><?php esc_html_e( 'Colors', 'fetchfolio-next' ); ?></h2>
		<?php ffn_render_color_fields( ffn_color_palette() ); ?>

		<h2><?php esc_html_e( 'Color profiles', 'fetchfolio-next' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Save the colors above under a name, then apply or delete them later. Applying a profile switches the palette to Custom.', 'fetchfolio-next' ); ?></p>
		<?php $ffn_profiles = ffn_color_profiles(); ?>
		<table class="form-table" role="presentation"><tbody>
			<tr>
				<th scope="row"><label for="ffn_profile_name"><?php esc_html_e( 'Profile name', 'fetchfolio-next' ); ?></label></th>
				<td>
					<input class="regular-text" type="text" id="ffn_profile_name" name="profile_name" maxlength="60">
					<button type="submit" class="button" name="profile_action" value="save"><?php esc_html_e( 'Save current colors as a profile', 'fetchfolio-next' ); ?></button>
				</td>
			</tr>
			<?php if ( array() !== $ffn_profiles ) : ?>
				<tr>
					<th scope="row"><label for="ffn_profile_id"><?php esc_html_e( 'Saved profiles', 'fetchfolio-next' ); ?></label></th>
					<td>
						<select id="ffn_profile_id" name="profile_id">
							<?php foreach ( array_keys( $ffn_profiles ) as $ffn_name ) : ?>
								<option value="<?php echo esc_attr( $ffn_name ); ?>"><?php echo esc_html( $ffn_name ); ?></option>
							<?php endforeach; ?>
						</select>
						<button type="submit" class="button" name="profile_action" value="apply"><?php esc_html_e( 'Apply', 'fetchfolio-next' ); ?></button>
						<button type="submit" class="button button-link-delete" name="profile_action" value="delete"><?php esc_html_e( 'Delete', 'fetchfolio-next' ); ?></button>
					</td>
				</tr>
			<?php endif; ?>
		</tbody></table>

		<?php ffn_settings_submit_buttons(); ?>
	</form>
	<?php
}

/**
 * Labels of the 16 ANSI palette colors.
 *
 * Shared by the ANSI Colors tab and the ASCII Art color toolbar.
 *
 * @return array<string, string>
 */
function ffn_ansi_color_labels(): array {
	return array(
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
}

/**
 * Render the ANSI color palette form.
 *
 * Shown on the ASCII Art tab: these are the 16 terminal colors used by
 * ANSI codes and {color} markers in the art.
 *
 * @return void
 */
function ffn_render_ansi_palette_form(): void {
	$palette = ffn_ansi_palette();
	$labels  = ffn_ansi_color_labels();
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="ffn_save_settings">
		<?php wp_nonce_field( 'ffn_save_settings' ); ?>
		<input type="hidden" name="ffn_tab" value="ansi">

		<h2><?php esc_html_e( 'ANSI colors', 'fetchfolio-next' ); ?></h2>
		<p class="description"><?php esc_html_e( 'The 16 terminal colors used by ANSI color codes and {color} markers in the ASCII Art above. They are independent from the interface palette.', 'fetchfolio-next' ); ?></p>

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

		<?php ffn_settings_submit_buttons(); ?>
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

	ffn_render_settings_preview();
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
								<option value="<?php echo esc_attr( $ffn_slug ); ?>" data-stack="<?php echo esc_attr( $ffn_stack['stack'] ); ?>" <?php selected( $typography[ $ffn_key ], $ffn_slug ); ?>><?php echo esc_html( $ffn_stack['label'] ); ?></option>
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

		<?php ffn_settings_submit_buttons(); ?>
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
	<p class="description"><?php esc_html_e( 'Download every theme setting as one JSON file: colors, color profiles, ANSI colors, typography, homepage texts, ASCII Art, social links and layout.', 'fetchfolio-next' ); ?></p>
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

	<h2><?php esc_html_e( 'Restore defaults', 'fetchfolio-next' ); ?></h2>
	<p class="description"><?php esc_html_e( 'Delete every stored theme setting and fall back to the theme defaults. This cannot be undone.', 'fetchfolio-next' ); ?></p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="ffn_save_settings">
		<?php wp_nonce_field( 'ffn_save_settings' ); ?>
		<input type="hidden" name="ffn_tab" value="io">
		<p><label><input type="checkbox" name="ffn_reset_confirm" value="1" required> <?php esc_html_e( 'I understand that all theme settings will be reset.', 'fetchfolio-next' ); ?></label></p>
		<?php submit_button( __( 'Restore all defaults', 'fetchfolio-next' ), 'delete', 'ffn_reset', false ); ?>
	</form>
	<?php
}

/**
 * Render the live preview shown on the appearance tabs.
 *
 * Starts from the stored settings; settings.js mirrors the color, ANSI
 * and typography inputs into it as they change.
 *
 * @return void
 */
function ffn_render_settings_preview(): void {
	$palette = ffn_color_palette();
	$ansi    = ffn_ansi_palette();
	$typo    = ffn_typography();
	$stacks  = ffn_font_stacks();
	$font    = $stacks[ $typo['terminal_font'] ]['stack'] ?? 'monospace';

	$style = '';
	foreach ( ffn_color_css_variables() as $key => $variable ) {
		$style .= str_replace( '--ff-', '--ff-pv-', $variable ) . ':' . $palette[ $key ] . ';';
	}
	foreach ( $ansi as $key => $color ) {
		$style .= '--ff-pv-ansi-' . $key . ':' . $color . ';';
	}
	$style .= '--ff-pv-font:' . $font . ';';
	$style .= '--ff-pv-size:' . (float) $typo['font_size'] . 'px;';
	$style .= '--ff-pv-lh:' . (float) $typo['line_height'] . ';';
	?>
	<div class="ffn-preview" id="ffn-preview" aria-hidden="true" style="<?php echo esc_attr( $style ); ?>">
		<div class="ffn-pv-bar">
			<span class="ffn-pv-dot ffn-pv-dot-red"></span>
			<span class="ffn-pv-dot ffn-pv-dot-yellow"></span>
			<span class="ffn-pv-dot ffn-pv-dot-green"></span>
			<span class="ffn-pv-bar-title">fetch@folio:~</span>
		</div>
		<div class="ffn-pv-body">
			<div class="ffn-pv-prompt"><span class="ffn-pv-accent">$</span> neofetch</div>
			<div class="ffn-pv-title">fetch@folio</div>
			<div class="ffn-pv-sep">---------------------</div>
			<div><span class="ffn-pv-key">shell:</span> <span class="ffn-pv-value">bash</span></div>
			<div><span class="ffn-pv-key">theme:</span> <span class="ffn-pv-value">terminal</span></div>
			<div><span class="ffn-pv-key">muted:</span> <span class="ffn-pv-muted">comment</span></div>
			<div><span class="ffn-pv-warm">about:</span> <span class="ffn-pv-soft">Live preview</span></div>
			<div class="ffn-pv-ansi">
				<?php foreach ( array_keys( $ansi ) as $ffn_key ) : ?>
					<span style="color:var(--ff-pv-ansi-<?php echo esc_attr( $ffn_key ); ?>)">●</span>
				<?php endforeach; ?>
			</div>
			<div><span class="ffn-pv-link">read more &gt;</span> <span class="ffn-pv-error">error</span></div>
		</div>
	</div>
	<?php
}

/**
 * Save and reset buttons shared by the settings tab forms.
 *
 * @param bool $with_reset Whether to include the per-tab reset button.
 * @return void
 */
function ffn_settings_submit_buttons( bool $with_reset = true ): void {
	?>
	<p class="submit">
		<?php submit_button( __( 'Save Settings', 'fetchfolio-next' ), 'primary', 'submit', false ); ?>
		<?php if ( $with_reset ) : ?>
			<?php submit_button( __( 'Restore defaults', 'fetchfolio-next' ), 'secondary', 'ffn_reset', false ); ?>
		<?php endif; ?>
	</p>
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
 * Stored option groups a settings tab owns.
 *
 * @param string $tab Tab slug.
 * @return string[] Group names without the `ffn_` prefix.
 */
function ffn_tab_option_groups( string $tab ): array {
	switch ( $tab ) {
		case 'general':
			return array( 'identity', 'blog' );
		case 'homepage':
			return array( 'strings', 'home' );
		case 'ascii':
			return array( 'ascii' );
		case 'social':
			return array( 'social' );
		case 'colors':
			return array( 'colors' );
		case 'ansi':
			return array( 'ansi' );
		case 'typography':
			return array( 'typography' );
		case 'io':
			return array_keys( ffn_option_defaults() );
		default:
			return array();
	}
}

/**
 * Save handler for the settings forms (one handler per tab via ffn_tab).
 *
 * Also handles the "Restore defaults" buttons: the stored options of the
 * tab are deleted, so the theme falls back to its defaults on read.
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

	if ( isset( $input['ffn_reset'] ) ) {
		if ( 'io' === $tab && empty( $input['ffn_reset_confirm'] ) ) {
			wp_safe_redirect(
				add_query_arg(
					array(
						'page'      => 'fetchfolio-next',
						'tab'       => $tab,
						'ffn_error' => 'confirm',
					),
					admin_url( 'themes.php' )
				)
			);
			exit;
		}
		foreach ( ffn_tab_option_groups( $tab ) as $group ) {
			delete_option( 'ffn_' . $group );
		}
		wp_safe_redirect(
			add_query_arg(
				array(
					'page'     => 'fetchfolio-next',
					'tab'      => 'ansi' === $tab ? 'ascii' : $tab,
					'restored' => '1',
				),
				admin_url( 'themes.php' )
			)
		);
		exit;
	}

	$import_error = '';
	if ( 'social' === $tab ) {
		ffn_save_social_settings( $input );
	} elseif ( 'homepage' === $tab ) {
		ffn_save_homepage_settings( $input );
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
				'tab'       => 'ansi' === $tab ? 'ascii' : $tab,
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
 * Save the General tab: terminal identity.
 *
 * @param array<string, mixed> $input Unslashed request data.
 * @return void
 */
function ffn_save_general_settings( array $input ): void {
	$identity         = ffn_get_option( 'identity' );
	$identity['user'] = sanitize_text_field( $input['user'] ?? 'fetch' );
	$identity['host'] = sanitize_text_field( $input['host'] ?? 'folio' );
	ffn_update_option( 'identity', $identity );

	if ( isset( $input['blog_layout'] ) ) {
		$layout         = sanitize_key( (string) $input['blog_layout'] );
		$blog           = ffn_get_option( 'blog' );
		$blog           = is_array( $blog ) ? $blog : array();
		$blog['layout'] = in_array( $layout, array( 'cards', 'table', 'compact' ), true ) ? $layout : 'cards';
		ffn_update_option( 'blog', $blog );
	}
}

/**
 * Save the Homepage tab: section row order and targets, and row overrides.
 *
 * Rows are stored as an ordered list of page IDs in
 * `ffn_strings['rows']`; label/text overrides stay keyed by page ID in
 * `ffn_strings['nav']`. Empty override fields mean "use the automatic
 * text", so they are not stored. Only published pages are accepted.
 * Legacy Blog row texts (`blog_label`/`blog_description`) are moved into
 * the Blog row's override and removed.
 *
 * @param array<string, mixed> $input Unslashed request data.
 * @return void
 */
function ffn_save_homepage_settings( array $input ): void {
	$strings = ffn_get_option( 'strings' );
	$strings = is_array( $strings ) ? $strings : array();

	if ( isset( $input['section_rows_present'] ) ) {
		$posted = is_array( $input['section_page'] ?? null ) ? $input['section_page'] : array();
		$labels = is_array( $input['nav_label'] ?? null ) ? $input['nav_label'] : array();
		$values = is_array( $input['nav_value'] ?? null ) ? $input['nav_value'] : array();

		$rows = array();
		$nav  = array();
		foreach ( $posted as $index => $raw_id ) {
			$id = (int) $raw_id;
			if ( $id <= 0 || in_array( $id, $rows, true ) ) {
				continue;
			}
			if ( 'page' !== get_post_type( $id ) || 'publish' !== get_post_status( $id ) ) {
				continue;
			}
			$rows[] = $id;

			$label = sanitize_text_field( (string) ( $labels[ $index ] ?? '' ) );
			$value = sanitize_text_field( (string) ( $values[ $index ] ?? '' ) );
			if ( '' !== $label || '' !== $value ) {
				$nav[ 'page-' . $id ] = array(
					'label' => $label,
					'value' => $value,
				);
			}
		}

		// Move the legacy Blog row texts into the Blog row's override.
		$posts_page = (int) get_option( 'page_for_posts' );
		$legacy     = array(
			'label' => sanitize_text_field( (string) ( $strings['blog_label'] ?? '' ) ),
			'value' => sanitize_text_field( (string) ( $strings['blog_description'] ?? '' ) ),
		);
		if ( $posts_page > 0 && ( '' !== $legacy['label'] || '' !== $legacy['value'] ) && ! isset( $nav[ 'page-' . $posts_page ] ) ) {
			$nav[ 'page-' . $posts_page ] = $legacy;
		}

		$strings['rows'] = $rows;
		$strings['nav']  = $nav;
	}

	unset( $strings['blog_label'], $strings['blog_description'] );

	ffn_update_option( 'strings', $strings );

	if ( isset( $input['ascii_position'] ) ) {
		$home                   = ffn_get_option( 'home' );
		$home['ascii_position'] = 'right' === $input['ascii_position'] ? 'right' : 'left';
		ffn_update_option( 'home', $home );
	}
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
		if ( '' !== $url && ! preg_match( '~^(?:https?://|mailto:)~i', $url ) ) {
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
		// A URL without a label falls back to its host, or to the address
		// part for mailto: links.
		if ( '' === $label ) {
			$label = (string) wp_parse_url( $url, PHP_URL_HOST );
			if ( '' === $label ) {
				$label = (string) wp_parse_url( $url, PHP_URL_PATH );
			}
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
 * Save the Colors tab: preset and palette.
 *
 * Picking a different preset adopts its colors and ignores the posted
 * fields (they still show the previous palette). With the same preset,
 * any edited color switches the stored palette to `custom`.
 *
 * @param array<string, mixed> $input Unslashed request data.
 * @return void
 */
function ffn_save_colors_settings( array $input ): void {
	$action = sanitize_key( (string) ( $input['profile_action'] ?? '' ) );

	// Deleting a profile must not change the current palette.
	if ( 'delete' === $action ) {
		ffn_color_profiles_delete( sanitize_text_field( (string) ( $input['profile_id'] ?? '' ) ) );
		return;
	}

	$colors  = ffn_get_option( 'colors' );
	$current = is_array( $colors ) ? sanitize_key( (string) ( $colors['preset'] ?? 'terminal' ) ) : 'terminal';
	$posted  = sanitize_key( (string) ( $input['color_preset'] ?? 'custom' ) );
	$presets = ffn_color_presets();
	if ( 'custom' !== $posted && ! isset( $presets[ $posted ] ) ) {
		$posted = 'custom';
	}

	$palette = ffn_sanitize_palette( $input['colors'] ?? array() );

	// Applying a profile replaces the posted colors and forces Custom.
	if ( 'apply' === $action ) {
		$profiles = ffn_color_profiles();
		$id       = sanitize_text_field( (string) ( $input['profile_id'] ?? '' ) );
		if ( isset( $profiles[ $id ] ) ) {
			$palette = $profiles[ $id ];
			$posted  = 'custom';
		}
	}

	if ( $posted !== $current && isset( $presets[ $posted ] ) ) {
		// The user switched preset: adopt it as-is.
		$palette = $presets[ $posted ];
		$preset  = $posted;
	} elseif ( 'custom' !== $posted && isset( $presets[ $posted ] ) && $palette !== $presets[ $posted ] ) {
		// Preset kept but a color was edited.
		$preset = 'custom';
	} else {
		$preset = $posted;
	}

	ffn_update_option(
		'colors',
		array(
			'preset' => $preset,
			'dark'   => $palette,
		)
	);

	// Saving a profile stores the palette that was just saved.
	if ( 'save' === $action ) {
		ffn_color_profiles_save( (string) ( $input['profile_name'] ?? '' ), $palette );
	}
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
