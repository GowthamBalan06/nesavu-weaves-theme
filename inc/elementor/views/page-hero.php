<?php
/**
 * View: page hero.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;

$center = 'center' === $s['align'];
?>
<section class="relative <?php echo esc_attr( $w->sec( $s ) ); ?> overflow-hidden border-b border-outline-variant/20"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
	<div class="hidden md:block absolute right-0 top-0 w-96 h-96 opacity-5 pointer-events-none translate-x-20 -translate-y-20"><div class="w-full h-full rounded-[9999px] border-[30px] border-primary"></div></div>
	<div class="relative max-w-[1440px] mx-auto px-4 md:px-8 lg:px-16">
		<?php if ( 'yes' === $s['breadcrumb'] ) : ?>
			<?php mh_breadcrumb( 'mb-8 md:mb-10 ' . ( $center ? 'justify-center' : '' ) ); ?>
		<?php endif; ?>
		<div class="max-w-3xl <?php echo $center ? 'mx-auto text-center' : ''; ?>">
			<?php if ( mh_el_has( $s, 'kicker' ) ) : ?>
				<div class="inline-flex items-center gap-2 px-3 py-1 bg-tertiary-container/10 border border-tertiary/20 rounded-full mb-4">
					<span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
					<span class="font-label-sm text-label-sm text-tertiary uppercase tracking-widest font-semibold"><?php echo esc_html( $s['kicker'] ); ?></span>
				</div>
			<?php endif; ?>
			<h1 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary tracking-tight mb-4 md:mb-5 leading-[1.15]"><?php echo mh_el_title( $s['title'] ); // phpcs:ignore ?></h1>
			<?php if ( mh_el_has( $s, 'text' ) ) : ?>
				<p class="font-body-lg text-body-md md:text-body-lg text-on-surface-variant max-w-2xl leading-relaxed <?php echo $center ? 'mx-auto' : ''; ?>"><?php echo esc_html( $s['text'] ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $s['items'] ) ) : ?>
				<div class="mt-8 pt-6 border-t border-outline-variant/30 flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3 sm:gap-6 text-xs text-on-surface-variant font-label-md <?php echo $center ? 'justify-center items-center' : ''; ?>">
					<?php foreach ( $s['items'] as $i => $item ) : ?>
						<?php if ( $i ) : ?><span class="text-outline-variant hidden sm:inline">•</span><?php endif; ?>
						<div class="flex items-center gap-2"><?php mh_the_icon( $item['icon'] ? $item['icon'] : 'verified', 'text-secondary text-lg' ); ?><span><?php echo esc_html( $item['title'] ); ?></span></div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
