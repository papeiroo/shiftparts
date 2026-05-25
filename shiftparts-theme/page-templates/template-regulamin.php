<?php
/**
 * Template Name: Regulamin sklepu
 * @package ShiftParts
 */
get_header(); ?>

<div class="page-hero">
    <div class="container">
        <span class="badge badge-accent" style="margin-bottom:12px; display:inline-block;">Dokumenty prawne</span>
        <h1>Regulamin <span>Sklepu</span></h1>
        <p class="text-muted" style="margin-top:8px;">Obowiązuje od dnia 20.05.2026</p>
    </div>
</div>

<section class="section--sm">
    <div class="container">
        <div style="display:grid; grid-template-columns: 240px 1fr; gap:40px; align-items:start;">

            <!-- Table of contents -->
            <div class="sp-card" style="padding:20px; position:sticky; top:90px;">
                <h3 style="font-family:var(--font-primary); font-size:0.8rem; letter-spacing:0.12em; text-transform:uppercase; color:var(--color-accent); margin-bottom:16px;">Spis treści</h3>
                <nav>
                    <ul style="display:flex; flex-direction:column; gap:6px;">
                        <?php
                        $sections = [
                            '§1' => 'Postanowienia ogólne',
                            '§2' => 'Zamówienia',
                            '§3' => 'Ceny i płatności',
                            '§4' => 'Dostawa',
                            '§5' => 'Dobór części',
                            '§6' => 'Odstąpienie od umowy',
                            '§7' => 'Reklamacje',
                            '§8' => 'Zwroty środków',
                            '§9' => 'Odpowiedzialność',
                            '§10'=> 'Dane osobowe',
                            '§11'=> 'Pozasądowe rozwiązywanie sporów',
                            '§12'=> 'Postanowienia końcowe',
                        ];
                        foreach ($sections as $par => $title):
                            $anchor = 'par-' . trim($par,'§');
                        ?>
                        <li>
                            <a href="#<?php echo $anchor; ?>"
                               style="font-size:0.82rem; color:var(--color-text-muted); display:flex; gap:8px; padding:4px 0; transition:color 0.2s;">
                                <span style="color:var(--color-accent); font-family:var(--font-primary); flex-shrink:0;"><?php echo $par; ?></span>
                                <?php echo $title; ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
            </div>

            <!-- Content -->
            <div class="content-box">
                <h1 style="font-family:var(--font-primary); font-size:1rem; letter-spacing:0.1em; text-transform:uppercase; color:var(--color-text-muted); margin-bottom:32px; padding-bottom:16px; border-bottom:1px solid var(--color-border);">
                    REGULAMIN SKLEPU INTERNETOWEGO SHIFTPARTS.PL
                </h1>

                <div id="par-1">
                <h2>§ 1 — Postanowienia ogólne</h2>
                <p>Sklep internetowy dostępny pod adresem <strong>shiftparts.pl</strong> prowadzony jest przez <strong>Shift Parts Patryk Olejnik</strong>, NIP: 9462762890, REGON: 54377714200000, z siedzibą: ul. Nowy Świat 9/33, 20-418 Lublin, e-mail: sklep@shiftparts.pl, tel. +48 572 844 966.</p>
                <p>Niniejszy Regulamin określa zasady korzystania ze Sklepu, składania zamówień, zawierania umów sprzedaży, dostaw, płatności, odstąpienia od umowy, reklamacji oraz świadczenia usług drogą elektroniczną.</p>
                <p>Regulamin skierowany jest zarówno do Konsumentów, jak i do Przedsiębiorców, z uwzględnieniem przepisów szczególnych mających zastosowanie do Konsumentów oraz przedsiębiorców na prawach konsumenta.</p>
                <table>
                    <tr><th>Klient</th><td>Osoba fizyczna, prawna lub jednostka organizacyjna składająca Zamówienie w Sklepie.</td></tr>
                    <tr><th>Konsument</th><td>Klient będący osobą fizyczną dokonującą zakupu niezwiązanego bezpośrednio z działalnością gospodarczą.</td></tr>
                    <tr><th>Przedsiębiorca</th><td>Klient dokonujący zakupu w związku z prowadzoną działalnością gospodarczą.</td></tr>
                    <tr><th>Sklep</th><td>Sklep internetowy działający pod domeną shiftparts.pl.</td></tr>
                    <tr><th>Towar</th><td>Produkt prezentowany w Sklepie.</td></tr>
                    <tr><th>Sprzedawca</th><td>Shift Parts Patryk Olejnik, ul. Nowy Świat 9/33, 20-418 Lublin.</td></tr>
                </table>
                </div>

                <div id="par-2">
                <h2>§ 2 — Zamówienia</h2>
                <p>Zamówienia można składać przez formularz zamówienia dostępny w Sklepie, przez całą dobę, 7 dni w tygodniu.</p>
                <p>Złożenie Zamówienia wymaga podania danych niezbędnych do realizacji zamówienia i dostawy oraz akceptacji niniejszego Regulaminu.</p>
                <p>Po złożeniu Zamówienia Klient otrzymuje automatyczne potwierdzenie przyjęcia Zamówienia na podany adres e-mail. Umowa sprzedaży zostaje zawarta z chwilą potwierdzenia przyjęcia Zamówienia przez Sprzedawcę.</p>
                </div>

                <div id="par-3">
                <h2>§ 3 — Ceny i płatności</h2>
                <p>Wszystkie ceny podawane są w złotych polskich i są cenami brutto (zawierają podatek VAT).</p>
                <p>Dostępne formy płatności: przelew bankowy, płatność elektroniczna (Przelewy24 / BLIK), płatność przy odbiorze (pobranie). Klient powinien dokonać zapłaty w ciągu 24 godzin od złożenia Zamówienia w przypadku wyboru płatności z góry.</p>
                </div>

                <div id="par-4">
                <h2>§ 4 — Dostawa</h2>
                <p>Dostawa realizowana jest na terytorium Polski. Wysyłka za granicę możliwa po wcześniejszym uzgodnieniu warunków ze Sprzedawcą.</p>
                <p>Orientacyjny czas realizacji Zamówienia wynosi od 2 do 7 dni roboczych od dnia potwierdzenia Zamówienia. Zamówienia złożone do godziny 13:00 są wysyłane tego samego dnia roboczego.</p>
                <p>Klient powinien sprawdzić stan przesyłki przy odbiorze. W razie stwierdzenia uszkodzeń mechanicznych należy sporządzić protokół szkody w obecności kuriera.</p>
                </div>

                <div id="par-5">
                <h2>§ 5 — Dobór części</h2>
                <p>Towary sprzedawane w Sklepie mogą wymagać prawidłowego dopasowania do konkretnej skrzyni biegów, numeru VIN, wersji pojazdu, rocznika lub kodu skrzyni biegów. Klient ponosi odpowiedzialność za prawidłowy dobór Towaru.</p>
                <p>Sprzedawca może udzielać informacji pomocniczych w zakresie dopasowania części — mają one charakter pomocniczy i nie stanowią gwarancji kompatybilności.</p>
                </div>

                <div id="par-6">
                <h2>§ 6 — Odstąpienie od umowy</h2>
                <p>Konsument ma prawo odstąpić od umowy zawartej na odległość w terminie <strong>14 dni bez podania przyczyny</strong>.</p>
                <p>Aby skorzystać z prawa odstąpienia, Konsument powinien złożyć Sprzedawcy jednoznaczne oświadczenie o odstąpieniu od umowy przesyłając je na adres e-mail: <a href="mailto:sklep@shiftparts.pl">sklep@shiftparts.pl</a> lub pisemnie na adres Sprzedawcy.</p>
                <p>Zwrot towaru należy nadać na adres magazynu Sprzedawcy: <strong>ul. Gen. Władysława Sikorskiego 55, 64-980 Trzcianka</strong> — po uprzednim potwierdzeniu przez Sprzedawcę drogą e-mailową. Koszt odesłania Towaru ponosi Klient.</p>
                <p>Sprzedawca zwraca wszystkie dokonane przez Konsumenta płatności, w tym koszty dostawy, niezwłocznie, a w każdym przypadku nie później niż 14 dni od dnia otrzymania oświadczenia o odstąpieniu.</p>
                </div>

                <div id="par-7">
                <h2>§ 7 — Reklamacje</h2>
                <p>Sprzedawca odpowiada wobec Konsumenta za zgodność Towaru z umową. Reklamacje należy składać na adres e-mail: <a href="mailto:sklep@shiftparts.pl">sklep@shiftparts.pl</a> lub pisemnie na adres: Shift Parts Patryk Olejnik, ul. Nowy Świat 9/33, 20-418 Lublin.</p>
                <p>Reklamacja powinna zawierać: imię i nazwisko, numer zamówienia, datę zakupu, opis wady oraz żądanie Klienta. Sprzedawca rozpatruje reklamacje w terminie 14 dni.</p>
                </div>

                <div id="par-8">
                <h2>§ 8 — Zwroty środków</h2>
                <p>Zwrot płatności następuje przy użyciu takiego samego sposobu zapłaty, jakiego użył Klient. Sprzedawca może wstrzymać zwrot do chwili otrzymania Towaru lub dostarczenia przez Klienta dowodu jego odesłania.</p>
                </div>

                <div id="par-9">
                <h2>§ 9 — Odpowiedzialność</h2>
                <p>Sprzedawca nie ponosi odpowiedzialności za skutki nieprawidłowego montażu Towaru przez Klienta lub osoby trzecie, ani za szkody wynikające z użycia Towaru niezgodnie z jego przeznaczeniem.</p>
                </div>

                <div id="par-10">
                <h2>§ 10 — Dane osobowe</h2>
                <p>Administratorem danych osobowych Klientów jest Shift Parts Patryk Olejnik, ul. Nowy Świat 9/33, 20-418 Lublin, e-mail: sklep@shiftparts.pl. Szczegółowe zasady przetwarzania danych osobowych opisuje Polityka Prywatności dostępna w Sklepie.</p>
                </div>

                <div id="par-11">
                <h2>§ 11 — Pozasądowe rozwiązywanie sporów</h2>
                <p>Konsument może złożyć wniosek o wszczęcie mediacji lub rozpatrzenie sprawy przez stały sąd polubowny działający przy Inspekcji Handlowej, skorzystać z pomocy powiatowego rzecznika praw konsumenta lub złożyć skargę za pośrednictwem platformy ODR: <a href="https://ec.europa.eu/consumers/odr" target="_blank">https://ec.europa.eu/consumers/odr</a>.</p>
                </div>

                <div id="par-12">
                <h2>§ 12 — Postanowienia końcowe</h2>
                <p>W sprawach nieuregulowanych zastosowanie mają przepisy prawa polskiego, w szczególności Kodeks cywilny oraz ustawa z dnia 30 maja 2014 r. o prawach konsumenta. Regulamin wchodzi w życie z dniem 20.05.2026.</p>
                </div>

                <div style="margin-top:40px; padding:20px; background:rgba(232,135,26,0.06); border:1px solid rgba(232,135,26,0.2); border-radius:var(--radius-md);">
                    <h3 style="font-family:var(--font-primary); text-transform:uppercase; letter-spacing:0.06em; color:var(--color-accent); margin-bottom:12px;">Pytania dotyczące regulaminu?</h3>
                    <p style="color:var(--color-text-muted); margin-bottom:16px;">Skontaktuj się z nami — chętnie wyjaśnimy wszelkie wątpliwości.</p>
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('kontakt'))); ?>" class="btn btn-primary">Kontakt z nami</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
