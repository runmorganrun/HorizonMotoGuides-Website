<?php
/**
 * Maintenance page. Shown by inc/maintenance.php; not a page template.
 * Edit the text in Appearance → Customize → Horizon Moto Settings → Maintenance mode.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hm_m_end      = hm_maint_end_ts();
$hm_m_auto_off = (bool) hm_maint( 'maint_auto_off' );
$hm_m_image    = hm_maint( 'maint_image' );
if ( ! $hm_m_image ) {
	$hm_m_front = (int) get_option( 'page_on_front' );
	$hm_m_image = $hm_m_front && has_post_thumbnail( $hm_m_front ) ? get_the_post_thumbnail_url( $hm_m_front, 'full' ) : hm_stock_photo( 'mountains', 2200 );
}
$hm_m_phone = hm_setting( 'phone' );
$hm_m_email = hm_setting( 'email' );
$hm_m_ig    = hm_setting( 'instagram' );
$hm_m_fb    = hm_setting( 'facebook' );

add_filter( 'pre_get_document_title', function () {
	return 'Back soon – ' . get_bloginfo( 'name' );
} );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#101114">
	<meta name="robots" content="noindex">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'maintenance-page' ); ?>>
<?php wp_body_open(); ?>
<div class="maint" style="--hero-image:url('<?php echo esc_url( $hm_m_image ); ?>')">
	<header class="maint-top shell">
		<span class="brand">HORIZON MOTO <span>GUIDES</span></span>
	</header>

	<main class="maint-main shell">
		<span class="eyebrow"><?php echo esc_html( hm_maint( 'maint_eyebrow' ) ); ?></span>
		<h1><?php echo esc_html( hm_maint( 'maint_heading' ) ); ?></h1>
		<?php if ( hm_maint( 'maint_message' ) ) : ?>
			<div class="maint-message"><?php echo wp_kses_post( wpautop( esc_html( hm_maint( 'maint_message' ) ) ) ); ?></div>
		<?php endif; ?>

		<?php if ( $hm_m_end ) : ?>
			<div class="maint-countdown" data-end="<?php echo esc_attr( $hm_m_end * 1000 ); ?>" data-auto-off="<?php echo $hm_m_auto_off ? '1' : '0'; ?>">
				<div class="maint-units" aria-hidden="true">
					<div class="maint-unit"><strong data-unit="d">--</strong><span>Days</span></div>
					<div class="maint-unit"><strong data-unit="h">--</strong><span>Hours</span></div>
					<div class="maint-unit"><strong data-unit="m">--</strong><span>Minutes</span></div>
					<div class="maint-unit"><strong data-unit="s">--</strong><span>Seconds</span></div>
				</div>
				<p class="maint-when">Back on the road <?php echo esc_html( wp_date( 'l, F j \a\t g:i A T', $hm_m_end ) ); ?></p>
				<p class="maint-done" hidden></p>
			</div>
		<?php endif; ?>

		<div class="maint-contact">
			<?php if ( $hm_m_phone ) : ?>
				<a class="button" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $hm_m_phone ) ); ?>">☎ &nbsp;<?php echo esc_html( $hm_m_phone ); ?></a>
			<?php endif; ?>
			<?php if ( $hm_m_email ) : ?>
				<a class="button secondary" href="mailto:<?php echo esc_attr( antispambot( $hm_m_email ) ); ?>">✉ &nbsp;<?php echo esc_html( antispambot( $hm_m_email ) ); ?></a>
			<?php endif; ?>
		</div>
	</main>

	<footer class="maint-foot shell">
		<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Horizon Moto Guides</span>
		<?php if ( $hm_m_ig || $hm_m_fb ) : ?>
			<span>
				<?php if ( $hm_m_ig ) : ?><a href="<?php echo esc_url( $hm_m_ig ); ?>" target="_blank" rel="noopener">◎ Instagram</a><?php endif; ?>
				<?php if ( $hm_m_fb ) : ?><a href="<?php echo esc_url( $hm_m_fb ); ?>" target="_blank" rel="noopener">f Facebook</a><?php endif; ?>
			</span>
		<?php endif; ?>
	</footer>
</div>
<?php if ( $hm_m_end ) : ?>
<script>
(function () {
	var box = document.querySelector('.maint-countdown');
	if (!box) return;
	var end = parseInt(box.getAttribute('data-end'), 10);
	var autoOff = box.getAttribute('data-auto-off') === '1';
	var out = {};
	['d', 'h', 'm', 's'].forEach(function (k) { out[k] = box.querySelector('[data-unit="' + k + '"]'); });
	var pad = function (n) { return n < 10 ? '0' + n : String(n); };
	var timer;
	function tick() {
		var left = Math.max(0, Math.floor((end - Date.now()) / 1000));
		out.d.textContent = pad(Math.floor(left / 86400));
		out.h.textContent = pad(Math.floor(left % 86400 / 3600));
		out.m.textContent = pad(Math.floor(left % 3600 / 60));
		out.s.textContent = pad(left % 60);
		if (left > 0) return;
		clearInterval(timer);
		var done = box.querySelector('.maint-done');
		done.hidden = false;
		box.querySelector('.maint-when').hidden = true;
		if (autoOff) {
			done.textContent = 'We’re back! Loading the site…';
			setTimeout(function () { location.replace(location.pathname + '?back=' + Date.now()); }, 3000);
		} else {
			done.textContent = 'Almost there. Check back in a few minutes.';
		}
	}
	tick();
	timer = setInterval(tick, 1000);
})();
</script>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
