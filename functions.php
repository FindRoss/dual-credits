<?php
/**
 * Dual Credits: brand and content for the shared Credits parent theme.
 * No state statuses on this site; the homepage uses [credits_state_chips].
 */

defined( 'ABSPATH' ) || exit;

/** This theme's stylesheet, after the parent's. */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'dual-credits-style',
		get_stylesheet_uri(),
		[ 'credits-style' ],
		filemtime( get_stylesheet_directory() . '/style.css' )
	);
}, 20 );

/** Template wording (keys are listed in the parent's inc/content.php). */
add_filter( 'credits_text', function ( $text ) {
	return array_merge( $text, [
		'header_button'     => 'Start free check',
		'footer_disclaimer' => 'DualCredits is an independent advisory service. Colleges decide who is qualified to teach their dual-credit courses. Partner University pays us for marketing and student support services; we are not paid per enrollment.',
		'guides_title'      => 'Dual credit teaching guides',
		'guides_intro'      => 'Plain-language guides to graduate hours, subjects and state rules.',
		'post_cta_title'    => 'Find out how many hours you need',
		'post_cta_text'     => 'Free, no transcript needed for the first check.',
		'post_cta_button'   => 'Start my free check',
		'states_title'      => 'Dual credit rules by state',
		'states_intro'      => 'Choose your state to see its rules.',
		'404_states_text'   => 'Find your state and see its dual-credit rules.',
		'404_guides_text'   => 'Articles on graduate hours, subjects and state rules.',
		'404_check_title'   => 'Free 2-minute check',
		'404_check_text'    => 'See how many graduate hours you need.',
		'404_check_cta'     => 'Start the check',
	] );
} );

/** Sources line under the footer disclaimer. */
add_action( 'credits_footer_after_legal', function () {
	?>
	<p class="site-footer__sources">
		Sources:
		<a href="https://lrb.ilga.gov/legislation/ilcs/documents/011000270K20.htm">Illinois Dual Credit Quality Act, 110 ILCS 27/20</a> ·
		<a href="https://www.ohio.edu/news/2026/08/how-ohio-university-building-future-dual-enrollment-teacher-credentialing">Ohio University on HLC and SACSCOC standards</a>
	</p>
	<?php
} );
