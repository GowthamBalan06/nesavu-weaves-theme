<?php
/**
 * Review comment card.
 *
 * @package Nesavu_Weaves
 * @version 2.6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mh_rating   = (int) get_comment_meta( $comment->comment_ID, 'rating', true );
$mh_verified = wc_review_is_from_verified_owner( $comment->comment_ID ) || get_comment_meta( $comment->comment_ID, 'verified', true );
?>
<li <?php comment_class( 'list-none' ); ?> id="li-comment-<?php comment_ID(); ?>">
	<div id="comment-<?php comment_ID(); ?>" class="comment_container p-5 bg-surface-container-lowest rounded-lg border border-outline-variant/30 space-y-2">
		<?php do_action( 'woocommerce_review_before', $comment ); ?>
		<div class="flex items-start justify-between gap-3">
			<div class="flex items-center gap-3">
				<?php echo get_avatar( $comment, 40, '', '', array( 'class' => 'rounded-full w-10 h-10 border border-outline-variant/40' ) ); ?>
				<div>
					<h4 class="font-title-md text-title-md font-semibold text-primary"><?php comment_author(); ?></h4>
					<?php if ( $mh_verified && 'yes' === get_option( 'woocommerce_review_rating_verification_label' ) ) : ?>
						<span class="text-[11px] text-tertiary font-label-sm flex items-center gap-1"><?php mh_the_icon( 'verified', 'text-xs' ); ?> <?php esc_html_e( 'Verified buyer', 'nesavu-weaves' ); ?></span>
					<?php endif; ?>
				</div>
			</div>
			<time class="text-body-sm text-outline whitespace-nowrap" datetime="<?php echo esc_attr( get_comment_date( 'c' ) ); ?>"><?php echo esc_html( get_comment_date( wc_date_format() ) ); ?></time>
		</div>
		<?php if ( $mh_rating && wc_review_ratings_enabled() ) : ?>
			<?php mh_stars( $mh_rating ); ?>
		<?php endif; ?>
		<?php if ( '0' === $comment->comment_approved ) : ?>
			<p class="text-body-sm italic text-outline"><?php esc_html_e( 'Your review is awaiting approval', 'nesavu-weaves' ); ?></p>
		<?php endif; ?>
		<div class="description font-body-md text-body-sm text-on-surface-variant leading-relaxed"><?php comment_text(); ?></div>
		<?php do_action( 'woocommerce_review_after_comment_text', $comment ); ?>
	</div>
