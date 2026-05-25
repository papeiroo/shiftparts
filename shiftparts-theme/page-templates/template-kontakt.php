<?php
/**
 * Template Name: Kontakt
 * @package ShiftParts
 */
get_header(); ?>

<div class="page-hero">
    <div class="container">
        <span class="badge badge-accent" style="margin-bottom:12px; display:inline-block;">Jesteśmy do dyspozycji</span>
        <h1>Skontaktuj się <span>z nami</span></h1>
        <p class="text-muted" style="margin-top:8px;">Pomożemy dobrać właściwe części do Twojej skrzyni biegów</p>
    </div>
</div>

<section class="section--sm">
    <div class="container">
        <div class="contact-grid">

            <!-- Contact Info -->
            <div>
                <h2 style="font-family:var(--font-primary); font-size:1.1rem; letter-spacing:0.06em; text-transform:uppercase; color:var(--color-accent); margin-bottom:24px;">Dane kontaktowe</h2>

                <div class="contact-info-item">
                    <div class="contact-info-item__icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 10.81 19.79 19.79 0 01.07 2.18 2 2 0 012.06 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                    </div>
                    <div>
                        <h4>Telefon</h4>
                        <a href="tel:+48572844966">+48 572 844 966</a><br>
                        <a href="tel:+48578220084">+48 578 220 084</a>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-info-item__icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <div>
                        <h4>E-mail</h4>
                        <a href="mailto:sklep@shiftparts.pl">sklep@shiftparts.pl</a>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-info-item__icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <div>
                        <h4>Adres biura</h4>
                        <p>ul. Nowy Świat 9/33<br>20-418 Lublin</p>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-info-item__icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                    </div>
                    <div>
                        <h4>Adres magazynu (wysyłki/zwroty)</h4>
                        <p>ul. Gen. Władysława Sikorskiego 55<br>64-980 Trzcianka</p>
                    </div>
                </div>

                <div style="margin-top:24px; padding:20px; background:var(--color-card); border:1px solid var(--color-border); border-radius:var(--radius-md);">
                    <h4 style="font-family:var(--font-primary); text-transform:uppercase; font-size:0.8rem; letter-spacing:0.1em; color:var(--color-accent); margin-bottom:12px;">Godziny pracy</h4>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                        <span style="color:var(--color-text-muted); font-size:0.88rem;">Poniedziałek–Piątek</span>
                        <strong>8:00 – 17:00</strong>
                        <span style="color:var(--color-text-muted); font-size:0.88rem;">Sobota</span>
                        <strong>9:00 – 13:00</strong>
                        <span style="color:var(--color-text-muted); font-size:0.88rem;">Niedziela</span>
                        <strong style="color:var(--color-text-muted);">Zamknięte</strong>
                    </div>
                </div>

                <!-- Social links -->
                <div style="margin-top:24px;">
                    <h4 style="font-family:var(--font-primary); text-transform:uppercase; font-size:0.8rem; letter-spacing:0.1em; color:var(--color-accent); margin-bottom:12px;">Social media</h4>
                    <a href="https://www.facebook.com/shiftpartspl" target="_blank" rel="noopener"
                       style="display:inline-flex; align-items:center; gap:8px; padding:10px 16px; background:rgba(24,119,242,0.1); border:1px solid rgba(24,119,242,0.3); border-radius:var(--radius-sm); color:#4A90E2; font-size:0.9rem;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                        @shiftpartspl — Facebook
                    </a>
                </div>
            </div>

            <!-- Contact Form -->
            <div>
                <h2 style="font-family:var(--font-primary); font-size:1.1rem; letter-spacing:0.06em; text-transform:uppercase; color:var(--color-accent); margin-bottom:24px;">Wyślij wiadomość</h2>

                <div class="sp-card" style="padding:32px;">
                    <?php
                    // Use WPForms, Contact Form 7, or native WP form
                    if ( function_exists('wpforms') ) {
                        echo do_shortcode('[wpforms id="TWOJ_ID_FORMULARZA"]');
                    } elseif ( function_exists('wpcf7_get_contact_form') ) {
                        echo do_shortcode('[contact-form-7 id="TWOJ_ID" title="Kontakt"]');
                    } else {
                    ?>
                    <form class="contact-form" method="post" action="mailto:sklep@shiftparts.pl">
                        <div class="form-row form-row-double">
                            <div>
                                <label for="contact_name">Imię i nazwisko *</label>
                                <input type="text" id="contact_name" name="name" required>
                            </div>
                            <div>
                                <label for="contact_email">Adres e-mail *</label>
                                <input type="email" id="contact_email" name="email" required>
                            </div>
                        </div>
                        <div class="form-row form-row-double">
                            <div>
                                <label for="contact_phone">Telefon</label>
                                <input type="tel" id="contact_phone" name="phone">
                            </div>
                            <div>
                                <label for="contact_subject">Temat</label>
                                <select id="contact_subject" name="subject">
                                    <option value="">— Wybierz temat —</option>
                                    <option>Dobór części</option>
                                    <option>Zapytanie o produkt</option>
                                    <option>Status zamówienia</option>
                                    <option>Reklamacja</option>
                                    <option>Zwrot towaru</option>
                                    <option>Inne</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <label for="contact_vin">Numer VIN / Kod skrzyni (opcjonalnie)</label>
                            <input type="text" id="contact_vin" name="vin" placeholder="np. WBA3A5G58FNS12345 lub ZF 6HP26" style="font-family:var(--font-mono);">
                        </div>
                        <div class="form-row">
                            <label for="contact_message">Wiadomość *</label>
                            <textarea id="contact_message" name="message" rows="6" required
                                      placeholder="Opisz szczegółowo swoje zapytanie — model pojazdu, rok produkcji, objawy usterki…"></textarea>
                        </div>
                        <div class="form-row">
                            <label style="display:flex; align-items:flex-start; gap:10px; font-size:0.82rem; text-transform:none; font-weight:normal; cursor:pointer;">
                                <input type="checkbox" name="consent" required style="width:auto; margin-top:3px; flex-shrink:0;">
                                Wyrażam zgodę na przetwarzanie moich danych osobowych w celu obsługi zapytania zgodnie z <a href="<?php echo esc_url(get_permalink(get_page_by_path('polityka-prywatnosci'))); ?>">Polityką Prywatności</a>.
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                            Wyślij wiadomość
                        </button>
                    </form>
                    <?php } ?>
                </div>

                <div style="margin-top:16px; padding:14px; background:rgba(0,201,255,0.05); border:1px solid rgba(0,201,255,0.15); border-radius:var(--radius-md); font-size:0.85rem; color:var(--color-text-muted);">
                    💡 <strong>Szybki dobór części:</strong> Podaj numer VIN pojazdu lub kod skrzyni biegów — nasz specjalista dobierze właściwe komponenty.
                </div>
            </div>

        </div>
    </div>
</section>

<?php get_footer(); ?>
