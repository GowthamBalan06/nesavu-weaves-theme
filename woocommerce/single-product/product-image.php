<?php
/**
 * Product gallery: 4:5 main stage, badges, zoom/lightbox, wishlist, thumbnail strip.
 *
 * Thumbnail labels use each image's "Caption" (Media Library).
 *
 * @package Nesavu_Weaves
 * @version 11.1.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

$mh_ids = array_filter( array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) );
$mh_ids = array_values( array_unique( $mh_ids ) );

$mh_images = array();
foreach ( $mh_ids as $mh_id ) {
	$large = wp_get_attachment_image_src( $mh_id, 'woocommerce_single' );
	$full  = wp_get_attachment_image_src( $mh_id, 'full' );
	if ( ! $large ) {
		continue;
	}
	$mh_images[] = array(
		'id'      => $mh_id,
		'large'   => $large[0],
		'full'    => $full ? $full[0] : $large[0],
		'srcset'  => (string) wp_get_attachment_image_srcset( $mh_id, 'woocommerce_single' ),
		'thumb'   => wp_get_attachment_image_url( $mh_id, 'woocommerce_thumbnail' ),
		'alt'     => get_post_meta( $mh_id, '_wp_attachment_image_alt', true ) ? get_post_meta( $mh_id, '_wp_attachment_image_alt', true ) : $product->get_name(),
		'caption' => wp_get_attachment_caption( $mh_id ),
	);
}
if ( ! $mh_images ) {
	$mh_images[] = array(
		'id'      => 0,
		'large'   => wc_placeholder_img_src( 'woocommerce_single' ),
		'full'    => wc_placeholder_img_src( 'full' ),
		'srcset'  => '',
		'thumb'   => wc_placeholder_img_src(),
		'alt'     => $product->get_name(),
		'caption' => '',
	);
}
$mh_badges = mh_lines( $product->get_meta( '_mh_gallery_badges' ) );
$mh_weave  = $product->get_attribute( 'pa_weave' );
?>
<div class="mh-gallery flex flex-col gap-4 md:gap-6" data-mh-gallery>
	<div class="relative w-full aspect-[4/5] bg-surface-container-low rounded-lg overflow-hidden border border-outline-variant/30 group">
		<img class="w-full h-full object-cover object-top transition-transform duration-700 ease-out lg:group-hover:scale-105 cursor-zoom-in" src="<?php echo esc_url( $mh_images[0]['large'] ); ?>" srcset="<?php echo esc_attr( $mh_images[0]['srcset'] ); ?>" sizes="(min-width: 1024px) 55vw, 100vw" alt="<?php echo esc_attr( $mh_images[0]['alt'] ); ?>" data-mh-gallery-main data-mh-zoom fetchpriority="high"/>

		<?php if ( $mh_badges ) : ?>
			<div class="absolute top-3 left-3 md:top-4 md:left-4 flex flex-col gap-2 z-10 pointer-events-none">
				<?php foreach ( $mh_badges as $mh_i => $mh_badge ) : ?>
					<span class="bg-surface/90 backdrop-blur-md border <?php echo 0 === $mh_i ? 'border-secondary text-tertiary' : 'border-outline-variant text-primary'; ?> px-3 py-1.5 rounded text-label-sm font-label-sm uppercase flex items-center gap-1.5 shadow-sm w-max">
						<?php mh_the_icon( 0 === $mh_i ? 'verified-fill' : 'location_on', 'text-base ' . ( 0 === $mh_i ? 'text-secondary' : 'text-primary' ) ); ?><?php echo esc_html( $mh_badge ); ?>
					</span>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="absolute top-3 right-3 md:top-4 md:right-4 flex flex-col gap-2 z-10">
			<button type="button" class="w-10 h-10 bg-surface/90 backdrop-blur-md border border-outline-variant/40 rounded-full flex items-center justify-center text-primary hover:bg-primary hover:text-on-primary transition-colors shadow-sm" data-mh-zoom aria-label="<?php esc_attr_e( 'Zoom image', 'nesavu-weaves' ); ?>"><?php mh_the_icon( 'zoom_in', 'text-lg' ); ?></button>
			<?php mh_wishlist_button( $product->get_id(), 'single' ); ?>
		</div>

		<?php if ( count( $mh_images ) > 1 ) : ?>
			<button type="button" class="hidden lg:flex absolute left-4 top-1/2 -translate-y-1/2 w-11 h-11 bg-surface/80 hover:bg-surface rounded-full items-center justify-center text-primary opacity-0 group-hover:opacity-100 transition-opacity border border-outline-variant/30" data-mh-gallery-prev aria-label="<?php esc_attr_e( 'Previous image', 'nesavu-weaves' ); ?>"><?php mh_the_icon( 'chevron_left' ); ?></button>
			<button type="button" class="hidden lg:flex absolute right-4 top-1/2 -translate-y-1/2 w-11 h-11 bg-surface/80 hover:bg-surface rounded-full items-center justify-center text-primary opacity-0 group-hover:opacity-100 transition-opacity border border-outline-variant/30" data-mh-gallery-next aria-label="<?php esc_attr_e( 'Next image', 'nesavu-weaves' ); ?>"><?php mh_the_icon( 'chevron_right' ); ?></button>
			<div class="lg:hidden absolute bottom-3 left-1/2 -translate-x-1/2 flex items-center gap-1.5 z-10" data-mh-gallery-dots>
				<?php foreach ( $mh_images as $mh_i => $mh_img ) : ?>
					<span class="w-1.5 h-1.5 rounded-full <?php echo 0 === $mh_i ? 'bg-primary' : 'bg-surface/80'; ?>"></span>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $mh_weave ) : ?>
			<div class="hidden md:block absolute bottom-4 right-4 bg-tertiary-container/85 backdrop-blur text-on-tertiary-container px-3 py-1 rounded text-label-sm font-label-sm tracking-widest uppercase pointer-events-none"><?php echo esc_html( trim( explode( ',', $mh_weave )[0] ) ); ?></div>
		<?php endif; ?>
	</div>

	<?php if ( count( $mh_images ) > 1 ) : ?>
		<div class="grid grid-cols-5 gap-2 md:gap-3" role="tablist" aria-label="<?php esc_attr_e( 'Product images', 'nesavu-weaves' ); ?>">
			<?php foreach ( array_slice( $mh_images, 0, 5 ) as $mh_i => $mh_img ) : ?>
				<button type="button" class="mh-thumb relative aspect-[4/5] rounded overflow-hidden focus:outline-none transition-all <?php echo 0 === $mh_i ? 'is-active' : ''; ?>" data-mh-thumb data-large="<?php echo esc_url( $mh_img['large'] ); ?>" data-full="<?php echo esc_url( $mh_img['full'] ); ?>" data-srcset="<?php echo esc_attr( $mh_img['srcset'] ); ?>" data-alt="<?php echo esc_attr( $mh_img['alt'] ); ?>" aria-label="<?php echo esc_attr( $mh_img['caption'] ? $mh_img['caption'] : sprintf( /* translators: %d: image number */ __( 'Image %d', 'nesavu-weaves' ), $mh_i + 1 ) ); ?>">
					<img class="w-full h-full object-cover" src="<?php echo esc_url( $mh_img['thumb'] ); ?>" alt="" loading="lazy"/>
					<?php if ( $mh_img['caption'] ) : ?>
						<span class="mh-thumb__label absolute inset-x-0 bottom-0 text-[9px] py-0.5 text-center font-label-sm uppercase truncate px-1"><?php echo esc_html( $mh_img['caption'] ); ?></span>
					<?php endif; ?>
				</button>
			<?php endforeach; ?>
			<?php foreach ( array_slice( $mh_images, 5 ) as $mh_img ) : ?>
				<span hidden data-mh-thumb data-large="<?php echo esc_url( $mh_img['large'] ); ?>" data-full="<?php echo esc_url( $mh_img['full'] ); ?>" data-srcset="<?php echo esc_attr( $mh_img['srcset'] ); ?>" data-alt="<?php echo esc_attr( $mh_img['alt'] ); ?>"></span>
			<?php endforeach; ?>
		</div>
	<?php else : ?>
		<span hidden data-mh-thumb data-large="<?php echo esc_url( $mh_images[0]['large'] ); ?>" data-full="<?php echo esc_url( $mh_images[0]['full'] ); ?>" data-srcset="<?php echo esc_attr( $mh_images[0]['srcset'] ); ?>" data-alt="<?php echo esc_attr( $mh_images[0]['alt'] ); ?>"></span>
	<?php endif; ?>
</div>

<div id="mh-lightbox" class="mh-overlay mh-lightbox fixed inset-0 z-[90] bg-on-surface/95 flex items-center justify-center" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Image viewer', 'nesavu-weaves' ); ?>" hidden>
	<button type="button" class="absolute top-4 right-4 w-11 h-11 rounded-full bg-white/10 text-white flex items-center justify-center hover:bg-white/20" data-mh-close aria-label="<?php esc_attr_e( 'Close', 'nesavu-weaves' ); ?>"><?php mh_the_icon( 'close' ); ?></button>
	<button type="button" class="absolute left-3 md:left-6 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/10 text-white flex items-center justify-center hover:bg-white/20" data-mh-lightbox-prev aria-label="<?php esc_attr_e( 'Previous', 'nesavu-weaves' ); ?>"><?php mh_the_icon( 'chevron_left' ); ?></button>
	<img class="max-h-[90vh] max-w-[92vw] object-contain rounded" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="" data-mh-lightbox-img/>
	<button type="button" class="absolute right-3 md:right-6 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/10 text-white flex items-center justify-center hover:bg-white/20" data-mh-lightbox-next aria-label="<?php esc_attr_e( 'Next', 'nesavu-weaves' ); ?>"><?php mh_the_icon( 'chevron_right' ); ?></button>
</div>
