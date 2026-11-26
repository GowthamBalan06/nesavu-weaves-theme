<?php
/**
 * Product search header: breadcrumb, result count badge, title, search box and category tabs with counts.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

global $wp_query;
$query   = get_search_query();
$found   = (int) $wp_query->found_posts;
$current = isset( $_GET['product_cat'] ) ? sanitize_title( wp_unslash( $_GET['product_cat'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$cats    = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'parent'     => 0,
		'hide_empty' => true,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
	)
);
$tabs    = array();
if ( $query && ! is_wp_error( $cats ) ) {
	foreach ( $cats as $cat ) {
		$count = new WP_Query(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				's'              => $query,
				'fields'         => 'ids',
				'posts_per_page' => 1,
				'no_found_rows'  => false,
				'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'taxonomy' => 'product_cat',
						'field'    => 'term_id',
						'terms'    => $cat->term_id,
					),
				),
			)
		);
		if ( $count->found_posts ) {
			$tabs[] = array( $cat->name, $cat->slug, (int) $count->found_posts );
		}
	}
}
$base = add_query_arg(
	array(
		's'         => $query,
		'post_type' => 'product',
	),
	home_url( '/' )
);
$tab  = 'whitespace-nowrap inline-flex items-center gap-2 px-4 py-2 rounded font-label-caps text-[11px] uppercase tracking-wider border transition-colors';
?>
<section class="bg-[#FDFBF7]">
	<div class="max-w-[1240px] mx-auto px-4 md:px-8 pt-5 md:pt-6 pb-5">
		<nav class="mh-breadcrumb mh-breadcrumb--sm mb-4" aria-label="<?php esc_attr_e( 'Breadcrumb', 'nesavu-weaves' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'nesavu-weaves' ); ?></a><span class="mh-breadcrumb__sep">/</span><span class="text-on-surface-variant"><?php esc_html_e( 'Search', 'nesavu-weaves' ); ?></span><span class="mh-breadcrumb__sep">/</span><span>“<?php echo esc_html( $query ); ?>”</span>
		</nav>
		<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5 pb-5 border-b border-champagne-border">
			<div class="max-w-2xl">
				<span class="inline-flex items-center gap-1.5 px-2.5 py-1 mb-3 rounded bg-[#FAF6EE] border border-secondary/40 font-label-caps text-[10px] uppercase tracking-wider text-primary font-semibold">
					<?php mh_the_icon( 'auto_awesome', 'text-[13px] text-secondary' ); ?>
					<?php /* translators: %d: number of results */ ?>
					<?php echo esc_html( sprintf( _n( '%d saree found', '%d sarees found', $found, 'nesavu-weaves' ), $found ) ); ?>
				</span>
				<h1 class="font-headline-xl text-[28px] leading-9 md:text-headline-xl text-primary">
					<?php esc_html_e( 'Search Results for', 'nesavu-weaves' ); ?> <em class="italic font-normal">“<?php echo esc_html( $query ); ?>”</em>
				</h1>
				<p class="font-body-md text-body-sm md:text-body-md text-charcoal-muted mt-2"><?php esc_html_e( 'Try a fabric, colour or occasion – for example “soft silk”, “maroon” or “wedding”.', 'nesavu-weaves' ); ?></p>
			</div>
			<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center w-full lg:w-[380px] bg-white border border-champagne-border rounded p-1 focus-within:border-primary transition-colors">
				<?php mh_the_icon( 'manage_search', 'text-charcoal-muted ml-2 mr-1 text-[20px]' ); ?>
				<label class="sr-only" for="mh-search-page"><?php esc_html_e( 'Search products', 'nesavu-weaves' ); ?></label>
				<input id="mh-search-page" class="flex-1 min-w-0 bg-transparent py-1.5 px-1 text-[14px] text-on-surface placeholder:text-outline border-0 focus:ring-0" type="search" name="s" value="<?php echo esc_attr( $query ); ?>" placeholder="<?php esc_attr_e( 'Search sarees…', 'nesavu-weaves' ); ?>"/>
				<input type="hidden" name="post_type" value="product"/>
				<button class="bg-primary hover:bg-maroon-dark text-white font-label-caps text-[11px] uppercase tracking-wider px-4 py-2 rounded transition-colors" type="submit"><?php esc_html_e( 'Search', 'nesavu-weaves' ); ?></button>
			</form>
		</div>
		<?php if ( $tabs ) : ?>
			<div class="flex items-center gap-2 overflow-x-auto mh-no-scrollbar pt-4">
				<a class="<?php echo esc_attr( $tab . ( ! $current ? ' bg-primary text-white border-primary' : ' bg-white text-on-surface border-champagne-border hover:border-primary' ) ); ?>" href="<?php echo esc_url( $base ); ?>"><?php esc_html_e( 'All Results', 'nesavu-weaves' ); ?><span class="<?php echo ! $current ? 'text-white/80' : 'text-outline'; ?>"><?php echo (int) $found; ?></span></a>
				<?php foreach ( $tabs as $item ) : ?>
					<?php $on = $current === $item[1]; ?>
					<a class="<?php echo esc_attr( $tab . ( $on ? ' bg-primary text-white border-primary' : ' bg-white text-on-surface border-champagne-border hover:border-primary' ) ); ?>" href="<?php echo esc_url( add_query_arg( 'product_cat', $item[1], $base ) ); ?>"><?php echo esc_html( $item[0] ); ?><span class="px-1.5 rounded bg-surface-container text-[10px] <?php echo $on ? 'text-primary' : 'text-charcoal-muted'; ?>"><?php echo (int) $item[2]; ?></span></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
