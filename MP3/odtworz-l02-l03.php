<?php
defined('ABSPATH') || exit;

function sky_restore_block($name, $attributes, $html) {
    $json = $attributes ? ' ' . serialize_block_attributes($attributes) : '';
    return "<!-- wp:$name$json -->\n$html\n<!-- /wp:$name -->";
}
function sky_restore_group($class, $inner) {
    return sky_restore_block('group', ['className' => $class], '<div class="wp-block-group ' . esc_attr($class) . '">' . $inner . '</div>');
}
function sky_restore_heading($level, $text) {
    return sky_restore_block('heading', $level === 2 ? [] : ['level' => $level], "<h$level class=\"wp-block-heading\">" . esc_html($text) . "</h$level>");
}

$front_id = (int) get_option('page_on_front');
$kit = wc_get_product(wc_get_product_id_by_sku('SKY-START'));
$media = $kit ? $kit->get_image_id() : 0;
$image_id = (int) $media;
$src = wp_get_attachment_image_url($image_id, 'large');
$alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);

$heading = sky_restore_heading(1, 'FPV zaczyna się od pierwszego lotu.');
$copy = sky_restore_block('paragraph', [], '<p>Wybierz gotowy zestaw lub zbuduj własnego drona. Znajdziesz u nas ramy, gogle i aparaturę do sterowania.</p>');
$cta = sky_restore_block('button', ['className'=>'is-style-mf-cien sky-home-primary'], '<div class="wp-block-button is-style-mf-cien sky-home-primary"><a class="wp-block-button__link wp-element-button" href="' . esc_url(wc_get_page_permalink('shop')) . '">Przejdź do sklepu</a></div>');
$buttons = sky_restore_block('buttons', ['className'=>'sky-home-actions'], '<div class="wp-block-buttons sky-home-actions">' . $cta . '</div>');
$hero = sky_restore_group('sky-home-intro', $heading . $copy . $buttons);
if ($src) {
    $hero .= sky_restore_block('image', ['id'=>$image_id,'sizeSlug'=>'large','linkDestination'=>'none','className'=>'sky-home-photo'], '<figure class="wp-block-image size-large sky-home-photo"><img src="' . esc_url($src) . '" alt="' . esc_attr($alt) . '" class="wp-image-' . $image_id . '"/><figcaption class="wp-element-caption">Wizualizacja wygenerowana przez AI</figcaption></figure>');
}
$hero = sky_restore_group('sky-home-hero', $hero);
$shortcode = sky_restore_block('shortcode', [], '[skytech_home]');
$columns = '';
foreach ([
    'Kamil' => 'Zestaw RTF przyszedł gotowy do lotu. Zero problemów na start!',
    'Dawid' => 'Air65 Racing idealnie ustawiony pod Acro. Pełna profeska.',
    'Tomek' => 'Świetne wsparcie i błyskawiczna wysyłka części. Polecam.',
] as $author => $review) {
    $paragraph = sky_restore_block('paragraph', [], '<p>' . esc_html($review) . '</p>');
    $quote = sky_restore_block('quote', [], '<blockquote class="wp-block-quote">' . $paragraph . '<cite>' . esc_html($author) . '</cite></blockquote>');
    $columns .= sky_restore_block('column', [], '<div class="wp-block-column">' . $quote . '</div>');
}
$reviews = sky_restore_group('sky-home-section sky-reviews is-style-mf-karta', sky_restore_heading(2, 'Opinie klientów') . sky_restore_block('columns', [], '<div class="wp-block-columns">' . $columns . '</div>'));
$homepage = sky_restore_group('sky-home', $hero . $shortcode . $reviews);
wp_update_post(['ID' => $front_id, 'post_content' => $homepage], true);

$news = get_category_by_slug('nowosci');
$guides = get_category_by_slug('poradniki');
foreach ([19 => $news, 21 => $news, 23 => $guides] as $post_id => $category) {
    if ($category && get_post_type($post_id) === 'post') {
        wp_set_post_categories($post_id, [$category->term_id]);
    }
}

$form_id = 100;
if (get_post_type($form_id) === 'wpcf7_contact_form') {
    $privacy = get_privacy_policy_url();
    $form = <<<FORM
<p>Wypełnij wszystkie pola.</p>
<p><label>Imię i nazwisko (wymagane)
[text* your-name autocomplete:name maxlength:100]</label></p>
<p><label>E-mail (wymagany)
[email* your-email autocomplete:email maxlength:254]</label></p>
<p><label>Wiadomość (wymagana)
[textarea* your-message maxlength:2000]</label></p>
[honeypot website-url]
<p class="sky-contact-privacy"><a href="$privacy">Polityka prywatności</a></p>
<p>[acceptance zgoda-rodo] Potwierdzam zapoznanie się z polityką prywatności (wymagane). [/acceptance]</p>
<p>[submit "Wyślij wiadomość"]</p>
FORM;
    update_post_meta($form_id, '_form', wp_slash($form));
}

