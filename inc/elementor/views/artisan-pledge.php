<?php
/**
 * View: artisan pledge.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;

$right = 'right' === $s['image_side'];
?>
<section class="<?php echo esc_attr( $w->sec( $s ) ); ?>"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
	<div class="max-w-[1440px] mx-auto px-4 md:px-8 lg:px-16 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
		<div class="lg:col-span-5 relative <?php echo $right ? 'lg:order-2' : ''; ?>">
			<div class="bg-surface-container-low p-4 md:p-6 rounded-t-[60px] md:rounded-t-[80px] rounded-b-lg border border-secondary/30 relative">
				<div class="overflow-hidden rounded-t-[48px] md:rounded-t-[60px] rounded-b-lg aspect-[4/5] bg-surface-container">
					<?php echo mh_el_img( $s['image'], 'mh-portrait', 'w-full h-full object-cover', $s['name'] ); // phpcs:ignore ?>
				</div>
				<?php if ( mh_el_has( $s, 'quote' ) ) : ?>
					<div class="mt-5 md:mt-6 p-4 md:p-5 bg-surface-container-lowest rounded-lg border border-outline-variant/40 shadow-sm relative">
						<?php mh_the_icon( 'format_quote', 'text-3xl text-secondary/40 absolute -top-3 left-4' ); ?>
						<p class="font-display-lg text-body-lg md:text-title-lg italic text-primary pt-2"><?php echo esc_html( $s['quote'] ); ?></p>
						<div class="mt-3 flex items-center justify-between gap-3 border-t border-outline-variant/20 pt-2">
							<div>
								<p class="font-title-md text-title-md text-on-surface"><?php echo esc_html( $s['name'] ); ?></p>
								<p class="font-body-sm text-body-sm text-outline"><?php echo esc_html( $s['role'] ); ?></p>
							</div>
							<?php if ( mh_el_has( $s, 'tag' ) ) : ?>
								<span class="px-2.5 py-1 rounded bg-tertiary/10 text-tertiary text-[10px] md:text-xs font-label-sm uppercase font-semibold text-center shrink-0"><?php echo esc_html( $s['tag'] ); ?></span>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<div class="lg:col-span-7 space-y-7 md:space-y-8">
			<div>
				<?php if ( mh_el_has( $s, 'badge' ) ) : ?>
					<div class="inline-flex items-center gap-2 px-3 py-1 rounded bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm uppercase tracking-widest font-semibold mb-3"><?php mh_the_icon( $s['badge_icon'] ? $s['badge_icon'] : 'handshake', 'text-sm' ); ?><?php echo esc_html( $s['badge'] ); ?></div>
				<?php endif; ?>
				<h2 class="font-display-lg text-headline-md-mobile md:text-headline-lg text-primary leading-tight"><?php echo mh_el_title( $s['title'] ); // phpcs:ignore ?></h2>
				<div class="w-16 h-0.5 bg-secondary my-4"></div>
				<?php if ( mh_el_has( $s, 'text' ) ) : ?>
					<p class="font-body-lg text-body-md md:text-body-lg text-on-surface-variant"><?php echo esc_html( $s['text'] ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $s['items'] ) ) : ?>
				<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
					<?php foreach ( $s['items'] as $item ) : ?>
						<div class="p-4 rounded-lg bg-surface-container-low border border-outline-variant/40 hover:border-primary transition-colors">
							<div class="flex items-start justify-between gap-3">
								<div>
									<?php if ( $item['label'] ) : ?>
										<span class="font-label-sm text-label-sm uppercase text-secondary font-semibold"><?php echo esc_html( $item['label'] ); ?></span>
									<?php endif; ?>
									<h3 class="font-headline-sm text-[18px] leading-6 text-primary mt-0.5"><?php echo esc_html( $item['title'] ); ?></h3>
								</div>
								<?php mh_the_icon( $item['icon'] ? $item['icon'] : 'location_on', 'text-primary text-xl shrink-0' ); ?>
							</div>
							<?php if ( $item['text'] ) : ?>
								<p class="font-body-sm text-body-sm text-on-surface-variant mt-2"><?php echo esc_html( $item['text'] ); ?></p>
							<?php endif; ?>
							<?php if ( $item['meta'] ) : ?>
								<span class="text-xs font-label-md text-tertiary mt-2 block"><?php echo esc_html( $item['meta'] ); ?></span>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<?php if ( mh_el_has( $s, 'link_text' ) ) : ?>
				<a class="inline-flex items-center gap-2 text-primary font-label-lg text-label-lg uppercase tracking-wider hover:text-primary-container transition-colors font-semibold" <?php echo mh_el_link( $s['link'] ); // phpcs:ignore ?>><?php echo esc_html( $s['link_text'] ); ?><?php mh_the_icon( 'arrow_forward', 'text-base' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
