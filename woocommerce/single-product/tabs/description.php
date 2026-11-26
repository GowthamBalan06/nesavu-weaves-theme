<?php
/**
 * Description tab – "The Weave Narrative": story, highlight cards, spec table + review summary.
 *
 * @package Nesavu_Weaves
 * @version 2.0.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

$mh_kicker     = $product->get_meta( '_mh_story_kicker' );
$mh_heading    = $product->get_meta( '_mh_story_title' );
$mh_highlights = array();
foreach ( mh_lines( $product->get_meta( '_mh_highlights' ) ) as $mh_line ) {
	$mh_parts = array_map( 'trim', explode( '|', $mh_line ) );
	if ( count( $mh_parts ) >= 3 ) {
		$mh_highlights[] = $mh_parts;
	}
}
$mh_reviews = get_comments(
	array(
		'post_id' => $product->get_id(),
		'status'  => 'approve',
		'type'    => 'review',
		'number'  => 2,
	)
);
?>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12">
	<div class="lg:col-span-7 space-y-6">
		<div class="space-y-3">
			<?php if ( $mh_kicker ) : ?>
				<span class="text-label-sm font-label-sm text-secondary uppercase tracking-widest font-bold"><?php echo esc_html( $mh_kicker ); ?></span>
			<?php endif; ?>
			<?php if ( $mh_heading ) : ?>
				<h2 class="font-headline-sm text-headline-sm text-primary"><?php echo esc_html( $mh_heading ); ?></h2>
			<?php endif; ?>
			<div class="mh-prose mh-prose--sm"><?php the_content(); ?></div>
		</div>

		<?php if ( $mh_highlights ) : ?>
			<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-6 pt-2">
				<?php foreach ( $mh_highlights as $mh_item ) : ?>
					<div class="bg-surface-container-lowest p-5 rounded border border-outline-variant/30 space-y-2">
						<h3 class="font-headline-sm text-title-md text-primary font-semibold flex items-center gap-2"><?php mh_the_icon( $mh_item[0], 'text-secondary' ); ?><?php echo esc_html( $mh_item[1] ); ?></h3>
						<p class="text-body-sm font-body-sm text-on-surface-variant leading-relaxed"><?php echo esc_html( $mh_item[2] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( mh_product_specs( $product ) ) : ?>
			<div class="pt-4 space-y-4">
				<h3 class="font-headline-sm text-title-lg text-primary font-medium"><?php esc_html_e( 'Textile Identity & Technical Details', 'nesavu-weaves' ); ?></h3>
				<?php mh_spec_table( $product ); ?>
			</div>
		<?php endif; ?>
	</div>

	<aside class="lg:col-span-5 space-y-5">
		<?php mh_rating_summary( $product ); ?>
		<?php foreach ( $mh_reviews as $mh_review ) : ?>
			<?php $mh_rating = (int) get_comment_meta( $mh_review->comment_ID, 'rating', true ); ?>
			<div class="p-5 bg-surface-container-lowest rounded-lg border border-outline-variant/30 space-y-2">
				<div class="flex items-center justify-between gap-3">
					<div>
						<h4 class="font-title-md text-title-md font-semibold text-primary"><?php echo esc_html( $mh_review->comment_author ); ?></h4>
						<?php if ( wc_review_is_from_verified_owner( $mh_review->comment_ID ) || get_comment_meta( $mh_review->comment_ID, 'verified', true ) ) : ?>
							<span class="text-[11px] text-tertiary font-label-sm flex items-center gap-1"><?php mh_the_icon( 'verified', 'text-xs' ); ?> <?php esc_html_e( 'Verified buyer', 'nesavu-weaves' ); ?></span>
						<?php endif; ?>
					</div>
					<?php /* translators: %s: time ago */ ?>
					<span class="text-body-sm text-outline"><?php echo esc_html( sprintf( __( '%s ago', 'nesavu-weaves' ), human_time_diff( strtotime( $mh_review->comment_date_gmt ), time() ) ) ); ?></span>
				</div>
				<?php if ( $mh_rating ) : ?>
					<?php mh_stars( $mh_rating ); ?>
				<?php endif; ?>
				<p class="font-body-md text-body-sm text-on-surface-variant leading-relaxed">“<?php echo esc_html( wp_trim_words( $mh_review->comment_content, 45 ) ); ?>”</p>
			</div>
		<?php endforeach; ?>
		<?php if ( comments_open() ) : ?>
			<a class="mh-btn-secondary w-full" href="#reviews" data-mh-open-reviews><?php echo $mh_reviews ? esc_html__( 'Read all reviews', 'nesavu-weaves' ) : esc_html__( 'Write the first review', 'nesavu-weaves' ); ?></a>
		<?php endif; ?>
	</aside>
</div>
