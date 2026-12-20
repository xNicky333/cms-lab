1. Info o firmie
SkyTech FPV (branża: drony FPV)
Oferta: Nowoczesne drony wyścigowe FPV, części zamienne i zestawy dobierane indywidualnie pod potrzeby klienta. 
Grupa docelowa: Pasjonaci FPV, początkujący i ludzie zainteresowani dronami w każdym wieku.

2. Persony
Persona 1: 
Tomek Doświadczony pilot FPV
Cel: Złożenie wytrzymałego drona 5-calowego do lotów akrobacyjnych (freestyle) i szybki zakup zapasowych komponentów, takich jak wytrzymałe ramy, silniki i śmigła.
Problem: Frustruje go brak dostępności specyficznych części w jednym sklepie oraz brak dokładnych specyfikacji technicznych elektroniki, przez co traci czas na sprawdzanie kompatybilności.
Urządzenie: Komputer stacjonarny z dwoma monitorami, wykorzystywany do precyzyjnego dobierania części i analizy schematów lutowania.
Oczekiwana akcja: Łatwy dostęp do oferty sklepu

Persona 2: 
Kamil (Początkujący)
Cel: Zakup bezpiecznego, gotowego zestawu zaproponowanego przez sklep.
Problem: Jest całkowicie przytłoczony technicznym żargonem i boi się, że kupi sprzęt, którego nie będzie potrafił ze sobą połączyć bez pomocy serwisu.
Urządzenie: Smartfon do przeglądania ofert i czytania poradników dla początkujących.
Oczekiwana akcja: formularz kontaktowy do zadawania pytań.

3. Mapa strony:
Strona główna
Sklep
	Drony FPV i Zestawy
	Części i komponenty
	Gogle i kontrolery
O nas
Kontakt
Polityka prywatności

4. Uzasadnienie WordPress
Wybieram WordPressa zamiast platform takich jak Wix czy Shopify, ponieważ według statystyk W3Techs jest to najpopularniejszy CMS, co zapewnia mi dostęp do sprawdzonych wtyczek e-commerce niezbędnych do prowadzenia sklepu z dronami. W przeciwieństwie do zamkniętych rozwiązań SaaS, WordPress daje mi pełną kontrolę nad projektem i pozwala uniknąć wysokich opłat abonamentowych za sprzedaż asortymentu. Z kolei w porównaniu do Drupala, który jest dość skomplikowany technicznie, WordPress posiada intuicyjny panel, dzięki któremu mogę sprawnie i samodzielnie dodawać do oferty nowe części FPV oraz gotowe zestawy.

5. Jak formularz spełnia kryteria wcag2.2
3.3.8 Accessible Authentication: Formularz nie wykorzystuje testów poznawczych, takich jak przepisywanie zniekształconego tekstu z obrazka czy rozwiązywanie trudnych łamigłówek CAPTCHA. Wysyłanie wiadomości opiera się na standardowych polach tekstowych, a uwierzytelnienie lub zabezpieczenie przed spamem działa w tle dzięki wtyczce honeypot for contact form 7

2.5.8 Target Size: Wszystkie elementy formularza mają rozmiar przekraczający wymagane minimum 24x24 piksele. Ułatwia to wygodne kliknięcie palcem na urządzeniach mobilnych lub myszką.

6. Wykaz źródeł i licencji materiałów

Platforma i oprogramowanie: WordPress, licencja: GPLv2+

Typografia (Fonty): Rodzina czcionek Roboto, źródło: Google Fonts. Licencja: OFL

Grafiki (Logo): Znak graficzny marki SkyTech FPV został wygenerowany za pomocą sztucznej inteligencji (Gemini).

Formularz: wtyczka contact form 7 + Honeypot fot contact form 7

Motyw: Twenty Twenty-Five

Środowisko Github Codespaces


7. Użycie AI
Narzędzie: Gemini
Do czego zostało użyte:

Główny zamysł firmy

Opisanie person

Pomoc przy redagowaniu readme

Generowanie grafik: Wygenerowanie głównego logo SkyTech FPV.

Konfiguracja środowiska: Poprawienie kodu docker-compose.yml do poprawnej adresacji portów.

Generowanie treści: Przygotowaniu szablonu Polityki Prywatności dostosowanego do wymogów RODO oraz wygenerowanie przykładowych opinii klientów.



7.2. Użycie AI MP2
wypisanie do readme hierarchi szablonów
Dobór stylów bloków i kontrastu tak żeby spełniały normy wcag 2.2 
pomoc w kodowaniu:
Uzupełnienie kodu o osłony `defined( 'ABSPATH' )`, funkcje escapujące (`esc_html()`, `esc_url()`, `esc_attr__()`) oraz rejestrację domeny tekstowej `mf-child` z prefiksem funkcji `mf_`.
naprawa błędów składniowych w przykładach z instrukcji laboratoryjnej, m.in. brakującej konkatenacji zmiennych w filtrze `the_content`


co poprawiłem?
Skróciłem opinię 
Poprawiłem opisy person
Naniosłem poprawki w zamyśle fimry
Napisałem politykę prywatności zgodnie z szablonem zaproponowanym przez Gemini

7. G2 Szablony i hierarchia.

Strona główna / lista wpisów (/): templates/index.html
Pojedynczy wpis (np. /informacje-dla-poczatkujacych/): templates/single.html
Pojedyncza strona (np. /kontakt/, /polityka-prywatnosci/): templates/page.html
Archiwum (np. /category/...): templates/archive.html
Błąd 404 (np. /nieistniejaca-strona): templates/404.html

## Użycie AI w SkyTech FPV

Sześć wizualizacji produktów wygenerowano w OpenAI ImageGen. Każda ma widoczny podpis na stronie głównej, w katalogu i na karcie produktu, w zależności od miejsca wyświetlenia. Opisy alternatywne mówią, co przedstawiają zdjęcia. Polecenia i pliki źródłowe znajdują się w katalogu MP3. Codex pomógł przygotować opisy produktów i kod strony głównej. Paleta pochodzi z projektu MP1.

## Weryfikacja L01–L05

- L01. Dotychczasowy WordPress w Codespaces, opis firmy, persony oraz mapa witryny.
- L02. Statyczna strona główna z jednym H1 i CTA. Trzy oryginalne opinie przywrócono jako bloki Cytat w Kolumnach. Baner i przycisk zapisano również jako niezależny wzorzec. Aktualności mają trzy wpisy przypisane do kategorii Nowości i Poradniki. Stopka prowadzi do Kontaktu i polityki prywatności.
- L03. Paleta z MP1. Sprawdzono szerokość 375 px, fokus formularza i axe-core na stronie głównej oraz Kontakcie. Przywrócony formularz CF7 ma etykiety, autocomplete, obowiązkowe pola, ochronę honeypot i niezaznaczone potwierdzenie zapoznania się z polityką. Sprawdzono trzy komunikaty walidacji. Aby sprawdzić dostarczenie wiadomości, środowisko wymaga działającej konfiguracji poczty.
- L04. W repozytorium pozostaje motyw blokowy mojafirma z częściami nagłówka i stopki oraz szablonami index, single, page, archive i 404. Sam sklep działa na motywie potomnym z L05.
- L05. MF Child używa Twenty Twenty-One. Szablon page-o-nas.php, hooki z tłumaczeniami oraz style „Karta” i „Z cieniem” pozostają w motywie potomnym. W jego nagłówku nazwa witryny jest linkiem bez nagłówka H1. Dzięki temu strona główna ma jeden H1 w banerze.

Wyniki są w MP3/dostepnosc-przed.txt, MP3/dostepnosc-po.txt i MP3/weryfikacja-l02-l03.txt. Poza formularzem zakres nie obejmował zadań rozszerzonych L01–L05 ani zadań Trend.

## Uzupełnienie MP3

Zachowano projekt autora z MP1 i MP2 oraz aktualny wygląd. Port sklepu 8080 pozostaje prywatny. Przed zmianami wykonano kopię bazy, projektu i konfiguracji z 20.12.2026 09:47 UTC. Kopia jest w prywatnym katalogu Codespace i na komputerze autora. Archiwa z bazą i konfiguracją nie należą do paczki do oddania.

- **L06.** WooCommerce, 6 produktów, 3 kategorie, 4 warianty, stawki 23/8/5%, kurier 15,99 zł i bezpłatny odbiór. Zamówienia 230 i 231 potwierdzają oba warianty dostawy. W teście kuponu PILOT10 gogle za 399 zł otrzymały rabat 39,90 zł. Cena produktu po rabacie wynosi 359,10 zł. Nie potwierdzono historii ceny Start 75 z 30 dni.
- **L07.** WordPress zaktualizowano do 7.1.5, klucze i sole zmieniono w 8 definicjach, a nieaktywne Akismet i Hello Dolly odłożono poza instalację. Zachowano motyw blokowy i motyw potomny z MP2. Z kopii uruchomiono odrębne WordPress i MariaDB. Odtworzono stronę główną, sklep oraz oba zamówienia. Czas do weryfikacji wyniósł 38 s. Dwie kopie są wykonane. Trzecia kopia poza tymi lokalizacjami i harmonogram retencji pozostają w planie 3-2-1. Two Factor i limit prób są dostępne, a sparowania TOTP i testu faktycznej blokady nie potwierdzono.
- **L08.** Pasywny ZAP objął po jednym zwykłym odczycie strony głównej, sklepu i kontaktu. Pliki zap-pasywny-przed.json i zap-pasywny.json pozwalają porównać wyniki. Zniknęły dwa alerty o publicznej wersji Apache po ustawieniu ServerTokens Prod. Ukrycie numeru nie jest poprawką pakietu. Raport odnotowuje aktualny numer pakietu Debiana, a alertów wersji nie potwierdzono jako podatności. ZAP nadal wskazuje CSP w trybie raportowania i brak rozpoznanego tokenu w publicznym formularzu. Ocena formularza pozostaje otwarta. Zweryfikowano certyfikat bramy TLS i nagłówek HSTS na odpowiedzi Apache za proxy. Właściciel zamówienia ma uprawnienie view_order, a drugi klient nie. Jest to test reguły w WordPressie.
- **Prywatność.** Po wyłączeniu WooCommerce Order Attribution świeża przeglądarka nie otrzymała cookies na czterech sprawdzonych stronach. Dopiero dodanie produktu zakłada cookies sesji i koszyka. WP-CLI potwierdził obecność procedur eksportu i kasowania danych. Nie uruchomiono procesu kasowania.
- **Formularz.** Potwierdzono wysłanie formularza i odbiór w lokalnym Mailpit. Dowód znajduje się w poczta-test.txt. Nie skonfigurowano dostarczania do zewnętrznej skrzynki. Lokalny test i log wystarczają do weryfikacji.

Źródła techniczne są w dokumentacji [pasywnego ZAP](https://www.zaproxy.org/docs/desktop/addons/passive-scanner/job-pscanwait/) i [Mailpit](https://mailpit.axllent.org/docs/api-v1/).
