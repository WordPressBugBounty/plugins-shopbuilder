<?php
/**
 * Template variables:
 *
 * @var $controllers  array Widgets/Addons Settings
 */

use RadiusTheme\SB\Helpers\Fns;

// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'This script cannot be accessed directly.' );
}

?>
<div class="rtsb-archive-result-count">
	<?php
	ob_start();
	woocommerce_result_count();
	// WooCommerce template output (already escaped); only static number spans are added.
	echo Fns::wrap_result_count_numbers( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	?>
</div>
