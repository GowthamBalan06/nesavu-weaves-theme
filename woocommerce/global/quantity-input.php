<?php
/**
 * Product quantity input – stepper (− 1 +).
 *
 * @package Nesavu_Weaves
 * @version 10.1.0
 */

defined( 'ABSPATH' ) || exit;

/* translators: %s: Quantity. */
$label    = ! empty( $args['product_name'] ) ? sprintf( esc_html__( '%s quantity', 'nesavu-weaves' ), wp_strip_all_tags( $args['product_name'] ) ) : esc_html__( 'Quantity', 'nesavu-weaves' );
$is_fixed = $readonly || 'hidden' === $type;
?>
<div class="quantity mh-qty inline-flex items-center border border-outline-variant rounded-lg bg-surface-container-lowest h-12 px-1.5 <?php echo $is_fixed ? 'is-fixed' : ''; ?>">
	<?php do_action( 'woocommerce_before_quantity_input_field' ); ?>
	<?php if ( ! $is_fixed ) : ?>
		<button type="button" class="w-8 h-9 flex items-center justify-center text-primary hover:bg-surface-container transition-colors rounded" data-mh-qty="minus" aria-label="<?php esc_attr_e( 'Decrease quantity', 'nesavu-weaves' ); ?>"><?php mh_the_icon( 'remove', 'text-[16px]' ); ?></button>
	<?php endif; ?>
	<label class="screen-reader-text" for="<?php echo esc_attr( $input_id ); ?>"><?php echo esc_attr( $label ); ?></label>
	<input
		type="<?php echo esc_attr( 'hidden' === $type ? 'hidden' : 'number' ); ?>"
		<?php echo $readonly ? 'readonly="readonly"' : ''; ?>
		id="<?php echo esc_attr( $input_id ); ?>"
		class="<?php echo esc_attr( join( ' ', (array) $classes ) ); ?> w-10 text-center bg-transparent border-0 p-0 font-title-md text-title-md font-semibold text-on-surface focus:ring-0 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none"
		name="<?php echo esc_attr( $input_name ); ?>"
		value="<?php echo esc_attr( $input_value ); ?>"
		aria-label="<?php esc_attr_e( 'Product quantity', 'nesavu-weaves' ); ?>"
		min="<?php echo esc_attr( $min_value ); ?>"
		<?php if ( 0 < $max_value ) : ?>
			max="<?php echo esc_attr( $max_value ); ?>"
		<?php endif; ?>
		<?php if ( ! $readonly ) : ?>
			step="<?php echo esc_attr( $step ); ?>"
			placeholder="<?php echo esc_attr( $placeholder ); ?>"
			inputmode="<?php echo esc_attr( $inputmode ); ?>"
			autocomplete="<?php echo esc_attr( isset( $autocomplete ) ? $autocomplete : 'on' ); ?>"
		<?php endif; ?>
	/>
	<?php if ( $readonly && 'hidden' !== $type ) : ?>
		<span class="px-2 font-title-md text-title-md font-semibold text-on-surface" aria-hidden="true"><?php echo esc_html( $input_value ); ?></span>
	<?php endif; ?>
	<?php if ( ! $is_fixed ) : ?>
		<button type="button" class="w-8 h-9 flex items-center justify-center text-primary hover:bg-surface-container transition-colors rounded" data-mh-qty="plus" aria-label="<?php esc_attr_e( 'Increase quantity', 'nesavu-weaves' ); ?>"><?php mh_the_icon( 'add', 'text-[16px]' ); ?></button>
	<?php endif; ?>
	<?php do_action( 'woocommerce_after_quantity_input_field' ); ?>
</div>
