<?php
defined('ABSPATH') || exit;
$front = (int) get_option('page_on_front');
if ($front) {
    wp_update_post(['ID' => $front, 'post_content' => '<!-- wp:shortcode -->[skytech_home]<!-- /wp:shortcode -->'], true);
}
$pages = [
    'regulamin-sky' => '<h2>Ceny i zamówienia</h2><p>Ceny podajemy w złotych i zawierają VAT. W koszyku sprawdzisz produkty, warianty i łączną cenę. Zamówienia składa się po zalogowaniu.</p><h2>Dostawa i płatność</h2><p>Kurier kosztuje 15,99 zł. Odbiór osobisty jest bezpłatny. Dostępna jest płatność przy odbiorze.</p><h2>Obsługa zamówień</h2><p>W sprawie zamówienia, reklamacji lub zwrotu skorzystaj z <a href="/kontakt/">formularza kontaktowego</a>. Podaj numer zamówienia i opisz sprawę.</p>',
    'zwroty-sky' => '<h2>Odstąpienie od umowy</h2><p>Konsument może odstąpić od umowy w ciągu 14 dni od otrzymania towaru. Oświadczenie prześlij przez <a href="/kontakt/">formularz kontaktowy</a>.</p><h2>Wzór oświadczenia</h2><p>Informuję o odstąpieniu od umowy dotyczącej …<br>Numer zamówienia …<br>Data zakupu i odbioru …<br>Imię, nazwisko i adres …<br>Data …</p>',
    'prywatnosc-sky' => '<h2>Dane konta i zamówienia</h2><p>SkyTech FPV używa danych konta, danych kontaktowych, adresu dostawy i informacji o produktach do obsługi konta i zamówienia. Możesz skontaktować się w sprawie swoich danych przez <a href="/kontakt/">formularz kontaktowy</a>.</p><h2>Pliki cookies</h2><p>Sklep używa niezbędnych plików cookies do logowania, zapamiętania zawartości koszyka i obsługi zamówienia.</p>',
];
foreach ($pages as $slug => $body) {
    $page = get_page_by_path($slug);
    if ($page) {
        wp_update_post(['ID' => $page->ID, 'post_content' => $body], true);
    }
}
foreach (wc_get_products(['limit' => -1]) as $product) {
    if (!str_starts_with($product->get_sku(), 'SKY-')) {
        continue;
    }
    $description = $product->get_description();
    $updated = str_replace(' Produkt demonstracyjny SkyTech FPV. Opis przygotowany z pomocą AI.', '', $description);
    if ($updated !== $description) {
        $product->set_description($updated);
        $product->save();
    }
}
$cod = get_option('woocommerce_cod_settings', []);
$cod['title'] = 'Płatność przy odbiorze';
$cod['description'] = 'Zapłać przy dostawie lub odbiorze osobistym.';
update_option('woocommerce_cod_settings', $cod);
update_option('woocommerce_checkout_privacy_policy_text', 'Dane wykorzystujemy do obsługi zamówienia. [privacy_policy]');

