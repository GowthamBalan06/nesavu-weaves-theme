<?php
/**
 * Slide-out bag drawer shell. The inside (div.mh-mini-cart) is a cart fragment – see inc/woocommerce/mini-cart.php.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="mh-cart" class="mh-overlay fixed inset-0 z-[100]" role="dialog" aria-modal="true" aria-labelledby="mh-cart-title" hidden>
	<div class="mh-overlay__backdrop absolute inset-0 bg-[#1c1b1b]/50 backdrop-blur-[2px]" data-mh-close></div>
	<aside class="mh-drawer__panel absolute top-0 right-0 h-full w-full max-w-[420px] bg-[#FCF9F8] shadow-2xl border-l border-champagne-border">
		<?php mh_mini_cart_inner(); ?>
	</aside>
</div>
