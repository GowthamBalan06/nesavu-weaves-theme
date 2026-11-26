<?php
/**
 * Product reviews: summary, review list and the "Record your appraisal" form.
 *
 * @package Nesavu_Weaves
 * @version 11.2.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! comments_open() ) {
	return;
}
$mh_count = $product->get_review_count();
?>
<div id="reviews" class="woocommerce-Reviews grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12">
	<div id="comments" class="lg:col-span-7 space-y-5">
		<h2 class="woocommerce-Reviews-title font-headline-sm text-headline-sm text-primary">
			<?php
			if ( $mh_count && wc_review_ratings_enabled() ) {
				/* translators: %s: reviews count */
				echo esc_html( sprintf( _n( '%s review', '%s collector reviews', $mh_count, 'nesavu-weaves' ), $mh_count ) );
			} else {
				esc_html_e( 'Reviews', 'nesavu-weaves' );
			}
			?>
		</h2>

		<?php if ( have_comments() ) : ?>
			<ol class="commentlist space-y-4">
				<?php wp_list_comments( apply_filters( 'woocommerce_product_review_list_args', array( 'callback' => 'woocommerce_comments' ) ) ); ?>
			</ol>
			<?php
			if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) :
				echo '<nav class="woocommerce-pagination mh-pagination">';
				paginate_comments_links(
					apply_filters(
						'woocommerce_comment_pagination_args',
						array(
							'prev_text' => '&larr;',
							'next_text' => '&rarr;',
							'type'      => 'list',
						)
					)
				);
				echo '</nav>';
			endif;
			?>
		<?php else : ?>
			<p class="woocommerce-noreviews"><?php esc_html_e( 'There are no reviews yet. Be the first to share your experience.', 'nesavu-weaves' ); ?></p>
		<?php endif; ?>
	</div>

	<div class="lg:col-span-5 space-y-5">
		<?php mh_rating_summary( $product ); ?>

		<?php if ( get_option( 'woocommerce_review_rating_verification_required' ) === 'no' || wc_customer_bought_product( '', get_current_user_id(), $product->get_id() ) ) : ?>
			<div id="review_form_wrapper" class="bg-surface-container-lowest p-5 md:p-6 rounded-lg border border-outline-variant/40">
				<div id="review_form" class="mh-review-form">
					<?php
					$commenter    = wp_get_current_commenter();
					$comment_form = array(
						/* translators: %s is product title */
						'title_reply'         => have_comments() ? esc_html__( 'Record Your Appraisal', 'nesavu-weaves' ) : sprintf( esc_html__( 'Be the first to review “%s”', 'nesavu-weaves' ), get_the_title() ),
						/* translators: %s is product title */
						'title_reply_to'      => esc_html__( 'Leave a Reply to %s', 'nesavu-weaves' ),
						'title_reply_before'  => '<span id="reply-title" class="comment-reply-title block font-headline-sm text-title-lg text-primary font-medium mb-4" role="heading" aria-level="3">',
						'title_reply_after'   => '</span>',
						'comment_notes_after' => '',
						'label_submit'        => esc_html__( 'Submit Review', 'nesavu-weaves' ),
						'class_submit'        => 'submit w-full py-3 bg-primary text-on-primary font-label-md text-label-md uppercase tracking-wider rounded font-bold hover:bg-primary-container transition-colors',
						'logged_in_as'        => '',
						'comment_field'       => '',
					);

					$name_email_required = (bool) get_option( 'require_name_email', 1 );
					$fields              = array(
						'author' => array(
							'label'        => __( 'Name', 'nesavu-weaves' ),
							'type'         => 'text',
							'value'        => $commenter['comment_author'],
							'required'     => $name_email_required,
							'autocomplete' => 'name',
						),
						'email'  => array(
							'label'        => __( 'Email', 'nesavu-weaves' ),
							'type'         => 'email',
							'value'        => $commenter['comment_author_email'],
							'required'     => $name_email_required,
							'autocomplete' => 'email',
						),
					);

					$comment_form['fields'] = array();
					foreach ( $fields as $key => $field ) {
						$field_html  = '<p class="comment-form-' . esc_attr( $key ) . '">';
						$field_html .= '<label for="' . esc_attr( $key ) . '">' . esc_html( $field['label'] );
						if ( $field['required'] ) {
							$field_html .= '&nbsp;<span class="required">*</span>';
						}
						$field_html .= '</label><input id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" type="' . esc_attr( $field['type'] ) . '" autocomplete="' . esc_attr( $field['autocomplete'] ) . '" value="' . esc_attr( $field['value'] ) . '" size="30" ' . ( $field['required'] ? 'required' : '' ) . ' /></p>';
						$comment_form['fields'][ $key ] = $field_html;
					}

					$account_page_url = wc_get_page_permalink( 'myaccount' );
					if ( $account_page_url ) {
						/* translators: %s opening and closing link tags respectively */
						$comment_form['must_log_in'] = '<p class="must-log-in">' . sprintf( esc_html__( 'You must be %1$slogged in%2$s to post a review.', 'nesavu-weaves' ), '<a href="' . esc_url( $account_page_url ) . '">', '</a>' ) . '</p>';
					}

					if ( wc_review_ratings_enabled() ) {
						$comment_form['comment_field'] = '<div class="comment-form-rating"><label for="rating" id="comment-form-rating-label">' . esc_html__( 'Your rating', 'nesavu-weaves' ) . ( wc_review_ratings_required() ? '&nbsp;<span class="required">*</span>' : '' ) . '</label><select name="rating" id="rating" required>
							<option value="">' . esc_html__( 'Rate&hellip;', 'nesavu-weaves' ) . '</option>
							<option value="5">' . esc_html__( 'Perfect', 'nesavu-weaves' ) . '</option>
							<option value="4">' . esc_html__( 'Good', 'nesavu-weaves' ) . '</option>
							<option value="3">' . esc_html__( 'Average', 'nesavu-weaves' ) . '</option>
							<option value="2">' . esc_html__( 'Not that bad', 'nesavu-weaves' ) . '</option>
							<option value="1">' . esc_html__( 'Very poor', 'nesavu-weaves' ) . '</option>
						</select></div>';
					}

					$comment_form['comment_field'] .= '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'Your review', 'nesavu-weaves' ) . '&nbsp;<span class="required">*</span></label><textarea id="comment" name="comment" cols="45" rows="4" required placeholder="' . esc_attr__( 'Share your experience of the drape, weight, lustre and packaging…', 'nesavu-weaves' ) . '"></textarea></p>';

					comment_form( apply_filters( 'woocommerce_product_review_comment_form_args', $comment_form ) );
					?>
				</div>
			</div>
		<?php else : ?>
			<p class="woocommerce-verification-required"><?php esc_html_e( 'Only logged in customers who have purchased this product may leave a review.', 'nesavu-weaves' ); ?></p>
		<?php endif; ?>
	</div>
</div>
