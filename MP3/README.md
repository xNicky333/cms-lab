# SkyTech FPV · MP3 · 20.12.2026

Środowisko testowe [sklepu](https://cautious-space-yodel-rjq9q6q4jghx557-8080.app.github.dev/sklep/) wymaga dostępu do aktywnego Codespace. Port 8080 pozostaje prywatny. Uruchomienie istniejącej instalacji z katalogu cms-lab przez `docker compose up -d`. Przy wymianie kontenera trzeba ponowić `bash MP3/hardening.sh` i zweryfikować konfigurację. Nie usuwaj woluminu bazy. Pliki PHP z numerami stron są zapisem konfiguracji tej instancji, przeznaczonym do WP-CLI. Nie uruchamiaj ich w obcej bazie. Sam katalog MP3 nie zawiera bazy ani kont.

Do osobnej demonstracji na czystym WordPress Playground służy woo.json. Zawiera instalację WooCommerce, katalog, strony, strefę, kupon i ilustracje. Nie przenosi historii zamówień ani wcześniejszego motywu. Testy dotyczą Docker Compose. W Playground nie sprawdzono wykonania.

## L06 • konfiguracja

Trzy kategorie po dwa produkty. Drony FPV i zestawy obejmują Start 75 i podręcznik. Części i komponenty zawierają magazyn branżowy i ramę 4 lub 5 cali. Gogle i kontrolery obejmują gogle i radio w dwóch kolorach. Każdy wariant ma własny SKU, stan i cenę. Ceny brutto w PLN. Stawki przyjęte do ćwiczenia to 23% dla sprzętu, 5% dla książki i 8% dla magazynu. Przed prawdziwą sprzedażą potrzebna byłaby weryfikacja klasyfikacji.

Kurier 13 zł netto + 2,99 zł VAT. Odbiór osobisty 0 zł. Płatność przy odbiorze wyłącznie w symulacji. Zrzuty z numerem 1 dotyczą zamówienia 230, a z numerem 2 zamówienia 231. Drugie zamówienie zmienia metodę dostawy na etapie checkoutu. Przykład obliczeniowy kuponu PILOT10 (raz na klienta, gogle i kontrolery) dla gogli za 399 zł daje 359,10 zł po obniżce i 67,15 zł VAT. Start 75 ma promocję z 799 na 749 zł przez 14 dni. Brakuje zweryfikowanego rejestru cen z 30 dni. Należy archiwizować każdą zmianę ceny również dla wariantów i wyświetlać minimum sprzed promocji.

| Kryterium | WooCommerce | PrestaShop 9 |
|---|---|---|
| Architektura | Wtyczka WordPressa | Samodzielna aplikacja PHP z Symfony |
| Laboratorium | Istniejący WP w Dockerze i dodatkowy Blueprint | Osobny serwis Docker z bazą |
| Warianty | Atrybuty i warianty z własnym SKU | Kombinacje atrybutów |
| Checkout | Bloki koszyka i zamówienia | Proces zakupu w motywie sklepu |
| Integracja | Store API i REST API | Admin API i Webservice |
| Koszty | Hosting i ewentualne płatne wtyczki | Hosting i ewentualne płatne moduły |
| Blog | Wpisy i redakcja w WordPressie | Strony CMS, blog można dodać modułem |
| Serwer | PHP, MySQL lub MariaDB, w tym labie PHP 8.3 | PHP i baza SQL, osobna konfiguracja aplikacji |

SkyTech korzysta z istniejących artykułów i motywu, więc WooCommerce pozwala obsłużyć poradniki i sprzedaż w jednym panelu. Trzeba pilnować zgodności wtyczek i pamięci PHP. Przy 5000 produktów i częstym imporcie z ERP rozważyłbym PrestaShop po pomiarze wydajności importu, filtrowania i aktualizacji stanów. Sama liczba produktów nie rozstrzyga wyboru.

Źródła: [WooCommerce Store API](https://developer.woocommerce.com/docs/apis/store-api/), [PrestaShop Admin API](https://devdocs.prestashop-project.org/9/admin-api/), [kombinacje](https://devdocs.prestashop-project.org/9/webservice/tutorials/create-product-az/), [UOKiK](https://prawakonsumenta.uokik.gov.pl/prawo-odstapienia-od-umowy/skutek/), [RODO](https://eur-lex.europa.eu/eli/reg/2016/679/oj?locale=PL).

## L07 i L08 • utrzymanie

Pliki TSV zawierają stan z 20.12.2026. WordPress 7.1.4 pochodzi z obrazu wordpress:php8.3-apache. MF Child, mojafirma i sky-lab to kod projektu aktualizowany ręcznie. Pozostałe standardowe motywy i wtyczki pochodzą z ekosystemu WordPress.org. Dnia 20.12.2026 zaktualizowano Contact Form 7 i Classic Honeypot oraz zainstalowano WooCommerce, Two Factor i Limit Login Attempts Reloaded. Dat wcześniejszych aktualizacji nie ustalono. Automatyczne aktualizacje włączone dla formularza, honeypota i dwóch wtyczek logowania. WooCommerce i motyw nadrzędny wymagają powtórzenia testów koszyka po zmianie. Narzędzia importu, budowy motywów i dziennik poczty wymagają przeglądu przydatności. Nieaktywne komponenty do przeglądu przed usunięciem. Zachowano wcześniejsze prace.

Plan 3-2-1: opiekun projektu codziennie eksportuje bazę i pliki do prywatnego katalogu (7 dni), co tydzień na szyfrowany nośnik (4 tygodnie), a po każdym eksporcie do prywatnego magazynu poza serwerem (30 dni). Raz na miesiąc próba odtworzenia. Docelowe RPO 24 h. Wykonano kopie w Codespace i test opisany w raporcie. Pozostałe lokalizacje są planem. Nie publikować kopii SQL, logów, sekretów i danych klientów.

## Użycie AI

OpenAI Codex przygotował konfigurację, opisy, wizualizacje produktów wygenerowane w OpenAI ImageGen, testy i dokumentację. Autor projektu wybrał WooCommerce. Nie zadeklarowano ręcznych korekt studenta. Przed oddaniem należy wpisać faktycznie dokonane zmiany. Każda wizualizacja ma podpis AI i opis alternatywny. Plik prompty.txt zawiera polecenia dla sześciu plików PNG. To wizualizacje, a nie fotografie rzeczywistego sprzętu. Plik grafiki.php dokumentuje poprzednią wersję z rysunkami GD. Aktualne obrazy przypisuje zdjecia.php.

## Wygląd sklepu

Paleta z tabeli G1 raportu MP1 i motywu mojafirma to #702082 (marka), #007B8C (akcje), #1A1A1A (tekst) oraz #FFFFFF (tło). Zrzuty desktop.png, mobile.png i produkt.png pokazują aktualny wygląd. Zrzuty zamówień 230 i 231 wykonano przed odświeżeniem grafiki. Sprawdzono szerokości 1440 i 390 px, trzy kategorie po dwa produkty i dodanie gogli do koszyka mobilnego.


## Strona główna

Strona główna zawiera zestaw Start 75, trzy kategorie i trzy polecane produkty. Podpisy AI umieszczono przy wizualizacjach. Zrzuty strona-glowna-desktop.png i strona-glowna-mobile.png przedstawiają układ po aktualizacji.

## Przywrócone wymagania L02–L03

Przywrócono opinie Kamila, Dawida i Tomka jako edytowalne bloki Cytat. Strona główna ma jeden H1, trzy kategorie i trzy polecane produkty. Formularz CF7 ma odnośnik do aktualnej polityki prywatności, etykiety, autocomplete i wymagane potwierdzenie. Pliki dostepnosc-przed.txt i dostepnosc-po.txt zawierają wyniki axe-core. Weryfikacja obejmuje klawiaturę, szerokość 375 px i błędy pustych pól. Nie przetestowano dostarczenia wiadomości. Wcześniejsze zrzuty koszyka służą jako dowody zamówień.

## Uzupełnienie MP3

Zachowano projekt autora z MP1 i MP2 oraz aktualny wygląd. Port sklepu 8080 pozostaje prywatny. Przed zmianami wykonano kopię bazy, projektu i konfiguracji z 20.12.2026 09:47 UTC. Kopia jest w prywatnym katalogu Codespace i na komputerze autora. Archiwa z bazą i konfiguracją nie należą do paczki do oddania.

- **L06.** WooCommerce, 6 produktów, 3 kategorie, 4 warianty, stawki 23/8/5%, kurier 15,99 zł i bezpłatny odbiór. Zamówienia 230 i 231 potwierdzają oba warianty dostawy. W teście kuponu PILOT10 gogle za 399 zł otrzymały rabat 39,90 zł. Cena produktu po rabacie wynosi 359,10 zł. Nie potwierdzono historii ceny Start 75 z 30 dni.
- **L07.** WordPress zaktualizowano do 7.1.5, klucze i sole zmieniono w 8 definicjach, a nieaktywne Akismet i Hello Dolly odłożono poza instalację. Zachowano motyw blokowy i motyw potomny z MP2. Z kopii uruchomiono odrębne WordPress i MariaDB. Odtworzono stronę główną, sklep oraz oba zamówienia. Czas do weryfikacji wyniósł 38 s. Dwie kopie są wykonane. Trzecia kopia poza tymi lokalizacjami i harmonogram retencji pozostają w planie 3-2-1. Two Factor i limit prób są dostępne, a sparowania TOTP i testu faktycznej blokady nie potwierdzono.
- **L08.** Pasywny ZAP objął po jednym zwykłym odczycie strony głównej, sklepu i kontaktu. Pliki zap-pasywny-przed.json i zap-pasywny.json pozwalają porównać wyniki. Zniknęły dwa alerty o publicznej wersji Apache po ustawieniu ServerTokens Prod. Ukrycie numeru nie jest poprawką pakietu. Raport odnotowuje aktualny numer pakietu Debiana, a alertów wersji nie potwierdzono jako podatności. ZAP nadal wskazuje CSP w trybie raportowania i brak rozpoznanego tokenu w publicznym formularzu. Ocena formularza pozostaje otwarta. Zweryfikowano certyfikat bramy TLS i nagłówek HSTS na odpowiedzi Apache za proxy. Właściciel zamówienia ma uprawnienie view_order, a drugi klient nie. Jest to test reguły w WordPressie.
- **Prywatność.** Po wyłączeniu WooCommerce Order Attribution świeża przeglądarka nie otrzymała cookies na czterech sprawdzonych stronach. Dopiero dodanie produktu zakłada cookies sesji i koszyka. WP-CLI potwierdził obecność procedur eksportu i kasowania danych. Nie uruchomiono procesu kasowania.
- **Formularz.** Potwierdzono wysłanie formularza i odbiór w lokalnym Mailpit. Dowód znajduje się w poczta-test.txt. Nie skonfigurowano dostarczania do zewnętrznej skrzynki. Lokalny test i log wystarczają do weryfikacji.

Źródła techniczne są w dokumentacji [pasywnego ZAP](https://www.zaproxy.org/docs/desktop/addons/passive-scanner/job-pscanwait/) i [Mailpit](https://mailpit.axllent.org/docs/api-v1/).
