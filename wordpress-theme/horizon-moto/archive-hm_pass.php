<?php
/**
 * Mountain Passes list (/passes/). All passes, highest first, filterable by status.
 * Page text is edited in Appearance → Customize → Horizon Moto Settings → Mountain Passes page.
 */
get_header();
$counts = array( 'Open' => 0, 'Advisory' => 0, 'Closed' => 0 );
$passes = array();
while ( have_posts() ) {
	the_post();
	$status = hm_meta( 'status', get_the_ID(), 'Open' );
	if ( isset( $counts[ $status ] ) ) {
		$counts[ $status ]++;
	}
	$passes[] = get_post();
}
// Page text: Appearance → Customize → Horizon Moto Settings → Mountain Passes page.
$intro = str_replace( '{count}', number_format_i18n( count( $passes ) ), hm_setting( 'passes_intro' ) );
$note  = str_replace( 'cotrip.org', '<a class="orange" href="https://www.cotrip.org" target="_blank" rel="noopener">cotrip.org</a>', esc_html( hm_setting( 'passes_note' ) ) );
?>
<main>
	<section class="page-hero">
		<div class="shell">
			<?php if ( hm_setting( 'passes_eyebrow' ) ) : ?><span class="eyebrow"><?php echo esc_html( hm_setting( 'passes_eyebrow' ) ); ?></span><?php endif; ?>
			<h1 class="page-title"><?php echo esc_html( hm_setting( 'passes_title' ) ); ?></h1>
			<?php if ( $intro ) : ?><p class="subhead"><?php echo esc_html( $intro ); ?></p><?php endif; ?>
		</div>
	</section>
	<section class="section compact">
		<div class="shell">
			<div class="filters" data-filter-group="pass">
				<button class="filter active" data-filter="All">All passes (<?php echo esc_html( count( $passes ) ); ?>)</button>
				<?php foreach ( $counts as $label => $n ) : ?>
					<?php if ( $n ) : ?><button class="filter" data-filter="<?php echo esc_attr( $label ); ?>"><?php echo esc_html( $label ); ?> (<?php echo (int) $n; ?>)</button><?php endif; ?>
				<?php endforeach; ?>
			</div>
			<?php if ( $passes ) : ?>
				<div class="grid three">
					<?php foreach ( $passes as $p ) : $status = hm_meta( 'status', $p->ID, 'Open' ); ?>
						<a class="card pass-card" data-status="<?php echo esc_attr( $status ); ?>" href="<?php echo esc_url( get_permalink( $p ) ); ?>">
							<div class="card-image">
								<img src="<?php echo esc_url( hm_image_url( $p->ID, 'medium_large' ) ); ?>" alt="" loading="lazy">
								<span class="pass-status <?php echo esc_attr( hm_status_class( $status ) ); ?>"><?php echo esc_html( $status ); ?></span>
							</div>
							<div class="card-body">
								<div class="meta"><span><?php echo esc_html( number_format_i18n( (int) hm_meta( 'elevation', $p->ID, 0 ) ) ); ?> ft</span><span><?php echo esc_html( hm_meta( 'road', $p->ID ) ); ?></span></div>
								<h3><?php echo esc_html( get_the_title( $p ) ); ?></h3>
								<p><?php echo esc_html( hm_first_sentence( hm_meta( 'description', $p->ID ) ) ); ?></p>
								<span class="pass-more orange">Read more →</span>
							</div>
						</a>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<p class="empty-state">No mountain passes yet. Add them under Mountain Passes in the admin.</p>
			<?php endif; ?>
			<?php if ( $note ) : ?><p class="pass-disclaimer muted"><?php echo wp_kses_post( $note ); ?></p><?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
