<?php

class Sizat_Nav_Walker extends Walker_Nav_Menu {
	public function start_lvl( &$output, $depth = 0, $args = null ) {}
	public function end_lvl( &$output, $depth = 0, $args = null ) {}
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes = $item->classes ? (array) $item->classes : array();
		$is_active = in_array( 'current-menu-item', $classes, true ) || in_array( 'current_page_item', $classes, true ) || in_array( 'current-menu-parent', $classes, true );
		$output .= sprintf(
			'<a href="%s"%s>%s</a>',
			esc_url( $item->url ),
			$is_active ? ' class="active"' : '',
			esc_html( $item->title )
		);
	}
	public function end_el( &$output, $item, $depth = 0, $args = null ) {}
}

function sizat_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'sizat' ),
	) );
}
add_action( 'after_setup_theme', 'sizat_setup' );

function sizat_register_cpts() {
	register_post_type( 'service', array(
		'label'        => 'Services',
		'labels'       => array(
			'name'          => 'Services',
			'singular_name' => 'Service',
			'add_new_item'  => 'Add New Service',
			'edit_item'     => 'Edit Service',
		),
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'menu_icon'    => 'dashicons-heart',
		'supports'     => array( 'title', 'page-attributes' ),
		'rewrite'      => false,
		'query_var'    => false,
	) );

	register_post_type( 'inquiry', array(
		'label'        => 'Consultation Requests',
		'labels'       => array(
			'name'          => 'Consultation Requests',
			'singular_name' => 'Consultation Request',
			'all_items'     => 'All Requests',
		),
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'menu_icon'    => 'dashicons-email-alt',
		'supports'     => array( 'title' ),
		'capabilities' => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap' => true,
		'rewrite'      => false,
		'query_var'    => false,
	) );
}
add_action( 'init', 'sizat_register_cpts' );

/**
 * Columns for the Consultation Requests admin list.
 */
function sizat_inquiry_columns( $columns ) {
	$columns = array(
		'cb'      => $columns['cb'],
		'title'   => 'Name',
		'email'   => 'Email',
		'phone'   => 'Phone',
		'service' => 'Service',
		'date'    => $columns['date'],
	);
	return $columns;
}
add_filter( 'manage_inquiry_posts_columns', 'sizat_inquiry_columns' );

function sizat_inquiry_column_content( $column, $post_id ) {
	if ( 'email' === $column ) {
		echo esc_html( get_post_meta( $post_id, 'email', true ) );
	} elseif ( 'phone' === $column ) {
		echo esc_html( get_post_meta( $post_id, 'phone', true ) );
	} elseif ( 'service' === $column ) {
		echo esc_html( get_post_meta( $post_id, 'service', true ) );
	}
}

/**
 * Show the submitted form data on the single "Consultation Request" edit screen —
 * the CPT only supports a title, so without this box the fields are invisible.
 */
function sizat_inquiry_meta_box() {
	add_meta_box(
		'sizat_inquiry_details',
		'Submitted Request Details',
		'sizat_render_inquiry_meta_box',
		'inquiry',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sizat_inquiry_meta_box' );

function sizat_render_inquiry_meta_box( $post ) {
	$rows = array(
		'Full Name'               => get_post_meta( $post->ID, 'full_name', true ),
		'Email'                   => get_post_meta( $post->ID, 'email', true ),
		'Phone'                   => get_post_meta( $post->ID, 'phone', true ),
		'Country'                 => get_post_meta( $post->ID, 'country', true ),
		'Service Needed'          => get_post_meta( $post->ID, 'service', true ),
		'Preferred Contact Method' => get_post_meta( $post->ID, 'contact_method', true ),
		'Consent Given'           => get_post_meta( $post->ID, 'consent', true ),
	);
	$message = get_post_meta( $post->ID, 'message', true );
	$report_id = get_post_meta( $post->ID, 'medical_report_id', true );
	echo '<table class="widefat striped" style="max-width:700px;"><tbody>';
	foreach ( $rows as $label => $value ) {
		printf(
			'<tr><td style="width:200px;font-weight:600;">%s</td><td>%s</td></tr>',
			esc_html( $label ),
			esc_html( $value ?: '—' )
		);
	}
	echo '</tbody></table>';
	echo '<p style="margin-top:16px;font-weight:600;">Message</p>';
	echo '<div style="background:#f6f7f7;border:1px solid #dcdcde;padding:12px 16px;max-width:700px;white-space:pre-wrap;">' . esc_html( $message ?: '—' ) . '</div>';
	if ( $report_id ) {
		printf(
			'<p style="margin-top:16px;"><strong>Medical Report:</strong> <a href="%s" target="_blank">%s</a></p>',
			esc_url( wp_get_attachment_url( $report_id ) ),
			esc_html( basename( get_attached_file( $report_id ) ) )
		);
	}
}
add_action( 'manage_inquiry_posts_custom_column', 'sizat_inquiry_column_content', 10, 2 );

/**
 * Handle the contact page consultation form: store it as an "inquiry" CPT
 * entry and email the same data to the site admin.
 */
function sizat_handle_contact_form() {
	if ( empty( $_POST['sizat_contact_submit'] ) ) {
		return;
	}

	if ( ! isset( $_POST['sizat_contact_nonce'] ) || ! wp_verify_nonce( $_POST['sizat_contact_nonce'], 'sizat_contact_form' ) ) {
		wp_safe_redirect( add_query_arg( 'inquiry', 'error', wp_get_referer() ) );
		exit;
	}

	$full_name      = isset( $_POST['full_name'] ) ? sanitize_text_field( wp_unslash( $_POST['full_name'] ) ) : '';
	$email          = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone          = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$country        = isset( $_POST['country'] ) ? sanitize_text_field( wp_unslash( $_POST['country'] ) ) : '';
	$service        = isset( $_POST['service'] ) ? sanitize_text_field( wp_unslash( $_POST['service'] ) ) : '';
	$contact_method = isset( $_POST['contact_method'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_method'] ) ) : '';
	$message        = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$consent        = ! empty( $_POST['consent'] ) ? 'Yes' : 'No';

	if ( '' === $full_name || ! is_email( $email ) || '' === $message ) {
		wp_safe_redirect( add_query_arg( 'inquiry', 'error', wp_get_referer() ) );
		exit;
	}

	$post_id = wp_insert_post( array(
		'post_type'   => 'inquiry',
		'post_title'  => $full_name . ' — ' . current_time( 'Y-m-d H:i' ),
		'post_status' => 'publish',
	) );

	$attachment_id = 0;
	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, 'full_name', $full_name );
		update_post_meta( $post_id, 'email', $email );
		update_post_meta( $post_id, 'phone', $phone );
		update_post_meta( $post_id, 'country', $country );
		update_post_meta( $post_id, 'service', $service );
		update_post_meta( $post_id, 'contact_method', $contact_method );
		update_post_meta( $post_id, 'message', $message );
		update_post_meta( $post_id, 'consent', $consent );

		if ( ! empty( $_FILES['medical_report']['name'] ) && empty( $_FILES['medical_report']['error'] ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';
			$attachment_id = media_handle_upload( 'medical_report', $post_id );
			if ( ! is_wp_error( $attachment_id ) ) {
				update_post_meta( $post_id, 'medical_report_id', $attachment_id );
			} else {
				$attachment_id = 0;
			}
		}
	}

	$admin_email = 'hamdan3511911@gmail.com';
	$subject     = 'New Consultation Request from ' . $full_name;
	$body        = "A new consultation request was submitted on the website:\n\n"
		. "Name: {$full_name}\n"
		. "Email: {$email}\n"
		. "Phone: {$phone}\n"
		. "Country: {$country}\n"
		. "Service Needed: {$service}\n"
		. "Preferred Contact Method: {$contact_method}\n"
		. "Consent Given: {$consent}\n\n"
		. "Message:\n{$message}\n";

	$headers    = array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $full_name . ' <' . $email . '>' );
	$attachments = array();
	if ( $attachment_id ) {
		$file_path = get_attached_file( $attachment_id );
		if ( $file_path ) {
			$attachments[] = $file_path;
		}
	}

	wp_mail( $admin_email, $subject, $body, $headers, $attachments );

	wp_safe_redirect( add_query_arg( 'inquiry', 'success', wp_get_referer() ) );
	exit;
}
add_action( 'template_redirect', 'sizat_handle_contact_form' );

function sizat_assets() {
	wp_enqueue_style( 'sizat-google-font', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'sizat-fontawesome', get_template_directory_uri() . '/assets/vendor/fontawesome/css/all.min.css', array(), '6' );
	wp_enqueue_style( 'sizat-main', get_template_directory_uri() . '/assets/main.css', array(), filemtime( get_template_directory() . '/assets/main.css' ) );
	wp_enqueue_script( 'sizat-main', get_template_directory_uri() . '/assets/js/main.js', array(), filemtime( get_template_directory() . '/assets/js/main.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'sizat_assets' );

if ( function_exists( 'acf_add_options_page' ) ) {
	acf_add_options_page( array(
		'page_title' => 'Site Settings',
		'menu_title' => 'Site Settings',
		'menu_slug'  => 'sizat-site-settings',
		'capability' => 'edit_posts',
		'icon_url'   => 'dashicons-admin-generic',
	) );
}

require_once get_template_directory() . '/acf-fields.php';

/* ============================================================
   Security hardening
   ============================================================ */

// Disable XML-RPC (common brute-force / pingback attack vector).
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'wp_headers', function ( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
} );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );

// Hide WordPress version number (reduces targeted-exploit fingerprinting).
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// Strip the WP core version query string from core scripts/styles (theme
// assets keep their own filemtime-based version for cache-busting).
function sizat_remove_core_asset_version( $src ) {
	if ( strpos( $src, 'ver=' . get_bloginfo( 'version' ) ) !== false ) {
		$src = remove_query_arg( 'ver', $src );
	}
	return $src;
}
add_filter( 'style_loader_src', 'sizat_remove_core_asset_version' );
add_filter( 'script_loader_src', 'sizat_remove_core_asset_version' );

// Block user enumeration via ?author=N.
add_action( 'template_redirect', function () {
	if ( is_admin() || ! isset( $_GET['author'] ) ) {
		return;
	}
	wp_safe_redirect( home_url( '/' ), 301 );
	exit;
} );

// Generic login error message (don't reveal whether a username exists).
add_filter( 'login_errors', function () {
	return 'Incorrect username or password.';
} );

/* ============================================================
   Performance
   ============================================================ */

// Disable emoji scripts/styles — nobody on this site is using emoji picker.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );

// Remove unused REST/oEmbed discovery links from <head> (oEmbed itself stays
// available for internal use, just not advertised on every page load).
remove_action( 'wp_head', 'rest_output_link_wp_head' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'wp_oembed_add_host_js' );

// Preconnect to Google Fonts' asset host (font files), not just the CSS host.
add_filter( 'wp_resource_hints', function ( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous' );
		$urls[] = 'https://fonts.googleapis.com';
	}
	return $urls;
}, 10, 2 );

// Defer the theme's own JS so it never blocks first paint.
add_filter( 'script_loader_tag', function ( $tag, $handle ) {
	if ( 'sizat-main' === $handle ) {
		$tag = str_replace( ' src=', ' defer src=', $tag );
	}
	return $tag;
}, 10, 2 );

/**
 * ACF read_time field is entered without units (e.g. "5") — normalize display.
 */
function sizat_read_time( $post_id = null ) {
	$val = get_field( 'read_time', $post_id );
	return $val ? $val . ' min read' : '';
}
