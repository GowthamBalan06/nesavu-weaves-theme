<?php
/**
 * View: heritage split. Mobile: centred card (icon, label, title, text, image, metrics, link).
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;

$mh_right = isset( $s['position'] ) && 'right' === $s['position'];
?>
<section class="<?php echo esc_attr( $w->sec( $s ) ); ?> overflow-hidden"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
	<div class="max-w-[1440px] mx-auto px-4 md:px-margin-desktop">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-16 items-center bg-[#FDFBF7] lg:bg-transparent border lg:border-0 border-champagne-border rounded-lg p-5 lg:p-0">
			<div class="lg:col-span-6 relative order-2 <?php echo $mh_right ? 'lg:order-2' : 'lg:order-1'; ?>">
				<div class="relative rounded-lg lg:rounded-xl overflow-hidden border border-champagne-border lg:shadow-md">
					<?php echo mh_el_img( $s['image'], 'large', 'w-full h-[220px] md:h-[400px] lg:h-[520px] object-cover', wp_strip_all_tags( $s['title'] ), 'landscape' ); // phpcs:ignore ?>
					<?php if ( mh_el_has( $s, 'emblem_title' ) ) : ?>
						<div class="hidden md:flex absolute bottom-6 left-6 p-4 bg-white/95 backdrop-blur-md border border-champagne-border rounded-lg shadow-sm items-center gap-3.5 max-w-xs">
							<div class="w-12 h-12 rounded-full border-2 border-dashed border-secondary flex items-center justify-center shrink-0 text-secondary"><?php mh_the_icon( $s['emblem_icon'] ? $s['emblem_icon'] : 'token', 'text-[24px]' ); ?></div>
							<div>
								<div class="font-label-caps text-[11px] text-primary uppercase tracking-widest font-bold"><?php echo esc_html( $s['emblem_title'] ); ?></div>
								<?php if ( mh_el_has( $s, 'emblem_text' ) ) : ?>
									<div class="font-body-sm text-[12px] text-charcoal-muted"><?php echo esc_html( $s['emblem_text'] ); ?></div>
								<?php endif; ?>
							</div>
						</div>
					<?php endif; ?>
				</div>
				<div class="hidden lg:block absolute -top-4 <?php echo $mh_right ? '-right-4' : '-left-4'; ?> -z-10 w-full h-full border border-secondary/40 rounded-xl pointer-events-none"></div>
			</div>

			<div class="lg:col-span-6 flex flex-col justify-center items-center lg:items-start text-center lg:text-left order-1 <?php echo $mh_right ? 'lg:order-1' : 'lg:order-2'; ?>">
				<?php if ( mh_el_has( $s, 'badge' ) ) : ?>
					<span class="lg:hidden w-10 h-10 rounded-lg border border-secondary/60 bg-[#FAF6EE] text-primary flex items-center justify-center mb-3"><?php mh_the_icon( $s['badge_icon'] ? $s['badge_icon'] : 'history_edu', 'text-[20px]' ); ?></span>
					<div class="inline-flex items-center gap-2 lg:px-3 lg:py-1 lg:bg-surface-container lg:border border-champagne-border rounded-lg w-fit mb-3 lg:mb-4">
						<span class="hidden lg:inline-flex text-secondary"><?php mh_the_icon( $s['badge_icon'] ? $s['badge_icon'] : 'history_edu', 'text-[16px]' ); ?></span>
						<span class="font-label-caps text-[10px] lg:text-label-caps text-secondary lg:text-primary uppercase tracking-widest font-semibold"><?php echo esc_html( $s['badge'] ); ?></span>
					</div>
				<?php endif; ?>
				<h2 class="font-headline-xl text-[24px] leading-8 md:text-headline-xl text-primary mb-3 lg:mb-6"><?php echo mh_el_title( $s['title'] ); // phpcs:ignore ?></h2>
				<?php if ( mh_el_has( $s, 'quote' ) ) : ?>
					<blockquote class="hidden lg:block pl-5 border-l-2 border-secondary italic font-headline-sm text-[19px] leading-7 text-primary mb-6 font-normal"><?php echo esc_html( $s['quote'] ); ?></blockquote>
				<?php endif; ?>
				<?php if ( mh_el_has( $s, 'text' ) ) : ?>
					<p class="font-body-md text-body-sm lg:text-body-md text-charcoal-muted mb-2 lg:mb-4 leading-relaxed"><?php echo esc_html( $s['text'] ); ?></p>
				<?php endif; ?>
				<?php if ( mh_el_has( $s, 'text2' ) ) : ?>
					<p class="hidden lg:block font-body-md text-body-md text-charcoal-muted mb-8 leading-relaxed"><?php echo esc_html( $s['text2'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $s['stats'] ) ) : ?>
					<div class="hidden lg:grid grid-cols-3 gap-4 py-6 border-y border-champagne-border mb-8 w-full">
						<?php foreach ( $s['stats'] as $stat ) : ?>
							<div>
								<div class="font-headline-md text-headline-md text-primary"><?php echo esc_html( $stat['value'] ); ?></div>
								<div class="font-label-caps text-[10px] text-charcoal-muted uppercase tracking-wider"><?php echo esc_html( $stat['label'] ); ?></div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<div class="hidden lg:flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
					<?php if ( mh_el_has( $s, 'btn1' ) ) : ?>
						<a class="inline-flex justify-center items-center px-6 py-3.5 bg-primary hover:bg-maroon-dark text-white font-label-md text-label-md uppercase tracking-wider transition-colors rounded-lg shadow-sm" <?php echo mh_el_link( $s['btn1_link'] ); // phpcs:ignore ?>><?php echo esc_html( $s['btn1'] ); ?></a>
					<?php endif; ?>
					<?php if ( mh_el_has( $s, 'btn2' ) ) : ?>
						<a class="inline-flex justify-center items-center px-6 py-3.5 border border-secondary text-primary hover:bg-surface-container font-label-md text-label-md uppercase tracking-wider transition-colors rounded-lg" <?php echo mh_el_link( $s['btn2_link'] ); // phpcs:ignore ?>><span class="text-secondary mr-2 inline-flex"><?php mh_the_icon( $s['btn2_icon'] ? $s['btn2_icon'] : 'videocam', 'text-[18px]' ); ?></span><?php echo esc_html( $s['btn2'] ); ?></a>
					<?php endif; ?>
				</div>
			</div>

			<?php if ( ! empty( $s['stats'] ) || mh_el_has( $s, 'btn1' ) ) : ?>
				<div class="lg:hidden order-3 w-full">
					<?php if ( ! empty( $s['stats'] ) ) : ?>
						<div class="grid grid-cols-3 divide-x divide-champagne-border py-3 border-y border-champagne-border text-center">
							<?php foreach ( $s['stats'] as $stat ) : ?>
								<div class="px-1">
									<div class="font-headline-sm text-[15px] leading-6 text-primary"><?php echo esc_html( $stat['value'] ); ?></div>
									<div class="font-label-caps text-[8px] leading-3 text-charcoal-muted uppercase tracking-wider"><?php echo esc_html( $stat['label'] ); ?></div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<?php if ( mh_el_has( $s, 'btn1' ) ) : ?>
						<a class="mt-4 mx-auto flex w-fit items-center gap-1.5 font-label-caps text-[11px] uppercase tracking-wider text-primary border-b border-primary pb-0.5 font-semibold" <?php echo mh_el_link( $s['btn1_link'] ); // phpcs:ignore ?>><?php echo esc_html( $s['btn1'] ); ?><?php mh_the_icon( 'east', 'text-[14px]' ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
