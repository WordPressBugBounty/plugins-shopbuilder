<?php
/**
 * Template variables:
 *
 * @var $controllers  array settings as array
 * @var $content  string
 */

// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

use RadiusTheme\SB\Helpers\Fns;

global $product;
if ( empty( $product ) ) {
	return;
}

if ( ! wc_review_ratings_enabled() ) {
	return;
}

$rating_count = $product->get_rating_count();
$review_count = $product->get_review_count();
$average      = $product->get_average_rating();
$show_average = 'yes' === ( $controllers['show_average_rating'] ?? '' ) && $rating_count > 0;
$brackets     = 'yes' === ( $controllers['hide_review_link_brackets'] ?? '' ) ? [ '', '' ] : [ '(', ')' ];
?>
<div class="rtsb-product-rating">
	<div class="woocommerce-product-rating">
		<?php
		Fns::print_html( wc_get_rating_html( $average, $rating_count ) );
		if ( $show_average ) {
			printf( '<span class="rtsb-rating-average">%s</span>', esc_html( number_format_i18n( (float) $average, 1 ) ) );
		}
		?>
		<?php if ( comments_open() ) : ?>
            <?php //phpcs:disable ?>
            <a href="#comments" class="woocommerce-review-link" rel="nofollow"><?php echo esc_html( $brackets[0] ); ?><?php printf( _n( '%s customer review', '%s customer reviews', $review_count, 'shopbuilder' ), '<span class="count">' . esc_html( $review_count ) . '</span>' ); ?><?php echo esc_html( $brackets[1] ); ?></a>
            <?php // phpcs:enable ?>
		<?php endif ?>
	</div>
</div>
