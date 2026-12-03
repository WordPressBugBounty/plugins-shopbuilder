<?php
/**
 * "No reviews yet" box, shown above the review form while a product has no
 * review ("Show When No Reviews?").
 *
 * It reuses the rating summary classes, so the summary's Score, Text and
 * "Write a Review" button styles apply to it as well.
 *
 * Template variables:
 *
 * @var $controllers array Widget settings.
 */

// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

global $product;

if ( empty( $product ) ) {
	return;
}

// Same check as WooCommerce's reviews template: is the review form shown to this visitor?
$can_review  = comments_open( $product->get_id() ) && ( 'no' === get_option( 'woocommerce_review_rating_verification_required' ) || wc_customer_bought_product( '', get_current_user_id(), $product->get_id() ) );
$show_button = $can_review && 'yes' !== ( $controllers['review_summary_hide_button'] ?? '' );
$button_text = ! empty( $controllers['review_summary_button_text'] ) ? $controllers['review_summary_button_text'] : __( 'Write a review', 'shopbuilder' );
?>
<div class="rtsb-reviews-summary rtsb-reviews-summary-empty">
	<?php if ( wc_review_ratings_enabled() ) { ?>
		<span class="rtsb-reviews-score-value"><?php echo esc_html( number_format_i18n( 0, 1 ) ); ?></span>
	<?php } ?>
	<div class="rtsb-reviews-empty-text">
		<span class="rtsb-reviews-empty-title"><?php esc_html_e( 'There are no reviews yet.', 'shopbuilder' ); ?></span>
		<?php if ( $can_review ) { ?>
			<span class="rtsb-reviews-count">
				<?php
				/* translators: %s: product name. */
				echo esc_html( sprintf( __( 'Be the first to review “%s”.', 'shopbuilder' ), $product->get_name() ) );
				?>
			</span>
		<?php } ?>
	</div>
	<?php if ( $show_button ) { ?>
		<a class="rtsb-reviews-write-btn" href="#review_form_wrapper"><?php echo esc_html( $button_text ); ?></a>
	<?php } ?>
</div>
