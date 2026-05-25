<?php get_header(); ?>

<!-- ============================================================
     HERO SECTION
============================================================ -->
<section class="hero bg-hero">
    <div class="hero__bg-line hero__bg-line--1"></div>
    <div class="hero__bg-line hero__bg-line--2"></div>
    <div class="container hero__inner">
        <div class="hero__content animate-fade-up">
            <div class="hero__eyebrow">
                <span class="badge badge-accent">Sklep — Automatyczne skrzynie biegów</span>
            </div>
            <h1 class="hero__title">
                Tam gdzie kończy się<br>
                <span class="hero__title-accent">szukanie</span><br>
                <span class="hero__title-line">zaczyna się nasza wiedza</span>
            </h1>
            <p class="hero__subtitle">
                Specjalistyczne części do automatycznych skrzyń biegów wszystkich popularnych marek.
                Dobór, dostawa i gwarancja na każdy produkt.
            </p>
            <div class="hero__actions">
                <a href="<?php echo esc_url( get_permalink( wc_get_page_id('shop') ) ); ?>" class="btn btn-primary btn-lg">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/></svg>
                    Przejdź do sklepu
                </a>
                <a href="#vin-search" class="btn btn-neon btn-lg">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Wyszukiwarka VIN
                </a>
            </div>
            <div class="hero__stats">
                <div class="hero__stat">
                    <strong>5 000+</strong>
                    <span>Produktów w magazynie</span>
                </div>
                <div class="hero__stat-divider"></div>
                <div class="hero__stat">
                    <strong>14</strong>
                    <span>Marek skrzyń biegów</span>
                </div>
                <div class="hero__stat-divider"></div>
                <div class="hero__stat">
                    <strong>Tego samego dnia</strong>
                    <span>Wysyłka do 13:00</span>
                </div>
            </div>
        </div>
        <div class="hero__visual animate-slide-left">
            <div class="hero__gearbox-card sp-card">
                <div class="hero__gearbox-label">
                    <span class="badge badge-neon">LIVE</span>
                    <span>Dostępne w magazynie</span>
                </div>
                <div class="hero__transmission-icons">
                    <div class="hero__trans-item">
                        <span class="hero__trans-code">ZF 6HP26</span>
                        <span class="hero__trans-info">BMW / Audi — 230 szt.</span>
                    </div>
                    <div class="hero__trans-item">
                        <span class="hero__trans-code">722.9</span>
                        <span class="hero__trans-info">Mercedes — 180 szt.</span>
                    </div>
                    <div class="hero__trans-item">
                        <span class="hero__trans-code">DQ500</span>
                        <span class="hero__trans-info">VAG DSG — 95 szt.</span>
                    </div>
                    <div class="hero__trans-item">
                        <span class="hero__trans-code">6DCT450</span>
                        <span class="hero__trans-info">Powershift Ford — 70 szt.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="hero__scroll-hint">
        <span></span>
    </div>
</section>

<!-- ============================================================
     VIN / MODEL SEARCH
============================================================ -->
<section id="vin-search" class="vin-section bg-circuit">
    <div class="container">
        <div class="section-header reveal">
            <h2 class="section-title">Wyszukaj <span>pasujące części</span></h2>
            <p class="section-subtitle">Podaj markę, model i rok produkcji pojazdu — lub numer VIN</p>
        </div>

        <div class="vin-finder sp-card reveal">
            <div class="vin-finder__tabs">
                <button class="vin-tab active" data-tab="model">🚗 Wyszukaj po modelu</button>
                <button class="vin-tab" data-tab="vin">🔎 Wyszukaj po VIN</button>
            </div>

            <!-- Tab: Model -->
            <div class="vin-pane active" id="tab-model">
                <form class="vin-form js-vin-form" data-mode="model">
                    <div class="vin-form__row">
                        <div class="vin-form__group">
                            <label>Marka pojazdu</label>
                            <select name="make" required>
                                <option value="">— Wybierz markę —</option>
                                <option value="audi">Audi</option>
                                <option value="bmw">BMW</option>
                                <option value="chrysler">Chrysler</option>
                                <option value="ford">Ford</option>
                                <option value="gm">GM / Chevrolet</option>
                                <option value="honda">Honda</option>
                                <option value="hyundai">Hyundai</option>
                                <option value="kia">KIA</option>
                                <option value="lexus">Lexus</option>
                                <option value="mazda">Mazda</option>
                                <option value="mercedes">Mercedes-Benz</option>
                                <option value="mitsubishi">Mitsubishi</option>
                                <option value="nissan">Nissan</option>
                                <option value="peugeot">Peugeot</option>
                                <option value="renault">Renault</option>
                                <option value="skoda">Škoda</option>
                                <option value="subaru">Subaru</option>
                                <option value="toyota">Toyota</option>
                                <option value="volkswagen">Volkswagen</option>
                                <option value="volvo">Volvo</option>
                            </select>
                        </div>
                        <div class="vin-form__group">
                            <label>Model pojazdu</label>
                            <input type="text" name="model" placeholder="np. A4, 5-series, E-Class…">
                        </div>
                        <div class="vin-form__group">
                            <label>Rok produkcji</label>
                            <select name="year">
                                <option value="">— Rok —</option>
                                <?php for($y=date('Y'); $y>=1990; $y--): ?>
                                <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="vin-form__group">
                            <label>Kod skrzyni (opcjonalnie)</label>
                            <input type="text" name="gearbox_code" placeholder="np. ZF 6HP26, 722.9…">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        Znajdź części
                    </button>
                </form>
            </div>

            <!-- Tab: VIN -->
            <div class="vin-pane" id="tab-vin">
                <form class="vin-form js-vin-form" data-mode="vin">
                    <div class="vin-form__row vin-form__row--vin">
                        <div class="vin-form__group vin-form__group--wide">
                            <label>Numer VIN</label>
                            <input type="text" name="vin" placeholder="np. WBA3A5G58FNS12345" maxlength="17" class="vin-input" pattern="[A-HJ-NPR-Za-hj-npr-z0-9]{17}">
                            <small>Numer VIN znajdziesz na tabliczce znamionowej lub w dowodzie rejestracyjnym</small>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        Identyfikuj skrzynię
                    </button>
                </form>
            </div>

            <!-- Results Container -->
            <div class="vin-results js-vin-results" hidden>
                <div class="vin-results__header">
                    <h3 class="vin-results__title js-vin-results-title">Wyniki wyszukiwania</h3>
                    <button class="btn btn-ghost btn-sm js-vin-clear">Wyczyść</button>
                </div>
                <div class="vin-results__grid js-vin-results-grid"></div>
                <div class="vin-results__empty js-vin-empty" hidden>
                    <p>Nie znaleziono pasujących części. <a href="<?php echo esc_url(get_permalink(get_page_by_path('kontakt'))); ?>">Skontaktuj się z nami</a> — pomożemy dobrać odpowiednie komponenty.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     CATEGORIES GRID
============================================================ -->
<section class="categories-section section">
    <div class="container">
        <div class="section-header reveal">
            <h2 class="section-title">Części do <span>automatycznych skrzyń biegów</span></h2>
            <p class="section-subtitle">Wybierz markę skrzyni lub producenta pojazdu</p>
        </div>

        <?php
        $categories = get_terms([
            'taxonomy'   => 'product_cat',
            'hide_empty' => true,
            'parent'     => 0,
            'orderby'    => 'menu_order',
            'number'     => 14,
        ]);
        if ( $categories && ! is_wp_error($categories) ) :
        ?>
        <div class="categories-grid reveal">
            <?php foreach ( $categories as $cat ) :
                $cat_img = get_term_meta( $cat->term_id, 'thumbnail_id', true );
                if ( $cat_img ) {
                    $img_url = wp_get_attachment_image_url( $cat_img, 'shiftparts-category' );
                } else {
                    $img_url = shiftparts_get_category_image( $cat->slug );
                }
                $cat_url = get_term_link( $cat );
            ?>
            <a href="<?php echo esc_url($cat_url); ?>" class="category-card sp-card">
                <div class="category-card__img">
                    <?php if ( $img_url ): ?>
                    <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($cat->name); ?>" loading="lazy">
                    <?php else: ?>
                    <div class="category-card__placeholder">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                    </div>
                    <?php endif; ?>
                    <div class="category-card__overlay"></div>
                </div>
                <div class="category-card__body">
                    <h3 class="category-card__name"><?php echo esc_html($cat->name); ?></h3>
                    <span class="category-card__count"><?php echo $cat->count; ?> produktów</span>
                    <span class="category-card__arrow">→</span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ============================================================
     PRODUCT TYPES (group categories)
============================================================ -->
<section class="product-types section" style="background: var(--color-surface);">
    <div class="container">
        <div class="section-header reveal">
            <h2 class="section-title">Grupy <span>produktów</span></h2>
            <p class="section-subtitle">Zestawy naprawcze, elementy cierne, oleje i więcej</p>
        </div>
        <?php
        $type_slugs = ['zestawy-naprawcze','elementy-cierne','filtry','oleje','uszczelki','uszczelniacze','tloki','lozyska','lancuchy','hard-parts','elektryka','narzedzia'];
        $type_cats  = get_terms(['taxonomy'=>'product_cat','slug'=>$type_slugs,'hide_empty'=>true]);
        if ( $type_cats && ! is_wp_error($type_cats) ) :
        ?>
        <div class="grid-4 reveal">
            <?php foreach ( $type_cats as $tc ) : ?>
            <a href="<?php echo esc_url(get_term_link($tc)); ?>" class="type-card sp-card">
                <div class="type-card__inner">
                    <h4><?php echo esc_html($tc->name); ?></h4>
                    <span><?php echo $tc->count; ?> produktów →</span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ============================================================
     FEATURED / HOT PRODUCTS
============================================================ -->
<section class="products-section section">
    <div class="container">
        <div class="section-header reveal">
            <h2 class="section-title">Popularne <span>w tym tygodniu</span></h2>
            <p class="section-subtitle">Najczęściej kupowane części do automatycznych skrzyń biegów</p>
        </div>

        <?php
        $featured = wc_get_products([
            'limit'    => 8,
            'status'   => 'publish',
            'orderby'  => 'popularity',
            'order'    => 'DESC',
        ]);
        if ( $featured ) :
        ?>
        <div class="products-grid reveal">
            <?php foreach ( $featured as $product ) :
                $img_id   = $product->get_image_id();
                $img_url  = $img_id ? wp_get_attachment_image_url($img_id, 'shiftparts-thumb') : wc_placeholder_img_src();
                $in_stock = $product->is_in_stock();
            ?>
            <div class="product-card sp-card">
                <?php if ( $product->is_on_sale() ) : ?>
                <span class="product-card__badge product-card__badge--sale">PROMOCJA</span>
                <?php endif; ?>
                <?php if ( ! $in_stock ) : ?>
                <span class="product-card__badge product-card__badge--oos">Brak</span>
                <?php endif; ?>

                <a href="<?php echo esc_url(get_permalink($product->get_id())); ?>" class="product-card__img-wrap">
                    <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($product->get_name()); ?>" loading="lazy">
                </a>

                <div class="product-card__body">
                    <p class="product-card__sku text-muted"><?php echo esc_html($product->get_sku()); ?></p>
                    <h3 class="product-card__name">
                        <a href="<?php echo esc_url(get_permalink($product->get_id())); ?>">
                            <?php echo esc_html($product->get_name()); ?>
                        </a>
                    </h3>
                    <div class="product-card__footer">
                        <span class="product-card__price"><?php echo $product->get_price_html(); ?></span>
                        <?php if ( $in_stock ) : ?>
                        <button class="btn btn-primary btn-sm add-to-cart js-add-to-cart"
                                data-product-id="<?php echo $product->get_id(); ?>"
                                data-add-to-cart-url="<?php echo esc_url('?add-to-cart='.$product->get_id()); ?>">
                            + Koszyk
                        </button>
                        <?php else : ?>
                        <a href="<?php echo esc_url(get_permalink($product->get_id())); ?>" class="btn btn-ghost btn-sm">Szczegóły</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center; margin-top:var(--spacing-xl);">
            <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>" class="btn btn-secondary btn-lg">
                Zobacz wszystkie produkty →
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ============================================================
     WHY US — USP
============================================================ -->
<section class="why-section section bg-circuit" style="background-color: var(--color-surface);">
    <div class="container">
        <div class="section-header reveal">
            <h2 class="section-title">Dlaczego <span>ShiftParts?</span></h2>
            <p class="section-subtitle">Profesjonalizm, jakość i doświadczenie w branży automatycznych skrzyń biegów</p>
        </div>

        <div class="grid-3 reveal">
            <div class="why-card sp-card">
                <div class="why-card__icon">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="var(--color-accent)" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <h3>Oryginalne części</h3>
                <p>Sprzedajemy wyłącznie części od certyfikowanych dostawców. Każdy produkt objęty jest gwarancją producenta.</p>
            </div>
            <div class="why-card sp-card">
                <div class="why-card__icon">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="var(--color-accent)" stroke-width="1.5"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 00-14.14 0M4.93 19.07a10 10 0 0014.14 0M1 12h2M21 12h2M12 1v2M12 21v2"/></svg>
                </div>
                <h3>Doradztwo techniczne</h3>
                <p>Nasz zespół specjalistów pomoże Ci dobrać właściwe części do konkretnej skrzyni biegów i modelu pojazdu.</p>
            </div>
            <div class="why-card sp-card">
                <div class="why-card__icon">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="var(--color-accent)" stroke-width="1.5"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                </div>
                <h3>Błyskawiczna wysyłka</h3>
                <p>Zamówienia złożone do godziny 13:00 wysyłamy tego samego dnia roboczego kurierami DHL, DPD i InPost.</p>
            </div>
            <div class="why-card sp-card">
                <div class="why-card__icon">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="var(--color-neon)" stroke-width="1.5"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0114.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0020.49 15"/></svg>
                </div>
                <h3>14 dni na zwrot</h3>
                <p>Kupuj bez ryzyka. Masz 14 dni na zwrot towaru bez podawania przyczyny zgodnie z prawem konsumenta.</p>
            </div>
            <div class="why-card sp-card">
                <div class="why-card__icon">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="var(--color-neon)" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <h3>Szybka realizacja</h3>
                <p>Posiadamy własny magazyn z tysiącami produktów. Większość zamówień realizujemy w ciągu 24 godzin.</p>
            </div>
            <div class="why-card sp-card">
                <div class="why-card__icon">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="var(--color-neon)" stroke-width="1.5"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                </div>
                <h3>Bezpieczne płatności</h3>
                <p>Płać wygodnie przez Przelewy24, BLIK, Visa, Mastercard, PayPal lub pobraniem. Twoje dane są chronione.</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     SOCIAL FEED TEASER
============================================================ -->
<section class="social-section section">
    <div class="container">
        <div class="section-header reveal">
            <h2 class="section-title">Śledź nas na <span>social media</span></h2>
            <p class="section-subtitle">Aktualności, porady i kulisy pracy z automatycznymi skrzyniami biegów</p>
        </div>
        <div class="social-grid reveal">
            <a href="https://www.facebook.com/shiftpartspl" target="_blank" rel="noopener" class="social-card sp-card">
                <div class="social-card__icon social-card__icon--fb">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                </div>
                <div>
                    <strong>@shiftpartspl</strong>
                    <span>Porady i nowości — Facebook</span>
                </div>
                <span class="social-card__arrow">→</span>
            </a>
            <div class="social-card sp-card social-card--cta">
                <p>Masz pytanie dotyczące doboru części?</p>
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('kontakt'))); ?>" class="btn btn-primary">Skontaktuj się →</a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
