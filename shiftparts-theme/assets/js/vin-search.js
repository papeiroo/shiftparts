/**
 * ShiftParts — VIN / Model Search Engine
 * @version 1.0.0
 */
(function($) {
    'use strict';

    const resultsWrap  = document.querySelector('.js-vin-results');
    const resultsGrid  = document.querySelector('.js-vin-results-grid');
    const resultsTitle = document.querySelector('.js-vin-results-title');
    const emptyMsg     = document.querySelector('.js-vin-empty');
    const clearBtn     = document.querySelector('.js-vin-clear');

    /* ================================================================
       FORM SUBMIT
    ================================================================ */
    document.querySelectorAll('.js-vin-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const mode     = this.dataset.mode;
            const make     = this.querySelector('[name="make"]')?.value    || '';
            const model    = this.querySelector('[name="model"]')?.value   || '';
            const year     = this.querySelector('[name="year"]')?.value    || '';
            const vin      = this.querySelector('[name="vin"]')?.value     || '';
            const gearCode = this.querySelector('[name="gearbox_code"]')?.value || '';
            const btn      = this.querySelector('[type="submit"]');

            // Validation
            if (mode === 'vin' && (!vin || vin.length < 11)) {
                showError('Podaj poprawny numer VIN (min. 11 znaków).');
                return;
            }
            if (mode === 'model' && !make) {
                showError('Wybierz markę pojazdu.');
                return;
            }

            // Loading state
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner"></span> Szukam…';

            // Decode VIN to make if possible
            const vinMake = mode === 'vin' ? decodeVinMake(vin) : '';

            $.ajax({
                url:    shiftparts.ajax_url,
                method: 'POST',
                data: {
                    action: 'shiftparts_vin_search',
                    nonce:  shiftparts.nonce,
                    vin:    vin,
                    make:   vinMake || make,
                    model:  gearCode || model,
                    year:   year,
                },
                success(response) {
                    btn.disabled  = false;
                    btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg> Znajdź części';

                    if (!response.success) {
                        showError('Błąd podczas wyszukiwania. Spróbuj ponownie.');
                        return;
                    }

                    const { products, count, make: rMake, model: rModel } = response.data;
                    renderResults(products, count, rMake, rModel, vin);
                },
                error() {
                    btn.disabled  = false;
                    btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg> Znajdź części';
                    showError('Błąd połączenia. Sprawdź internet i spróbuj ponownie.');
                }
            });
        });
    });

    /* ================================================================
       RENDER RESULTS
    ================================================================ */
    function renderResults(products, count, make, model, vin) {
        resultsWrap?.removeAttribute('hidden');
        resultsGrid.innerHTML = '';

        if (vin) {
            resultsTitle.textContent = `Wyniki dla VIN: ${vin.toUpperCase()} (${count} produktów)`;
        } else {
            resultsTitle.textContent = `${count} produktów dla: ${make} ${model}`;
        }

        if (!products || products.length === 0) {
            emptyMsg?.removeAttribute('hidden');
            return;
        }

        emptyMsg?.setAttribute('hidden', '');

        products.forEach(p => {
            const card = document.createElement('div');
            card.className = 'product-card sp-card';
            card.innerHTML = `
                <a href="${p.url}" class="product-card__img-wrap">
                    <img src="${p.image || ''}" alt="${escHtml(p.name)}" loading="lazy" onerror="this.src='/wp-content/themes/shiftparts/assets/img/placeholder.svg'">
                </a>
                <div class="product-card__body">
                    ${p.sku ? `<p class="product-card__sku text-muted">${escHtml(p.sku)}</p>` : ''}
                    <h3 class="product-card__name"><a href="${p.url}">${escHtml(p.name)}</a></h3>
                    <div class="product-card__footer">
                        <span class="product-card__price">${p.price}</span>
                        ${p.in_stock
                            ? `<button class="btn btn-primary btn-sm js-add-to-cart" data-product-id="${p.id}">+ Koszyk</button>`
                            : `<a href="${p.url}" class="btn btn-ghost btn-sm">Szczegóły</a>`
                        }
                    </div>
                </div>
            `;
            resultsGrid.appendChild(card);
        });

        // Scroll to results
        resultsWrap?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    /* ================================================================
       CLEAR RESULTS
    ================================================================ */
    clearBtn?.addEventListener('click', () => {
        resultsWrap?.setAttribute('hidden', '');
        resultsGrid.innerHTML = '';
        emptyMsg?.setAttribute('hidden', '');
    });

    /* ================================================================
       VIN DECODER (WMI — World Manufacturer Identifier)
       First 3 chars identify make
    ================================================================ */
    function decodeVinMake(vin) {
        if (!vin || vin.length < 3) return '';
        const wmi = vin.substring(0, 3).toUpperCase();
        const wmiMap = {
            // BMW
            'WBA': 'bmw', 'WBS': 'bmw', 'WBX': 'bmw', 'WBY': 'bmw',
            'WBW': 'bmw', '4US': 'bmw', '5UX': 'bmw',
            // Mercedes
            'WDB': 'mercedes', 'WDD': 'mercedes', 'WDC': 'mercedes',
            'W1K': 'mercedes', '4JG': 'mercedes',
            // Audi
            'WAU': 'audi', 'WA1': 'audi', 'TRU': 'audi',
            // Volkswagen
            'WVW': 'volkswagen', 'WV2': 'volkswagen', '3VW': 'volkswagen', '1VW': 'volkswagen',
            // Skoda
            'TMB': 'skoda', 'TMA': 'skoda',
            // Ford
            '1FT': 'ford', '1FA': 'ford', '1FB': 'ford', '1FC': 'ford',
            '2FA': 'ford', 'WF0': 'ford',
            // Opel/GM
            'W0L': 'gm', '1G1': 'gm', '2G1': 'gm',
            // Toyota / Lexus
            'JT1': 'toyota', 'JT2': 'toyota', 'JTD': 'toyota', 'JTE': 'toyota',
            '4T1': 'toyota', '5TD': 'toyota', 'JTH': 'lexus',
            // Honda
            'JHM': 'honda', '1HG': 'honda', '19X': 'honda',
            // Nissan
            'JN1': 'nissan', 'JN6': 'nissan', '1N4': 'nissan', '5N1': 'nissan',
            // Hyundai
            'KMH': 'hyundai', 'KM8': 'hyundai',
            // KIA
            'KNA': 'kia', 'KND': 'kia',
            // Mitsubishi
            'JA3': 'mitsubishi', 'JA4': 'mitsubishi',
            // Subaru
            'JF1': 'subaru', 'JF2': 'subaru', '4S3': 'subaru',
            // Renault
            'VF1': 'renault', 'VF3': 'renault',
            // Chrysler
            '1C3': 'chrysler', '2C3': 'chrysler', '3C3': 'chrysler',
            'WD3': 'chrysler',
        };
        return wmiMap[wmi] || '';
    }

    /* ================================================================
       VIN INPUT — auto uppercase + format hint
    ================================================================ */
    document.querySelectorAll('.vin-input').forEach(input => {
        input.addEventListener('input', function() {
            this.value = this.value.toUpperCase().replace(/[^A-HJ-NPR-Z0-9]/g, '');
            const len = this.value.length;
            if (len === 17) {
                const make = decodeVinMake(this.value);
                if (make) {
                    const hint = this.parentNode.querySelector('.vin-decoded-hint') || (() => {
                        const el = document.createElement('small');
                        el.className = 'vin-decoded-hint';
                        el.style.color = 'var(--color-neon)';
                        this.parentNode.appendChild(el);
                        return el;
                    })();
                    hint.textContent = `✓ Rozpoznano: ${make.toUpperCase()}`;
                }
            }
        });
    });

    /* ================================================================
       HELPERS
    ================================================================ */
    function escHtml(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function showError(msg) {
        const existing = document.querySelector('.vin-error');
        if (existing) existing.remove();
        const el = document.createElement('div');
        el.className = 'vin-error';
        el.style.cssText = 'color:var(--color-error); padding:12px 0; font-size:0.9rem;';
        el.textContent = msg;
        document.querySelector('.js-vin-form[data-mode="model"] button')?.parentNode?.appendChild(el);
        setTimeout(() => el.remove(), 5000);
    }

})(jQuery);
