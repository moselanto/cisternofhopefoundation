<?php
/**
 * Foundation > Elementor: set up Elementor editing, build page layouts,
 * switch pages back to classic, and choose the Elementor header and footer.
 *
 * @package COHF_Child
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_menu',
	function () {
		add_submenu_page( 'cohf-home', __( 'Elementor editing', 'cohf-child' ), __( 'Elementor', 'cohf-child' ), 'manage_options', 'cohf-elementor', 'cohf_el_admin_page' );
	},
	30
);

/** Short random id for an Elementor element. */
function cohf_el_id() {
	return substr( md5( wp_generate_password( 12, false ) . microtime() ), 0, 7 );
}

/**
 * A full-width container holding elements, with no padding or gap.
 *
 * @param array $children Elements.
 * @return array
 */
function cohf_el_container( $children ) {
	$zero = array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true );
	return array(
		'id'       => cohf_el_id(),
		'elType'   => 'container',
		'isInner'  => false,
		'settings' => array(
			'content_width' => 'full',
			'flex_gap'      => array( 'column' => '0', 'row' => '0', 'isLinked' => true, 'unit' => 'px', 'size' => 0 ),
			'padding'       => $zero,
			'margin'        => $zero,
		),
		'elements' => $children,
	);
}

/** One widget element. */
function cohf_el_widget( $section_id ) {
	return array(
		'id'         => cohf_el_id(),
		'elType'     => 'widget',
		'widgetType' => cohf_el_widget_name( $section_id ),
		'settings'   => array(),
		'elements'   => array(),
	);
}

/**
 * Elementor data for a list of sections.
 *
 * @param array $ids Section ids.
 * @return array
 */
function cohf_el_layout_data( $ids ) {
	$data = array();
	foreach ( $ids as $id ) {
		if ( cohf_el_section( $id ) ) {
			$data[] = cohf_el_container( array( cohf_el_widget( $id ) ) );
		}
	}
	return $data;
}

/** Save Elementor data on a post. */
function cohf_el_save_data( $post_id, $data, $type ) {
	$old = get_post_meta( $post_id, '_elementor_data', true );
	if ( $old ) {
		update_post_meta( $post_id, '_cohf_el_backup', wp_slash( $old ) );
	}
	update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
	update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $post_id, '_elementor_template_type', $type );
	if ( defined( 'ELEMENTOR_VERSION' ) ) {
		update_post_meta( $post_id, '_elementor_version', ELEMENTOR_VERSION );
	}
	delete_post_meta( $post_id, '_elementor_css' );
	delete_post_meta( $post_id, '_elementor_element_cache' );
}

/**
 * Build the Elementor layout of one page from its design template.
 *
 * @param int  $post_id Page ID.
 * @param bool $force   Replace an existing Elementor layout.
 * @return string applied|kept|skipped
 */
function cohf_el_apply_page( $post_id, $force = false ) {
	$tpl     = (string) get_page_template_slug( $post_id );
	$layouts = cohf_el_registry()['layouts'];
	if ( empty( $layouts[ $tpl ] ) ) {
		return 'skipped';
	}
	if ( ! $force && 'builder' === get_post_meta( $post_id, '_elementor_edit_mode', true ) ) {
		return 'kept';
	}
	cohf_el_save_data( $post_id, cohf_el_layout_data( $layouts[ $tpl ] ), 'wp-page' );
	return 'applied';
}

/** Return a page to its classic (theme template) layout. Its Elementor layout is kept for later. */
function cohf_el_classic_page( $post_id ) {
	delete_post_meta( $post_id, '_elementor_edit_mode' );
}

/** Sensible Elementor settings for this theme (set once, staff can change later). */
function cohf_el_configure() {
	$cpt = (array) get_option( 'elementor_cpt_support', array( 'page', 'post' ) );
	foreach ( array( 'page', 'post' ) as $t ) {
		if ( ! in_array( $t, $cpt, true ) ) {
			$cpt[] = $t;
		}
	}
	update_option( 'elementor_cpt_support', $cpt );
	update_option( 'elementor_disable_color_schemes', 'yes' );
	update_option( 'elementor_disable_typography_schemes', 'yes' );
	update_option( 'elementor_google_font', '0' );
	update_option( 'elementor_font_display', 'swap' );
	update_option( 'elementor_load_fa4_shim', '' );
	update_option( 'elementor_experiment-container', 'active' );
}

/**
 * Create (or reuse) the starter header and footer templates and use them.
 */
function cohf_el_create_locations() {
	foreach ( array( 'header' => array( 'block-site-header', __( 'Site header (Cistern of Hope)', 'cohf-child' ) ), 'footer' => array( 'block-site-footer', __( 'Site footer (Cistern of Hope)', 'cohf-child' ) ) ) as $where => $info ) {
		$id = (int) get_option( 'cohf_el_' . $where . '_template' );
		if ( $id && 'elementor_library' === get_post_type( $id ) && 'trash' !== get_post_status( $id ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'   => 'elementor_library',
				'post_status' => 'publish',
				'post_title'  => $info[1],
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		wp_set_object_terms( $id, 'section', 'elementor_library_type' );
		cohf_el_save_data( $id, cohf_el_layout_data( array( $info[0] ) ), 'section' );
		update_option( 'cohf_el_' . $where . '_template', $id );
	}
}

/** Clear Elementor's generated CSS so new layouts show at once. */
function cohf_el_clear_cache() {
	if ( cohf_el_active() && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	if ( function_exists( 'do_action' ) ) {
		do_action( 'litespeed_purge_all' );
	}
}

/** Admin actions. */
add_action(
	'admin_post_cohf_el',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to do this.', 'cohf-child' ) );
		}
		check_admin_referer( 'cohf_el' );
		$do   = isset( $_POST['cohf_do'] ) ? sanitize_key( wp_unslash( $_POST['cohf_do'] ) ) : '';
		$page = isset( $_POST['cohf_page'] ) ? absint( $_POST['cohf_page'] ) : 0;
		$msg  = '';
		if ( ! cohf_el_active() && 'locations' !== $do ) {
			$msg = 'inactive';
		} elseif ( 'setup' === $do ) {
			cohf_el_configure();
			$force = ! empty( $_POST['cohf_force'] );
			$n     = 0;
			foreach ( get_pages( array( 'post_status' => array( 'publish', 'draft', 'private' ) ) ) as $p ) {
				if ( 'applied' === cohf_el_apply_page( $p->ID, $force ) ) {
					++$n;
				}
			}
			if ( ! empty( $_POST['cohf_locations'] ) ) {
				cohf_el_create_locations();
			}
			$msg = 'setup-' . $n;
		} elseif ( 'rebuild' === $do && $page ) {
			$msg = cohf_el_apply_page( $page, true );
		} elseif ( 'classic' === $do && $page ) {
			cohf_el_classic_page( $page );
			$msg = 'classic';
		} elseif ( 'locations' === $do ) {
			foreach ( array( 'header', 'footer' ) as $where ) {
				$v = isset( $_POST[ 'cohf_' . $where ] ) ? absint( $_POST[ 'cohf_' . $where ] ) : 0;
				update_option( 'cohf_el_' . $where . '_template', $v );
			}
			$msg = 'locations';
		} elseif ( 'starters' === $do ) {
			delete_option( 'cohf_el_header_template' );
			delete_option( 'cohf_el_footer_template' );
			cohf_el_create_locations();
			$msg = 'starters';
		}
		cohf_el_clear_cache();
		wp_safe_redirect( add_query_arg( array( 'page' => 'cohf-elementor', 'cohf_msg' => $msg ), admin_url( 'admin.php' ) ) );
		exit;
	}
);

/** Small form button. */
function cohf_el_button( $do, $label, $page = 0, $primary = false, $extra = '' ) {
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline">';
	wp_nonce_field( 'cohf_el' );
	echo '<input type="hidden" name="action" value="cohf_el"><input type="hidden" name="cohf_do" value="' . esc_attr( $do ) . '">';
	if ( $page ) {
		echo '<input type="hidden" name="cohf_page" value="' . (int) $page . '">';
	}
	echo $extra; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup built here.
	submit_button( $label, $primary ? 'primary' : 'secondary', 'submit', false );
	echo '</form> ';
}

/** The Foundation > Elementor screen. */
function cohf_el_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to view this page.', 'cohf-child' ) );
	}
	$msg = isset( $_GET['cohf_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['cohf_msg'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
	echo '<div class="wrap"><h1>' . esc_html__( 'Elementor editing', 'cohf-child' ) . '</h1>';
	if ( 0 === strpos( $msg, 'setup-' ) ) {
		/* translators: %d: number of pages. */
		echo '<div class="notice notice-success"><p>' . esc_html( sprintf( __( 'Done. %d pages now open in Elementor with their current design.', 'cohf-child' ), (int) substr( $msg, 6 ) ) ) . '</p></div>';
	} elseif ( 'inactive' === $msg ) {
		echo '<div class="notice notice-error"><p>' . esc_html__( 'Install and activate the free Elementor plugin first (Plugins > Add New > Elementor).', 'cohf-child' ) . '</p></div>';
	} elseif ( $msg ) {
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Saved.', 'cohf-child' ) . '</p></div>';
	}

	if ( ! cohf_el_active() ) {
		echo '<div class="notice notice-warning inline"><p><strong>' . esc_html__( 'Elementor is not active.', 'cohf-child' ) . '</strong> ' . esc_html__( 'Go to Plugins > Add New, search for "Elementor Website Builder", click Install Now and then Activate. Then come back here.', 'cohf-child' ) . '</p></div></div>';
		return;
	}

	echo '<div class="card" style="max-width:60rem;padding:1rem 1.25rem"><h2 style="margin-top:0">' . esc_html__( '1. Set up Elementor editing', 'cohf-child' ) . '</h2>';
	echo '<p>' . esc_html__( 'Builds an Elementor layout for every page from its current design, so each page looks the same but every section, sentence and photo can be edited in Elementor. Pages already edited in Elementor are left alone unless you tick the box. Nothing is deleted: any page can go back to its classic layout below.', 'cohf-child' ) . '</p>';
	cohf_el_button( 'setup', __( 'Set up Elementor editing for all pages', 'cohf-child' ), 0, true, '<p><label><input type="checkbox" name="cohf_locations" value="1" checked> ' . esc_html__( 'Also make the header and footer editable in Elementor', 'cohf-child' ) . '</label><br><label><input type="checkbox" name="cohf_force" value="1"> ' . esc_html__( 'Rebuild pages already edited in Elementor (replaces their Elementor layout)', 'cohf-child' ) . '</label></p>' );
	echo '</div>';

	echo '<h2>' . esc_html__( '2. Pages', 'cohf-child' ) . '</h2><table class="widefat striped" style="max-width:60rem"><thead><tr><th>' . esc_html__( 'Page', 'cohf-child' ) . '</th><th>' . esc_html__( 'Layout', 'cohf-child' ) . '</th><th>' . esc_html__( 'Actions', 'cohf-child' ) . '</th></tr></thead><tbody>';
	$layouts = cohf_el_registry()['layouts'];
	foreach ( get_pages( array( 'post_status' => array( 'publish', 'draft', 'private' ) ) ) as $p ) {
		$tpl   = (string) get_page_template_slug( $p->ID );
		$built = cohf_el_is_built( $p->ID );
		echo '<tr><td><strong>' . esc_html( get_the_title( $p ) ) . '</strong><br><a href="' . esc_url( get_permalink( $p ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'View', 'cohf-child' ) . '</a></td><td>' . ( $built ? '<span style="color:#1a7f37;font-weight:600">' . esc_html__( 'Elementor', 'cohf-child' ) . '</span>' : esc_html__( 'Classic', 'cohf-child' ) ) . '</td><td>';
		if ( $built ) {
			echo '<a class="button button-primary" href="' . esc_url( admin_url( 'post.php?post=' . $p->ID . '&action=elementor' ) ) . '">' . esc_html__( 'Edit with Elementor', 'cohf-child' ) . '</a> ';
			if ( ! empty( $layouts[ $tpl ] ) ) {
				cohf_el_button( 'rebuild', __( 'Rebuild from design', 'cohf-child' ), $p->ID );
			}
			cohf_el_button( 'classic', __( 'Use classic layout', 'cohf-child' ), $p->ID );
		} elseif ( ! empty( $layouts[ $tpl ] ) ) {
			cohf_el_button( 'rebuild', __( 'Open in Elementor', 'cohf-child' ), $p->ID );
		} else {
			echo '<a class="button" href="' . esc_url( admin_url( 'post.php?post=' . $p->ID . '&action=elementor' ) ) . '">' . esc_html__( 'Edit with Elementor', 'cohf-child' ) . '</a>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';

	$templates = get_posts( array( 'post_type' => 'elementor_library', 'post_status' => 'publish', 'numberposts' => 100 ) );
	echo '<h2>' . esc_html__( '3. Header and footer', 'cohf-child' ) . '</h2><p>' . esc_html__( 'Choose an Elementor template for the site header and footer, or the theme\'s own. Edit a template under Templates > Saved Templates.', 'cohf-child' ) . '</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	wp_nonce_field( 'cohf_el' );
	echo '<input type="hidden" name="action" value="cohf_el"><input type="hidden" name="cohf_do" value="locations"><table class="form-table">';
	foreach ( array( 'header' => __( 'Header', 'cohf-child' ), 'footer' => __( 'Footer', 'cohf-child' ) ) as $where => $label ) {
		$cur = (int) get_option( 'cohf_el_' . $where . '_template' );
		echo '<tr><th>' . esc_html( $label ) . '</th><td><select name="cohf_' . esc_attr( $where ) . '"><option value="0">' . esc_html__( 'Theme default', 'cohf-child' ) . '</option>';
		foreach ( $templates as $t ) {
			echo '<option value="' . (int) $t->ID . '"' . selected( $cur, $t->ID, false ) . '>' . esc_html( $t->post_title ) . '</option>';
		}
		echo '</select>';
		if ( $cur ) {
			echo ' <a class="button" href="' . esc_url( admin_url( 'post.php?post=' . $cur . '&action=elementor' ) ) . '">' . esc_html__( 'Edit with Elementor', 'cohf-child' ) . '</a>';
		}
		echo '</td></tr>';
	}
	echo '</table>';
	submit_button( __( 'Save header and footer', 'cohf-child' ) );
	echo '</form>';
	cohf_el_button( 'starters', __( 'Create fresh starter header and footer', 'cohf-child' ) );
	echo '</div>';
}
