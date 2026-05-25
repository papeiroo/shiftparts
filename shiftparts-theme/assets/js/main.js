/**
 * ShiftParts Theme — Main JavaScript
 * @version 1.0.0
 */
(function($) {
    'use strict';

    /* ================================================================
       STICKY HEADER
    ================================================================ */
    const header = document.getElementById('site-header');
    if (header) {
        window.addEventListener('scroll', () => {
            header.classList.toggle('scrolled', window.scrollY > 60);
        }, { passive: true });
    }

    /* ================================================================
       MOBILE MENU
    ================================================================ */
    const menuToggles  = document.querySelectorAll('.js-menu-toggle');
    const mobileMenu   = document.querySelector('.js-mobile-menu');
    const menuOverlay  = document.querySelector('.mobile-menu-overlay');
    const hamburger    = document.querySelector('.hamburger');

    function openMenu() {
        mobileMenu?.classList.add('open');
        menuOverlay?.classList.add('open');
        hamburger?.classList.add('active');
        document.body.style.overflow = 'hidden';
        mobileMenu?.setAttribute('aria-hidden', 'false');
    }
    function closeMenu() {
        mobileMenu?.classList.remove('open');
        menuOverlay?.classList.remove('open');
        hamburger?.classList.remove('active');
        document.body.style.overflow = '';
        mobileMenu?.setAttribute('aria-hidden', 'true');
    }

    menuToggles.forEach(btn => {
        btn.addEventListener('click', () => {
            mobileMenu?.classList.contains('open') ? closeMenu() : openMenu();
        });
    });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeMenu(); });

    /* ================================================================
       SEARCH BAR TOGGLE
    ================================================================ */
    const searchBar    = document.querySelector('.js-search-bar');
    const searchToggle = document.querySelector('.js-search-toggle');
    const searchClose  = document.querySelector('.js-search-close');

    searchToggle?.addEventListener('click', () => {
        const isHidden = searchBar?.hasAttribute('hidden');
        if (isHidden) {
            searchBar?.removeAttribute('hidden');
            searchBar?.querySelector('input')?.focus();
        } else {
            searchBar?.setAttribute('hidden', '');
        }
    });
    searchClose?.addEventListener('click', () => searchBar?.setAttribute('hidden', ''));

    /* ================================================================
       SCROLL REVEAL
    ================================================================ */
    const reveals = document.querySelectorAll('.reveal');
    if (reveals.length) {
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
        reveals.forEach(el => observer.observe(el));
    }

    /* ================================================================
       VIN SEARCH TABS
    ================================================================ */
    document.querySelectorAll('.vin-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.vin-tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.vin-pane').forEach(p => p.classList.remove('active'));
            tab.classList.add('active');
            document.getElementById('tab-' + tab.dataset.tab)?.classList.add('active');
        });
    });

    /* ================================================================
       AJAX ADD TO CART (custom quick-add)
    ================================================================ */
    $(document).on('click', '.js-add-to-cart', function(e) {
        e.preventDefault();
        const btn       = $(this);
        const productId = btn.data('product-id');
        const addUrl    = btn.data('add-to-cart-url');

        btn.prop('disabled', true).text('Dodawanie…');

        $.ajax({
            url: addUrl || shiftparts.ajax_url,
            method: 'GET',
            data: { add_to_cart: productId, quantity: 1 },
            success: () => {
                btn.text('✓ Dodano!').addClass('btn-success');
                // Update cart count
                $.ajax({
                    url:  shiftparts.ajax_url,
                    data: { action: 'shiftparts_cart_count' },
                    success: res => {
                        if (res.success) {
                            document.querySelectorAll('.js-cart-count').forEach(el => {
                                el.textContent = res.data;
                            });
                        }
                    }
                });
                setTimeout(() => {
                    btn.text('+ Koszyk').removeClass('btn-success').prop('disabled', false);
                }, 2500);
            },
            error: () => {
                btn.text('Błąd — spróbuj ponownie').prop('disabled', false);
            }
        });
    });

    /* ================================================================
       COOKIE CONSENT
    ================================================================ */
    const cookieBanner = document.querySelector('.js-cookie-consent');
    if (cookieBanner && !localStorage.getItem('sp_cookies_accepted')) {
        cookieBanner.removeAttribute('hidden');
    }
    document.querySelector('.js-cookie-accept')?.addEventListener('click', () => {
        localStorage.setItem('sp_cookies_accepted', '1');
        cookieBanner?.setAttribute('hidden', '');
    });
    document.querySelector('.js-cookie-reject')?.addEventListener('click', () => {
        localStorage.setItem('sp_cookies_accepted', '0');
        cookieBanner?.setAttribute('hidden', '');
    });

    /* ================================================================
       SMOOTH ANCHOR SCROLL
    ================================================================ */
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', e => {
            const target = document.querySelector(anchor.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    /* ================================================================
       PRODUCT IMAGE GALLERY (custom zoom effect)
    ================================================================ */
    const gallery = document.querySelector('.woocommerce-product-gallery');
    if (gallery) {
        const mainImg = gallery.querySelector('.woocommerce-product-gallery__image img');
        const thumbs  = gallery.querySelectorAll('.flex-control-thumbs img');

        thumbs.forEach(thumb => {
            thumb.addEventListener('click', () => {
                if (mainImg && thumb.dataset.largesrc) {
                    mainImg.src = thumb.dataset.largesrc;
                }
            });
        });
    }

    /* ================================================================
       SHOP SIDEBAR TOGGLE (mobile)
    ================================================================ */
    const filterToggle = document.querySelector('.js-filter-toggle');
    const shopSidebar  = document.querySelector('.shop-sidebar');
    filterToggle?.addEventListener('click', () => {
        shopSidebar?.classList.toggle('open');
        filterToggle.setAttribute('aria-expanded',
            shopSidebar?.classList.contains('open') ? 'true' : 'false'
        );
    });

    /* ================================================================
       QUANTITY INPUT SPINNERS
    ================================================================ */
    $(document).on('click', '.qty-plus, .qty-minus', function() {
        const input  = $(this).siblings('input.qty');
        const val    = parseInt(input.val(), 10) || 1;
        const min    = parseInt(input.attr('min'), 10) || 1;
        const max    = parseInt(input.attr('max'), 10) || 999;
        const step   = parseInt(input.attr('step'), 10) || 1;
        const newVal = $(this).hasClass('qty-plus')
            ? Math.min(val + step, max)
            : Math.max(val - step, min);
        input.val(newVal).trigger('change');
    });

    /* ================================================================
       NEWSLETTER FORM (basic)
    ================================================================ */
    document.querySelector('.newsletter-form')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const email = this.querySelector('[name="email"]')?.value;
        if (email) {
            this.innerHTML = '<p style="color:var(--color-success); font-weight:600;">✓ Dziękujemy za zapisanie się do newslettera!</p>';
        }
    });

    /* ================================================================
       TOOLTIP (data-tooltip attribute)
    ================================================================ */
    document.querySelectorAll('[data-tooltip]').forEach(el => {
        const tip = document.createElement('div');
        tip.className = 'tooltip';
        tip.textContent = el.dataset.tooltip;
        document.body.appendChild(tip);

        el.addEventListener('mouseenter', () => {
            const r = el.getBoundingClientRect();
            tip.style.cssText = `
                display:block;
                top:${r.bottom + window.scrollY + 6}px;
                left:${r.left + r.width/2}px;
                transform:translateX(-50%);
            `;
        });
        el.addEventListener('mouseleave', () => { tip.style.display = 'none'; });
    });

})(jQuery);
