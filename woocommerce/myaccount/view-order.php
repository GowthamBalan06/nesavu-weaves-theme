<?php
/**
 * View order: status banner, delivery timeline, order updates, order details.
 *
 * @package Nesavu_Weaves
 * @version 10.6.0
 */

defined( 'ABSPATH' ) || exit;

$notes  = $order->get_customer_order_notes();
$status = $order->get_status();

// Delivery timeline. Shiprocket (or any plugin) can move the "current" step with the filter below.
$mh_steps = array(
	'placed'    => array( 'receipt_long', __( 'Order Placed', 'nesavu-weaves' ) ),
	'confirmed' => array( 'task_alt', __( 'Confirmed', 'nesavu-weaves' ) ),
	'packed'    => array( 'inventory_2', __( 'Packed', 'nesavu-weaves' ) ),
	'shipped'   => array( 'local_shipping', __( 'Shipped', 'nesavu-weaves' ) ),
	'delivered' => array( 'home', __( 'Delivered', 'nesavu-weaves' ) ),
);
$mh_map = array(
	'pending'    => 0,
	'on-hold'    => 0,
	'processing' => 1,
	'packed'     => 2,
	'shipped'    => 3,
	'completed'  => 4,
);
$mh_current = (int) apply_filters( 'mh_order_timeline_step', isset( $mh_map[ $status ] ) ? $mh_map[ $status ] : 0, $order );
$mh_stopped = in_array( $status, array( 'cancelled', 'refunded', 'failed' ), true );
?>
<div class="space-y-6">
	<div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-5 md:p-7 shadow-sm">
		<div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
			<div>
				<span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary font-bold"><?php esc_html_e( 'Order', 'nesavu-weaves' ); ?></span>
				<h2 class="font-headline-md text-headline-sm md:text-headline-md text-primary">#<?php echo esc_html( $order->get_order_number() ); ?></h2>
				<p class="font-body-md text-body-md text-on-surface-variant mt-1">
					<?php
					echo wp_kses_post(
						apply_filters(
							'woocommerce_order_details_status',
							sprintf(
								/* translators: 1: order number 2: order date 3: order status */
								esc_html__( 'Order #%1$s was placed on %2$s and is currently %3$s.', 'woocommerce' ),
								'<mark class="order-number bg-transparent text-on-surface font-semibold">' . $order->get_order_number() . '</mark>', // phpcs:ignore
								'<mark class="order-date bg-transparent text-on-surface font-semibold">' . wc_format_datetime( $order->get_date_created() ) . '</mark>', // phpcs:ignore
								'<mark class="order-status bg-transparent text-on-surface font-semibold">' . wc_get_order_status_name( $order->get_status() ) . '</mark>' // phpcs:ignore
							),
							$order
						)
					);
					?>
				</p>
			</div>
			<div class="flex items-center gap-3 shrink-0">
				<?php echo mh_order_status_pill( $status ); // phpcs:ignore ?>
				<span class="font-headline-sm text-title-lg text-on-surface font-semibold"><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></span>
			</div>
		</div>

		<?php if ( ! $mh_stopped ) : ?>
			<ol class="mt-8 grid grid-cols-5 relative" aria-label="<?php esc_attr_e( 'Delivery progress', 'nesavu-weaves' ); ?>">
				<span class="absolute left-[10%] right-[10%] top-5 h-0.5 bg-outline-variant/40" aria-hidden="true"></span>
				<span class="absolute left-[10%] top-5 h-0.5 bg-primary-container transition-all" style="width:<?php echo esc_attr( 80 * $mh_current / 4 ); ?>%" aria-hidden="true"></span>
				<?php $mh_i = 0; foreach ( $mh_steps as $mh_step ) : ?>
					<?php $mh_done = $mh_i <= $mh_current; ?>
					<li class="relative flex flex-col items-center text-center gap-2 <?php echo $mh_i === $mh_current ? 'is-current' : ''; ?>">
						<span class="w-10 h-10 rounded-full flex items-center justify-center border-2 <?php echo $mh_done ? 'bg-primary-container border-primary-container text-on-primary' : 'bg-surface-container-lowest border-outline-variant/50 text-outline'; ?>"><?php mh_the_icon( $mh_step[0], 'text-[18px]' ); ?></span>
						<span class="font-label-sm text-[10px] md:text-label-sm uppercase tracking-wider <?php echo $mh_done ? 'text-primary font-bold' : 'text-on-surface-variant'; ?>"><?php echo esc_html( $mh_step[1] ); ?></span>
					</li>
					<?php ++$mh_i; ?>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>
	</div>

	<?php if ( $notes ) : ?>
		<div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-5 md:p-7 shadow-sm">
			<h2 class="font-headline-sm text-headline-sm text-primary mb-4"><?php esc_html_e( 'Order updates', 'woocommerce' ); ?></h2>
			<ol class="woocommerce-OrderUpdates commentlist notes space-y-4 border-l border-outline-variant/40 pl-5">
				<?php foreach ( $notes as $note ) : ?>
					<li class="woocommerce-OrderUpdate comment note relative">
						<span class="absolute -left-[25px] top-1.5 w-2.5 h-2.5 rounded-full bg-secondary" aria-hidden="true"></span>
						<div class="woocommerce-OrderUpdate-inner comment_container">
							<div class="woocommerce-OrderUpdate-text comment-text">
								<p class="woocommerce-OrderUpdate-meta meta font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant"><?php echo date_i18n( esc_html__( 'l jS \o\f F Y, h:ia', 'woocommerce' ), strtotime( $note->comment_date ) ); // phpcs:ignore ?></p>
								<div class="woocommerce-OrderUpdate-description description font-body-md text-body-md text-on-surface mt-1">
									<?php echo wp_kses_post( wpautop( wptexturize( $note->comment_content ) ) ); ?>
								</div>
							</div>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	<?php endif; ?>

	<?php do_action( 'woocommerce_view_order', $order_id ); ?>
</div>
