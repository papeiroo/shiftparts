<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ============================================================
     TOP BAR — kontakt + social
============================================================ -->
<div class="topbar">
    <div class="container topbar__inner">
        <div class="topbar__contact">
            <a href="tel:+48572844966" class="topbar__item">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 10.81 19.79 19.79 0 01.07 2.18 2 2 0 012.06 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                +48 572 844 966
            </a>
            <a href="tel:+48578220084" class="topbar__item">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 10.81 19.79 19.79 0 01.07 2.18 2 2 0 012.06 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                +48 578 220 084
            </a>
            <a href="mailto:sklep@shiftparts.pl" class="topbar__item">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                sklep@shiftparts.pl
            </a>
        </div>
        <div class="topbar__right">
            <span class="topbar__promo">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Zamówienia do 13:00 — wysyłka tego samego dnia
            </span>
            <div class="topbar__social">
                <a href="https://www.facebook.com/shiftpartspl" target="_blank" rel="noopener" aria-label="Facebook">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     HEADER — logo + nav + actions
============================================================ -->
<header id="site-header" class="site-header" role="banner">
    <div class="container header__inner">

        <!-- Logo -->
        <a href="<?php echo esc_url( home_url('/') ); ?>" class="header__logo" rel="home">
            <?php if ( has_custom_logo() ): ?>
                <?php the_custom_logo(); ?>
            <?php else: ?>
                <span class="header__logo-text"><?php bloginfo('name'); ?></span>
            <?php endif; ?>
        </a>

        <!-- Primary Navigation -->
        <nav class="header__nav" role="navigation" aria-label="Główna nawigacja">
            <?php wp_nav_menu([
                'theme_location' => 'primary',
                'menu_class'     => 'nav-menu',
                'container'      => false,
                'fallback_cb'    => function() {
                    echo '<ul class="nav-menu">
                        <li><a href="' . get_permalink(wc_get_page_id('shop')) . '">Sklep</a></li>
                        <li class="menu-item-has-children"><a href="#">Marki</a>
                            <ul class="sub-menu">
                                <li><a href="' . get_term_link('audi-vw-skoda','product_cat') . '">Audi / VW / Skoda</a></li>
                                <li><a href="' . get_term_link('mercedes','product_cat') . '">Mercedes</a></li>
                                <li><a href="' . get_term_link('ford-mazda','product_cat') . '">Ford / Mazda</a></li>
                                <li><a href="' . get_term_link('zf','product_cat') . '">ZF</a></li>
                                <li><a href="' . get_term_link('bmw','product_cat') . '">BMW</a></li>
                            </ul>
                        </li>
                        <li><a href="' . get_permalink(get_page_by_path('blog')) . '">Blog</a></li>
                        <li><a href="' . get_permalink(get_page_by_path('kontakt')) . '">Kontakt</a></li>
                    </ul>';
                },
            ]); ?>
        </nav>

        <!-- Header Actions -->
        <div class="header__actions">

            <!-- Search Toggle -->
            <button class="header-icon-btn js-search-toggle" aria-label="Szukaj" type="button">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </button>

            <?php if ( class_exists('WooCommerce') ): ?>
            <!-- Wishlist -->
            <a href="<?php echo esc_url( get_permalink( get_page_by_path('lista-zyczen') ) ?: '#' ); ?>" class="header-icon-btn" aria-label="Lista życzeń">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
            </a>

            <!-- Account -->
            <a href="<?php echo esc_url( get_permalink( get_option('woocommerce_myaccount_page_id') ) ); ?>" class="header-icon-btn" aria-label="Moje konto">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </a>

            <!-- Cart -->
            <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="header-cart" aria-label="Koszyk">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/></svg>
                <span class="header-cart__count js-cart-count">
                    <?php echo WC()->cart ? WC()->cart->get_cart_contents_count() : '0'; ?>
                </span>
            </a>
            <?php endif; ?>

            <!-- Hamburger -->
            <button class="hamburger js-menu-toggle" aria-label="Menu" type="button" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    <!-- Search Bar (hidden by default) -->
    <div class="header-search js-search-bar" hidden>
        <div class="container">
            <form role="search" method="get" action="<?php echo esc_url( home_url('/') ); ?>" class="search-form">
                <input type="search" name="s" placeholder="Szukaj części... np. ZF 6HP26 uszczelka"
                       value="<?php echo esc_attr( get_search_query() ); ?>" autocomplete="off">
                <input type="hidden" name="post_type" value="product">
                <button type="submit" class="btn btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Szukaj
                </button>
                <button type="button" class="btn btn-ghost js-search-close">✕</button>
            </form>
        </div>
    </div>
</header>

<!-- Mobile Menu Overlay -->
<div class="mobile-menu js-mobile-menu" aria-hidden="true">
    <div class="mobile-menu__inner">
        <button class="mobile-menu__close js-menu-toggle" aria-label="Zamknij menu">✕</button>
        <?php wp_nav_menu([
            'theme_location' => 'primary',
            'menu_class'     => 'mobile-nav',
            'container'      => false,
        ]); ?>
        <div class="mobile-menu__contact">
            <a href="tel:+48572844966">📞 +48 572 844 966</a>
            <a href="mailto:sklep@shiftparts.pl">✉ sklep@shiftparts.pl</a>
        </div>
    </div>
</div>
<div class="mobile-menu-overlay js-menu-toggle" aria-hidden="true"></div>

<?php shiftparts_breadcrumbs(); ?>
