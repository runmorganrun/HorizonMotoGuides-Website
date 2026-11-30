<?php
/**
 * Mountain Pass detail page. Edited under Mountain Passes in the admin menu.
 */
get_header();
the_post();
$id        = get_the_ID();
$status    = hm_meta( 'status', $id, 'Open' );
$elevation = (int) hm_meta( 'elevation', $id, 0 );
$eyebrow   = implode( ' · ', array_filter( array( hm_meta( 'road' ), hm_meta( 'range' ) ) ) );
$stats     = array_filter( array(
	$elevation ? array( number_format_i18n( $elevation ) . ' ft', 'Summit elevation' ) : null,
	hm_meta( 'connects' ) ? array( hm_meta( 'connects' ), 'Connects' ) : null,
	hm_meta( 'season' ) ? array( hm_meta( 'season' ), 'Typical season' ) : null,
) );
$history   = array_filter( array_map( 'trim', preg_split( '/\n\s*\n/', (string) hm_meta( 'history' ) ) ) );
$credit    = hm_meta( 'photo_credit' );
$credit_url = hm_meta( 'photo_credit_url' );

// Neighbours by elevation for "next pass" links.
$all  = get_posts( array( 'post_type' => 'hm_pass', 'posts_per_page' => -1, 'meta_key' => '_hm_elevation', 'orderby' => 'meta_value_num', 'order' => 'DESC', 'fields' => 'ids' ) );
$pos  = array_search( $id, $all, true );
$prev = false !== $pos && $pos > 0 ? $all[ $pos - 1 ] : 0;
$next = false !== $pos && $pos < count( $all ) - 1 ? $all[ $pos + 1 ] : 0;
?>
<main>
	<section class="page-hero">
		<div class="shell">
			<?php if ( $eyebrow ) : ?><span class="eyebrow"><?php echo esc_html( $eyebrow ); ?></span><?php endif; ?>
			<h1 class="page-title"><?php the_title(); ?></h1>
			<div class="pass-status-line">
				<span class="pass-status <?php echo esc_attr( hm_status_class( $status ) ); ?>"><?php echo esc_html( $status ); ?></span>
				<?php if ( hm_meta( 'status_note' ) ) : ?><span class="muted"><?php echo esc_html( hm_meta( 'status_note' ) ); ?></span><?php endif; ?>
			</div>
			<?php if ( hm_meta( 'description' ) ) : ?><p class="subhead"><?php echo esc_html( hm_meta( 'description' ) ); ?></p><?php endif; ?>
			<?php if ( $stats ) : ?>
				<div class="stats-box route-stats pass-stats">
					<?php foreach ( $stats as $s ) : ?><div><strong><?php echo esc_html( $s[0] ); ?></strong><span><?php echo esc_html( $s[1] ); ?></span></div><?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<section class="section compact">
		<div class="shell split route-split">
			<figure class="pass-figure">
				<img class="route-image" src="<?php echo esc_url( hm_image_url( $id, 'large' ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
				<?php if ( $credit ) : ?>
					<figcaption><?php echo $credit_url ? '<a href="' . esc_url( $credit_url ) . '" target="_blank" rel="noopener">' . esc_html( $credit ) . '</a>' : esc_html( $credit ); ?></figcaption>
				<?php endif; ?>
			</figure>
			<div class="feature-panel pass-history">
				<h3>History</h3>
				<?php if ( $history ) : ?>
					<?php foreach ( $history as $para ) : ?><p><?php echo esc_html( $para ); ?></p><?php endforeach; ?>
				<?php else : ?>
					<p>History for this pass is coming soon.</p>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<section class="section compact">
		<div class="shell">
			<div class="panel route-tips">
				<h3>Good to know</h3>
				<p>Status is updated by our team as a guide only. Before you ride, check current conditions and closures with CDOT at <a class="orange" href="https://www.cotrip.org" target="_blank" rel="noopener">cotrip.org</a>. Weather above 10,000 ft can change fast, even in summer.</p>
				<a class="button" href="<?php echo esc_url( hm_booking_url() ); ?>">Ride it with a guide →</a>
				<a class="button secondary" href="<?php echo esc_url( get_post_type_archive_link( 'hm_pass' ) ); ?>">All mountain passes</a>
			</div>
			<?php if ( $prev || $next ) : ?>
				<nav class="pass-nav" aria-label="More passes">
					<?php if ( $prev ) : ?><a href="<?php echo esc_url( get_permalink( $prev ) ); ?>"><span class="muted">← Higher</span><strong><?php echo esc_html( get_the_title( $prev ) ); ?></strong></a><?php else : ?><span></span><?php endif; ?>
					<?php if ( $next ) : ?><a class="next" href="<?php echo esc_url( get_permalink( $next ) ); ?>"><span class="muted">Lower →</span><strong><?php echo esc_html( get_the_title( $next ) ); ?></strong></a><?php endif; ?>
				</nav>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
