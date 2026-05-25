<!-- ============================================================
     TRUST BAR
============================================================ -->
<section class="trust-bar">
    <div class="container">
        <div class="trust-bar__grid">
            <div class="trust-bar__item">
                <div class="trust-bar__icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                </div>
                <div>
                    <strong>Wysyłka tego samego dnia</strong>
                    <span>Zamówienia złożone do 13:00</span>
                </div>
            </div>
            <div class="trust-bar__item">
                <div class="trust-bar__icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <div>
                    <strong>Gwarancja producenta</strong>
                    <span>Oryginalne i certyfikowane części</span>
                </div>
            </div>
            <div class="trust-bar__item">
                <div class="trust-bar__icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0114.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0020.49 15"/></svg>
                </div>
                <div>
                    <strong>14 dni na zwrot</strong>
                    <span>Bez podawania przyczyny</span>
                </div>
            </div>
            <div class="trust-bar__item">
                <div class="trust-bar__icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 10.81 19.79 19.79 0 01.07 2.18 2 2 0 012.06 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                </div>
                <div>
                    <strong>Doradztwo techniczne</strong>
                    <span>Pomoc w doborze części</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     NEWSLETTER
============================================================ -->
<section class="newsletter-section">
    <div class="container">
        <div class="newsletter-section__inner">
            <div class="newsletter-section__text">
                <h3>Bądź na bieżąco z nowościami</h3>
                <p>Otrzymuj informacje o nowych produktach, promocjach i poradach technicznych prosto na swoją skrzynkę.</p>
            </div>
            <?php if ( function_exists('mc4wp_show_form') ): ?>
                <?php mc4wp_show_form(); ?>
            <?php else: ?>
            <form class="newsletter-form" action="#" method="post">
                <input type="email" name="email" placeholder="Twój adres e-mail" required>
                <button type="submit" class="btn btn-primary">Zapisz się</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     FOOTER MAIN
============================================================ -->
<footer id="site-footer" class="site-footer">
    <div class="container footer__grid">

        <!-- Col 1 — Firma -->
        <div class="footer__col footer__col--brand">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="footer__logo">
                <?php if ( has_custom_logo() ): ?>
                    <?php the_custom_logo(); ?>
                <?php else: ?>
                    <span class="footer__logo-text"><?php bloginfo('name'); ?></span>
                <?php endif; ?>
            </a>
            <p class="footer__desc">
                Specjaliści od automatycznych skrzyń biegów. Dostarczamy oryginalne i certyfikowane części do wszystkich popularnych modeli skrzyń automatycznych.
            </p>
            <div class="footer__contact-list">
                <a href="tel:+48572844966">📞 +48 572 844 966</a>
                <a href="tel:+48578220084">📞 +48 578 220 084</a>
                <a href="mailto:sklep@shiftparts.pl">✉ sklep@shiftparts.pl</a>
            </div>
            <div class="footer__social">
                <a href="https://www.facebook.com/shiftpartspl" target="_blank" rel="noopener" class="footer__social-link" aria-label="Facebook">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                </a>
                <a href="https://www.youtube.com/@shiftpartspl" target="_blank" rel="noopener" class="footer__social-link" aria-label="YouTube">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 00-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 00-1.95 1.96A29 29 0 001 12a29 29 0 00.46 5.58A2.78 2.78 0 003.41 19.6C5.12 20 12 20 12 20s6.88 0 8.59-.4a2.78 2.78 0 001.95-1.95A29 29 0 0023 12a29 29 0 00-.46-5.58z"/><polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02" fill="#0A0A0F"/></svg>
                </a>
            </div>
        </div>

        <!-- Col 2 — Sklep -->
        <div class="footer__col">
            <h4 class="footer__title">Sklep</h4>
            <ul class="footer__links">
                <li><a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>">Wszystkie produkty</a></li>
                <li><a href="<?php echo get_term_link('zestawy-naprawcze','product_cat'); ?>">Zestawy naprawcze</a></li>
                <li><a href="<?php echo get_term_link('elementy-cierne','product_cat'); ?>">Elementy cierne</a></li>
                <li><a href="<?php echo get_term_link('filtry','product_cat'); ?>">Filtry</a></li>
                <li><a href="<?php echo get_term_link('oleje','product_cat'); ?>">Oleje ATF</a></li>
                <li><a href="<?php echo get_term_link('uszczelki','product_cat'); ?>">Uszczelki</a></li>
                <li><a href="<?php echo get_term_link('hard-parts','product_cat'); ?>">Hard Parts</a></li>
                <li><a href="<?php echo get_term_link('narzedzia','product_cat'); ?>">Narzędzia</a></li>
            </ul>
        </div>

        <!-- Col 3 — Informacje -->
        <div class="footer__col">
            <h4 class="footer__title">Informacje</h4>
            <ul class="footer__links">
                <li><a href="<?php echo get_permalink(get_page_by_path('o-nas')); ?>">O nas</a></li>
                <li><a href="<?php echo get_permalink(get_page_by_path('regulamin-sklepu')); ?>">Regulamin sklepu</a></li>
                <li><a href="<?php echo get_permalink(get_page_by_path('polityka-prywatnosci')); ?>">Polityka prywatności</a></li>
                <li><a href="<?php echo get_permalink(get_page_by_path('dostawa')); ?>">Dostawa</a></li>
                <li><a href="<?php echo get_permalink(get_page_by_path('platnosci')); ?>">Płatności</a></li>
                <li><a href="<?php echo get_permalink(get_page_by_path('zwroty')); ?>">Zwroty i reklamacje</a></li>
                <li><a href="<?php echo get_permalink(get_page_by_path('blog')); ?>">Blog techniczny</a></li>
            </ul>
        </div>

        <!-- Col 4 — Pomoc + Płatności -->
        <div class="footer__col">
            <h4 class="footer__title">Pomoc</h4>
            <ul class="footer__links">
                <li><a href="<?php echo get_permalink(get_page_by_path('kontakt')); ?>">Kontakt</a></li>
                <li><a href="<?php echo get_permalink(get_option('woocommerce_myaccount_page_id')); ?>">Moje konto</a></li>
                <li><a href="<?php echo get_permalink(get_option('woocommerce_myaccount_page_id')); ?>/orders">Moje zamówienia</a></li>
                <li><a href="<?php echo get_permalink(get_page_by_path('dobor-czesci')); ?>">Wyszukiwarka VIN</a></li>
            </ul>

            <h4 class="footer__title" style="margin-top:24px;">Akceptujemy</h4>
            <div class="footer__payments">
                <img src="<?php echo SHIFTPARTS_URI; ?>/assets/img/payments/blik.svg" alt="BLIK" width="48" height="28">
                <img src="<?php echo SHIFTPARTS_URI; ?>/assets/img/payments/visa.svg" alt="Visa" width="48" height="28">
                <img src="<?php echo SHIFTPARTS_URI; ?>/assets/img/payments/mastercard.svg" alt="Mastercard" width="48" height="28">
                <img src="<?php echo SHIFTPARTS_URI; ?>/assets/img/payments/przelewy24.svg" alt="Przelewy24" width="80" height="28">
                <img src="<?php echo SHIFTPARTS_URI; ?>/assets/img/payments/paypal.svg" alt="PayPal" width="64" height="28">
            </div>

            <h4 class="footer__title" style="margin-top:20px;">Kurierzy</h4>
            <div class="footer__couriers">
                <span class="footer__courier-badge">DHL</span>
                <span class="footer__courier-badge">DPD</span>
                <span class="footer__courier-badge">InPost</span>
                <span class="footer__courier-badge">FedEx</span>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer__bottom">
        <div class="container footer__bottom-inner">
            <p>© <?php echo date('Y'); ?> ShiftParts — Shift Parts Patryk Olejnik | NIP: 9462762890</p>
            <p>ul. Nowy Świat 9/33, 20-418 Lublin | Magazyn zwrotów: ul. Sikorskiego 55, 64-980 Trzcianka</p>
            <div class="footer__bottom-links">
                <a href="<?php echo get_permalink(get_page_by_path('regulamin-sklepu')); ?>">Regulamin</a>
                <a href="<?php echo get_permalink(get_page_by_path('polityka-prywatnosci')); ?>">Polityka prywatności</a>
                <a href="<?php echo get_permalink(get_page_by_path('mapa-strony')); ?>">Mapa strony</a>
            </div>
        </div>
    </div>
</footer>

<!-- Live Chat Widget (Tawk.to) -->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
// Wstaw swój ID Tawk.to poniżej:
// (function(){var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
// s1.async=true;s1.src='https://embed.tawk.to/TWOJ_ID/default';
// s1.charset='UTF-8';s1.setAttribute('crossorigin','*');
// s0.parentNode.insertBefore(s1,s0);})();
</script>

<!-- Cookie Consent -->
<div id="cookie-consent" class="cookie-consent js-cookie-consent" hidden>
    <div class="cookie-consent__inner">
        <p>Używamy plików cookie, aby zapewnić najlepsze wrażenia z korzystania z naszego sklepu. <a href="<?php echo get_permalink(get_page_by_path('polityka-prywatnosci')); ?>">Więcej informacji</a></p>
        <div class="cookie-consent__actions">
            <button class="btn btn-ghost btn-sm js-cookie-reject">Tylko niezbędne</button>
            <button class="btn btn-primary btn-sm js-cookie-accept">Akceptuję</button>
        </div>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
