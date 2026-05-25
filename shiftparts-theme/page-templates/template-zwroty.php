<?php
/**
 * Template Name: Zwroty i reklamacje
 * @package ShiftParts
 */
get_header(); ?>

<div class="page-hero">
    <div class="container">
        <span class="badge badge-neon" style="margin-bottom:12px; display:inline-block;">Obsługa posprzedażna</span>
        <h1>Zwroty <span>i Reklamacje</span></h1>
        <p class="text-muted" style="margin-top:8px;">14 dni na zwrot — bezproblemowo i bez podawania przyczyny</p>
    </div>
</div>

<section class="section--sm">
    <div class="container">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:48px;">
            <div>
                <div class="content-box">
                    <h2>Prawo do zwrotu (14 dni)</h2>
                    <p>Jako Konsument masz prawo odstąpić od umowy zawartej na odległość w terminie <strong>14 dni bez podania przyczyny</strong>, licząc od dnia otrzymania towaru.</p>
                    
                    <h2>Jak zwrócić towar?</h2>
                    <ol style="counter-reset:steps; list-style:none; display:flex; flex-direction:column; gap:16px;">
                        <?php
                        $steps = [
                            ['Zgłoś zwrot e-mailem','Wyślij wiadomość na sklep@shiftparts.pl z numerem zamówienia i informacją o chęci zwrotu.'],
                            ['Czekaj na potwierdzenie','Potwierdzimy przyjęcie zgłoszenia i prześlemy instrukcje zwrotu oraz adres magazynu.'],
                            ['Odeślij towar','Zapakuj towar (najlepiej w oryginalne opakowanie) i wyślij na podany adres magazynu. Koszt przesyłki zwrotnej ponosi Klient.'],
                            ['Otrzymaj zwrot pieniędzy','Po otrzymaniu towaru i weryfikacji, zwrócimy środki w ciągu 14 dni tą samą metodą płatności.'],
                        ];
                        foreach ($steps as $i=>[$title,$desc]):
                        ?>
                        <li style="display:flex; gap:16px; align-items:flex-start;">
                            <span style="flex-shrink:0; width:36px; height:36px; background:rgba(232,135,26,0.15); border:1px solid rgba(232,135,26,0.3); border-radius:50%; display:flex; align-items:center; justify-content:center; font-family:var(--font-primary); font-weight:700; color:var(--color-accent);"><?php echo $i+1; ?></span>
                            <div><strong style="display:block; margin-bottom:4px;"><?php echo $title; ?></strong><span style="color:var(--color-text-muted); font-size:0.88rem;"><?php echo $desc; ?></span></div>
                        </li>
                        <?php endforeach; ?>
                    </ol>

                    <div style="margin-top:24px; padding:16px; background:rgba(231,76,60,0.08); border:1px solid rgba(231,76,60,0.2); border-radius:var(--radius-sm);">
                        <strong style="color:var(--color-error);">⚠ Zwrot nie przysługuje gdy:</strong>
                        <ul style="list-style:disc; padding-left:16px; margin-top:8px; color:var(--color-text-muted); font-size:0.88rem;">
                            <li>Towar został zamontowany, uruchomiony lub nosi ślady używania</li>
                            <li>Uszkodzenia powstały na skutek nieprawidłowego montażu</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div>
                <div class="content-box" style="margin-bottom:24px;">
                    <h2>Reklamacja (gwarancja)</h2>
                    <p>Sprzedawca odpowiada za zgodność Towaru z umową przez <strong>2 lata</strong> od daty zakupu.</p>
                    
                    <h2>Jak złożyć reklamację?</h2>
                    <p>Wyślij e-mail na <a href="mailto:sklep@shiftparts.pl">sklep@shiftparts.pl</a> z następującymi informacjami:</p>
                    <ul style="list-style:disc; padding-left:16px; color:var(--color-text-muted); font-size:0.9rem; margin-bottom:16px;">
                        <li>Imię i nazwisko</li>
                        <li>Numer zamówienia i data zakupu</li>
                        <li>Opis stwierdzonej wady / niezgodności z umową</li>
                        <li>Zdjęcia uszkodzonego produktu</li>
                        <li>Żądanie: naprawa / wymiana / obniżenie ceny / zwrot</li>
                    </ul>
                    <p>Reklamacje rozpatrujemy w terminie <strong>14 dni</strong> od dnia otrzymania zgłoszenia.</p>
                </div>

                <div style="padding:24px; background:rgba(232,135,26,0.06); border:1px solid rgba(232,135,26,0.2); border-radius:var(--radius-md);">
                    <h3 style="font-family:var(--font-primary); text-transform:uppercase; letter-spacing:0.06em; color:var(--color-accent); margin-bottom:16px;">Adres do zwrotów</h3>
                    <div style="font-family:var(--font-mono); font-size:0.95rem; line-height:2; color:var(--color-text);">
                        <p>Shift Parts Patryk Olejnik</p>
                        <p>ul. Gen. Władysława Sikorskiego 55</p>
                        <p>64-980 Trzcianka</p>
                    </div>
                    <p style="font-size:0.82rem; color:var(--color-text-muted); margin-top:12px;">⚠ Przed odesłaniem towaru skontaktuj się z nami e-mailem w celu potwierdzenia zwrotu.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
