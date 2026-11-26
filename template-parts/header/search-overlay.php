<?php
/**
 * Search overlay: slim search bar under the header, popular searches and live product suggestions (AJAX).
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

if ( ! mh_opt( 'header_show_search' ) ) {
	return;
}
$chips      = mh_lines( mh_opt( 'search_popular' ) );
$post_type  = class_exists( 'WooCommerce' ) ? 'product' : '';
$search_url = home_url( '/' );
?>
<div id="mh-search" class="mh-overlay fixed inset-0 z-[90]" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Search', 'nesavu-weaves' ); ?>" hidden>
	<div class="mh-overlay__backdrop absolute inset-0 bg-[#1c1b1b]/40 backdrop-blur-[2px]" data-mh-close></div>
	<div class="mh-search__panel relative bg-white border-b border-champagne-border shadow-md max-h-[100dvh] overflow-y-auto">
		<form role="search" method="get" action="<?php echo esc_url( $search_url ); ?>" class="w-full py-4 md:py-5 px-4 md:px-10 border-b border-champagne-border/60">
			<div class="max-w-[800px] mx-auto flex items-center gap-3">
				<?php mh_the_icon( 'search', 'text-[#B8913A] text-[22px] shrink-0' ); ?>
				<label class="flex-1 relative">
					<span class="sr-only"><?php esc_html_e( 'Search for:', 'nesavu-weaves' ); ?></span>
					<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" autocomplete="off" class="mh-search__input w-full bg-transparent border-0 border-b border-champagne-border pb-1.5 px-0 text-body-md font-body-md text-on-surface focus:border-[#6B1E2E] focus:ring-0 outline-none placeholder:text-charcoal-muted/70" placeholder="<?php echo esc_attr( mh_opt( 'search_placeholder' ) ); ?>" data-mh-live-search/>
					<span class="mh-search__pulse absolute right-0 top-2 w-2 h-2 rounded-full bg-[#6B1E2E] animate-pulse opacity-0 transition-opacity"></span>
				</label>
				<?php if ( $post_type ) : ?>
					<input type="hidden" name="post_type" value="<?php echo esc_attr( $post_type ); ?>"/>
				<?php endif; ?>
				<button type="submit" class="hidden sm:inline-flex px-4 py-2 bg-[#550815] text-white font-label-caps text-[11px] uppercase tracking-wider rounded hover:bg-[#6B1E2E] transition-colors"><?php esc_html_e( 'Search', 'nesavu-weaves' ); ?></button>
				<button type="button" class="p-1 text-charcoal-muted hover:text-[#6B1E2E] transition-colors" data-mh-close aria-label="<?php esc_attr_e( 'Close search', 'nesavu-weaves' ); ?>">
					<?php mh_the_icon( 'close', 'text-[20px]' ); ?>
				</button>
			</div>
		</form>

		<div class="bg-[#FDFBF7]">
			<div class="max-w-[1320px] mx-auto px-4 md:px-10 py-6 md:py-8 flex flex-col gap-7">
				<?php if ( $chips ) : ?>
					<div class="flex flex-col gap-3">
						<span class="font-label-caps text-[11px] tracking-[0.14em] uppercase text-[#775a19] font-semibold flex items-center gap-1.5"><?php mh_the_icon( 'trending_up', 'text-[14px]' ); ?> <?php esc_html_e( 'Popular searches', 'nesavu-weaves' ); ?></span>
						<div class="flex flex-wrap items-center gap-2">
							<?php foreach ( $chips as $chip ) : ?>
								<a class="px-3.5 py-1.5 rounded-full bg-white border border-champagne-border hover:border-[#6B1E2E] hover:text-[#6B1E2E] text-[#3B2418] text-[12px] transition-colors" href="<?php echo esc_url( add_query_arg( array_filter( array( 's' => $chip, 'post_type' => $post_type ) ), $search_url ) ); ?>"><?php echo esc_html( $chip ); ?></a>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( $post_type ) : ?>
					<div class="flex flex-col gap-4">
						<div class="flex items-center justify-between border-b border-champagne-border pb-2 gap-4">
							<h3 class="font-headline-sm text-[18px] leading-7 text-[#6B1E2E]" data-mh-search-title data-default="<?php echo esc_attr( mh_opt( 'search_suggest_title' ) ); ?>"><?php echo esc_html( mh_opt( 'search_suggest_title' ) ); ?></h3>
							<a class="font-label-caps text-[11px] uppercase tracking-wider text-[#6B1E2E] hover:text-[#B8913A] flex items-center gap-1 whitespace-nowrap font-semibold" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : $search_url ); ?>" data-mh-search-all>
								<span><?php esc_html_e( 'View all', 'nesavu-weaves' ); ?></span>
								<?php mh_the_icon( 'arrow_forward', 'text-[14px]' ); ?>
							</a>
						</div>
						<div class="mh-search__results grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6" data-mh-search-results aria-live="polite">
							<?php for ( $i = 0; $i < 4; $i++ ) : ?>
								<div class="mh-skeleton flex flex-col gap-3 bg-white p-3 rounded border border-champagne-border">
									<div class="w-full aspect-[4/5] rounded bg-surface-container animate-pulse"></div>
									<div class="h-4 w-3/4 bg-surface-container rounded animate-pulse"></div>
									<div class="h-3 w-1/2 bg-surface-container rounded animate-pulse"></div>
								</div>
							<?php endfor; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
