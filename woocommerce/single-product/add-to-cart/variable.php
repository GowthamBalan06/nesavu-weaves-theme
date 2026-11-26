<?php
/**
 * Variable product add to cart – attributes become swatches (colour circles or text chips).
 *
 * @package Nesavu_Weaves
 * @version 11.1.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

$attribute_keys  = array_keys( $attributes );
$variations_json = wp_json_encode( $available_variations );
$variations_attr = function_exists( 'wc_esc_json' ) ? wc_esc_json( $variations_json ) : _wp_specialchars( $variations_json, ENT_QUOTES, 'UTF-8', true );

do_action( 'woocommerce_before_add_to_cart_form' ); ?>

<form class="variations_form cart mh-cart-form space-y-5" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>" method="post" enctype='multipart/form-data' data-product_id="<?php echo absint( $product->get_id() ); ?>" data-product_variations="<?php echo $variations_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>">
	<?php do_action( 'woocommerce_before_variations_form' ); ?>

	<?php if ( empty( $available_variations ) && false !== $available_variations ) : ?>
		<p class="stock out-of-stock"><?php echo esc_html( apply_filters( 'woocommerce_out_of_stock_message', __( 'This product is currently out of stock and unavailable.', 'nesavu-weaves' ) ) ); ?></p>
	<?php else : ?>
		<table class="variations w-full" cellspacing="0" role="presentation">
			<tbody>
				<?php foreach ( $attributes as $attribute_name => $options ) : ?>
					<?php
					$colors = array();
					if ( taxonomy_exists( $attribute_name ) && mh_is_colour_taxonomy( $attribute_name ) ) {
						foreach ( wc_get_product_terms( $product->get_id(), $attribute_name, array( 'fields' => 'all' ) ) as $term ) {
							$colors[ $term->slug ] = mh_term_color( $term );
						}
					}
					?>
					<tr class="block">
						<th class="label block text-left pb-3">
							<span class="flex items-center justify-between gap-3">
								<label class="text-label-md font-label-md uppercase tracking-wider text-on-surface font-semibold" for="<?php echo esc_attr( sanitize_title( $attribute_name ) ); ?>">
									<?php echo wc_attribute_label( $attribute_name ); // phpcs:ignore ?>: <span class="font-bold text-primary normal-case tracking-normal" data-mh-selected-label></span>
								</label>
								<?php /* translators: %d: number of options */ ?>
								<span class="text-body-sm font-body-sm text-outline font-normal"><?php echo esc_html( sprintf( _n( '%d option', '%d options available', count( $options ), 'nesavu-weaves' ), count( $options ) ) ); ?></span>
							</span>
						</th>
						<td class="value block">
							<?php
							ob_start();
							wc_dropdown_variation_attribute_options(
								array(
									'options'   => $options,
									'attribute' => $attribute_name,
									'product'   => $product,
								)
							);
							$select = ob_get_clean();
							$extra  = ' data-mh-swatches';
							if ( $colors ) {
								$extra .= ' data-mh-colors="' . esc_attr( wp_json_encode( $colors ) ) . '"';
							}
							echo str_replace( '<select ', '<select' . $extra . ' ', $select ); // phpcs:ignore WordPress.Security.EscapeOutput
							echo end( $attribute_keys ) === $attribute_name ? wp_kses_post( apply_filters( 'woocommerce_reset_variations_link', '<a class="reset_variations inline-block mt-3 text-body-sm text-primary underline underline-offset-4" href="#" aria-label="' . esc_attr__( 'Clear options', 'nesavu-weaves' ) . '">' . esc_html__( 'Clear selection', 'nesavu-weaves' ) . '</a>' ) ) : '';
							?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<div class="reset_variations_alert screen-reader-text" role="alert" aria-live="polite" aria-relevant="all"></div>
		<?php do_action( 'woocommerce_after_variations_table' ); ?>

		<div class="single_variation_wrap">
			<?php
			do_action( 'woocommerce_before_single_variation' );
			do_action( 'woocommerce_single_variation' );
			do_action( 'woocommerce_after_single_variation' );
			?>
		</div>
	<?php endif; ?>

	<?php do_action( 'woocommerce_after_variations_form' ); ?>
</form>

<?php
do_action( 'woocommerce_after_add_to_cart_form' );
