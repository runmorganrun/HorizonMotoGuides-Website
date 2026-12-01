<?php
/**
 * Site-wide settings: Appearance → Customize → Horizon Moto Settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function hm_customizer_settings() {
	return array(
		'contact' => array(
			'title'    => 'Contact details',
			'settings' => array(
				'address'      => array( 'Address', "HORIZON MOTO GUIDES HQ,\nColorado, USA", 'textarea' ),
				'phone'        => array( 'Phone', '+1 (719) 459-5456', 'text' ),
				'email'        => array( 'Public email', 'rides@horizonmotoguides.com', 'email' ),
				'hours'        => array( 'Hours', 'Daily: 8:00 AM – 6:00 PM MST', 'text' ),
				'support_line' => array( 'Booking page support line', '719-459-5456', 'text', 'Phone number shown in the Tour Support box on the Booking page. Leave blank to hide it.' ),
			),
		),
		'footer'  => array(
			'title'    => 'Footer and social',
			'settings' => array(
				'footer_text' => array( 'Footer description', 'Professional motorcycle guide services for the Colorado Rockies. Expertly led tours, custom route planning, and unforgettable alpine adventures for every rider.', 'textarea' ),
				'instagram'   => array( 'Instagram URL', '', 'url' ),
				'facebook'    => array( 'Facebook URL', '', 'url' ),
			),
		),
		'passes'  => array(
			'title'       => 'Mountain Passes page',
			'description' => 'Text on the Passes page (/passes/). To see your changes, click Passes in the menu of the preview on the right. Each pass\'s own text is edited under Mountain Passes.',
			'settings'    => array(
				'passes_eyebrow' => array( 'Small label', 'Above 10,000 ft', 'text', 'The orange label above the heading.' ),
				'passes_title'   => array( 'Heading', 'Colorado’s Paved Mountain Passes', 'text', '' ),
				'passes_intro'   => array( 'Introduction', '{count} paved passes above 10,000 ft, from Trail Ridge Road to the New Mexico border. Each one has its own page with the story behind it, a photo and its current status.', 'textarea', 'Type {count} where you want the number of passes to appear. It updates automatically.' ),
				'passes_note'    => array( 'Note under the passes', 'Statuses are a guide only. Always check cotrip.org for current closures and chain laws before you ride.', 'textarea', 'cotrip.org becomes a link automatically. Leave blank to hide the note.' ),
			),
		),
		'forms'   => array(
			'title'    => 'Form emails',
			'settings' => array(
				'form_email' => array( 'Send booking requests and ride suggestions to', '', 'email', 'Leave blank to use the WordPress admin email.' ),
			),
		),
	);
}

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_panel( 'hm_panel', array(
		'title'    => 'Horizon Moto Settings',
		'priority' => 30,
	) );
	foreach ( hm_customizer_settings() as $section_id => $section ) {
		$wp_customize->add_section( 'hm_' . $section_id, array(
			'title'       => $section['title'],
			'panel'       => 'hm_panel',
			'description' => isset( $section['description'] ) ? $section['description'] : '',
		) );
		foreach ( $section['settings'] as $key => $s ) {
			$sanitize = 'sanitize_text_field';
			if ( 'textarea' === $s[2] ) {
				$sanitize = 'sanitize_textarea_field';
			} elseif ( 'email' === $s[2] ) {
				$sanitize = 'sanitize_email';
			} elseif ( 'url' === $s[2] ) {
				$sanitize = 'esc_url_raw';
			}
			$wp_customize->add_setting( 'hm_' . $key, array(
				'default'           => $s[1],
				'sanitize_callback' => $sanitize,
			) );
			$wp_customize->add_control( 'hm_' . $key, array(
				'label'       => $s[0],
				'section'     => 'hm_' . $section_id,
				'type'        => $s[2],
				'description' => isset( $s[3] ) ? $s[3] : '',
			) );
		}
	}
} );

/* One-time update: replace the old placeholder support line (or a blank one) with the real number. */
add_action( 'init', function () {
	if ( get_option( 'hm_support_line_updated' ) ) {
		return;
	}
	$current = get_theme_mod( 'hm_support_line', null );
	if ( null !== $current && ( '' === trim( $current ) || '555-HORIZON' === trim( $current ) ) ) {
		set_theme_mod( 'hm_support_line', '719-459-5456' );
	}
	update_option( 'hm_support_line_updated', 1 );
} );

/** Customizer value with the default from the settings list. */
function hm_setting( $key ) {
	foreach ( hm_customizer_settings() as $section ) {
		if ( isset( $section['settings'][ $key ] ) ) {
			return hm_opt( $key, $section['settings'][ $key ][1] );
		}
	}
	return hm_opt( $key );
}
