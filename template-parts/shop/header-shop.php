<?php
/**
 * Shop page header (also tags / attributes / categories without children): light centred band.
 *
 * Texts: Appearance → Customize → Nesavu Theme Options → Shop (title, text).
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

$term  = is_product_taxonomy() ? get_queried_object() : null;
$title = $term ? '' : mh_opt( 'shop_banner_title' );
$text  = $term ? wp_strip_all_tags( term_description( $term ) ) : mh_opt( 'shop_banner_text' );
?>
<section class="bg-surface-container-low border-b border-champagne-border">
	<div class="max-w-[1240px] mx-auto px-4 md:px-8 py-8 md:py-12 text-center">
		<?php woocommerce_breadcrumb( array( 'wrap_before' => '<nav class="mh-breadcrumb mh-breadcrumb--sm justify-center mb-3" aria-label="' . esc_attr__( 'Breadcrumb', 'nesavu-weaves' ) . '">' ) ); ?>
		<h1 class="font-headline-xl text-[30px] leading-10 md:text-headline-xl text-primary"><?php echo $term ? mh_term_h1( $term, 'italic font-normal text-secondary' ) : esc_html( $title ); // phpcs:ignore ?></h1>
		<div class="flex items-center justify-center gap-3 my-3 text-secondary" aria-hidden="true">
			<span class="w-12 h-px bg-secondary/60"></span><?php mh_the_icon( 'diamond', 'text-[14px]' ); ?><span class="w-12 h-px bg-secondary/60"></span>
		</div>
		<?php if ( $text ) : ?>
			<p class="font-body-md text-body-sm md:text-body-md text-charcoal-muted max-w-2xl mx-auto leading-relaxed"><?php echo esc_html( wp_trim_words( $text, 45 ) ); ?></p>
		<?php endif; ?>
	</div>
</section>
