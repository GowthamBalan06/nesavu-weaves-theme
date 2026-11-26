<?php
/**
 * Stock status box on the product page.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

$product = isset( $args['product'] ) ? $args['product'] : null;
if ( ! $product || $product->is_type( 'variable' ) ) {
	return; // Variable products show variation stock below the swatches.
}
$qty = $product->get_stock_quantity();
?>
<?php if ( $product->is_on_backorder() ) : ?>
	<div class="stock available-on-backorder inline-flex items-start gap-2 bg-secondary-fixed/30 border border-secondary/30 text-on-secondary-fixed-variant px-3.5 py-2 rounded text-body-sm font-body-sm w-max max-w-full">
		<?php mh_the_icon( 'hourglass_top', 'text-lg shrink-0' ); ?>
		<span><strong><?php esc_html_e( 'Made to order', 'nesavu-weaves' ); ?></strong> – <?php esc_html_e( 'available on pre-order; dispatch in 1–2 weeks.', 'nesavu-weaves' ); ?></span>
	</div>
<?php elseif ( $product->is_in_stock() ) : ?>
	<div class="stock in-stock inline-flex items-start gap-2 bg-tertiary/5 border border-tertiary/20 text-tertiary px-3.5 py-2 rounded text-body-sm font-body-sm w-max max-w-full">
		<?php mh_the_icon( 'check_circle', 'text-lg shrink-0 text-[#1e6b4f]' ); ?>
		<span>
			<strong><?php esc_html_e( 'In stock', 'nesavu-weaves' ); ?></strong> – <?php esc_html_e( 'Ready for immediate dispatch', 'nesavu-weaves' ); ?>
			<?php if ( $product->managing_stock() && $qty && $qty <= 5 ) : ?>
				<?php /* translators: %d: quantity */ ?>
				<?php echo esc_html( sprintf( _n( '(Only %d piece left)', '(Only %d pieces left)', $qty, 'nesavu-weaves' ), $qty ) ); ?>
			<?php endif; ?>
		</span>
	</div>
<?php else : ?>
	<div class="stock out-of-stock inline-flex items-start gap-2 bg-error-container/50 border border-error/20 text-on-error-container px-3.5 py-2 rounded text-body-sm font-body-sm w-max max-w-full">
		<?php mh_the_icon( 'error', 'text-lg shrink-0' ); ?>
		<span><strong><?php esc_html_e( 'Out of stock', 'nesavu-weaves' ); ?></strong><?php echo $product->get_meta( '_mh_oos_note' ) ? ' – ' . esc_html( $product->get_meta( '_mh_oos_note' ) ) : ''; ?></span>
	</div>
<?php endif; ?>
