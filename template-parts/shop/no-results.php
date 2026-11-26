<?php
/**
 * No products found (search / filters).
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

$query = get_search_query();
$chips = array_slice( mh_lines( mh_opt( 'search_popular' ) ), 0, 3 );
$cats  = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'number'     => 4,
		'orderby'    => 'count',
		'order'      => 'DESC',
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
	)
);
?>
<div class="woocommerce-no-products-found max-w-3xl mx-auto bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-6 md:p-12 text-center shadow-sm">
	<div class="w-14 h-14 mx-auto rounded-lg bg-surface-container-low border border-outline-variant/40 flex items-center justify-center text-primary mb-5"><?php mh_the_icon( 'texture', 'text-[28px]' ); ?></div>
	<h2 class="font-headline-md text-headline-md-mobile md:text-headline-md text-primary mb-3">
		<?php
		if ( $query ) {
			/* translators: %s: search query */
			echo esc_html( sprintf( __( 'No Sarees Found for “%s”', 'nesavu-weaves' ), $query ) );
		} else {
			esc_html_e( 'No Sarees Match These Filters', 'nesavu-weaves' );
		}
		?>
	</h2>
	<p class="font-body-md text-body-md text-on-surface-variant max-w-xl mx-auto"><?php esc_html_e( 'We could not find a saree matching your selection. Try a different search, remove a filter, or explore our most loved collections.', 'nesavu-weaves' ); ?></p>

	<?php if ( $chips ) : ?>
		<div class="flex flex-wrap items-center justify-center gap-2 mt-6">
			<span class="font-label-md text-label-md uppercase tracking-wider text-on-surface-variant mr-1"><?php esc_html_e( 'Did you mean:', 'nesavu-weaves' ); ?></span>
			<?php foreach ( $chips as $chip ) : ?>
				<a class="px-3 py-1 rounded-full border border-primary/40 text-primary font-body-sm text-body-sm hover:bg-primary-container hover:text-on-primary transition-colors" href="<?php echo esc_url( add_query_arg( array( 's' => $chip, 'post_type' => 'product' ), home_url( '/' ) ) ); ?>">“<?php echo esc_html( $chip ); ?>”</a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( ! is_wp_error( $cats ) && $cats ) : ?>
		<p class="font-label-md text-label-md uppercase tracking-widest text-on-surface mt-10 mb-4 font-semibold"><?php esc_html_e( 'Popular collections to explore', 'nesavu-weaves' ); ?></p>
		<div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4 text-left">
			<?php foreach ( $cats as $cat ) : ?>
				<?php mh_category_tile( $cat, 'overlay' ); ?>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="flex flex-col sm:flex-row items-center justify-center gap-3 mt-10">
		<a class="mh-btn-primary w-full sm:w-auto" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Browse All Sarees', 'nesavu-weaves' ); ?></a>
		<?php if ( mh_opt( 'whatsapp_number' ) ) : ?>
			<a class="mh-btn-secondary w-full sm:w-auto" href="<?php echo esc_url( mh_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Chat With Us', 'nesavu-weaves' ); ?></a>
		<?php endif; ?>
	</div>
</div>
