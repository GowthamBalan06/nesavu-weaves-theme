<?php
/**
 * Announcement bar (maroon) above the header.
 * Centre: rotating messages · Right: currency + links (Customizer → Theme Options → Top Bar).
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

$messages = mh_lines( mh_opt( 'topbar_messages' ) );
$currency = mh_opt( 'topbar_currency' );
$links    = array();
foreach ( array( 1, 2 ) as $i ) {
	$text = mh_opt( "topbar_link{$i}_text" );
	if ( $text ) {
		$links[] = array( $text, mh_url( mh_opt( "topbar_link{$i}_url" ) ) );
	}
}
if ( ! $messages && ! $links ) {
	return;
}
?>
<aside class="mh-topbar w-full bg-[#6B1E2E] text-white border-b border-champagne-border/30 px-4 md:px-10 py-2" aria-label="<?php esc_attr_e( 'Announcement', 'nesavu-weaves' ); ?>" data-mh-ticker>
	<div class="max-w-[1440px] mx-auto flex items-center justify-between gap-4 font-label-caps text-[11px] leading-4 tracking-wider">
		<div class="w-1/4 hidden lg:block"></div>
		<div class="relative flex-1 min-w-0 text-center font-medium overflow-hidden" aria-live="polite">
			<?php foreach ( $messages as $index => $message ) : ?>
				<p class="mh-ticker__item truncate <?php echo 0 === $index ? 'is-active' : ''; ?>" <?php echo 0 === $index ? '' : 'hidden'; ?>><?php echo esc_html( $message ); ?></p>
			<?php endforeach; ?>
		</div>
		<div class="w-1/4 hidden lg:flex items-center justify-end gap-3 text-antique-gold-light whitespace-nowrap">
			<?php if ( $currency ) : ?>
				<span><?php echo esc_html( $currency ); ?></span>
			<?php endif; ?>
			<?php foreach ( $links as $index => $link ) : ?>
				<?php if ( $currency || $index ) : ?>
					<span class="text-champagne-border/40">·</span>
				<?php endif; ?>
				<a class="hover:text-white transition-colors" href="<?php echo esc_url( $link[1] ); ?>"><?php echo esc_html( $link[0] ); ?></a>
			<?php endforeach; ?>
		</div>
	</div>
</aside>
