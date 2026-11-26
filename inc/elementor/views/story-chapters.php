<?php
/**
 * View: story chapters.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="<?php echo esc_attr( $w->sec( $s ) ); ?>"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
	<div class="max-w-[1240px] mx-auto px-4 md:px-8">
		<?php include __DIR__ . '/parts/heading.php'; ?>
		<div class="space-y-14 md:space-y-20">
			<?php foreach ( (array) $s['items'] as $i => $item ) : ?>
				<?php $right = 1 === $i % 2; ?>
				<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-14 items-center">
					<div class="relative <?php echo $right ? 'lg:order-2' : ''; ?>">
						<div class="rounded-t-[48px] rounded-b-lg overflow-hidden border border-champagne-border shadow-md bg-surface-container aspect-[4/3]">
							<?php echo mh_el_img( $item['image'], 'large', 'w-full h-full object-cover', $item['title'], 'landscape' ); // phpcs:ignore ?>
						</div>
						<?php if ( ! empty( $item['tag'] ) && $right ) : ?>
							<span class="absolute -bottom-3 left-4 inline-flex items-center gap-2 px-3 py-1.5 bg-white border border-champagne-border rounded shadow-sm font-label-caps text-[10px] uppercase tracking-wider text-on-surface"><span class="w-1.5 h-1.5 rounded-[9999px] bg-primary"></span><?php echo esc_html( $item['tag'] ); ?></span>
						<?php elseif ( ! empty( $item['tag'] ) && 2 === $i ) : ?>
							<span class="absolute -bottom-3 right-4 px-3 py-1.5 bg-primary text-white rounded shadow-sm font-label-caps text-[10px] uppercase tracking-wider"><?php echo esc_html( $item['tag'] ); ?></span>
						<?php endif; ?>
					</div>
					<div class="<?php echo $right ? 'lg:order-1' : ''; ?>">
						<?php if ( ! empty( $item['label'] ) ) : ?>
							<span class="font-label-caps text-[10px] md:text-label-caps uppercase tracking-[0.16em] text-secondary font-semibold"><?php echo esc_html( $item['label'] ); ?></span>
						<?php endif; ?>
						<h3 class="font-headline-md text-[24px] leading-8 md:text-[30px] md:leading-10 text-primary mt-2 mb-4"><?php echo esc_html( $item['title'] ); ?></h3>
						<?php if ( ! empty( $item['text'] ) ) : ?>
							<p class="font-body-md text-body-sm md:text-body-md text-charcoal-muted leading-relaxed mb-4"><?php echo esc_html( $item['text'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $item['text2'] ) ) : ?>
							<p class="font-body-md text-body-sm md:text-body-md text-charcoal-muted leading-relaxed mb-4"><?php echo esc_html( $item['text2'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $item['quote'] ) ) : ?>
							<blockquote class="pl-4 py-3 pr-4 border-l-2 border-primary bg-surface-container-low italic font-headline-sm text-[15px] leading-6 text-primary"><?php echo esc_html( $item['quote'] ); ?></blockquote>
						<?php endif; ?>
						<?php if ( ! empty( $item['tag'] ) && ! $right && 2 !== $i ) : ?>
							<p class="flex items-center gap-1.5 font-label-caps text-[11px] uppercase tracking-wider text-secondary mt-2"><?php mh_the_icon( 'location_on', 'text-[16px]' ); ?><?php echo esc_html( $item['tag'] ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
