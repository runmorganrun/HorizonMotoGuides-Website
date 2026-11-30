<?php
/**
 * Maintenance mode with countdown.
 *
 * Settings: Appearance → Customize → Horizon Moto Settings → Maintenance mode.
 * Visitors see maintenance.php (HTTP 503). Logged-in editors and admins see the
 * normal site, and can preview the maintenance page with ?hm_maintenance_preview=1.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Maintenance settings: key => [label, default, control type, description]. */
function hm_maint_settings() {
	return array(
		'maint_enabled'  => array( 'Turn on maintenance mode', false, 'checkbox', 'Visitors see the maintenance page. You stay logged in and see the normal site.' ),
		'maint_end'      => array( 'Back online at', '', 'datetime-local', 'Sets the countdown. Uses the site time zone (Settings → General). Leave blank to hide the countdown.' ),
		'maint_auto_off' => array( 'Turn the site back on when the countdown ends', true, 'checkbox', 'If unchecked, the maintenance page stays up after the countdown until you turn it off.' ),
		'maint_eyebrow'  => array( 'Small label', 'Pit stop', 'text', '' ),
		'maint_heading'  => array( 'Heading', 'We’re tuning up the bikes.', 'text', '' ),
		'maint_message'  => array( 'Message', 'Horizon Moto Guides is getting some trail maintenance. We’ll be back on the road shortly. For bookings or questions in the meantime, reach out below.', 'textarea', '' ),
		'maint_image'    => array( 'Background image', '', 'image', 'Leave blank to use the Home page featured image.' ),
	);
}

/** Maintenance setting value with its default. */
function hm_maint( $key ) {
	$settings = hm_maint_settings();
	return hm_opt( $key, isset( $settings[ $key ] ) ? $settings[ $key ][1] : '' );
}

/** Countdown end as a Unix timestamp, or 0 when no valid end time is set. */
function hm_maint_end_ts() {
	$value = (string) hm_maint( 'maint_end' );
	if ( '' === $value ) {
		return 0;
	}
	$date = DateTime::createFromFormat( 'Y-m-d\TH:i', $value, wp_timezone() );
	return $date ? $date->getTimestamp() : 0;
}

/** True when visitors should currently get the maintenance page. */
function hm_maint_active() {
	if ( ! hm_maint( 'maint_enabled' ) ) {
		return false;
	}
	$end = hm_maint_end_ts();
	if ( $end && hm_maint( 'maint_auto_off' ) && time() >= $end ) {
		return false;
	}
	return true;
}

/** Sanitize a datetime-local value (Y-m-d\TH:i). */
function hm_maint_sanitize_datetime( $value ) {
	$value = substr( trim( (string) $value ), 0, 16 );
	return preg_match( '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $value ) ? $value : '';
}

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'hm_maintenance', array(
		'title'       => 'Maintenance mode',
		'panel'       => 'hm_panel',
		'description' => 'Time zone: ' . wp_timezone_string() . '. Saving changes here also clears the LiteSpeed page cache.',
	) );
	foreach ( hm_maint_settings() as $key => $s ) {
		$sanitize = 'sanitize_text_field';
		if ( 'checkbox' === $s[2] ) {
			$sanitize = 'rest_sanitize_boolean';
		} elseif ( 'textarea' === $s[2] ) {
			$sanitize = 'sanitize_textarea_field';
		} elseif ( 'datetime-local' === $s[2] ) {
			$sanitize = 'hm_maint_sanitize_datetime';
		} elseif ( 'image' === $s[2] ) {
			$sanitize = 'esc_url_raw';
		}
		$wp_customize->add_setting( 'hm_' . $key, array(
			'default'           => $s[1],
			'sanitize_callback' => $sanitize,
		) );
		$args = array(
			'label'       => $s[0],
			'section'     => 'hm_maintenance',
			'description' => $s[3],
		);
		if ( 'image' === $s[2] ) {
			$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'hm_' . $key, $args ) );
		} else {
			$args['type'] = $s[2];
			$wp_customize->add_control( 'hm_' . $key, $args );
		}
	}
} );

/** Serve the maintenance page to visitors. */
add_action( 'template_redirect', function () {
	$preview = isset( $_GET['hm_maintenance_preview'] ) && current_user_can( 'edit_posts' ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! $preview ) {
		if ( ! hm_maint_active() || current_user_can( 'edit_posts' ) || is_robots() || wp_doing_cron() || wp_doing_ajax() ) {
			return;
		}
	}

	// Never let a page cache keep the maintenance page (or serve stale live pages over it).
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	do_action( 'litespeed_control_set_nocache', 'Horizon Moto maintenance mode' );
	nocache_headers();

	if ( ! $preview ) {
		$end   = hm_maint_end_ts();
		$retry = $end > time() ? $end - time() : HOUR_IN_SECONDS;
		status_header( 503 );
		header( 'Retry-After: ' . (int) $retry );
	}

	include HM_DIR . '/maintenance.php';
	exit;
}, 0 );

/** Clear the LiteSpeed cache whenever maintenance settings change, in either direction. */
add_action( 'update_option_theme_mods_' . get_option( 'stylesheet' ), function ( $old, $new ) {
	$keys = array( 'hm_maint_enabled', 'hm_maint_end', 'hm_maint_auto_off' );
	foreach ( $keys as $key ) {
		$a = is_array( $old ) && isset( $old[ $key ] ) ? $old[ $key ] : null;
		$b = is_array( $new ) && isset( $new[ $key ] ) ? $new[ $key ] : null;
		if ( $a !== $b ) {
			do_action( 'litespeed_purge_all' );
			return;
		}
	}
}, 10, 2 );

/** Admin bar reminder while maintenance mode is on. */
add_action( 'admin_bar_menu', function ( $bar ) {
	if ( ! hm_maint( 'maint_enabled' ) || ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	$active = hm_maint_active();
	$bar->add_node( array(
		'id'    => 'hm-maintenance',
		'title' => $active ? '● Maintenance mode ON' : '○ Maintenance ended (auto)',
		'href'  => admin_url( 'customize.php?autofocus[section]=hm_maintenance' ),
		'meta'  => array( 'class' => $active ? 'hm-maint-on' : '' ),
	) );
	$bar->add_node( array(
		'parent' => 'hm-maintenance',
		'id'     => 'hm-maintenance-preview',
		'title'  => 'Preview maintenance page',
		'href'   => add_query_arg( 'hm_maintenance_preview', '1', home_url( '/' ) ),
	) );
	$bar->add_node( array(
		'parent' => 'hm-maintenance',
		'id'     => 'hm-maintenance-settings',
		'title'  => 'Maintenance settings',
		'href'   => admin_url( 'customize.php?autofocus[section]=hm_maintenance' ),
	) );
}, 100 );

add_action( 'wp_head', 'hm_maint_admin_bar_style' );
add_action( 'admin_head', 'hm_maint_admin_bar_style' );
function hm_maint_admin_bar_style() {
	if ( is_admin_bar_showing() && hm_maint( 'maint_enabled' ) ) {
		echo '<style>#wpadminbar .hm-maint-on > .ab-item{background:#ff8617;color:#111;font-weight:600}</style>';
	}
}
