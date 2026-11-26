<?php
/**
 * View: story split.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;

$left = 'left' === $s['image_side'];
?>
<section class="<?php echo esc_attr( $w->sec( $s ) ); ?> border-t border-outline-variant/20 overflow-hidden"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
	<div class="max-w-[1440px] mx-auto px-4 md:px-8 lg:px-16 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
		<div class="lg:col-span-6 flex flex-col justify-center space-y-6 <?php echo $left ? 'lg:order-2' : ''; ?>">
			<?php if ( mh_el_has( $s, 'kicker' ) ) : ?>
				<div class="inline-flex items-center gap-2 text-secondary font-label-md text-label-md tracking-widest uppercase"><span class="w-8 h-px bg-secondary"></span><span><?php echo esc_html( $s['kicker'] ); ?></span></div>
			<?php endif; ?>
			<h2 class="font-display-lg text-headline-md-mobile md:text-headline-lg text-primary leading-tight"><?php echo mh_el_title( $s['title'] ); // phpcs:ignore ?></h2>
			<?php if ( mh_el_has( $s, 'lead' ) ) : ?>
				<p class="font-body-lg text-body-md md:text-body-lg text-on-surface leading-relaxed"><?php echo esc_html( $s['lead'] ); ?></p>
			<?php endif; ?>
			<?php if ( mh_el_has( $s, 'text' ) ) : ?>
				<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed"><?php echo esc_html( $s['text'] ); ?></p>
			<?php endif; ?>
			<?php if ( mh_el_has( $s, 'quote' ) ) : ?>
				<blockquote class="bg-surface-container-low p-5 md:p-6 rounded-lg border-l-4 border-primary my-2 md:my-4">
					<p class="font-headline-sm text-title-lg md:text-headline-sm italic text-primary leading-snug mb-3"><?php echo esc_html( $s['quote'] ); ?></p>
					<footer class="flex items-center gap-3">
						<?php mh_the_icon( 'stylus_note', 'text-secondary text-[24px]' ); ?>
						<div>
							<cite class="font-label-lg text-label-lg not-italic font-bold text-on-surface block"><?php echo esc_html( $s['quote_name'] ); ?></cite>
							<span class="font-body-sm text-body-sm text-on-surface-variant"><?php echo esc_html( $s['quote_role'] ); ?></span>
						</div>
					</footer>
				</blockquote>
			<?php endif; ?>
			<?php if ( ! empty( $s['stats'] ) ) : ?>
				<div class="pt-2 flex flex-wrap items-center gap-y-4">
					<?php $last = count( $s['stats'] ) - 1; foreach ( $s['stats'] as $i => $stat ) : ?>
						<div class="<?php echo $i < $last ? 'border-r border-outline-variant/40 pr-5 md:pr-6 mr-5 md:mr-6' : ''; ?>">
							<span class="font-display-lg text-headline-md md:text-headline-lg text-primary block"><?php echo esc_html( $stat['value'] ); ?></span>
							<span class="font-label-sm text-[10px] md:text-label-sm uppercase tracking-wider text-on-surface-variant"><?php echo esc_html( $stat['label'] ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		<div class="lg:col-span-6 grid grid-cols-12 gap-4 relative <?php echo $left ? 'lg:order-1' : ''; ?>">
			<div class="col-span-8 rounded-lg overflow-hidden border border-secondary/20 shadow-sm">
				<div class="aspect-[4/5] overflow-hidden"><?php echo mh_el_img( $s['image'], 'mh-portrait', 'w-full h-full object-cover', $s['caption'] ); // phpcs:ignore ?></div>
				<?php if ( mh_el_has( $s, 'caption' ) ) : ?>
					<div class="p-3 bg-surface-container text-center"><p class="font-label-sm text-[10px] md:text-[11px] leading-snug text-on-surface-variant uppercase tracking-wider whitespace-normal break-words"><?php echo esc_html( $s['caption'] ); ?></p></div>
				<?php endif; ?>
			</div>
			<div class="col-span-6 col-start-7 -mt-20 md:-mt-24 lg:-mt-32 rounded-lg overflow-hidden border-2 border-surface shadow-xl z-10 bg-surface">
				<div class="aspect-[4/5] overflow-hidden"><?php echo mh_el_img( $s['image2'], 'mh-portrait', 'w-full h-full object-cover', $s['caption2'] ); // phpcs:ignore ?></div>
				<?php if ( mh_el_has( $s, 'caption2' ) ) : ?>
					<div class="p-3 bg-surface-container-high border-t border-outline-variant/30">
						<div class="flex items-center justify-between gap-2"><span class="font-label-sm text-[10px] md:text-label-sm text-primary font-bold"><?php echo esc_html( $s['caption2'] ); ?></span><?php mh_the_icon( 'zoom_in', 'text-secondary text-[16px]' ); ?></div>
					</div>
				<?php endif; ?>
			</div>
			<div class="absolute -bottom-6 -right-6 w-48 h-48 border border-secondary/20 rounded-full -z-10 pointer-events-none"></div>
		</div>
	</div>
</section>
