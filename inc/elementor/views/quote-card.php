<?php
/**
 * View: quote card.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="<?php echo esc_attr( $w->sec( $s ) ); ?>"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
	<div class="max-w-[1240px] mx-auto px-4 md:px-8">
		<div class="grid grid-cols-1 md:grid-cols-12 bg-white border border-champagne-border rounded-lg overflow-hidden shadow-sm">
			<div class="md:col-span-8 p-6 md:p-10">
				<span class="font-headline-md text-[32px] leading-none text-secondary">“</span>
				<blockquote class="font-headline-sm italic text-[20px] leading-8 md:text-[24px] md:leading-9 text-primary mt-1"><?php echo esc_html( trim( $s['quote'], '“”" ' ) ); ?></blockquote>
				<p class="font-headline-sm text-[17px] text-on-surface mt-6"><?php echo esc_html( $s['name'] ); ?></p>
				<?php if ( mh_el_has( $s, 'role' ) ) : ?>
					<p class="font-label-caps text-[10px] uppercase tracking-wider text-charcoal-muted"><?php echo esc_html( $s['role'] ); ?></p>
				<?php endif; ?>
			</div>
			<div class="md:col-span-4 flex flex-col items-center justify-center text-center gap-3 p-6 md:p-8 bg-surface-container-low md:border-l border-t md:border-t-0 border-champagne-border">
				<span class="w-16 h-16 rounded-lg bg-primary border-2 border-secondary text-white flex flex-col items-center justify-center shadow-sm"><?php mh_the_icon( 'verified', 'text-[22px]' ); ?><span class="text-[7px] uppercase tracking-wider mt-0.5"><?php echo esc_html( $s['seal'] ); ?></span></span>
				<span class="font-headline-sm italic text-[18px] text-secondary"><?php echo esc_html( $s['signature'] ); ?></span>
				<span class="font-label-caps text-[10px] uppercase tracking-wider text-charcoal-muted"><?php echo esc_html( $s['sign_note'] ); ?></span>
			</div>
		</div>
	</div>
</section>
