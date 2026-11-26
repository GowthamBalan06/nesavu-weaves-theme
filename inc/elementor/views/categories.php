<?php
/**
 * View: Shop by Category arched cards. Desktop: arch image with overlay title + "Explore" link.
 * Mobile: ivory card with arch image, name and gold label.
 *
 * @package Nesavu_Weaves
 * @var array     $s Settings.
 * @var MH_Widget $w Widget.
 */

defined( 'ABSPATH' ) || exit;

$cols  = '3' === (string) $s['columns'] ? 'lg:grid-cols-3' : 'lg:grid-cols-4';
$items = (array) $s['items'];
$collection_slugs = mh_home_tile_collections();
$needs_collection_refresh = count( $items ) < 8 || ( apply_filters( 'mh_home_tiles_auto', true ) && get_term_by( 'slug', 'royal-premium-silk', 'product_cat' ) && false === stripos( wp_json_encode( $items ), 'Deepavali' ) );
$mh_seen_titles = array();
foreach ( $items as $saved_item ) {
	$saved_title = isset( $saved_item['title'] ) ? (string) $saved_item['title'] : '';
	$mh_key      = strtolower( trim( $saved_title ) );
	if ( isset( $mh_seen_titles[ $mh_key ] ) ) {
		$needs_collection_refresh = true; // Same tile twice.
		break;
	}
	$mh_seen_titles[ $mh_key ] = true;
	$mh_saved_term             = ! empty( $saved_item['cat'] ) ? get_term( (int) $saved_item['cat'], 'product_cat' ) : null;
	if ( ! $mh_saved_term || is_wp_error( $mh_saved_term ) ) {
		$needs_collection_refresh = true; // Category was deleted.
		break;
	}
	if ( false !== stripos( $saved_title, 'Pure Silk (Pattu)' ) || false !== stripos( $saved_title, 'Occasion & Designer' ) ) {
		$needs_collection_refresh = true;
		break;
	}
}
if ( $needs_collection_refresh ) {
	$items = array();
	foreach ( $collection_slugs as $slug => $labels ) {
		$collection_term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $collection_term || is_wp_error( $collection_term ) ) {
			continue;
		}
		if ( count( $items ) >= 8 ) {
			break;
		}
		$mh_tile_file = '/assets/images/nesavu-photos/tiles/' . $slug . '.jpg';
		$items[] = array(
			'cat' => $collection_term->term_id,
			'image' => file_exists( MH_DIR . $mh_tile_file ) ? MH_URI . $mh_tile_file : ( function_exists( 'mh_term_tile_image' ) ? mh_term_tile_image( $collection_term ) : (int) get_term_meta( $collection_term->term_id, 'thumbnail_id', true ) ),
			'title' => $labels[0],
			'text' => $labels[1],
			'mobile' => $labels[2],
			'cta' => '',
			'link' => array( 'url' => get_term_link( $collection_term ) ),
		);
	}
}
?>
<section class="<?php echo esc_attr( $w->sec( $s ) ); ?>"<?php echo $w->anchor( $s ); // phpcs:ignore ?>>
	<div class="max-w-[1440px] mx-auto px-4 md:px-margin-desktop">
		<?php include __DIR__ . '/parts/heading.php'; ?>
		<div class="grid grid-cols-2 <?php echo esc_attr( $cols ); ?> gap-3 md:gap-6 lg:gap-8">
			<?php foreach ( $items as $item ) : ?>
				<?php
				$term  = ! empty( $item['cat'] ) ? get_term( (int) $item['cat'], 'product_cat' ) : null;
				$term  = ( $term && ! is_wp_error( $term ) ) ? $term : null;
				if ( ! $term && ! empty( $item['title'] ) ) {
					// Saved category was deleted / re-created: find it again by the tile title.
					foreach ( $collection_slugs as $mh_slug => $mh_labels ) {
						if ( 0 === strcasecmp( trim( wp_strip_all_tags( $item['title'] ) ), $mh_labels[0] ) ) {
							$term = get_term_by( 'slug', $mh_slug, 'product_cat' );
							break;
						}
					}
					if ( ! $term ) {
						$term = get_term_by( 'name', wp_strip_all_tags( $item['title'] ), 'product_cat' );
					}
					$term = ( $term && ! is_wp_error( $term ) ) ? $term : null;
				}
				if ( $term && ( empty( $item['link']['url'] ) || '#' === $item['link']['url'] ) ) {
					$item['link'] = array( 'url' => get_term_link( $term ) );
				}
				$image = isset( $item['image'] ) ? $item['image'] : array();
				$mh_img_ok = is_numeric( $image ) ? ( $image && wp_get_attachment_image_src( (int) $image ) ) : ( is_string( $image ) ? '' !== $image : ( ! empty( $image['id'] ) ? (bool) wp_get_attachment_image_src( (int) $image['id'] ) : ( ! empty( $image['url'] ) && false === strpos( $image['url'], 'placeholder' ) ) ) );
				if ( $term && ! $mh_img_ok ) {
					$image = function_exists( 'mh_term_tile_image' ) ? mh_term_tile_image( $term ) : (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
				}
				$link = ! empty( $item['link']['url'] ) ? $item['link'] : ( $term ? get_term_link( $term ) : '#' );
				$name = $item['title'] ? $item['title'] : ( $term ? $term->name : '' );
				/* translators: %s: category name */
				$cta  = ! empty( $item['cta'] ) ? $item['cta'] : sprintf( __( 'Explore %s', 'nesavu-weaves' ), $name );
				?>
				<a class="group relative flex flex-col items-center bg-[#FAF6EE] md:bg-transparent border border-champagne-border md:border-0 rounded p-2 md:p-0 pb-3 md:pb-0" <?php echo mh_el_link( $link ); // phpcs:ignore ?>>
					<span class="block w-full aspect-[1/1] md:aspect-[3/4] mh-arch overflow-hidden md:border border-champagne-border bg-surface-container relative md:shadow-sm transition-transform duration-500 md:group-hover:-translate-y-1">
						<?php echo mh_el_img( $image, 'mh-portrait', 'w-full h-full object-cover transition-transform duration-700 group-hover:scale-105', $name ); // phpcs:ignore ?>
						<span class="hidden md:block absolute inset-0 bg-gradient-to-t from-maroon-dark/80 via-transparent to-transparent"></span>
						<span class="hidden md:block absolute bottom-6 inset-x-4 text-center text-white">
							<span class="block font-headline-sm text-headline-sm text-white mb-1"><?php echo esc_html( $name ); ?></span>
							<?php if ( ! empty( $item['text'] ) ) : ?>
								<span class="block font-body-sm text-body-sm text-white/80 line-clamp-1"><?php echo esc_html( $item['text'] ); ?></span>
							<?php endif; ?>
						</span>
					</span>
					<span class="md:hidden mt-2.5 text-center">
						<span class="block font-body-md text-[14px] leading-5 font-semibold text-on-surface"><?php echo esc_html( $name ); ?></span>
						<?php if ( ! empty( $item['mobile'] ) || ! empty( $item['text'] ) ) : ?>
							<span class="block font-label-caps text-[9px] leading-4 uppercase tracking-wider text-secondary mt-0.5 line-clamp-1"><?php echo esc_html( ! empty( $item['mobile'] ) ? $item['mobile'] : $item['text'] ); ?></span>
						<?php endif; ?>
					</span>
					<span class="hidden md:flex mt-4 items-center text-primary group-hover:text-secondary font-label-caps text-label-caps uppercase tracking-wider transition-colors">
						<span><?php echo esc_html( $cta ); ?></span><?php mh_the_icon( 'arrow_forward', 'text-[16px] ml-1 transition-transform group-hover:translate-x-1' ); ?>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
