<?php
defined('ABSPATH') || exit;
foreach(['default_country'=>'PL','currency'=>'PLN','calc_taxes'=>'yes','prices_include_tax'=>'yes','tax_display_shop'=>'incl','tax_display_cart'=>'incl','currency_pos'=>'right_space','price_decimal_sep'=>',','price_thousand_sep'=>' ','price_num_decimals'=>2,'manage_stock'=>'yes','enable_guest_checkout'=>'no','enable_myaccount_registration'=>'yes','cod_settings'=>['enabled'=>'yes','title'=>'Przy odbiorze • test','description'=>'Symulacja bez płatności i dostawy.'],'shop_page_id'=>13,'default_customer_address'=>'base','shipping_tax_class'=>'','allow_tracking'=>'no'] as $k=>$v) update_option('woocommerce_'.$k,$v);
foreach([23=>'',8=>'lab-8',5=>'lab-5'] as $rate=>$cls){
 if($cls && !in_array($cls,WC_Tax::get_tax_class_slugs())) WC_Tax::create_tax_class("LAB $rate",$cls);
 if(!WC_Tax::find_rates(['country'=>'PL','tax_class'=>$cls])) WC_Tax::_insert_tax_rate(['tax_rate_country'=>'PL','tax_rate_state'=>'','tax_rate'=>$rate,'tax_rate_name'=>"VAT $rate%",'tax_rate_priority'=>1,'tax_rate_compound'=>0,'tax_rate_shipping'=>1,'tax_rate_order'=>0,'tax_rate_class'=>$cls]);
}
if(!get_option('sky_zone')){
 $z=new WC_Shipping_Zone();$z->set_zone_name('Polska');$z->add_location('PL','country');$z->save();
 foreach(['flat_rate'=>['Kurier',13],'local_pickup'=>['Odbiór osobisty',0]] as $method=>[$title,$cost]){
 $id=$z->add_shipping_method($method);update_option("woocommerce_{$method}_{$id}_settings",compact('title','cost')+['tax_status'=>'taxable','enabled'=>'yes']);}
 update_option('sky_zone',$z->get_id());
}
foreach(['editor','shop_manager','customer'] as $role){
 $login="sky_lab_$role";
 if(!username_exists($login)) wp_insert_user(['user_login'=>$login,'user_pass'=>wp_generate_password(36),'user_email'=>$login.'@example.invalid','role'=>$role]);
}
$cats=[];
foreach([82,84,87] as $i=>$id){
 $slug=get_post_field('post_name',$id);
 $t=term_exists($slug,'product_cat')?:wp_insert_term(get_the_title($id),'product_cat',['slug'=>$slug]);
 $cats[]=(int)$t['term_id'];
 $page=get_post($id);
 if(!str_contains($page->post_content,'[products ')) wp_update_post(['ID'=>$id,'post_content'=>$page->post_content."\n".'<!-- wp:shortcode -->[products category="'.$slug.'" columns="2"]<!-- /wp:shortcode -->']);
}
$items=[
 ['START','Zestaw Start 75',0,799,'Lekki mikrodron z osłonami śmigieł, radiem i goglami analogowymi. Do pierwszych lotów w hali.'],
 ['BOOK','Podręcznik pilota FPV',0,42,'Drukowany poradnik. Od konfiguracji radia do bezpiecznego pierwszego startu.','lab-5'],
 ['MAG','Magazyn FPV • numer zimowy',1,21.60,'Drukowany kwartalnik o doborze części i serwisowaniu napędu.','lab-8'],
 ['VIEW','Gogle View 5,8 GHz',2,399,'Analogowy odbiornik z dwiema antenami. Pasuje do zestawu Start 75.'],
 ['FRAME','Rama Carbon',1,123,'Karbonowa rama do budowy drona freestyle. Wybierz rozmiar zgodny ze średnicą śmigieł.','',['4 cale','5 cali']],
 ['RADIO','Kontroler Pilot ELRS',2,246,'Radio 2,4 GHz z drążkami Halla. Wybierz kolor obudowy.','',['Grafit','Błękit']]
];
foreach($items as $i=>$row){
 [$sku,$name,$cat,$price,$desc]=$row;$sku="SKY-$sku";$variants=$row[6]??[];
 if(wc_get_product_id_by_sku($sku))continue;
 $p=$variants?new WC_Product_Variable():new WC_Product_Simple();
 $p->set_name($name);$p->set_sku($sku);$p->set_category_ids([$cats[$cat]]);$p->set_tax_class($row[5]??'');
 $p->set_short_description($desc);$p->set_description($desc.' Produkt demonstracyjny SkyTech FPV. Opis przygotowany z pomocą AI.');
 if(!$variants){$p->set_regular_price($price);$p->set_manage_stock(true);$p->set_stock_quantity(20);}
 else{$a=new WC_Product_Attribute();$a->set_name($i==4?'Rozmiar':'Kolor');$a->set_options($variants);$a->set_visible(true);$a->set_variation(true);$p->set_attributes([$a]);}
 $p->save();
 foreach($variants as $j=>$opt){$v=new WC_Product_Variation();$v->set_parent_id($p->get_id());$v->set_attributes([sanitize_title($a->get_name())=>$opt]);$v->set_sku("$sku-".($j+1));$v->set_regular_price($price+$j*12.3);$v->set_manage_stock(true);$v->set_stock_quantity(10+$j);$v->save();}
 if($variants) WC_Product_Variable::sync($p->get_id());
 echo "$sku ".$p->get_id()."\n";
}
if(!wc_get_coupon_id_by_code('PILOT10')){$c=new WC_Coupon();$c->set_code('PILOT10');$c->set_discount_type('percent');$c->set_amount(10);$c->set_usage_limit_per_user(1);$c->set_product_categories([$cats[2]]);$c->save();}
flush_rewrite_rules();

