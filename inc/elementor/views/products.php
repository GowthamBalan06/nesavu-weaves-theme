<?php
/**
 * View: product grid with filter pills.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'wc_get_products' ) ) {
	echo '<p class="p-8 text-center">' . esc_html__( 'Activate WooCommerce to show products.', 'nesavu-weaves' ) . '</p>';
	return;
}

$limit = max( 1, (int) $s['limit'] );
$base  = array(
	'status'     => 'publish',
	'limit'      => $limit,
	'return'     => 'ids',
	'visibility' => 'catalog',
);
switch ( $s['source'] ) {
	case 'featured':
		$base['featured'] = true;
		break;
	case 'sale':
		$base['include'] = array_merge( array( 0 ), wc_get_product_ids_on_sale() );
		break;
	case 'best':
		$base['orderby']  = 'meta_value_num';
		$base['meta_key'] = 'total_sales'; // phpcs:ignore WordPress.DB.SlowDBQuery
		$base['order']    = 'DESC';
		break;
	default:
		$base['orderby'] = 'date';
		$base['order']   = 'DESC';
}
// Only products from the shop's own collections (hides products left over from other themes / plugins).
if ( function_exists( 'mh_catalog_tree' ) || file_exists( MH_DIR . '/inc/admin/catalog-data.php' ) ) {
	if ( ! function_exists( 'mh_catalog_tree' ) ) {
		require_once MH_DIR . '/inc/admin/catalog-data.php';
	}
	$mh_cats = array();
	foreach ( mh_catalog_tree() as $mh_slug => $mh_cat ) {
		if ( get_term_by( 'slug', $mh_slug, 'product_cat' ) ) {
			$mh_cats[] = $mh_slug;
		}
	}
	if ( $mh_cats ) {
		$base['category'] = $mh_cats;
	}
}
$panels = array();
$all    = wc_get_products( $base );
if ( count( $all ) < $limit && in_array( $s['source'], array( 'featured', 'sale', 'best' ), true ) ) {
	$fill = $base;
	unset( $fill['featured'], $fill['include'], $fill['meta_key'] );
	$fill['orderby'] = 'date';
	$fill['order']   = 'DESC';
	$fill['exclude'] = $all;
	$fill['limit']   = $limit - count( $all );
	$all             = array_merge( $all, wc_get_products( $fill ) ); // Not enough featured yet → newest sarees.
}
$mh_tab_map = array( 'soft silk' => 'soft-silk-cotton-sarees', 'cotton sarees' => 'cotton-sarees', 'kerala kasavu' => 'kerala-sarees', 'kerala sarees' => 'kerala-sarees', 'bridal' => 'bridal-sarees', 'festive ready' => 'occasion-sarees' );
$panels['all'] = array( $s['all_label'], $all );
foreach ( (array) $s['tabs'] as $i => $tab ) {
	$term = ! empty( $tab['cat'] ) ? get_term( (int) $tab['cat'], 'product_cat' ) : null;
	if ( ( ! $term || is_wp_error( $term ) ) && ! empty( $tab['label'] ) && isset( $mh_tab_map[ strtolower( trim( $tab['label'] ) ) ] ) ) {
		$term = get_term_by( 'slug', $mh_tab_map[ strtolower( trim( $tab['label'] ) ) ], 'product_cat' ); // Saved category was re-created.
	}
	if ( ! $term || is_wp_error( $term ) ) {
		continue;
	}
	$q = $base;
	unset( $q['featured'], $q['include'] );
	$q['category']        = array( $term->slug );
	$panels[ 'tab' . $i ] = array( $tab['label'] ? $tab['label'] : $term->name, wc_get_products( $q ) );
}
$uid   = 'mhp' . wp_rand( 100, 99999 );
$cols  = '3' === (string) $s['columns'] ? 3 : 4;
$props = array(
	'mh_card'   => isset( $s['card'] ) ? $s['card'] : 'showcase',
	'mh_scroll' => isset( $s['scroll'] ) && 'yes' === $s['scroll'],
);

ob_start();
if ( count( $panels ) > 1 ) :
	?>
	<div class="flex md:flex-wrap items-center gap-2 overflow-x-auto mh-no-scrollbar pb-1 -mx-4 px-4 md:mx-0 md:px-0" role="tablist">
		<?php $first = true; foreach ( $panels as $key => $panel ) : ?>
			<button type="button" class="mh-ptab<?php echo $first ? ' is-active' : ''; ?>" data-mh-tab="<?php echo esc_attr( $uid . $key ); ?>" role="tab" aria-selected="<?php echo $first ? 'true' : 'false'; ?>"><?php echo esc_html( $panel[0] ); ?></button>
			<?php $first = false; endforeach; ?>
	</div>
	<?php
endif;
$mh_heading_aside = ob_get_clean();
?>
<section class="<?php echo esc_attr( $w->sec( $s ) ); ?> border-y border-champagne-border"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
	<div class="max-w-[1440px] mx-auto px-4 md:px-margin-desktop" data-mh-tabs>
		<?php include __DIR__ . '/parts/heading.php'; ?>
		<?php $first = true; foreach ( $panels as $key => $panel ) : ?>
			<div data-mh-tab-panel="<?php echo esc_attr( $uid . $key ); ?>" <?php echo $first ? '' : 'hidden'; ?>>
				<?php if ( $panel[1] ) : ?>
					<?php mh_render_product_grid( $panel[1], $cols, 'mh_el_products', $props ); ?>
				<?php else : ?>
					<p class="py-10 text-center font-body-md text-body-md text-charcoal-muted"><?php esc_html_e( 'No products found yet.', 'nesavu-weaves' ); ?></p>
				<?php endif; ?>
			</div>
			<?php $first = false; endforeach; ?>
		<?php if ( mh_el_has( $s, 'btn' ) ) : ?>
			<div class="mt-8 md:mt-12 text-center">
				<a class="inline-flex items-center gap-2 px-6 md:px-8 py-3 md:py-3.5 rounded-lg border border-primary text-primary font-label-md text-label-md uppercase tracking-wider hover:bg-primary hover:text-white transition-all duration-200" <?php echo mh_el_link( $s['btn_link'] ); // phpcs:ignore ?>><span><?php echo esc_html( $s['btn'] ); ?></span><?php mh_the_icon( 'east', 'text-[18px]' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>
