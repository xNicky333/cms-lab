<?php
/* Plugin Name: SkyTech FPV • laboratorium MP3 */
defined('ABSPATH') || exit;
remove_action('wp_head','wp_generator');
add_filter('the_generator','__return_empty_string');
add_filter('login_errors',fn()=>'Nieprawidłowe dane logowania.');
add_filter('xmlrpc_enabled','__return_false');
add_action('after_setup_theme',function(){add_theme_support('woocommerce');},30);
function sky_links(){
 return '<nav class="sky-links" aria-label="Dokumenty sklepu"><a href="'.esc_url(home_url('/regulamin-sky/')).'">Regulamin</a> · <a href="'.esc_url(home_url('/prywatnosc-sky/')).'">Prywatność</a> · <a href="'.esc_url(home_url('/zwroty-sky/')).'">Odstąpienie i formularz</a></nav>';
}
add_filter('the_content',function($html){return function_exists("is_checkout")&&is_checkout()&&in_the_loop()&&is_main_query()?sky_links().$html:$html;});
add_action('wp_footer',function(){echo '<div class="sky-end">SkyTech FPV · <a href="'.esc_url(home_url('/kontakt/')).'">Kontakt</a>'.sky_links().'</div>';});
add_action('wp_body_open',function(){
 if(!function_exists('WC'))return;
 echo '<nav aria-label="Zakupy" class="sky-bar">';
 foreach(['shop'=>'Sklep FPV','myaccount'=>'Moje konto','cart'=>'Koszyk'] as $key=>$label)echo '<a href="'.esc_url(wc_get_page_permalink($key)).'">'.$label.'</a>';echo '</nav>';
});
add_filter('loop_shop_columns',fn()=>3,99);
add_action('wp',function(){
 if(!function_exists('is_shop')||!(is_shop()||is_product_category()))return;
 remove_action('woocommerce_before_main_content','woocommerce_breadcrumb',20);
 remove_action('woocommerce_archive_description','woocommerce_product_archive_description',10);
 add_filter('woocommerce_show_page_title','__return_false');
 add_action('woocommerce_before_main_content',function(){
 $url=wc_get_page_permalink('shop');
 echo '<section class="sky-hero"><div><small>SKYTECH FPV</small><h1>'.(is_shop()?'Sklep FPV':esc_html(single_term_title('',false))).'</h1><p>Od pierwszego lotu po własną konstrukcję.</p></div><div class="sky-offer"><b>−10% z kodem PILOT10</b><br>Na gogle i kontrolery · raz na klienta</div></section>';
 echo '<nav class="sky-cats" aria-label="Kategorie produktów"><a '.(is_shop()?'aria-current="page"':'').' href="'.esc_url($url).'">Wszystkie</a>';
 foreach(get_terms(['taxonomy'=>'product_cat','hide_empty'=>true,'orderby'=>'id']) as $t)echo '<a '.(is_product_category($t->term_id)?'aria-current="page"':'').' href="'.esc_url(get_term_link($t)).'">'.esc_html($t->name).'</a>';
 echo '</nav>';
 },25);
});
function sky_ai_label(){
 global $product;
 if($product && $product->get_meta('_sky_ai_photo'))echo '<span class="sky-ai">Wizualizacja wygenerowana przez AI</span>';
}
add_action('woocommerce_before_shop_loop_item_title','sky_ai_label',15);
add_action('woocommerce_single_product_summary','sky_ai_label',4);
add_shortcode('skytech_home', function () {
    if (!function_exists('WC')) {
        return '';
    }
    $categories = [
        ['drony-fpv-i-zestawy', 'Drony i zestawy', 'Mikrodrony i zestawy na pierwszy lot.', 'SKY-START'],
        ['czesci-i-komponenty', 'Części i komponenty', 'Ramy i materiały do własnych konstrukcji.', 'SKY-FRAME'],
        ['gogle-i-kontrolery', 'Gogle i kontrolery', 'Podgląd z kamery i sterowanie dronem.', 'SKY-VIEW'],
    ];
    ob_start();
    ?>
        <section class="sky-home-section" aria-labelledby="sky-categories-heading">
            <h2 id="sky-categories-heading">Kategorie</h2>
            <div class="sky-home-categories">
                <?php foreach ($categories as [$slug, $title, $description, $sku]) :
                    $term = get_term_by('slug', $slug, 'product_cat');
                    $url = $term ? get_term_link($term) : $shop;
                    if (is_wp_error($url)) {
                        $url = $shop;
                    }
                    $product = wc_get_product(wc_get_product_id_by_sku($sku));
                    ?>
                    <a class="sky-home-category" href="<?php echo esc_url($url); ?>">
                        <?php if ($product) : ?>
                            <?php echo $product->get_image('medium', ['alt' => '']); ?>
                            <span class="sky-home-credit">Wizualizacja wygenerowana przez AI</span>
                        <?php endif; ?>
                        <span class="sky-home-category-copy">
                            <strong><?php echo esc_html($title); ?></strong>
                            <span><?php echo esc_html($description); ?></span>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
        <section class="sky-home-section" aria-labelledby="sky-products-heading">
            <h2 id="sky-products-heading">Polecane produkty</h2>
            <?php echo do_shortcode('[products skus="SKY-FRAME,SKY-RADIO,SKY-VIEW" columns="3" orderby="post__in"]'); ?>
        </section>
    <?php
    return ob_get_clean();
});

add_action('wp_head',function(){?><style>
:root,body{--global--color-background:#fff;--global--color-primary:#1a1a1a;--global--color-secondary:#702082;--mf-accent:#007B8C;--wp--preset--color--custom-marka:#702082;--wp--preset--color--custom-akcent:#007B8C;--wp--preset--color--custom-tekst:#1a1a1a;--wp--preset--color--custom-t-o:white;--button--color-background:#007B8C;--button--color-text:#fff}
body{background:#fff!important;color:#1a1a1a;font-family:system-ui,sans-serif}
.has-custom-marka-background-color{background-color:#702082!important}.has-custom-akcent-background-color{background-color:#007b8c!important}
.has-custom-marka-color{color:#702082!important}.has-custom-t-o-color{color:white!important}
.sky-bar,.sky-end{background:#702082;color:white;padding:10px max(5%,(100% - 1140px)/2);font:500 14px/1.6 system-ui}
.sky-bar{display:flex;align-items:center;justify-content:center;gap:22px}.sky-bar span{margin-right:auto}.sky-bar a,.sky-end a{color:white!important;text-decoration:none;font-weight:650}.sky-bar a:hover,.sky-end a:hover{text-decoration:underline}
.sky-end{text-align:center;padding-block:28px}.sky-links{text-align:center;padding:10px;font-size:15px}.sky-links a{margin:0 6px}
#masthead.site-header{max-width:min(1140px,90%);padding:16px 0;margin:0 auto;align-items:center}
#masthead .site-logo{margin:0 12px 0 0;width:auto;border:0;padding:0}
#masthead .custom-logo{width:62px;height:62px;object-fit:contain}
#masthead .site-title{font:800 19px/1.2 system-ui;letter-spacing:-.03em}#masthead .site-title a{color:#702082;text-decoration:none}
#masthead .primary-menu-container a{font:550 15px/1.5 system-ui}
body:is(.woocommerce,.woocommerce-page) #main{max-width:min(1140px,92vw);margin:auto;padding:12px 0 50px}
body.woocommerce-page #main>*,body.woocommerce-page .entry-content>*{max-width:100%;margin-inline:auto}
body.woocommerce-page .entry-header{margin-bottom:28px;padding-bottom:16px;border-bottom:1px solid #e8dfec}
body.woocommerce-page .entry-title,body.woocommerce div.product .product_title{font:780 clamp(30px,4vw,48px)/1.1 system-ui;letter-spacing:-.04em}
.sky-hero{display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap;background:#702082;color:white;padding:clamp(24px,4vw,48px);border-radius:18px;margin:0 auto 24px}
.sky-hero small{font:bold 12px system-ui;letter-spacing:.2em}.sky-hero h1{font:800 clamp(36px,5vw,62px)/1.12 system-ui;letter-spacing:-.045em;color:white;margin:6px 0 10px}.sky-hero p{font:400 17px/1.5 system-ui;margin:0}
.sky-offer{border-left:3px solid white;padding:6px 18px;font:400 15px/1.65 system-ui}.sky-offer b{font-size:20px}
.sky-cats{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:24px}.sky-cats a{font:650 15px/1.4 system-ui;color:#702082;text-decoration:none;border:1px solid #dac9df;border-radius:32px;padding:10px 18px}.sky-cats a:hover,.sky-cats a[aria-current]{background:#702082;color:white}
body .woocommerce-products-header:empty,body.woocommerce .woocommerce-products-header{display:none}
body.woocommerce .woocommerce-result-count,body.woocommerce .woocommerce-ordering select{font:500 15px/1.5 system-ui;margin:0;padding:9px 0}
body.woocommerce .woocommerce-ordering select{padding:9px 35px 9px 12px;border:1px solid #cfc6d1;border-radius:8px;max-width:100%}
body.woocommerce .woocommerce-ordering{margin-bottom:20px}
body .woocommerce ul.products,body.woocommerce ul.products{display:grid!important;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px;clear:both;width:100%;padding:0}
body ul.products::before,body ul.products::after{display:none!important}
body .woocommerce ul.products li.product,body.woocommerce ul.products li.product{width:100%!important;margin:0!important;float:none!important;background:white;display:flex;flex-direction:column;align-items:stretch;text-align:left;border:1px solid #e6deea;border-radius:16px;overflow:hidden;padding:0 0 20px;box-shadow:0 5px 16px #38134309}
body ul.products li.product a.woocommerce-loop-product__link{display:block;color:#1a1a1a;text-decoration:none;margin-bottom:auto}
body.woocommerce ul.products li.product a img,body .woocommerce ul.products li.product a img{margin:0 0 14px;width:100%;aspect-ratio:1;object-fit:cover}
.sky-ai{display:block;font:500 12px/1.5 system-ui;color:#605467;margin-bottom:10px}
body ul.products li.product .sky-ai,body ul.products li.product .woocommerce-loop-product__title,body ul.products li.product .price{margin-inline:20px!important}
body.woocommerce ul.products li.product .woocommerce-loop-product__title,body .woocommerce ul.products li.product .woocommerce-loop-product__title{font:700 21px/1.25 system-ui;letter-spacing:-.025em;padding:0;margin-block:8px}
body.woocommerce ul.products li.product .price,body .woocommerce ul.products li.product .price,body.woocommerce div.product .price{font:700 19px/1.5 system-ui;color:#702082;margin-block:10px}
body.woocommerce ul.products li.product .price del{opacity:1;color:#635c65;font-size:16px}
body.woocommerce ul.products li.product .button,body .woocommerce ul.products li.product .button,body.woocommerce-page .single_add_to_cart_button,body.woocommerce-page .wc-block-components-button:not(.is-link){background:#007b8c!important;color:white!important;border:0!important;border-radius:9px;padding:14px 18px;font:650 16px/1.25 system-ui;text-align:center;text-decoration:none}
body ul.products li.product .button{margin:12px 20px 0!important}body ul.products li.product .added_to_cart{margin:8px 20px;color:#702082}
body.woocommerce ul.products li.product .button:hover,body .woocommerce ul.products li.product .button:hover{background:#702082!important}
body.woocommerce span.onsale,body.woocommerce ul.products li.product .onsale{background:#702082;color:white;border:0;border-radius:8px;font:700 14px/1.5 system-ui;min-height:auto;min-width:auto;padding:6px 12px;top:14px;left:14px;right:auto;margin:0}
body.woocommerce div.product .woocommerce-product-gallery img{border-radius:16px}
body :focus-visible{outline:3px solid #007b8c!important;outline-offset:3px;box-shadow:0 0 0 3px white}
@media(max-width:900px){body .woocommerce ul.products,body.woocommerce ul.products{grid-template-columns:repeat(2,minmax(0,1fr))}.sky-bar span{display:none}}
@media(max-width:650px){body .woocommerce ul.products,body.woocommerce ul.products{grid-template-columns:1fr}.sky-cats{gap:6px}.sky-cats a{font-size:13px;padding:10px}.sky-hero p{font-size:15px}.sky-offer{font-size:13px;padding:0 12px}.sky-offer b{font-size:17px}#masthead .custom-logo{width:46px;height:46px}#masthead .site-title{font-size:16px}.sky-bar{gap:16px}body.woocommerce .woocommerce-ordering{float:none}body.woocommerce .woocommerce-result-count{float:none;display:block}.sky-links a{display:block}.sky-end .sky-links{font-size:0}.sky-end .sky-links a{font-size:15px}}
body #main ul.products[class] li.product{max-width:none!important;min-width:0!important;justify-self:stretch;box-sizing:border-box}
body #main .onsale{position:absolute!important;inset:12px auto auto 12px!important;display:inline-block!important;width:fit-content!important;height:fit-content!important;aspect-ratio:auto!important;line-height:1.4!important;min-height:0!important;padding:5px 12px!important;z-index:2}
body #main .sky-hero{padding-block:32px!important;margin-bottom:24px!important}
body #main .sky-hero p{margin:0!important;padding:0!important}
body #colophon.site-footer{margin:26px auto 0;padding:0}body #colophon .site-info{padding:18px 0;margin:0;border-top:1px solid #e6deea}
body #main .sky-cats{margin-top:0!important}
body #main .woocommerce-loop-product__link:focus-visible{outline-offset:-4px}
html body.woocommerce-page #page #main ul.products[class] > li.product.entry,html body #page #main .woocommerce ul.products[class] > li.product.entry{width:100%!important;max-width:100%!important;flex-basis:auto!important}
body #main .onsale:before,body #main .onsale:after{display:none!important;content:none!important}
body #main .onsale{max-height:34px!important;white-space:nowrap;overflow:hidden}

.sky-bar{justify-content:flex-end}
body.home #main:has(.sky-home){padding:12px 0 42px}
body.home #main .entry-header:has(+ .entry-content .sky-home){display:none}
body.home #main .sky-home{max-width:min(1140px,92vw);margin:0 auto}
.sky-home-hero{display:grid;grid-template-columns:1.12fr .88fr;align-items:center;gap:clamp(22px,4vw,58px);background:#702082;color:#fff;border-radius:20px;padding:clamp(24px,4vw,50px)}
.sky-home-intro h1{font:800 clamp(36px,4.15vw,62px)/1.07 system-ui;letter-spacing:-.05em;color:#fff;margin:0}
.sky-home-intro p{font:400 17px/1.6 system-ui;max-width:38ch;margin:18px 0 26px;color:#fff}
.sky-home-actions{display:flex;align-items:center;flex-wrap:wrap;gap:14px}
.sky-home-actions a{font:650 15px/1.4 system-ui;padding:13px 15px;border-radius:8px;color:#fff!important}
.sky-home-primary{background:#007b8c;border:1px solid #fff4;text-decoration:none}
.sky-home-secondary{border:1px solid #fff9;text-decoration:none}
.sky-home-actions a:hover{text-decoration:underline}
.sky-home-photo{margin:0;min-width:0}
.sky-home-photo img{width:100%;aspect-ratio:1.2;object-fit:cover;border-radius:12px;display:block}
.sky-home-photo figcaption{font:500 12px/1.4 system-ui;color:#fff;text-align:left;margin:8px 0 0}
.sky-home-section{margin-top:42px}
body.home #page #main .sky-home-section > .woocommerce{width:100%!important;max-width:none!important;margin-inline:0!important}
body.home #main .sky-home-section .woocommerce ul.products{width:100%;max-width:none;margin-inline:0}
.sky-home-section h2{font:800 clamp(26px,3vw,38px)/1.15 system-ui;letter-spacing:-.035em;margin:0 0 20px}
.sky-home-categories{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px}
.sky-home-category{display:flex;flex-direction:column;text-decoration:none;color:#1a1a1a!important;border:1px solid #e6deea;border-radius:14px;overflow:hidden;background:#fff}
.sky-home-category img{display:block;width:100%;height:auto;aspect-ratio:2.05;object-fit:cover;object-position:center}
.sky-home-credit{padding:9px 16px 0;color:#605467;font:500 12px/1.4 system-ui}
.sky-home-category-copy{display:grid;gap:6px;padding:10px 16px 16px;font:400 15px/1.5 system-ui}
.sky-home-category-copy strong{font:750 19px/1.35 system-ui;color:#702082}
.sky-home-category:hover strong{text-decoration:underline}
@media(max-width:820px){.sky-home-hero{grid-template-columns:1fr}.sky-home-photo img{max-height:390px}.sky-home-categories{gap:12px}}
@media(max-width:650px){.sky-bar{justify-content:center}.sky-home-categories{grid-template-columns:1fr}.sky-home-hero{padding:22px}.sky-home-intro p{font-size:16px}.sky-home-section{margin-top:32px}.sky-home-photo img{aspect-ratio:1.15}}

body.home #page #main .entry-content > .sky-home.wp-block-group{width:min(1140px,92vw)!important;max-width:none!important;margin-inline:auto!important}
.sky-home > .wp-block-group__inner-container,.sky-home-hero > .wp-block-group__inner-container{display:contents!important}
body.home #page #main .sky-home :is(.sky-home-hero,.sky-home-section){width:100%!important;max-width:none!important}
body.home #page #main .sky-home-hero .sky-home-intro,body.home #page #main .sky-home-hero .sky-home-photo{width:100%!important;max-width:none!important}
body.home #page #main .sky-reviews .wp-block-columns{max-width:none!important}
.sky-home-hero > *, .sky-home-hero > .wp-block-group__inner-container > *{max-width:none!important}
.sky-home-hero .sky-home-actions .wp-block-button__link{background:#007b8c!important;color:white!important}
.sky-home .sky-home-hero .sky-home-photo{margin:0}
.sky-reviews.wp-block-group{padding:24px;border:1px solid #e6deea;border-radius:16px;background:#faf6fb;color:#1a1a1a}
.sky-reviews .wp-block-columns{margin:0;gap:20px}
.sky-reviews .wp-block-quote{font-size:16px;line-height:1.55;border-left:3px solid #702082;padding:0 12px;margin:0}
.sky-reviews .wp-block-quote p{margin:0 0 8px}
.sky-reviews cite{font-weight:700;color:#702082}
.wpcf7 form input:not([type=checkbox]),.wpcf7 form textarea{max-width:100%;margin-top:5px}
.wpcf7 form input[type=submit]{background:#007b8c;color:white;border:0;border-radius:8px;min-height:44px}
.wpcf7 .wpcf7-not-valid-tip{color:#a01335}
</style><?php });
