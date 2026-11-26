<?php
/**
 * Parent category: maroon banner with stats, arched sub-category tiles and a 3-point assurance strip.
 *
 * Texts: Products → Categories → (category): Description, Kicker, Badges (one per line = assurance strip).
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

$term     = get_queried_object();
$kicker   = get_term_meta( $term->term_id, 'mh_kicker', true );
$chips    = mh_lines( get_term_meta( $term->term_id, 'mh_badges', true ) );
$points   = mh_lines( get_term_meta( $term->term_id, 'mh_points', true ) );
$image    = (int) get_term_meta( $term->term_id, 'mh_banner_id', true );
$desc     = wp_strip_all_tags( term_description( $term ) );
$children = mh_visible_cats(
	get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => $term->term_id,
			'hide_empty' => false,
			'orderby'    => 'menu_order',
		)
	)
);
$total    = (int) wc_get_loop_prop( 'total' );
$bounds   = function_exists( 'mh_price_bounds' ) ? mh_price_bounds() : array( 0, 0 );
$start    = $bounds[0] ? $bounds[0] : ( function_exists( 'mh_term_from_price' ) ? mh_term_from_price( $term->term_id ) : 0 );
$kids     = ( ! is_wp_error( $children ) && $children ) ? count( $children ) : 0;
$stats    = array(
	$total
		? array( number_format_i18n( $total ), _n( 'Design Available', 'Designs Available', $total, 'nesavu-weaves' ) )
		: array( number_format_i18n( $kids ), _n( 'Collection', 'Collections', $kids, 'nesavu-weaves' ) ),
	array( $start ? get_woocommerce_currency_symbol() . number_format_i18n( $start ) : '—', __( 'Starting Price', 'nesavu-weaves' ) ),
	array( __( 'Direct', 'nesavu-weaves' ), in_array( $term->slug, array( 'cotton-sarees', 'kerala-sarees', 'designer-sarees', 'mens-wear' ), true ) ? __( 'From the Weavers', 'nesavu-weaves' ) : __( 'From Elampillai', 'nesavu-weaves' ) ),
);
$icons    = array( 'verified', 'back_hand', 'qr_code_2' );
?>
<section class="relative w-full overflow-hidden bg-primary">
	<?php if ( $image ) : ?>
		<div class="absolute inset-0 z-0" aria-hidden="true">
			<?php
			// Decorative 25% background: a medium image, requested first (it is the largest element above the fold).
			echo wp_get_attachment_image( // phpcs:ignore WordPress.Security.EscapeOutput
				$image,
				'medium_large',
				false,
				array(
					'class'         => 'w-full h-full object-cover object-center opacity-25 mix-blend-luminosity',
					'alt'           => '',
					'loading'       => 'eager',
					'fetchpriority' => 'high',
					'decoding'      => 'async',
					'sizes'         => '100vw',
				)
			);
			?>
		</div>
	<?php endif; ?>
	<div class="absolute inset-0 z-0 bg-gradient-to-r from-primary via-primary/95 to-primary-container/80"></div>
	<div class="relative z-10 max-w-[1240px] mx-auto px-4 md:px-8 py-10 md:py-14 lg:py-16">
		<div class="max-w-2xl text-white">
			<?php woocommerce_breadcrumb( array( 'wrap_before' => '<nav class="mh-breadcrumb mh-breadcrumb--sm mh-breadcrumb--light mb-4" aria-label="' . esc_attr__( 'Breadcrumb', 'nesavu-weaves' ) . '">' ) ); ?>
			<?php if ( $kicker ) : ?>
				<div class="inline-flex items-center gap-2 px-3 py-1 mb-4 border border-secondary-fixed-dim/50 bg-white/5 rounded-lg font-label-caps text-[10px] uppercase tracking-[0.16em] text-antique-gold-light">
					<span class="w-1.5 h-1.5 rounded-[9999px] bg-secondary-fixed"></span><span><?php echo esc_html( $kicker ); ?></span>
				</div>
			<?php endif; ?>
			<h1 class="font-headline-xl text-[32px] leading-10 md:text-[44px] md:leading-[54px] text-white mb-3"><?php echo mh_term_h1( $term, 'font-headline-xl italic text-secondary-fixed-dim font-normal', ' <em class="font-headline-xl italic text-secondary-fixed-dim font-normal">' . esc_html__( 'Collection', 'nesavu-weaves' ) . '</em>' ); // phpcs:ignore ?></h1>
			<?php if ( $desc ) : ?>
				<p class="font-body-md text-body-sm md:text-body-md text-white/80 leading-relaxed max-w-xl"><?php echo esc_html( wp_trim_words( $desc, 50 ) ); ?></p>
			<?php endif; ?>
			<div class="flex flex-wrap items-center gap-x-8 gap-y-4 mt-6 pt-5 border-t border-white/15 max-w-xl">
				<?php foreach ( $stats as $index => $stat ) : ?>
					<div class="<?php echo $index ? 'md:pl-8 md:border-l border-white/15' : ''; ?>">
						<div class="font-headline-sm text-[20px] text-white"><?php echo esc_html( $stat[0] ); ?></div>
						<div class="font-label-caps text-[9px] uppercase tracking-wider text-white/60"><?php echo esc_html( $stat[1] ); ?></div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<?php if ( ! is_wp_error( $children ) && $children ) : ?>
	<section class="bg-[#FDFBF7] pt-8 md:pt-12">
		<div class="max-w-[1240px] mx-auto px-4 md:px-8">
			<div class="flex items-end justify-between mb-5 md:mb-6 gap-4">
				<div>
					<span class="font-label-caps text-[10px] md:text-label-caps uppercase tracking-[0.2em] text-secondary font-semibold"><?php echo esc_html( mh_opt( 'subcat_tiles_kicker' ) ); ?></span>
					<?php /* translators: %s: category name */ ?>
					<h2 class="font-headline-md text-[22px] md:text-headline-md text-primary mt-1"><?php echo esc_html( sprintf( __( 'Explore %s by Variety', 'nesavu-weaves' ), $term->name ) ); ?></h2>
				</div>
				<a class="hidden md:inline-flex items-center gap-1 font-label-caps text-[11px] uppercase tracking-wider text-primary hover:text-secondary font-semibold" href="#mh-products"><?php esc_html_e( 'View all designs', 'nesavu-weaves' ); ?><?php mh_the_icon( 'arrow_forward', 'text-[15px]' ); ?></a>
			</div>
			<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-x-3 gap-y-6 md:gap-x-6 md:gap-y-8">
				<?php foreach ( $children as $child ) : ?>
					<?php
					$thumb       = function_exists( 'mh_term_tile_image' ) ? mh_term_tile_image( $child ) : (int) get_term_meta( $child->term_id, 'thumbnail_id', true );
					$from        = function_exists( 'mh_term_from_price' ) ? mh_term_from_price( $child->term_id ) : 0;
					?>
					<a class="group min-w-0 text-center" href="<?php echo esc_url( get_term_link( $child ) ); ?>">
						<span class="relative block w-full aspect-[3/4] mh-arch overflow-hidden bg-surface-container border border-champagne-border">
							<?php echo mh_img( $thumb ? $thumb : mh_placeholder( 'portrait' ), 'mh-portrait', 'w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105', $child->name, 'portrait' ); // phpcs:ignore ?>
						</span>
						<span class="block mt-3 font-headline-sm text-[13px] leading-4 md:text-[17px] md:leading-5 text-primary"><?php echo esc_html( $child->name ); ?></span>
						<?php if ( $from ) : ?>
							<span class="block mt-1 text-[11px] md:text-[12px] font-semibold text-secondary"><?php echo esc_html( sprintf( /* translators: %s: price */ __( 'From %s', 'nesavu-weaves' ), get_woocommerce_currency_symbol() . number_format_i18n( $from ) ) ); ?></span>
						<?php endif; ?>
						<span class="inline-flex items-center justify-center gap-1 mt-1 font-label-caps text-[9px] md:text-[10px] uppercase tracking-wider text-primary group-hover:text-secondary transition-colors"><?php esc_html_e( 'Explore', 'nesavu-weaves' ); ?><?php mh_the_icon( 'arrow_forward', 'text-[13px] transition-transform group-hover:translate-x-1' ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>

			<?php if ( $chips ) : ?>
				<div class="relative overflow-hidden mt-8 md:mt-10 bg-surface-container-low border border-champagne-border rounded-lg grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-champagne-border">
					<?php foreach ( array_slice( $chips, 0, 3 ) as $index => $chip ) : ?>
						<div class="flex items-start gap-3.5 p-5">
							<span class="w-10 h-10 rounded-lg border border-secondary/50 bg-white text-secondary flex items-center justify-center shrink-0"><?php mh_the_icon( $icons[ $index % 3 ], 'text-[20px]' ); ?></span>
							<div>
								<p class="font-headline-sm text-[15px] text-primary mb-0.5"><?php echo esc_html( $chip ); ?></p>
								<?php if ( ! empty( $points[ $index ] ) ) : ?>
									<p class="font-body-sm text-[12px] text-charcoal-muted leading-relaxed"><?php echo esc_html( $points[ $index ] ); ?></p>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>
