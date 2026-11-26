<?php
/**
 * Sub-category header: title + description + info card, then "Explore other weaves" sibling chips.
 *
 * Edit texts in Products → Categories → (category): Description, "Caption" (info card title)
 * and "Badges" (first line = info card text).
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

$term     = get_queried_object();
$parent   = $term->parent ? get_term( $term->parent, 'product_cat' ) : null;
$chips    = mh_lines( get_term_meta( $term->term_id, 'mh_badges', true ) );
$caption  = get_term_meta( $term->term_id, 'mh_caption', true );
$kicker   = get_term_meta( $term->term_id, 'mh_kicker', true );
$desc     = wp_strip_all_tags( term_description( $term ) );
$siblings = $parent ? mh_visible_cats(
	get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => $parent->term_id,
			'hide_empty' => false,
			'orderby'    => 'menu_order',
		)
	)
) : array();
?>
<section class="bg-[#FAF6EE] border-b border-champagne-border">
	<div class="max-w-[1240px] mx-auto px-4 md:px-8 pt-5 md:pt-6 pb-6 md:pb-8">
		<?php woocommerce_breadcrumb( array( 'wrap_before' => '<nav class="mh-breadcrumb mh-breadcrumb--sm mb-4" aria-label="' . esc_attr__( 'Breadcrumb', 'nesavu-weaves' ) . '">' ) ); ?>
		<div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
			<div class="max-w-3xl">
				<h1 class="font-headline-xl text-[28px] leading-9 md:text-headline-xl text-primary flex items-center gap-3">
					<span class="text-secondary hidden md:inline-flex"><?php mh_the_icon( 'workspace_premium', 'text-[28px]' ); ?></span><?php echo mh_term_h1( $term, 'italic font-normal text-secondary' ); // phpcs:ignore ?>
				</h1>
				<?php if ( $desc ) : ?>
					<p class="font-body-md text-body-sm md:text-body-md text-charcoal-muted mt-2 leading-relaxed"><?php echo esc_html( wp_trim_words( $desc, 40 ) ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( $caption || $chips ) : ?>
				<div class="flex items-center gap-3.5 bg-white border border-champagne-border rounded-lg px-4 py-3 shadow-sm shrink-0 md:max-w-xs">
					<span class="w-11 h-11 rounded-lg border border-secondary/50 text-secondary flex items-center justify-center shrink-0"><?php mh_the_icon( 'verified_user', 'text-[22px]' ); ?></span>
					<div>
						<?php if ( $kicker ) : ?>
							<div class="font-label-caps text-[9px] uppercase tracking-wider text-secondary"><?php echo esc_html( $kicker ); ?></div>
						<?php endif; ?>
						<div class="font-body-sm text-[13px] font-semibold text-primary"><?php echo esc_html( $caption ? $caption : $chips[0] ); ?></div>
						<?php if ( $caption && $chips ) : ?>
							<div class="font-body-sm text-[11px] text-charcoal-muted"><?php echo esc_html( implode( ' • ', array_slice( $chips, 0, 2 ) ) ); ?></div>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php if ( ! is_wp_error( $siblings ) && count( $siblings ) > 1 ) : ?>
	<section class="bg-white border-b border-champagne-border">
		<div class="max-w-[1240px] mx-auto px-4 md:px-8 py-3.5 flex items-center gap-3 overflow-x-auto mh-no-scrollbar">
			<span class="hidden md:inline-flex items-center gap-1.5 whitespace-nowrap font-label-caps text-[10px] uppercase tracking-wider text-charcoal-muted font-semibold mr-1"><?php mh_the_icon( 'auto_awesome', 'text-[15px] text-secondary' ); ?><?php echo esc_html( $parent ? sprintf( /* translators: %s: parent category */ __( 'More in %s:', 'nesavu-weaves' ), $parent->name ) : __( 'Explore:', 'nesavu-weaves' ) ); ?></span>
			<?php foreach ( $siblings as $sibling ) : ?>
				<?php if ( $sibling->term_id === $term->term_id ) : ?>
					<span class="whitespace-nowrap px-4 py-1.5 rounded-[9999px] bg-primary text-white text-[12px] font-medium flex items-center gap-1.5"><span><?php echo esc_html( $sibling->name ); ?></span><?php mh_the_icon( 'check', 'text-[14px]' ); ?></span>
				<?php else : ?>
					<a class="whitespace-nowrap px-4 py-1.5 rounded-[9999px] bg-white text-on-surface text-[12px] border border-champagne-border hover:border-primary hover:text-primary transition-colors" href="<?php echo esc_url( get_term_link( $sibling ) ); ?>"><?php echo esc_html( $sibling->name ); ?></a>
				<?php endif; ?>
			<?php endforeach; ?>
			<?php if ( $parent ) : ?>
				<a class="whitespace-nowrap px-4 py-1.5 text-[12px] font-semibold text-primary hover:text-secondary flex items-center gap-1 ml-auto" href="<?php echo esc_url( get_term_link( $parent ) ); ?>">
					<?php /* translators: %s: parent category */ ?>
					<span><?php echo esc_html( sprintf( __( 'View All %s', 'nesavu-weaves' ), $parent->name ) ); ?></span><?php mh_the_icon( 'arrow_forward', 'text-[15px]' ); ?>
				</a>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>
