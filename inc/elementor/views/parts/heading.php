<?php
/**
 * Shared section heading for widget views (kicker, title, text, align).
 *
 * @package Nesavu_Weaves
 * @var array $s Settings.
 */

defined( 'ABSPATH' ) || exit;

$mh_align = isset( $s['align'] ) ? $s['align'] : 'center';
$mh_icon  = ! empty( $s['kicker_icon'] ) ? $s['kicker_icon'] : '';
if ( ! mh_el_has( $s, 'title' ) && ! mh_el_has( $s, 'kicker' ) ) {
	return;
}
?>
<?php if ( 'left' === $mh_align ) : ?>
	<div class="flex flex-col md:flex-row md:items-end justify-between gap-5 md:gap-6 mb-8 md:mb-12">
		<div class="max-w-2xl">
			<?php if ( mh_el_has( $s, 'kicker' ) ) : ?>
				<span class="font-label-caps text-label-caps text-secondary uppercase tracking-[0.2em] mb-2 font-semibold flex items-center gap-2">
					<?php if ( $mh_icon ) { mh_the_icon( $mh_icon, 'text-[16px]' ); } ?>
					<?php echo esc_html( $s['kicker'] ); ?>
				</span>
			<?php endif; ?>
			<h2 class="font-headline-xl text-headline-xl-mobile md:text-headline-xl text-primary"><?php echo mh_el_title( $s['title'] ); // phpcs:ignore ?></h2>
			<?php if ( mh_el_has( $s, 'text' ) ) : ?>
				<p class="font-body-md text-body-md text-charcoal-muted mt-2 max-w-xl"><?php echo wp_kses( mh_el_title( $s['text'], 'font-semibold not-italic text-primary' ), array( 'span' => array( 'class' => true ), 'br' => array() ) ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( isset( $mh_heading_aside ) ) { echo $mh_heading_aside; } // phpcs:ignore ?>
	</div>
<?php else : ?>
	<div class="text-center max-w-2xl mx-auto mb-10 md:mb-16">
		<?php if ( mh_el_has( $s, 'kicker' ) ) : ?>
			<span class="font-label-caps text-label-caps text-secondary uppercase tracking-[0.2em] mb-2 font-semibold flex items-center justify-center gap-3">
				<span class="w-6 h-px bg-secondary/50 md:hidden"></span>
				<?php if ( $mh_icon ) { mh_the_icon( $mh_icon, 'text-[16px]' ); } ?>
				<?php echo esc_html( $s['kicker'] ); ?>
				<span class="w-6 h-px bg-secondary/50 md:hidden"></span>
			</span>
		<?php endif; ?>
		<h2 class="font-headline-xl text-headline-xl-mobile md:text-headline-xl text-primary mb-3"><?php echo mh_el_title( $s['title'] ); // phpcs:ignore ?></h2>
		<div class="hidden md:block w-16 h-0.5 bg-champagne-border mx-auto mb-4"></div>
		<?php if ( mh_el_has( $s, 'text' ) ) : ?>
			<p class="font-body-md text-body-sm md:text-body-md text-charcoal-muted"><?php echo wp_kses( mh_el_title( $s['text'], 'font-semibold not-italic text-primary' ), array( 'span' => array( 'class' => true ), 'br' => array() ) ); ?></p>
		<?php endif; ?>
		<?php if ( isset( $mh_heading_aside ) ) { echo '<div class="mt-6 flex justify-center">' . $mh_heading_aside . '</div>'; } // phpcs:ignore ?>
	</div>
<?php endif; ?>
