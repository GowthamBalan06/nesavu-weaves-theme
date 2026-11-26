<?php
/**
 * View: feature banner card.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="<?php echo esc_attr( $w->sec( $s ) ); ?> border-t border-champagne-border"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
	<div class="max-w-[1440px] mx-auto px-4 md:px-margin-desktop">
		<div class="relative rounded-xl overflow-hidden border border-champagne-border shadow-md bg-warm-ivory flex flex-col md:flex-row md:items-center justify-between p-5 md:p-12 gap-5 md:gap-8">
			<div class="max-w-xl">
				<?php if ( mh_el_has( $s, 'kicker' ) ) : ?>
					<span class="inline-block md:block font-label-caps text-[10px] md:text-label-caps text-primary md:text-secondary uppercase tracking-wider md:tracking-[0.2em] mb-2 font-semibold px-2 py-0.5 md:p-0 border md:border-0 border-secondary rounded"><?php echo esc_html( $s['kicker'] ); ?></span>
				<?php endif; ?>
				<h2 class="font-headline-xl text-[22px] leading-8 md:text-headline-xl text-primary mb-3 md:mb-4"><?php echo mh_el_title( $s['title'] ); // phpcs:ignore ?></h2>
				<?php if ( mh_el_has( $s, 'text' ) ) : ?>
					<p class="font-body-md text-body-sm md:text-body-md text-charcoal-muted md:mb-6 leading-relaxed"><?php echo esc_html( $s['text'] ); ?></p>
				<?php endif; ?>
				<?php if ( mh_el_has( $s, 'btn' ) ) : ?>
					<a class="hidden md:inline-flex items-center gap-2 px-8 py-3.5 bg-primary hover:bg-maroon-dark text-white font-label-md text-label-md uppercase tracking-wider transition-colors rounded-lg shadow-sm" <?php echo mh_el_link( $s['btn_link'] ); // phpcs:ignore ?>>
						<span><?php echo esc_html( $s['btn'] ); ?></span><?php mh_the_icon( 'east', 'text-[18px]' ); ?>
					</a>
				<?php endif; ?>
			</div>
			<div class="relative w-full md:w-80 h-56 md:h-80 rounded-lg overflow-hidden border border-champagne-border shrink-0 shadow-sm">
				<?php echo mh_el_img( $s['image'], 'large', 'w-full h-full object-cover', wp_strip_all_tags( $s['title'] ), 'square' ); // phpcs:ignore ?>
				<?php if ( mh_el_has( $s, 'img_label' ) ) : ?>
					<span class="md:hidden absolute bottom-2 left-2 px-2 py-1 bg-white/95 font-label-caps text-[9px] uppercase tracking-wider text-primary rounded"><?php echo esc_html( $s['img_label'] ); ?></span>
				<?php endif; ?>
			</div>
			<?php if ( mh_el_has( $s, 'btn' ) ) : ?>
				<a class="md:hidden w-full inline-flex justify-center items-center gap-2 px-6 py-3 bg-primary-container text-white font-label-md text-[13px] uppercase tracking-wider rounded" <?php echo mh_el_link( $s['btn_link'] ); // phpcs:ignore ?>>
					<span><?php echo esc_html( $s['btn'] ); ?></span><?php mh_the_icon( 'east', 'text-[16px]' ); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</section>
