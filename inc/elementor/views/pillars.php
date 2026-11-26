<?php
/**
 * View: promise strip.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="<?php echo esc_attr( $w->sec( $s ) ); ?>"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
	<div class="max-w-[1240px] mx-auto px-4 md:px-8">
		<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 bg-white border border-champagne-border rounded-lg p-5 md:p-6">
			<?php foreach ( (array) $s['items'] as $item ) : ?>
				<div class="flex items-start gap-3">
					<span class="w-10 h-10 rounded border border-champagne-border bg-[#FAF6EE] text-primary flex items-center justify-center shrink-0"><?php mh_the_icon( $item['icon'] ? $item['icon'] : 'verified', 'text-[20px]' ); ?></span>
					<div>
						<p class="font-body-sm text-[14px] font-semibold text-primary"><?php echo esc_html( $item['title'] ); ?></p>
						<?php if ( ! empty( $item['text'] ) ) : ?>
							<p class="font-body-sm text-[12px] text-charcoal-muted leading-relaxed mt-0.5"><?php echo esc_html( $item['text'] ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<?php if ( ! empty( $s['stats'] ) ) : ?>
			<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
				<?php foreach ( $s['stats'] as $i => $stat ) : ?>
					<div class="bg-white border border-champagne-border rounded-lg py-6 text-center">
						<div class="font-headline-xl text-[30px] leading-10 <?php echo 3 === $i ? 'text-secondary' : 'text-primary'; ?>"><?php echo esc_html( $stat['value'] ); ?></div>
						<div class="text-[11px] text-charcoal-muted mt-1"><?php echo esc_html( $stat['label'] ); ?></div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
