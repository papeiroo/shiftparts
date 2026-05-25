<?php
/**
 * ShiftParts — WooCommerce Archive (Shop)
 */
defined('ABSPATH') || exit;
get_header('shop');
?>

<section class="page-hero">
    <div class="container">
        <?php woocommerce_page_title(); ?>
        <?php if (apply_filters('woocommerce_show_page_title', true)) : ?>
            <h1 class="page-title"><?php woocommerce_page_title(); ?></h1>
        <?php endif; ?>
    </div>
</section>

<main id="main" class="site-main woo-main">
<div class="container">
    <div class="shop-layout">

        <!-- Sidebar -->
        <aside class="shop-sidebar">
            <button class="btn btn-ghost btn-sm js-filter-toggle" style="width:100%; margin-bottom:16px; display:none;" aria-expanded="false">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/></svg>
                Filtruj
            </button>
            <?php if (is_active_sidebar('shop-sidebar')) : ?>
                <?php dynamic_sidebar('shop-sidebar'); ?>
            <?php else : ?>
                <?php the_widget('WC_Widget_Product_Categories', ['title'=>'Kategorie']); ?>
                <?php the_widget('WC_Widget_Price_Filter',       ['title'=>'Cena']); ?>
                <?php the_widget('WC_Widget_Layered_Nav',        ['title'=>'Filtruj']); ?>
            <?php endif; ?>
        </aside>

        <!-- Main content -->
        <div class="shop-main">
            <?php if (woocommerce_product_loop()) : ?>
                <div class="woocommerce-toolbar" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:12px;">
                    <?php woocommerce_result_count(); ?>
                    <?php woocommerce_catalog_ordering(); ?>
                </div>
                <?php woocommerce_product_loop_start(); ?>
                    <?php while (have_posts()) : the_post(); ?>
                        <?php wc_get_template_part('content', 'product'); ?>
                    <?php endwhile; ?>
                <?php woocommerce_product_loop_end(); ?>
                <?php woocommerce_pagination(); ?>
            <?php else : ?>
                <?php do_action('woocommerce_no_products_found'); ?>
            <?php endif; ?>
        </div>
    </div>
</div>
</main>

<?php get_footer('shop'); ?>
