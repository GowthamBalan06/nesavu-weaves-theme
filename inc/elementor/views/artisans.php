<?php
/**
 * View: image cards.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="<?php echo esc_attr( $w->sec( $s ) ); ?> border-y border-champagne-border"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
	<div class="max-w-[1240px] mx-auto px-4 md:px-8">
		<?php include __DIR__ . '/parts/heading.php'; ?>
		<div class="grid grid-cols-1 md:grid-cols-3 gap-5 md:gap-6">
			<?php foreach ( (array) $s['items'] as $item ) : ?>
				<?php
				$has_link = ! empty( $item['link'] ) && ( is_array( $item['link'] ) ? ! empty( $item['link']['url'] ) : true );
				$tag      = $has_link ? 'a' : 'div';
				?>
				<<?php echo $tag; // phpcs:ignore ?> class="group flex flex-col bg-white border border-champagne-border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow" <?php echo $has_link ? mh_el_link( $item['link'] ) : ''; // phpcs:ignore ?>>
					<span class="relative block aspect-[4/3] bg-surface-container overflow-hidden">
						<?php echo mh_el_img( $item['image'], 'large', 'w-full h-full object-cover transition-transform duration-700 group-hover:scale-105', $item['name'], 'landscape' ); // phpcs:ignore ?>
						<?php if ( ! empty( $item['tag'] ) ) : ?>
							<span class="absolute top-3 left-3 px-2 py-0.5 bg-white/95 border border-champagne-border rounded-sm text-[10px] text-primary"><?php echo esc_html( $item['tag'] ); ?></span>
						<?php endif; ?>
					</span>
					<span class="flex flex-col flex-1 p-5">
						<span class="font-headline-sm text-[20px] leading-7 text-primary"><?php echo esc_html( $item['name'] ); ?></span>
						<?php if ( ! empty( $item['quote'] ) ) : ?>
							<span class="font-body-sm text-[13px] text-charcoal-muted leading-relaxed mt-2"><?php echo esc_html( $item['quote'] ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $item['place'] ) || ! empty( $item['highlight'] ) ) : ?>
							<span class="mt-auto pt-4 border-t border-champagne-border flex items-center justify-between gap-3 font-label-caps text-[10px] uppercase tracking-wider">
								<span class="text-charcoal-muted"><?php echo esc_html( isset( $item['place'] ) ? $item['place'] : '' ); ?></span>
								<span class="text-primary font-semibold"><?php echo esc_html( isset( $item['highlight'] ) ? $item['highlight'] : '' ); ?></span>
							</span>
						<?php endif; ?>
					</span>
				</<?php echo $tag; // phpcs:ignore ?>>
			<?php endforeach; ?>
		</div>
	</div>
</section>
