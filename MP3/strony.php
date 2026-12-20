<?php
defined('ABSPATH')||exit;
$pages=[
 'regulamin-sky'=>['Regulamin sklepu','SkyTech FPV • sklep ćwiczeniowy. Kontakt: sklep@example.invalid. Używaj tylko fikcyjnych danych. Zamówienia nie tworzą zobowiązań, nie pobieramy pieniędzy i nie wysyłamy produktów. Ceny zawierają VAT i są podane w PLN. Po zalogowaniu wybierz produkt i ewentualny wariant, sprawdź koszyk, adres oraz koszt dostawy. Kurier kosztuje 15,99 zł, odbiór osobisty jest bezpłatny. Symulowana płatność następuje przy odbiorze. Potwierdzenie pojawi się na ekranie. Reklamację możesz zasymulować, podając numer zamówienia, opis niezgodności i oczekiwane rozwiązanie.'],
 'zwroty-sky'=>['Prawo odstąpienia od umowy','W tym modelu konsument może odstąpić od umowy bez podawania przyczyny w ciągu 14 dni od otrzymania towaru. Oświadczenie należy wysłać do SkyTech FPV przed upływem terminu. Towar należy odesłać na własny koszt w ciągu 14 dni od odstąpienia. Sprzedawca zwraca płatności wraz z kosztem najtańszej zwykłej dostawy do 14 dni od oświadczenia. Może poczekać na zwrot rzeczy lub dowód odesłania, zależnie od tego, co nastąpi wcześniej.</p><h2>Wzór formularza</h2><p>Do SkyTech FPV, sklep@example.invalid. Informuję o odstąpieniu od umowy dotyczącej … Numer zamówienia … Data zakupu i odbioru … Imię, nazwisko i adres … Data … Podpis (na papierze) … Nie wysyłaj prawdziwych danych.'],
 'prywatnosc-sky'=>['Prywatność w sklepie','Administratorem modelowym jest SkyTech FPV, kontakt: sklep@example.invalid. Dane fikcyjne (login, imię, adres, telefon, e-mail, pozycje zamówienia) służą wyłącznie symulacji konta i realizacji umowy (model art. 6 ust. 1 lit. b RODO). Środowisko działa w GitHub Codespaces. Kurier i operator płatności nie otrzymują zamówień. Plan usunięcia danych testowych: 30 dni po ocenie projektu. Sesja i koszyk wykorzystują niezbędne cookies. Sklep nie wymaga zgody marketingowej. W modelu można zgłosić dostęp, sprostowanie, ograniczenie, przeniesienie lub usunięcie danych oraz skargę do Prezesa UODO. Bez wymaganych pól nie można przeprowadzić symulacji.']
];
foreach($pages as $slug=>[$title,$body]){
 $id=wp_insert_post(['ID'=>get_page_by_path($slug)->ID??0,'post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title,'post_content'=>'<p><strong>Wersja edukacyjna • treść opracowana z pomocą AI</strong></p><p>'.$body.'</p>']);
 $ids[]=$id;
}
update_option('woocommerce_terms_page_id',$ids[0]);update_option('wp_page_for_privacy_policy',$ids[2]);
update_option('woocommerce_checkout_privacy_policy_text','Dane fikcyjne wykorzystujemy do symulacji zamówienia. [privacy_policy]');
foreach([200=>'Koszyk',201=>'Zamówienie',202=>'Moje konto'] as $id=>$title) wp_update_post(['ID'=>$id,'post_title'=>$title]);
$p=wc_get_product(wc_get_product_id_by_sku('SKY-START'));$p->set_sale_price(749);$p->set_date_on_sale_to(time()+14*DAY_IN_SECONDS);$p->save();

