<?php
/**
 * View: CTA banner.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;

$green = 'green' === $s['style'];
$note  = mh_el_has( $s, 'note' ) ? $s['note'] : mh_opt( 'contact_hours' );
?>
<section class="<?php echo esc_attr( $w->sec( $s ) ); ?>"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
	<div class="max-w-[1240px] mx-auto px-4 md:px-8">
		<div class="relative overflow-hidden <?php echo $green ? 'bg-tertiary text-on-tertiary' : 'bg-primary text-on-primary'; ?> rounded p-6 md:p-8 lg:p-14 border border-outline-variant/30 shadow-md">
			<div class="absolute -right-16 -bottom-16 w-80 h-80 rounded-[9999px] border-[32px] border-on-primary/5 pointer-events-none"></div>
			<div class="relative z-10 max-w-[860px]">
				<?php if ( mh_el_has( $s, 'kicker' ) ) : ?>
					<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-secondary-fixed/20 text-secondary-fixed text-label-sm font-label-sm uppercase tracking-widest font-semibold mb-4"><?php mh_the_icon( 'support_agent', 'text-[14px]' ); ?><?php echo esc_html( $s['kicker'] ); ?></div>
				<?php endif; ?>
				<h2 class="font-display-lg text-headline-md-mobile md:text-headline-lg font-normal mb-4 text-white"><?php echo mh_el_title( $s['title'], 'italic text-secondary-fixed' ); // phpcs:ignore ?></h2>
				<?php if ( mh_el_has( $s, 'text' ) ) : ?>
					<p class="font-body-lg text-body-md md:text-body-lg text-on-primary/90 mb-8 max-w-[680px] leading-relaxed"><?php echo esc_html( $s['text'] ); ?></p>
				<?php endif; ?>
				<div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3 sm:gap-4">
					<?php if ( mh_el_has( $s, 'btn1' ) ) : ?>
						<a class="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 bg-secondary-fixed text-on-secondary-fixed font-label-lg text-label-lg uppercase tracking-wider rounded font-semibold hover:bg-secondary-fixed-dim transition-colors shadow" <?php echo mh_el_link( $s['btn1_link'] ); // phpcs:ignore ?>><?php mh_the_icon( ! empty( $s['btn1_icon'] ) ? $s['btn1_icon'] : 'whatsapp', 'text-[20px]' ); ?><?php echo esc_html( $s['btn1'] ); ?></a>
					<?php endif; ?>
					<?php if ( mh_el_has( $s, 'btn2' ) ) : ?>
						<a class="inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-transparent border border-secondary-fixed text-secondary-fixed font-label-lg text-label-lg uppercase tracking-wider rounded font-semibold hover:bg-on-primary/10 transition-colors" <?php echo mh_el_link( $s['btn2_link'] ); // phpcs:ignore ?>><?php mh_the_icon( ! empty( $s['btn2_icon'] ) ? $s['btn2_icon'] : 'call', 'text-[18px]' ); ?><?php echo esc_html( $s['btn2'] ); ?></a>
					<?php endif; ?>
					<?php if ( $note ) : ?>
						<span class="text-on-primary/70 font-body-sm text-body-sm sm:pl-2"><?php echo esc_html( $note ); ?></span>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>
