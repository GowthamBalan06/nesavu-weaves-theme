<?php
/**
 * View: concierge banner.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="<?php echo esc_attr( $w->pad( $s ) ); ?> bg-tertiary text-on-tertiary relative overflow-hidden"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
	<div class="absolute -right-20 -bottom-20 w-96 h-96 rounded-full bg-secondary-fixed/5 blur-3xl pointer-events-none"></div>
	<div class="relative max-w-[1440px] mx-auto px-4 md:px-8 lg:px-16 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
		<div class="lg:col-span-7 space-y-6">
			<?php if ( mh_el_has( $s, 'badge' ) ) : ?>
				<div class="inline-flex items-center gap-2 px-3 py-1 rounded bg-secondary-fixed/20 border border-secondary-fixed/30 text-secondary-fixed text-xs font-label-md uppercase tracking-widest"><?php mh_the_icon( $s['badge_icon'] ? $s['badge_icon'] : 'auto_awesome', 'text-sm' ); ?><?php echo esc_html( $s['badge'] ); ?></div>
			<?php endif; ?>
			<h2 class="font-display-lg text-headline-lg-mobile md:text-headline-lg lg:text-display-lg text-surface-bright leading-tight"><?php echo mh_el_title( $s['title'], 'italic text-secondary-fixed' ); // phpcs:ignore ?></h2>
			<?php if ( mh_el_has( $s, 'text' ) ) : ?>
				<p class="font-body-lg text-body-md md:text-body-lg text-surface-container-high max-w-xl"><?php echo esc_html( $s['text'] ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $s['steps'] ) ) : ?>
				<div class="grid grid-cols-1 md:grid-cols-3 gap-5 md:gap-6 pt-2 md:pt-4">
					<?php foreach ( $s['steps'] as $step ) : ?>
						<div class="border-l border-secondary-fixed/40 pl-4 space-y-1">
							<span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary-fixed"><?php echo esc_html( $step['label'] ); ?></span>
							<h3 class="font-title-md text-title-md text-surface-bright"><?php echo esc_html( $step['title'] ); ?></h3>
							<p class="font-body-sm text-body-sm text-surface-container-high"><?php echo esc_html( $step['text'] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<div class="pt-2 md:pt-4 flex flex-col sm:flex-row flex-wrap gap-3 sm:gap-4">
				<?php if ( mh_el_has( $s, 'btn1' ) ) : ?>
					<a class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded bg-secondary-fixed text-on-secondary-fixed font-label-lg text-label-lg uppercase tracking-wider hover:bg-secondary-fixed-dim transition-colors shadow-sm font-semibold" <?php echo mh_el_link( $s['btn1_link'] ); // phpcs:ignore ?>><?php mh_the_icon( false !== strpos( (string) ( is_array( $s['btn1_link'] ) ? ( $s['btn1_link']['url'] ?? '' ) : $s['btn1_link'] ), 'whatsapp' ) ? 'whatsapp' : 'chat', 'text-base' ); ?><?php echo esc_html( $s['btn1'] ); ?></a>
				<?php endif; ?>
				<?php if ( mh_el_has( $s, 'btn2' ) ) : ?>
					<a class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded bg-transparent border border-secondary-fixed/50 text-secondary-fixed font-label-lg text-label-lg uppercase tracking-wider hover:bg-secondary-fixed/10 transition-colors" <?php echo mh_el_link( $s['btn2_link'] ); // phpcs:ignore ?>><?php echo esc_html( $s['btn2'] ); ?></a>
				<?php endif; ?>
			</div>
		</div>
		<div class="lg:col-span-5">
			<div class="relative rounded-lg overflow-hidden border border-secondary-fixed/30 bg-tertiary-container shadow-2xl">
				<?php echo mh_el_img( $s['image'], 'mh-portrait', 'w-full h-[320px] md:h-[440px] object-cover', $s['img_title'] ); // phpcs:ignore ?>
				<div class="absolute inset-0 bg-gradient-to-t from-tertiary via-transparent to-transparent opacity-60"></div>
				<?php if ( mh_el_has( $s, 'img_title' ) ) : ?>
					<div class="absolute bottom-4 md:bottom-5 left-4 md:left-5 right-4 md:right-5 p-4 rounded bg-tertiary/90 backdrop-blur-sm border border-secondary-fixed/20 text-surface-bright">
						<div class="flex items-center justify-between gap-3">
							<span class="font-label-sm text-label-sm uppercase text-secondary-fixed tracking-wider"><?php echo esc_html( $s['img_label'] ); ?></span>
							<span class="text-xs text-secondary-fixed"><?php echo esc_html( $s['img_meta'] ); ?></span>
						</div>
						<p class="font-title-md text-title-md mt-1"><?php echo esc_html( $s['img_title'] ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
