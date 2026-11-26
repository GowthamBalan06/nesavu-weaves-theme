<?php
/**
 * Shop filters. Desktop: sticky sidebar card. Mobile: bottom sheet (opened by "Filter & Sort").
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

$base       = mh_archive_base_url();
$args       = mh_current_filter_args();
$active     = mh_active_filters();
$current    = is_product_taxonomy() ? get_queried_object() : null;
$current_id = $current ? (int) $current->term_id : 0;
$ancestors  = $current ? get_ancestors( $current_id, 'product_cat' ) : array();
$bounds     = mh_price_bounds();
$chosen     = WC_Query::get_layered_nav_chosen_attributes();
$stock_sel  = mh_get_stock_filter();
$attributes = mh_filter_attributes();
$cats       = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'parent'     => 0,
		'hide_empty' => true,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
	)
);
$link_args  = $args;
unset( $link_args['orderby'] );
$checkbox   = 'rounded border-outline-variant w-4 h-4 text-primary-container focus:ring-primary-container';
$orderby    = isset( $args['orderby'] ) ? $args['orderby'] : apply_filters( 'woocommerce_default_catalog_orderby', get_option( 'woocommerce_default_catalog_orderby', 'menu_order' ) );
$sorts      = apply_filters(
	'woocommerce_catalog_orderby',
	array(
		'menu_order' => __( 'Default sorting', 'nesavu-weaves' ),
		'popularity' => __( 'Popularity', 'nesavu-weaves' ),
		'rating'     => __( 'Average rating', 'nesavu-weaves' ),
		'date'       => __( 'Latest arrivals', 'nesavu-weaves' ),
		'price'      => __( 'Price: low to high', 'nesavu-weaves' ),
		'price-desc' => __( 'Price: high to low', 'nesavu-weaves' ),
	)
);
?>
<div id="mh-filters" class="mh-overlay mh-filter-sheet fixed inset-0 z-[70]" hidden>
	<div class="mh-overlay__backdrop absolute inset-0 bg-on-surface/40 backdrop-blur-sm" data-mh-close></div>
	<div class="mh-sheet__panel absolute inset-x-0 bottom-0 max-h-[88vh] overflow-y-auto mh-scrollbar bg-white rounded-t-2xl lg:rounded-lg border-t lg:border border-champagne-border shadow-[0_-24px_60px_-12px_rgba(31,31,31,0.2)] lg:shadow-sm">
		<form class="flex flex-col" method="get" action="<?php echo esc_url( $base ); ?>" data-mh-filter-form>
			<?php if ( is_search() ) : ?>
				<input type="hidden" name="s" value="<?php echo esc_attr( get_search_query() ); ?>"/>
				<input type="hidden" name="post_type" value="product"/>
			<?php endif; ?>

			<div class="sticky lg:static top-0 z-10 bg-white flex items-center justify-between px-5 pt-5 pb-4 mx-0 lg:mx-5 lg:px-0 border-b border-champagne-border">
				<h3 class="font-headline-sm text-[18px] md:text-[20px] text-primary flex items-center gap-2">
					<?php mh_the_icon( 'tune', 'text-[20px] text-primary' ); ?>
					<?php esc_html_e( 'Filter By', 'nesavu-weaves' ); ?>
				</h3>
				<div class="flex items-center gap-3">
					<?php if ( $active ) : ?>
						<a class="font-label-caps text-[11px] uppercase tracking-wider text-secondary underline underline-offset-4 hover:text-primary" href="<?php echo esc_url( $base ); ?>"><?php esc_html_e( 'Clear all', 'nesavu-weaves' ); ?></a>
					<?php endif; ?>
					<button type="button" class="lg:hidden w-8 h-8 flex items-center justify-center rounded-full hover:bg-surface-container" data-mh-close aria-label="<?php esc_attr_e( 'Close filters', 'nesavu-weaves' ); ?>"><?php mh_the_icon( 'close', 'text-lg' ); ?></button>
				</div>
			</div>

			<div class="px-5 py-5 space-y-5">
				<div class="lg:hidden border-b border-champagne-border pb-5">
					<label class="mh-filter-title" for="mh-sort-mobile"><?php esc_html_e( 'Sort by', 'nesavu-weaves' ); ?></label>
					<select id="mh-sort-mobile" name="orderby" class="w-full bg-white border border-champagne-border rounded px-3 py-2.5 text-body-sm font-body-sm text-on-surface focus:border-primary focus:ring-0">
						<?php foreach ( $sorts as $value => $label ) : ?>
							<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $orderby, $value ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<?php if ( ! is_wp_error( $cats ) && $cats ) : ?>
					<div class="border-b border-champagne-border pb-5">
						<p class="mh-filter-title"><?php esc_html_e( 'Categories', 'nesavu-weaves' ); ?></p>
						<div class="space-y-0.5">
							<?php
							foreach ( $cats as $index => $cat ) :
								$children = get_terms(
									array(
										'taxonomy'   => 'product_cat',
										'parent'     => $cat->term_id,
										'hide_empty' => true,
									)
								);
								$in_cat   = $current_id === $cat->term_id || in_array( $cat->term_id, $ancestors, true );
								$is_open  = $in_cat || ( ! $current && 0 === $index );
								$panel_id = 'mh-fcat-' . $cat->term_id;
								?>
								<div data-mh-accordion-item>
									<div class="flex items-center justify-between gap-2">
										<a class="flex items-center gap-2 py-1.5 font-body-sm text-[14px] transition-colors <?php echo $in_cat ? 'text-primary font-semibold' : 'text-on-surface hover:text-primary'; ?>" href="<?php echo esc_url( add_query_arg( $link_args, get_term_link( $cat ) ) ); ?>">
											<?php if ( $in_cat ) : ?><span class="w-1.5 h-1.5 rounded-[9999px] bg-primary shrink-0"></span><?php endif; ?>
											<span><?php echo esc_html( $cat->name ); ?></span>
										</a>
										<?php if ( ! is_wp_error( $children ) && $children ) : ?>
											<button type="button" class="p-1 text-charcoal-muted hover:text-primary" data-mh-accordion-toggle aria-controls="<?php echo esc_attr( $panel_id ); ?>" aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( $cat->name ); ?>">
												<?php mh_the_icon( 'expand_more', 'mh-acc-caret text-[18px] transition-transform duration-200' ); ?>
											</button>
										<?php endif; ?>
									</div>
									<?php if ( ! is_wp_error( $children ) && $children ) : ?>
										<div id="<?php echo esc_attr( $panel_id ); ?>" class="ml-1.5 pl-3 border-l border-champagne-border space-y-1.5 py-1.5 mb-1" <?php echo $is_open ? '' : 'hidden'; ?>>
											<?php foreach ( $children as $child ) : ?>
												<?php $is_current = $current_id === $child->term_id || in_array( $child->term_id, $ancestors, true ); ?>
												<a class="flex items-center justify-between text-[13px] font-body-sm <?php echo $is_current ? 'text-primary font-semibold' : 'text-charcoal-muted hover:text-primary'; ?>" href="<?php echo esc_url( add_query_arg( $link_args, get_term_link( $child ) ) ); ?>">
													<span><?php echo esc_html( $child->name ); ?></span>
													<span class="text-[11px] text-outline">(<?php echo (int) $child->count; ?>)</span>
												</a>
											<?php endforeach; ?>
										</div>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( $bounds[1] > $bounds[0] ) : ?>
					<?php
					$min_val = isset( $args['min_price'] ) ? max( $bounds[0], (float) $args['min_price'] ) : $bounds[0];
					$max_val = isset( $args['max_price'] ) ? min( $bounds[1], (float) $args['max_price'] ) : $bounds[1];
					$symbol  = get_woocommerce_currency_symbol();
					?>
					<div class="border-b border-champagne-border pb-5" data-mh-price>
						<p class="mh-filter-title flex items-center justify-between">
							<?php /* translators: %s: currency symbol */ ?>
							<span><?php echo esc_html( sprintf( __( 'Price Range (%s)', 'nesavu-weaves' ), $symbol ) ); ?></span>
							<span class="text-primary normal-case tracking-normal"><?php echo esc_html( $symbol ); ?><span data-mh-price-label-min><?php echo esc_html( number_format_i18n( $min_val ) ); ?></span> – <?php echo esc_html( $symbol ); ?><span data-mh-price-label-max><?php echo esc_html( number_format_i18n( $max_val ) ); ?></span></span>
						</p>
						<div class="mh-range relative h-4 mb-4">
							<div class="absolute top-1/2 -translate-y-1/2 inset-x-0 h-1 bg-surface-container-high rounded-full"></div>
							<div class="absolute top-1/2 -translate-y-1/2 h-1 bg-primary rounded-full" data-mh-range-fill></div>
							<input type="range" min="<?php echo esc_attr( $bounds[0] ); ?>" max="<?php echo esc_attr( $bounds[1] ); ?>" step="100" value="<?php echo esc_attr( $min_val ); ?>" data-mh-range-min aria-label="<?php esc_attr_e( 'Minimum price', 'nesavu-weaves' ); ?>"/>
							<input type="range" min="<?php echo esc_attr( $bounds[0] ); ?>" max="<?php echo esc_attr( $bounds[1] ); ?>" step="100" value="<?php echo esc_attr( $max_val ); ?>" data-mh-range-max aria-label="<?php esc_attr_e( 'Maximum price', 'nesavu-weaves' ); ?>"/>
						</div>
						<div class="flex items-center gap-2">
							<label class="flex-1 border border-champagne-border rounded px-2.5 py-1.5">
								<span class="block text-[9px] uppercase tracking-wider text-outline"><?php esc_html_e( 'Min', 'nesavu-weaves' ); ?></span>
								<span class="text-[13px] font-semibold text-on-surface"><?php echo esc_html( $symbol ); ?><span data-mh-price-label-min><?php echo esc_html( number_format_i18n( $min_val ) ); ?></span></span>
							</label>
							<span class="text-outline">–</span>
							<label class="flex-1 border border-champagne-border rounded px-2.5 py-1.5">
								<span class="block text-[9px] uppercase tracking-wider text-outline"><?php esc_html_e( 'Max', 'nesavu-weaves' ); ?></span>
								<span class="text-[13px] font-semibold text-on-surface"><?php echo esc_html( $symbol ); ?><span data-mh-price-label-max><?php echo esc_html( number_format_i18n( $max_val ) ); ?></span></span>
							</label>
						</div>
						<input type="hidden" name="min_price" value="<?php echo esc_attr( $min_val ); ?>" data-mh-price-min/>
						<input type="hidden" name="max_price" value="<?php echo esc_attr( $max_val ); ?>" data-mh-price-max/>
						<button type="submit" class="hidden lg:block w-full mt-3 bg-surface-container-low hover:bg-primary hover:text-white text-primary py-1.5 rounded text-[11px] font-label-caps uppercase tracking-wider transition-colors border border-champagne-border"><?php esc_html_e( 'Apply Price', 'nesavu-weaves' ); ?></button>
					</div>
				<?php endif; ?>

				<?php foreach ( $attributes as $taxonomy => $attribute ) : ?>
					<?php
					$param    = 'filter_' . $attribute['name'];
					$selected = isset( $chosen[ $taxonomy ] ) ? $chosen[ $taxonomy ]['terms'] : array();
					?>
					<div class="border-b border-champagne-border pb-5">
						<p class="mh-filter-title"><?php echo esc_html( $attribute['label'] ); ?></p>
						<input type="hidden" name="<?php echo esc_attr( $param ); ?>" value="<?php echo esc_attr( implode( ',', $selected ) ); ?>" data-mh-attr-input="<?php echo esc_attr( $param ); ?>"/>
						<?php if ( $attribute['is_color'] ) : ?>
							<div class="grid grid-cols-4 gap-x-2 gap-y-3">
								<?php foreach ( $attribute['terms'] as $term ) : ?>
									<?php $on = in_array( $term->slug, $selected, true ); ?>
									<label class="mh-color-filter flex flex-col items-center gap-1 group text-center cursor-pointer" title="<?php echo esc_attr( $term->name ); ?>">
										<input type="checkbox" class="sr-only peer" value="<?php echo esc_attr( $term->slug ); ?>" data-mh-attr="<?php echo esc_attr( $param ); ?>" <?php checked( $on ); ?>/>
										<span class="w-8 h-8 rounded-[9999px] border border-champagne-border shadow-sm transition-transform group-hover:scale-105 peer-checked:ring-2 peer-checked:ring-primary peer-checked:ring-offset-2 peer-focus-visible:ring-2 peer-focus-visible:ring-primary" style="background-color: <?php echo esc_attr( mh_term_color( $term ) ); ?>"></span>
										<span class="text-[9px] text-outline group-hover:text-primary peer-checked:text-primary peer-checked:font-bold leading-tight"><?php echo esc_html( $term->name ); ?></span>
									</label>
								<?php endforeach; ?>
							</div>
						<?php else : ?>
							<div class="space-y-2">
								<?php foreach ( $attribute['terms'] as $term ) : ?>
									<label class="flex items-center justify-between gap-3 cursor-pointer select-none text-[13px] font-body-sm text-on-surface hover:text-primary">
										<span class="flex items-center gap-2.5">
											<input type="checkbox" class="<?php echo esc_attr( $checkbox ); ?>" value="<?php echo esc_attr( $term->slug ); ?>" data-mh-attr="<?php echo esc_attr( $param ); ?>" <?php checked( in_array( $term->slug, $selected, true ) ); ?>/>
											<span><?php echo esc_html( $term->name ); ?></span>
										</span>
										<span class="text-[11px] text-outline">(<?php echo (int) $term->count; ?>)</span>
									</label>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>

				<div>
					<p class="mh-filter-title"><?php esc_html_e( 'Availability', 'nesavu-weaves' ); ?></p>
					<input type="hidden" name="stock" value="<?php echo esc_attr( implode( ',', $stock_sel ) ); ?>" data-mh-attr-input="stock"/>
					<div class="space-y-2">
						<?php
						$statuses = array(
							'instock'     => __( 'In Stock (Ready to Ship)', 'nesavu-weaves' ),
							'onbackorder' => __( 'Pre-Order', 'nesavu-weaves' ),
						);
						foreach ( $statuses as $status => $label ) :
							$count = mh_stock_count( $status );
							if ( ! $count && ! in_array( $status, $stock_sel, true ) ) {
								continue;
							}
							?>
							<label class="flex items-center justify-between cursor-pointer text-[13px] font-body-sm text-on-surface hover:text-primary">
								<span class="flex items-center gap-2.5">
									<input type="checkbox" class="<?php echo esc_attr( $checkbox ); ?>" value="<?php echo esc_attr( $status ); ?>" data-mh-attr="stock" <?php checked( in_array( $status, $stock_sel, true ) ); ?>/>
									<span><?php echo esc_html( $label ); ?></span>
								</span>
								<span class="text-[11px] text-outline">(<?php echo (int) $count; ?>)</span>
							</label>
						<?php endforeach; ?>
					</div>
				</div>

				<?php if ( mh_opt( 'shop_sidebar_note_title' ) ) : ?>
					<div class="hidden lg:block bg-[#FAF6EE] p-4 rounded border border-champagne-border text-center">
						<?php mh_the_icon( 'workspace_premium', 'text-secondary text-2xl mb-1' ); ?>
						<p class="font-headline-sm text-[15px] text-primary mb-1"><?php echo esc_html( mh_opt( 'shop_sidebar_note_title' ) ); ?></p>
						<p class="font-body-sm text-[12px] text-charcoal-muted leading-relaxed"><?php echo esc_html( mh_opt( 'shop_sidebar_note_text' ) ); ?></p>
					</div>
				<?php endif; ?>
			</div>

			<div class="lg:hidden sticky bottom-0 bg-white border-t border-champagne-border p-4 grid grid-cols-2 gap-3">
				<a class="mh-btn-secondary mh-btn-sm py-3" href="<?php echo esc_url( $base ); ?>"><?php esc_html_e( 'Reset all', 'nesavu-weaves' ); ?></a>
				<button type="submit" class="mh-btn-primary mh-btn-sm py-3"><?php esc_html_e( 'Apply filters', 'nesavu-weaves' ); ?></button>
			</div>
		</form>
	</div>
</div>
