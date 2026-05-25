<?php
/**
 * Template Name: Dostawa i płatności
 * @package ShiftParts
 */
get_header(); ?>

<div class="page-hero">
    <div class="container">
        <span class="badge badge-neon" style="margin-bottom:12px; display:inline-block;">Logistyka</span>
        <h1>Dostawa <span>i Płatności</span></h1>
        <p class="text-muted" style="margin-top:8px;">Bezpieczna wysyłka i wygodne metody płatności</p>
    </div>
</div>

<section class="section--sm">
    <div class="container">
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:48px;">

            <!-- DOSTAWA -->
            <div>
                <h2 class="section-title" style="text-align:left; margin-bottom:32px;">
                    Metody <span>wysyłki</span>
                </h2>

                <!-- Domestic -->
                <div class="content-box" style="margin-bottom:24px;">
                    <h2>🇵🇱 Wysyłki krajowe</h2>
                    <p>Zamówienia złożone do godziny <strong style="color:var(--color-accent);">13:00</strong> wysyłamy tego samego dnia roboczego.</p>

                    <div class="delivery-options" style="margin-top:16px;">
                        <div class="delivery-option">
                            <div style="flex-shrink:0; width:80px; display:flex; align-items:center; justify-content:center;">
                                <strong style="font-family:var(--font-primary); font-size:1.1rem; color:var(--color-accent);">DHL</strong>
                            </div>
                            <div>
                                <h4>DHL Parcel</h4>
                                <p>Paczki do 30 kg — czas dostawy zwykle <strong>1 dzień roboczy</strong></p>
                            </div>
                        </div>
                        <div class="delivery-option">
                            <div style="flex-shrink:0; width:80px; display:flex; align-items:center; justify-content:center;">
                                <strong style="font-family:var(--font-primary); font-size:1.1rem; color:#DC143C;">DPD</strong>
                            </div>
                            <div>
                                <h4>DPD</h4>
                                <p>Paczki standardowe — czas dostawy <strong>1-2 dni robocze</strong></p>
                            </div>
                        </div>
                        <div class="delivery-option">
                            <div style="flex-shrink:0; width:80px; display:flex; align-items:center; justify-content:center;">
                                <strong style="font-family:var(--font-primary); font-size:1.1rem; color:#F90000;">InPost</strong>
                            </div>
                            <div>
                                <h4>InPost / Paczkomat</h4>
                                <p>Paczki do 25 kg — odbiór z Paczkomatu lub kurierem InPost</p>
                            </div>
                        </div>
                        <div class="delivery-option">
                            <div style="flex-shrink:0; width:80px; display:flex; align-items:center; justify-content:center;">
                                <strong style="font-family:var(--font-primary); font-size:0.9rem; color:#4D148C;">FedEx</strong>
                            </div>
                            <div>
                                <h4>DHL/FedEx — palety</h4>
                                <p>Paczki powyżej 30 kg i palety — czas dostawy <strong>1-2 dni robocze</strong></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- EU -->
                <div class="content-box" style="margin-bottom:24px;">
                    <h2>🇪🇺 Wysyłki na terenie UE</h2>
                    <p>Realizujemy wysyłki do wszystkich krajów Unii Europejskiej.</p>
                    <ul style="list-style:disc; padding-left:20px; margin-top:12px; color:var(--color-text-muted);">
                        <li>Paczki do 30 kg — DHL lub FedEx — <strong>2-3 dni robocze</strong></li>
                        <li>Paczki powyżej 30 kg / palety — FedEx — <strong>2-3 dni robocze</strong></li>
                        <li>Wysyłka za pobraniem niedostępna dla zamówień zagranicznych</li>
                    </ul>
                </div>

                <!-- Info box -->
                <div style="padding:20px; background:rgba(0,201,255,0.05); border:1px solid rgba(0,201,255,0.2); border-radius:var(--radius-md);">
                    <h4 style="color:var(--color-neon); font-family:var(--font-primary); letter-spacing:0.06em; text-transform:uppercase; margin-bottom:10px;">📦 Ważne informacje</h4>
                    <ul style="list-style:none; display:flex; flex-direction:column; gap:8px;">
                        <li style="color:var(--color-text-muted); font-size:0.88rem;">✓ Sprawdź przesyłkę w obecności kuriera</li>
                        <li style="color:var(--color-text-muted); font-size:0.88rem;">✓ W przypadku uszkodzenia — sporządź protokół szkody</li>
                        <li style="color:var(--color-text-muted); font-size:0.88rem;">✓ Zachowaj oryginalne opakowanie do ewentualnej reklamacji kurierskiej</li>
                        <li style="color:var(--color-text-muted); font-size:0.88rem;">✓ Zrób zdjęcia uszkodzeń — będą potrzebne przy reklamacji przewoźnika</li>
                    </ul>
                </div>
            </div>

            <!-- PŁATNOŚCI -->
            <div>
                <h2 class="section-title" style="text-align:left; margin-bottom:32px;">
                    Metody <span>płatności</span>
                </h2>

                <div class="content-box" style="margin-bottom:24px;">
                    <h2>💳 Płatności online</h2>
                    <p>Obsługiwane przez <strong>Przelewy24 / PayPro S.A.</strong> — bezpieczny system płatności.</p>

                    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:12px; margin-top:20px;">
                        <?php
                        $payments = [
                            ['BLIK',       'var(--color-accent)', 'Szybka płatność kodem BLIK z aplikacji bankowej'],
                            ['Przelew24',  'var(--color-neon)',   'Szybki przelew online ze wszystkich banków PL'],
                            ['Visa',       '#1A1F71',            'Płatność kartą Visa — natychmiastowa autoryzacja'],
                            ['Mastercard', '#EB001B',            'Płatność kartą Mastercard'],
                            ['PayPal',     '#003087',            'Płatność przez PayPal'],
                            ['Przelew tradycyjny', 'var(--color-border)', 'Przelew bankowy na rachunek Sprzedawcy'],
                        ];
                        foreach ($payments as [$name, $color, $desc]): ?>
                        <div style="padding:14px; background:var(--color-surface); border:1px solid var(--color-border); border-radius:var(--radius-sm); text-align:center;">
                            <strong style="font-family:var(--font-primary); font-size:0.85rem; color:<?php echo $color; ?>; letter-spacing:0.06em; text-transform:uppercase; display:block; margin-bottom:4px;"><?php echo $name; ?></strong>
                            <span style="font-size:0.75rem; color:var(--color-text-muted);"><?php echo $desc; ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="content-box" style="margin-bottom:24px;">
                    <h2>📦 Płatność przy odbiorze</h2>
                    <p>Dostępna dla wysyłek krajowych. Płatność gotówką lub kartą przy odbiorze przesyłki od kuriera.</p>
                    <p style="color:var(--color-text-muted); font-size:0.88rem; margin-top:8px;">Opcja płatności pobraniem może wiązać się z dodatkową opłatą uzależnioną od przewoźnika.</p>
                </div>

                <div class="content-box" style="margin-bottom:24px;">
                    <h2>🏢 Dane do przelewu tradycyjnego</h2>
                    <div style="padding:16px; background:var(--color-surface); border-radius:var(--radius-sm); font-family:var(--font-mono); font-size:0.88rem; line-height:2;">
                        <p><strong style="color:var(--color-text-muted);">Odbiorca:</strong> Shift Parts Patryk Olejnik</p>
                        <p><strong style="color:var(--color-text-muted);">Adres:</strong> ul. Nowy Świat 9/33, 20-418 Lublin</p>
                        <p><strong style="color:var(--color-text-muted);">NIP:</strong> 9462762890</p>
                        <p style="color:var(--color-text-muted); font-size:0.8rem; margin-top:8px;">Numer konta bankowego podawany indywidualnie w potwierdzeniu zamówienia.</p>
                    </div>
                </div>

                <!-- Czas realizacji -->
                <div style="padding:20px; background:rgba(232,135,26,0.06); border:1px solid rgba(232,135,26,0.2); border-radius:var(--radius-md);">
                    <h4 style="color:var(--color-accent); font-family:var(--font-primary); letter-spacing:0.06em; text-transform:uppercase; margin-bottom:12px;">⏱ Czas realizacji</h4>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                        <div style="text-align:center; padding:12px; background:var(--color-surface); border-radius:var(--radius-sm);">
                            <strong style="font-family:var(--font-primary); font-size:1.4rem; color:var(--color-accent); display:block;">Tego samego dnia</strong>
                            <span style="font-size:0.8rem; color:var(--color-text-muted);">Zamówienia do godz. 13:00</span>
                        </div>
                        <div style="text-align:center; padding:12px; background:var(--color-surface); border-radius:var(--radius-sm);">
                            <strong style="font-family:var(--font-primary); font-size:1.4rem; color:var(--color-neon); display:block;">2-7 dni rob.</strong>
                            <span style="font-size:0.8rem; color:var(--color-text-muted);">Standardowy czas realizacji</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
