<?php
/**
 * 404 – page not found.
 * Texts: Appearance → Customize → Theme Options → 404 Page.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

get_header();

$mh_cats = array();
if ( taxonomy_exists( 'product_cat' ) ) {
	$mh_cats = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'number'     => 6,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	if ( is_wp_error( $mh_cats ) ) {
		$mh_cats = array();
	}
	$mh_cats = array_slice( $mh_cats, 0, 4 );
}
$mh_shop  = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$mh_trust = array(
	array( 'storefront', __( 'Direct From Elampillai', 'nesavu-weaves' ), __( 'Sourced from local weaving units', 'nesavu-weaves' ) ),
	array( 'fact_check', __( 'Quality Checked', 'nesavu-weaves' ), __( 'Every saree inspected before dispatch', 'nesavu-weaves' ) ),
	array( 'assignment_return', __( 'Damage Protection', 'nesavu-weaves' ), __( 'Replacement for damaged or wrong sarees', 'nesavu-weaves' ) ),
	array( 'local_shipping', __( 'Pan-India Delivery', 'nesavu-weaves' ), __( 'Tracked courier to your doorstep', 'nesavu-weaves' ) ),
);
?>
<section class="bg-[#FDFBF7]">
	<div class="max-w-[1240px] mx-auto px-4 md:px-8 pt-5 md:pt-6 pb-12 md:pb-16">
		<nav class="mh-breadcrumb mh-breadcrumb--sm justify-center" aria-label="<?php esc_attr_e( 'Breadcrumb', 'nesavu-weaves' ); ?>"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'nesavu-weaves' ); ?></a><span class="mh-breadcrumb__sep">/</span><span><?php esc_html_e( 'Page Not Found (Error 404)', 'nesavu-weaves' ); ?></span></nav>

		<div class="relative max-w-[760px] mx-auto mt-6 bg-white border border-champagne-border rounded shadow-[0_18px_50px_-24px_rgba(85,8,21,0.18)] px-5 py-10 md:px-14 md:py-14 text-center mh-corners">
			<span class="inline-flex items-center justify-center gap-2 max-w-full px-3 py-1 border border-champagne-border rounded-[9999px] bg-[#FAF6EE] font-label-caps text-[9px] sm:text-[10px] leading-snug uppercase tracking-[0.1em] sm:tracking-[0.14em] text-primary text-center"><span class="w-1.5 h-1.5 shrink-0 rounded-[9999px] bg-secondary"></span><?php esc_html_e( 'Error 404 · Page Not Found', 'nesavu-weaves' ); ?></span>

			<div class="relative mx-auto mt-8 w-fit px-6 md:px-10 py-2" aria-hidden="true">
				<span class="absolute left-0 top-0 w-4 h-4 border-l border-t border-secondary"></span>
				<span class="absolute right-0 top-0 w-4 h-4 border-r border-t border-secondary"></span>
				<span class="absolute left-0 bottom-0 w-4 h-4 border-l border-b border-secondary"></span>
				<span class="absolute right-0 bottom-0 w-4 h-4 border-r border-b border-secondary"></span>
				<span class="flex items-center gap-4 md:gap-8 font-headline-xl text-[88px] md:text-[128px] leading-none text-primary [font-variant-numeric:lining-nums]">
					<span>4</span>
					<span class="relative inline-flex items-center justify-center w-[0.56em] h-[0.74em] rounded-[9999px] border-[6px] md:border-8 border-primary"><span class="w-4 h-6 md:w-5 md:h-8 bg-antique-gold-light border border-secondary rotate-45 rounded-[2px]"></span></span>
					<span>4</span>
				</span>
			</div>

			<h1 class="font-headline-xl text-[28px] leading-9 md:text-[36px] md:leading-[46px] text-primary mt-8"><?php echo esc_html( mh_opt( '404_title' ) ); ?></h1>
			<p class="font-body-md text-body-sm md:text-body-md text-charcoal-muted mt-3 max-w-xl mx-auto"><?php echo esc_html( mh_opt( '404_text' ) ); ?></p>

			<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="mt-7 max-w-lg mx-auto flex items-center bg-white border border-secondary/60 rounded p-1 focus-within:border-primary transition-colors">
				<?php mh_the_icon( 'search', 'text-[20px] text-secondary ml-2.5 mr-1' ); ?>
				<label class="sr-only" for="mh-404-search"><?php esc_html_e( 'Search', 'nesavu-weaves' ); ?></label>
				<input id="mh-404-search" type="search" name="s" class="flex-1 min-w-0 border-0 bg-transparent focus:ring-0 py-2 px-1 text-[14px] placeholder:text-outline" placeholder="<?php esc_attr_e( 'Search for silk sarees, cotton, kasavu…', 'nesavu-weaves' ); ?>" />
				<?php if ( class_exists( 'WooCommerce' ) ) : ?>
					<input type="hidden" name="post_type" value="product" />
				<?php endif; ?>
				<button type="submit" class="bg-primary hover:bg-maroon-dark text-white font-label-caps text-[11px] uppercase tracking-wider px-4 py-2.5 rounded transition-colors"><?php esc_html_e( 'Search', 'nesavu-weaves' ); ?></button>
			</form>

			<div class="mt-6 flex flex-col sm:flex-row items-stretch justify-center gap-3">
				<a class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-primary text-white rounded font-label-caps text-[11px] uppercase tracking-wider hover:bg-maroon-dark transition-colors" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php mh_the_icon( 'home', 'text-[16px]' ); ?><?php esc_html_e( 'Return to Home', 'nesavu-weaves' ); ?></a>
				<a class="inline-flex items-center justify-center gap-2 px-6 py-3 border border-secondary text-primary rounded font-label-caps text-[11px] uppercase tracking-wider hover:bg-[#FAF6EE] transition-colors" href="<?php echo esc_url( $mh_shop ); ?>"><?php mh_the_icon( 'temple_hindu', 'text-[16px] text-secondary' ); ?><?php esc_html_e( 'Explore All Sarees', 'nesavu-weaves' ); ?></a>
			</div>

			<?php if ( mh_opt( 'whatsapp_number' ) ) : ?>
				<p class="mt-8 pt-5 border-t border-champagne-border text-[12px] text-charcoal-muted flex flex-wrap items-center justify-center gap-1.5"><?php mh_the_icon( 'support_agent', 'text-[16px] text-secondary' ); ?><?php echo esc_html( mh_opt( '404_cta_title' ) ); ?> <a class="text-primary font-semibold underline underline-offset-4 decoration-secondary/50 hover:decoration-primary" href="<?php echo esc_url( mh_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Ask us on WhatsApp', 'nesavu-weaves' ); ?></a></p>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php if ( $mh_cats ) : ?>
	<section class="max-w-[1240px] mx-auto px-4 md:px-8 py-12 md:py-16">
		<div class="text-center mb-8 md:mb-10">
			<span class="flex items-center justify-center gap-3 font-label-caps text-[10px] uppercase tracking-[0.16em] text-secondary"><span class="w-10 h-px bg-secondary/50"></span><?php esc_html_e( 'Our Collections', 'nesavu-weaves' ); ?><span class="w-10 h-px bg-secondary/50"></span></span>
			<h2 class="font-headline-md text-[26px] leading-9 md:text-[30px] md:leading-10 text-primary mt-2"><?php esc_html_e( 'Popular Categories to Explore', 'nesavu-weaves' ); ?></h2>
			<p class="text-[13px] text-charcoal-muted mt-1"><?php esc_html_e( 'Sarees sourced directly from the weaving units of Elampillai, Salem.', 'nesavu-weaves' ); ?></p>
		</div>
		<div class="grid grid-cols-2 <?php echo 3 === count( $mh_cats ) ? 'lg:grid-cols-3' : 'lg:grid-cols-4'; ?> gap-3 md:gap-6">
			<?php foreach ( $mh_cats as $mh_cat ) : ?>
				<?php
				$mh_thumb = (int) get_term_meta( $mh_cat->term_id, 'thumbnail_id', true );
				$mh_q     = new WP_Query(
					array(
						'post_type'      => 'product',
						'post_status'    => 'publish',
						'fields'         => 'ids',
						'posts_per_page' => 1,
						'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery
							array(
								'taxonomy' => 'product_cat',
								'terms'    => $mh_cat->term_id,
							),
						),
					)
				);
				$mh_count = (int) $mh_q->found_posts;
				?>
				<a class="group block bg-white border border-champagne-border rounded p-2.5 md:p-3 hover:shadow-[0_12px_32px_-12px_rgba(85,8,21,0.2)] transition-shadow text-center" href="<?php echo esc_url( get_term_link( $mh_cat ) ); ?>">
					<span class="block relative aspect-[4/5] overflow-hidden bg-surface-container mh-arch">
						<?php echo mh_img( $mh_thumb, 'mh-portrait', 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-700', $mh_cat->name ); // phpcs:ignore ?>
					</span>
					<span class="block px-1 pt-4 pb-2">
						<span class="block font-headline-sm text-[16px] md:text-[19px] leading-6 text-primary"><?php echo esc_html( $mh_cat->name ); ?></span>
						<?php if ( $mh_count ) : ?>
							<?php /* translators: %d: number of sarees */ ?>
							<span class="block text-[11px] text-charcoal-muted mt-0.5"><?php echo esc_html( sprintf( _n( '%d design', '%d designs', $mh_count, 'nesavu-weaves' ), $mh_count ) ); ?></span>
						<?php endif; ?>
						<span class="inline-flex items-center gap-1 mt-2 font-label-caps text-[10px] uppercase tracking-wider text-secondary group-hover:text-primary"><?php esc_html_e( 'View Sarees', 'nesavu-weaves' ); ?><?php mh_the_icon( 'arrow_forward', 'text-[13px]' ); ?></span>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>

<section class="max-w-[1240px] mx-auto px-4 md:px-8 pb-14 md:pb-20">
	<div class="grid grid-cols-2 lg:grid-cols-4 gap-y-6 gap-x-4 bg-white border border-champagne-border rounded px-4 py-7 md:px-8">
		<?php foreach ( $mh_trust as $mh_t ) : ?>
			<div class="text-center">
				<?php mh_the_icon( $mh_t[0], 'text-[22px] text-secondary mx-auto' ); ?>
				<p class="font-headline-sm text-[14px] md:text-[15px] text-primary mt-2"><?php echo esc_html( $mh_t[1] ); ?></p>
				<p class="text-[11px] text-charcoal-muted mt-0.5"><?php echo esc_html( $mh_t[2] ); ?></p>
			</div>
		<?php endforeach; ?>
	</div>
</section>
<?php
get_footer();
