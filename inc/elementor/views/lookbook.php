<?php
/**
 * View: lookbook mosaic.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;

$mh_cols = array(
	'3' => 'md:grid-cols-3',
	'4' => 'md:grid-cols-4',
	'6' => 'md:grid-cols-3 lg:grid-cols-6',
);
$mh_col  = isset( $mh_cols[ $s['columns'] ] ) ? $mh_cols[ $s['columns'] ] : 'md:grid-cols-4';
$mh_text = isset( $s['text'] ) ? preg_replace( '/\*([^*]+)\*/', '<span class="font-semibold text-primary">$1</span>', esc_html( $s['text'] ) ) : '';
?>
<section class="<?php echo esc_attr( $w->sec( $s ) ); ?> border-b border-champagne-border"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
	<div class="max-w-[1440px] mx-auto px-4 md:px-margin-desktop">
		<div class="text-center max-w-2xl mx-auto mb-8 md:mb-12">
			<?php if ( mh_el_has( $s, 'kicker' ) ) : ?>
				<span class="font-label-caps text-[10px] md:text-label-caps text-secondary uppercase tracking-[0.2em] mb-2 block font-semibold"><?php echo esc_html( $s['kicker'] ); ?></span>
			<?php endif; ?>
			<h2 class="font-headline-xl text-[26px] leading-9 md:text-headline-xl text-primary mb-3"><?php echo mh_el_title( $s['title'] ); // phpcs:ignore ?></h2>
			<?php if ( $mh_text ) : ?>
				<p class="font-body-md text-body-sm md:text-body-md text-charcoal-muted"><?php echo $mh_text; // phpcs:ignore ?></p>
			<?php endif; ?>
		</div>
		<div class="grid grid-cols-2 <?php echo esc_attr( $mh_col ); ?> gap-3 md:gap-6">
			<?php foreach ( (array) $s['items'] as $mh_item ) : ?>
				<div class="group relative rounded-lg overflow-hidden border border-champagne-border aspect-square bg-warm-ivory">
					<?php echo mh_el_img( $mh_item['image'], 'medium_large', 'w-full h-full object-cover transition-transform duration-500 group-hover:scale-105', $mh_item['title'], 'square' ); // phpcs:ignore ?>
					<?php if ( ! empty( $mh_item['title'] ) || ! empty( $mh_item['label'] ) ) : ?>
						<div class="absolute inset-0 bg-primary/60 opacity-0 group-hover:opacity-100 focus-within:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-3 md:p-4 text-white">
							<?php if ( ! empty( $mh_item['label'] ) ) : ?>
								<span class="font-label-caps text-[10px] uppercase tracking-wider text-secondary-fixed"><?php echo esc_html( $mh_item['label'] ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $mh_item['title'] ) ) : ?>
								<p class="font-headline-sm text-[14px] md:text-[15px] leading-5 mb-1"><?php echo esc_html( $mh_item['title'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $mh_item['link_text'] ) ) : ?>
								<a class="inline-flex items-center text-[11px] font-label-caps uppercase tracking-wider text-white hover:text-secondary-fixed" <?php echo mh_el_link( $mh_item['link'] ); // phpcs:ignore ?>>
									<span><?php echo esc_html( $mh_item['link_text'] ); ?></span><?php mh_the_icon( 'arrow_outward', 'text-[14px] ml-1' ); ?>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php if ( mh_el_has( $s, 'btn' ) ) : ?>
			<div class="text-center mt-8 md:mt-10">
				<a class="inline-flex items-center gap-2 px-6 py-3 border border-primary text-primary hover:bg-primary hover:text-white font-label-md text-label-md uppercase tracking-wider transition-colors rounded-lg" <?php echo mh_el_link( $s['btn_link'] ); // phpcs:ignore ?>><?php mh_the_icon( 'photo_camera', 'text-[18px]' ); ?><span><?php echo esc_html( $s['btn'] ); ?></span></a>
			</div>
		<?php endif; ?>
	</div>
</section>
