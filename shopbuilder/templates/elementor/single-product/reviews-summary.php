<?php
/**
 * Rating summary beside the product reviews ("Show Rating Summary?").
 *
 * Template variables:
 *
 * @var $controllers array Widget settings.
 * @var $ratings     array Number of ratings per star, from WC_Product::get_rating_counts().
 */

// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

global $product;

if ( empty( $product ) || empty( $ratings ) ) {
	return;
}

$review_count = $product->get_review_count();
$rating_total = array_sum( $ratings );
// Same check as WooCommerce's reviews template: is the review form shown to this visitor?
$can_review  = comments_open( $product->get_id() ) && ( 'no' === get_option( 'woocommerce_review_rating_verification_required' ) || wc_customer_bought_product( '', get_current_user_id(), $product->get_id() ) );
$show_button = $can_review && 'yes' !== ( $controllers['review_summary_hide_button'] ?? '' );
$button_text = ! empty( $controllers['review_summary_button_text'] ) ? $controllers['review_summary_button_text'] : __( 'Write a review', 'shopbuilder' );
?>
<div class="rtsb-reviews-summary">
	<div class="rtsb-reviews-score">
		<span class="rtsb-reviews-score-value"><?php echo esc_html( number_format_i18n( (float) $product->get_average_rating(), 1 ) ); ?></span>
		<span class="rtsb-reviews-score-label"><?php esc_html_e( 'out of 5', 'shopbuilder' ); ?></span>
	</div>
	<div class="rtsb-reviews-count">
		<?php
		/* translators: %s: number of reviews. */
		echo esc_html( sprintf( _n( 'Based on %s review', 'Based on %s reviews', $review_count, 'shopbuilder' ), number_format_i18n( $review_count ) ) );
		?>
	</div>
	<ul class="rtsb-reviews-bars">
		<?php
		for ( $star = 5; $star >= 1; $star-- ) {
			$star_count = absint( $ratings[ $star ] ?? 0 );
			$width      = $rating_total ? round( $star_count / $rating_total * 100, 2 ) : 0;
			?>
			<li class="rtsb-reviews-bar">
				<span class="rtsb-reviews-bar-label" aria-hidden="true"><?php echo esc_html( number_format_i18n( $star ) ); ?><span class="rtsb-reviews-bar-star">&#9733;</span></span>
				<span class="rtsb-reviews-bar-track" aria-hidden="true"><span class="rtsb-reviews-bar-fill" style="width: <?php echo esc_attr( $width ); ?>%;"></span></span>
				<span class="rtsb-reviews-bar-count" aria-hidden="true"><?php echo esc_html( number_format_i18n( $star_count ) ); ?></span>
				<span class="screen-reader-text">
					<?php
					echo esc_html(
						sprintf(
							/* translators: 1: number of stars, 2: number of ratings. */
							__( '%1$s: %2$s', 'shopbuilder' ),
							/* translators: %s: star rating. */
							sprintf( _n( '%s star', '%s stars', $star, 'shopbuilder' ), number_format_i18n( $star ) ),
							/* translators: %s: number of ratings. */
							sprintf( _n( '%s rating', '%s ratings', $star_count, 'shopbuilder' ), number_format_i18n( $star_count ) )
						)
					);
					?>
				</span>
			</li>
			<?php
		}
		?>
	</ul>
	<?php if ( $show_button ) { ?>
		<a class="rtsb-reviews-write-btn" href="#review_form_wrapper"><?php echo esc_html( $button_text ); ?></a>
	<?php } ?>
</div>
