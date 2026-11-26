<?php
/**
 * Shop toolbar: result count, applied filter chips, sort, grid density, mobile filter button.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

$active  = mh_active_filters();
$columns = mh_loop_columns();
?>
<div class="mh-toolbar flex flex-col gap-3 bg-white border border-champagne-border rounded-lg px-4 py-3 md:px-5 md:py-3.5 mb-5 md:mb-6 shadow-sm">
	<div class="flex flex-wrap items-center justify-between gap-3 md:gap-4">
		<?php woocommerce_result_count(); ?>
		<div class="flex items-center gap-3 md:gap-4 ml-auto">
			<button type="button" class="lg:hidden inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-outline-variant/50 bg-surface-container-lowest text-primary font-label-md text-label-md uppercase tracking-wider shadow-sm" data-mh-open="filters" aria-controls="mh-filters" aria-expanded="false">
				<?php mh_the_icon( 'tune', 'text-[18px]' ); ?>
				<span><?php esc_html_e( 'Filter & Sort', 'nesavu-weaves' ); ?></span>
				<?php if ( $active ) : ?>
					<span class="w-5 h-5 rounded-full bg-primary-container text-on-primary text-[10px] font-bold flex items-center justify-center"><?php echo (int) count( $active ); ?></span>
				<?php endif; ?>
			</button>
			<div class="hidden lg:block"><?php woocommerce_catalog_ordering(); ?></div>
			<div class="hidden xl:flex items-center border border-outline-variant/50 rounded-lg p-0.5 bg-surface-container-lowest">
				<button type="button" class="mh-grid-btn p-1.5 rounded <?php echo 4 === $columns ? 'is-active' : ''; ?>" data-mh-grid-toggle="4" title="<?php esc_attr_e( '4 columns', 'nesavu-weaves' ); ?>" aria-label="<?php esc_attr_e( '4 columns', 'nesavu-weaves' ); ?>"><?php mh_the_icon( 'grid_view', 'text-[20px]' ); ?></button>
				<button type="button" class="mh-grid-btn p-1.5 rounded <?php echo 3 === $columns ? 'is-active' : ''; ?>" data-mh-grid-toggle="3" title="<?php esc_attr_e( '3 columns', 'nesavu-weaves' ); ?>" aria-label="<?php esc_attr_e( '3 columns', 'nesavu-weaves' ); ?>"><?php mh_the_icon( 'view_column', 'text-[20px]' ); ?></button>
			</div>
		</div>
	</div>
	<?php if ( $active ) : ?>
		<div class="flex flex-wrap items-center gap-2">
			<span class="font-label-caps text-[10px] uppercase tracking-wider text-charcoal-muted mr-1"><?php esc_html_e( 'Active filters:', 'nesavu-weaves' ); ?></span>
			<?php foreach ( $active as $chip ) : ?>
				<a class="inline-flex items-center gap-1.5 bg-[#FAF6EE] border border-secondary/40 px-2.5 py-0.5 rounded-[9999px] text-[11px] text-primary font-medium hover:border-primary transition-colors" href="<?php echo esc_url( $chip[1] ); ?>">
					<span><?php echo esc_html( $chip[0] ); ?></span>
					<?php mh_the_icon( 'close', 'text-[14px]' ); ?>
					<span class="sr-only"><?php esc_html_e( 'Remove filter', 'nesavu-weaves' ); ?></span>
				</a>
			<?php endforeach; ?>
			<a class="text-primary hover:text-secondary underline underline-offset-4 text-[11px] ml-1 transition-colors" href="<?php echo esc_url( mh_archive_base_url() ); ?>"><?php esc_html_e( 'Clear all', 'nesavu-weaves' ); ?></a>
		</div>
	<?php endif; ?>
</div>
