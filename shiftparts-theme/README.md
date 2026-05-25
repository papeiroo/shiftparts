# ShiftParts WordPress Theme

Futurystyczny, luksusowy motyw WooCommerce dla sklepu z częściami do automatycznych skrzyń biegów.

![ShiftParts Theme](assets/img/placeholder.svg)

## Funkcje

- **Ciemny, futurystyczny design** — inspirowany estetyką BMW M, Mercedes AMG, Porsche GT
- **Pełna integracja WooCommerce** — archiwum produktów, pojedynczy produkt, koszyk, checkout, moje konto
- **Wyszukiwarka VIN** — klient podaje VIN lub markę/model i widzi pasujące części (AJAX)
- **Responsywny** — mobile-first, działa na wszystkich urządzeniach
- **Kolory spójne z logo** — pomarańcz/złoto (#E8871A) + neonowy błękit (#00C9FF)
- **Kompletne strony prawne** — Regulamin, Dostawa, Zwroty, Polityka prywatności
- **Live chat ready** — gotowe miejsce na Tawk.to lub inny widget
- **Cookie consent** — własny, lekki banner RODO
- **Customizer** — zmiana kolorów, tekstów hero, danych kontaktowych bez kodu
- **Google Fonts** — Rajdhani + Inter (załadowane optymalnie)

## Wymagania

- WordPress 6.0+
- WooCommerce 8.0+
- PHP 8.0+

## Instalacja

1. Pobierz plik `shiftparts-theme.zip`
2. W panelu WordPress: **Wygląd → Motywy → Dodaj nowy → Prześlij motyw**
3. Aktywuj motyw
4. Zainstaluj WooCommerce (jeśli nie masz)
5. Przejdź do **Wygląd → Dostosuj** — ustaw logo, kolory, dane kontaktowe

## Struktura plików

```
shiftparts-theme/
├── style.css              # Nagłówek motywu + design tokens (CSS variables)
├── functions.php          # Rejestracja motywu, WooCommerce support, AJAX handlers
├── header.php             # Nagłówek: topbar, logo, nawigacja, wyszukiwarka
├── footer.php             # Stopka: trust bar, newsletter, 4-kolumnowa stopka
├── front-page.php         # Strona główna: hero, VIN search, kategorie, produkty
├── index.php              # Fallback / Blog
├── page.php               # Szablon strony statycznej
├── single.php             # Pojedynczy wpis bloga
├── search.php             # Wyniki wyszukiwania
├── 404.php                # Strona błędu 404
│
├── page-templates/
│   ├── template-regulamin.php   # Regulamin sklepu
│   ├── template-dostawa.php     # Dostawa i płatności
│   ├── template-zwroty.php      # Zwroty i reklamacje
│   ├── template-kontakt.php     # Strona kontaktowa
│   └── template-o-nas.php       # O nas
│
├── woocommerce/
│   ├── archive-product.php      # Archiwum produktów (sklep)
│   └── single-product.php       # Pojedynczy produkt
│
├── inc/
│   └── customizer.php           # Ustawienia Customizera
│
└── assets/
    ├── css/
    │   ├── components.css       # Komponenty UI (header, hero, karty, stopka...)
    │   └── woocommerce.css      # Nadpisania styli WooCommerce
    ├── js/
    │   ├── main.js              # Menu mobile, scroll reveal, add to cart AJAX, cookie
    │   └── vin-search.js        # Wyszukiwarka VIN / Model (AJAX)
    └── img/
        ├── placeholder.svg      # Placeholder produktu
        ├── categories/          # Dodaj tu obrazki kategorii z shiftparts.pl
        └── payments/            # Logotypy metod płatności (BLIK, Visa, etc.)
```

## Pierwsze kroki po instalacji

### 1. Ustaw logo
**Wygląd → Dostosuj → Tożsamość witryny** → prześlij logo ze strony shiftparts.pl  
URL logo: `https://shiftparts.pl/wp-content/uploads/2026/02/cropped-cropped-logo2.png`

### 2. Przypisz szablony stron
Utwórz strony w WordPress i przypisz odpowiednie szablony:
| Strona              | Szablon                  |
|---------------------|--------------------------|
| Regulamin sklepu    | Regulamin sklepu         |
| Dostawa             | Dostawa i płatności      |
| Zwroty              | Zwroty i reklamacje      |
| Kontakt             | Kontakt                  |
| O nas               | O nas                    |

### 3. Skonfiguruj menu
**Wygląd → Menu** → utwórz menu "Menu główne" i przypisz do lokalizacji `primary`

### 4. Sidebar sklepu
**Wygląd → Widżety → Sidebar sklepu** → dodaj:
- Kategorie produktów
- Filtruj według ceny
- Filtruj według atrybutów

### 5. Wyszukiwarka VIN
Działa automatycznie po dodaniu kategorii produktów z pasującymi slug'ami:
```
audi-vw-skoda, mercedes, ford-mazda, zf, gm, chrysler, 
nissan-jatco, hyundai-kia, renault-psa, toyota-lexus, 
honda, subaru, mitsubishi, aisin-warner
```

### 6. Live Chat (opcjonalne)
Odkomentuj skrypt Tawk.to w `footer.php` i wstaw swój ID

### 7. Customizer — dostosuj do siebie
- **Kolory motywu** — zmień akcent i kolor neonowy
- **Nagłówek** — ustaw numery telefonów i e-mail
- **Hero** — zmień teksty na stronie głównej
- **Stopka** — dostosuj opis i numer konta

## Integracja z Getribo.com

Produkty z Getribo możesz importować przez:
1. **WooCommerce CSV Import** — eksportuj z Getribo, importuj do WP
2. **Plugin WP All Import** — automatyczna synchronizacja
3. **REST API** — własne rozwiązanie dropshipping

## Kolory motywu

| Zmienna               | Wartość   | Opis                          |
|-----------------------|-----------|-------------------------------|
| `--color-accent`      | `#E8871A` | Pomarańczowy — główny akcent  |
| `--color-neon`        | `#00C9FF` | Niebieski neon — tech details |
| `--color-bg`          | `#0A0A0F` | Tło główne                    |
| `--color-card`        | `#16161F` | Karty, boksy                  |
| `--color-surface`     | `#111118` | Elementy nawigacji             |

## Kontakt / Wsparcie

- Sklep: [shiftparts.pl](https://shiftparts.pl)
- E-mail: sklep@shiftparts.pl
- Facebook: [@shiftpartspl](https://www.facebook.com/shiftpartspl)

---
*ShiftParts Theme v1.0.0 — Shift Parts Patryk Olejnik*
