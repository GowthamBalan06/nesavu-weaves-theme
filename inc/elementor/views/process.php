<?php
/**
 * View: numbered steps row.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;

$mh_items = (array) $s['items'];
$mh_cols  = array( 1 => 'lg:grid-cols-1', 2 => 'lg:grid-cols-2', 3 => 'lg:grid-cols-3', 4 => 'lg:grid-cols-4', 5 => 'lg:grid-cols-5', 6 => 'lg:grid-cols-6' );
$mh_col   = isset( $mh_cols[ count( $mh_items ) ] ) ? $mh_cols[ count( $mh_items ) ] : 'lg:grid-cols-5';
?>
<section class="<?php echo esc_attr( $w->sec( $s ) ); ?>"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
	<div class="max-w-[1240px] mx-auto px-4 md:px-8">
		<?php include __DIR__ . '/parts/heading.php'; ?>
		<ol class="relative grid grid-cols-1 sm:grid-cols-2 <?php echo esc_attr( $mh_col ); ?> gap-4">
			<span class="hidden lg:block absolute top-1/2 inset-x-6 h-px bg-champagne-border -z-10" aria-hidden="true"></span>
			<?php foreach ( $mh_items as $i => $item ) : ?>
				<?php $hl = 'yes' === ( isset( $item['highlight'] ) ? $item['highlight'] : '' ); ?>
				<li class="bg-white border <?php echo $hl ? 'border-secondary' : 'border-champagne-border'; ?> rounded-lg p-5">
					<span class="w-7 h-7 rounded <?php echo $hl ? 'bg-secondary' : 'bg-primary'; ?> text-white text-[11px] font-semibold flex items-center justify-center"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<?php if ( ! empty( $item['meta'] ) ) : ?>
						<p class="font-headline-sm text-[18px] text-primary mt-3"><?php echo esc_html( $item['meta'] ); ?></p>
					<?php endif; ?>
					<p class="font-body-sm text-[13px] font-semibold text-on-surface mt-1"><?php echo esc_html( $item['title'] ); ?></p>
					<?php if ( ! empty( $item['text'] ) ) : ?>
						<p class="font-body-sm text-[12px] text-charcoal-muted leading-relaxed mt-1.5"><?php echo esc_html( $item['text'] ); ?></p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
