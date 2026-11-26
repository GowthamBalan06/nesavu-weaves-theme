<?php
/**
 * View: story hero card.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="<?php echo esc_attr( $w->sec( $s ) ); ?>"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
	<div class="max-w-[1240px] mx-auto px-4 md:px-8">
		<?php if ( 'yes' === ( isset( $s['crumb'] ) ? $s['crumb'] : 'yes' ) ) : ?>
			<?php mh_breadcrumb( 'mh-breadcrumb--sm mb-5' ); ?>
		<?php endif; ?>
		<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center bg-surface-container-low border border-champagne-border rounded-lg p-6 md:p-10 lg:p-12">
			<div>
				<h1 class="font-headline-xl text-[34px] leading-[44px] md:text-[48px] md:leading-[60px] text-primary"><?php echo mh_el_title( $s['title'], 'italic text-secondary' ); // phpcs:ignore ?></h1>
				<?php if ( mh_el_has( $s, 'text' ) ) : ?>
					<p class="font-body-md text-body-md md:text-[17px] md:leading-8 text-charcoal-muted mt-5 max-w-lg"><?php echo esc_html( $s['text'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $s['stats'] ) ) : ?>
					<div class="grid grid-cols-3 gap-3 mt-7 pt-5 border-t border-champagne-border max-w-lg">
						<?php foreach ( $s['stats'] as $i => $stat ) : ?>
							<div class="<?php echo $i ? 'pl-3 border-l border-champagne-border' : ''; ?>">
								<div class="font-headline-sm text-[17px] md:text-[20px] text-primary"><?php echo esc_html( $stat['value'] ); ?></div>
								<div class="font-label-caps text-[9px] md:text-[10px] uppercase tracking-wider text-charcoal-muted mt-0.5"><?php echo esc_html( $stat['label'] ); ?></div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
			<div class="relative mx-auto w-full max-w-md">
				<div class="relative aspect-[4/5] mh-arch overflow-hidden border border-champagne-border shadow-md bg-surface-container">
					<?php echo mh_el_img( $s['image'], 'large', 'w-full h-full object-cover', wp_strip_all_tags( $s['title'] ), 'portrait' ); // phpcs:ignore ?>
					<div class="absolute inset-0 bg-gradient-to-t from-maroon-dark/85 via-transparent to-transparent"></div>
					<?php if ( mh_el_has( $s, 'img_caption' ) ) : ?>
						<div class="absolute inset-x-5 bottom-10 text-white">
							<?php if ( mh_el_has( $s, 'img_kicker' ) ) : ?>
								<span class="block font-label-caps text-[10px] uppercase tracking-[0.16em] text-antique-gold-light"><?php echo esc_html( $s['img_kicker'] ); ?></span>
							<?php endif; ?>
							<span class="block font-headline-sm italic text-[18px] mt-1"><?php echo esc_html( $s['img_caption'] ); ?></span>
						</div>
					<?php endif; ?>
				</div>
				<?php if ( mh_el_has( $s, 'badge_title' ) ) : ?>
					<div class="absolute -bottom-5 right-0 md:-right-6 flex items-center gap-3 bg-white border border-champagne-border rounded-lg shadow-md px-4 py-3">
						<span class="w-9 h-9 rounded border border-secondary/60 text-secondary flex items-center justify-center"><?php mh_the_icon( 'verified_user', 'text-[18px]' ); ?></span>
						<span>
							<span class="block font-label-caps text-[10px] uppercase tracking-wider text-primary font-semibold"><?php echo esc_html( $s['badge_title'] ); ?></span>
							<span class="block text-[12px] text-charcoal-muted"><?php echo esc_html( $s['badge_text'] ); ?></span>
						</span>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
