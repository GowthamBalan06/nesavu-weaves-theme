<?php
/**
 * View: trust badges row.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="<?php echo esc_attr( $w->sec( $s ) ); ?> border-b border-champagne-border"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
	<div class="max-w-[1440px] mx-auto px-4 md:px-margin-desktop">
		<div class="grid grid-cols-2 lg:flex lg:flex-wrap lg:items-center lg:justify-between gap-5 md:gap-8">
			<?php foreach ( (array) $s['items'] as $mh_item ) : ?>
				<div class="flex flex-col sm:flex-row items-center sm:items-center text-center sm:text-left gap-2 sm:gap-3">
					<span class="text-secondary inline-flex shrink-0"><?php mh_the_icon( $mh_item['icon'] ? $mh_item['icon'] : 'verified', 'text-[28px] md:text-[32px]' ); ?></span>
					<div>
						<div class="font-label-caps text-[10px] md:text-label-caps uppercase tracking-wider text-primary font-bold"><?php echo esc_html( $mh_item['title'] ); ?></div>
						<?php if ( ! empty( $mh_item['text'] ) ) : ?>
							<div class="font-body-sm text-[11px] md:text-[12px] text-charcoal-muted"><?php echo esc_html( $mh_item['text'] ); ?></div>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
