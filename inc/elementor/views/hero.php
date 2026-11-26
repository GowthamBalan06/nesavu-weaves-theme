<?php
/**
 * View: home hero.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;

$mh_center = 'left' !== ( isset( $s['align'] ) ? $s['align'] : 'center' );
$mh_height = 'medium' === ( isset( $s['height'] ) ? $s['height'] : 'tall' ) ? 'h-[520px] md:h-[600px] lg:h-[640px]' : 'h-[560px] md:h-[720px] lg:h-[800px]';
$mh_mobile = ! empty( $s['image_mobile']['id'] ) || ( ! empty( $s['image_mobile']['url'] ) && false === strpos( $s['image_mobile']['url'], 'placeholder.png' ) );
?>
<section class="relative bg-surface-container-lowest overflow-hidden border-b border-champagne-border"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
	<div class="relative w-full <?php echo esc_attr( $mh_height ); ?> flex items-end md:items-center">
		<?php echo mh_el_img( $s['image'], 'full', 'absolute inset-0 w-full h-full object-cover object-center' . ( $mh_mobile ? ' hidden md:block' : '' ), wp_strip_all_tags( $s['title'] ), 'wide' ); // phpcs:ignore ?>
		<?php if ( $mh_mobile ) : ?>
			<?php echo mh_el_img( $s['image_mobile'], 'large', 'absolute inset-0 w-full h-full object-cover object-center md:hidden', wp_strip_all_tags( $s['title'] ), 'portrait' ); // phpcs:ignore ?>
		<?php endif; ?>
		<div class="absolute inset-0 hidden md:block bg-gradient-to-r from-maroon-dark/90 via-primary/70 to-transparent lg:w-3/5"></div>
		<div class="absolute inset-0 md:hidden bg-gradient-to-t from-maroon-dark/95 via-primary/55 to-transparent"></div>
		<div class="relative z-10 max-w-[1440px] mx-auto px-5 md:px-margin-desktop w-full pb-10 pt-space-xl md:py-space-xl">
			<div class="max-w-2xl text-white <?php echo $mh_center ? 'text-center md:text-left mx-auto md:mx-0' : ''; ?>">
				<?php if ( mh_el_has( $s, 'badge' ) ) : ?>
					<div class="inline-flex items-center gap-2 mb-4 px-3 py-1 bg-white/10 backdrop-blur-md border border-champagne-border/30 rounded-lg">
						<span class="w-2 h-2 rounded-full bg-secondary-fixed"></span>
						<span class="font-label-caps text-label-caps uppercase tracking-[0.2em] text-antique-gold-light"><?php echo esc_html( $s['badge'] ); ?></span>
					</div>
				<?php endif; ?>
				<h1 class="font-headline-xl text-[34px] leading-[42px] md:text-display-hero mb-4 text-surface-bright"><?php echo mh_el_title( $s['title'], 'italic font-normal text-secondary-fixed' ); // phpcs:ignore ?></h1>
				<?php if ( mh_el_has( $s, 'text' ) ) : ?>
					<p class="font-body-md md:font-body-lg text-body-md md:text-body-lg text-surface-container-low/90 mb-8 max-w-xl font-light leading-relaxed <?php echo $mh_center ? 'mx-auto md:mx-0' : ''; ?>"><?php echo esc_html( $s['text'] ); ?></p>
				<?php endif; ?>
				<div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4 <?php echo $mh_center ? 'sm:justify-center md:justify-start' : ''; ?>">
					<?php if ( mh_el_has( $s, 'btn1' ) ) : ?>
						<a class="inline-flex justify-center items-center px-8 py-3.5 bg-secondary hover:bg-antique-gold-deep text-white font-label-md text-label-md tracking-wider uppercase transition-all duration-200 rounded-lg shadow-sm active:scale-95" <?php echo mh_el_link( $s['btn1_link'] ); // phpcs:ignore ?>>
							<span><?php echo esc_html( $s['btn1'] ); ?></span><?php mh_the_icon( 'east', 'text-[18px] ml-2' ); ?>
						</a>
					<?php endif; ?>
					<?php if ( mh_el_has( $s, 'btn2' ) ) : ?>
						<a class="inline-flex justify-center items-center px-8 py-3.5 border border-surface-bright text-surface-bright hover:bg-surface-bright hover:text-primary font-label-md text-label-md tracking-wider uppercase transition-all duration-200 rounded-lg" <?php echo mh_el_link( $s['btn2_link'] ); // phpcs:ignore ?>><?php echo esc_html( $s['btn2'] ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>

	<?php if ( ! empty( $s['pillars'] ) ) : ?>
		<div class="bg-surface-container-low border-t border-champagne-border">
			<div class="max-w-[1440px] mx-auto px-4 md:px-margin-desktop py-4 md:py-6">
				<div class="flex md:grid md:grid-cols-4 gap-6 md:gap-8 overflow-x-auto mh-no-scrollbar snap-x">
					<?php foreach ( $s['pillars'] as $item ) : ?>
						<div class="flex items-center gap-3 shrink-0 snap-start">
							<div class="w-9 h-9 md:w-10 md:h-10 rounded-full bg-surface-container flex items-center justify-center border border-champagne-border text-primary shrink-0">
								<?php mh_the_icon( $item['icon'] ? $item['icon'] : 'workspace_premium', 'text-[18px] md:text-[20px]' ); ?>
							</div>
							<div>
								<h4 class="font-label-caps text-[10px] md:text-label-caps leading-4 uppercase text-primary whitespace-nowrap md:whitespace-normal"><?php echo esc_html( $item['title'] ); ?></h4>
								<?php if ( ! empty( $item['text'] ) ) : ?>
									<p class="hidden md:block font-body-sm text-body-sm text-charcoal-muted"><?php echo esc_html( $item['text'] ); ?></p>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	<?php endif; ?>
</section>
