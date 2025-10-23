<?php
/**
 * WooCommerce & Tourfic wrapper template for Travelfic child theme
 */
defined('ABSPATH') || exit;

get_header();
?>
<main id="main" class="site-main">
    <div class="container">
        <?php
        // WooCommerce pages
        if (function_exists('woocommerce_content')) {
            woocommerce_content();
        }
        // Tourfic single tour pages
        elseif (function_exists('tf_single_tour_content')) {
            tf_single_tour_content();
        }
        else {
            echo '<p>Page content not found.</p>';
        }
        ?>
    </div>
</main>
<?php get_footer(); ?>
