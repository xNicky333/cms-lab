<?php
defined('ABSPATH')||exit;
require_once ABSPATH.'wp-admin/includes/image.php';
foreach(['START','BOOK','MAG','VIEW','FRAME','RADIO'] as $i=>$sku){
$p=wc_get_product(wc_get_product_id_by_sku("SKY-$sku"));if($p->get_image_id())continue;
$im=imagecreatetruecolor(900,900);$nav=0x102844;$blue=0x2662a3;$teal=0x11cab1;$white=0xf5fbff;
imagefill($im,0,0,0xe6eef6);
$box=fn($x,$y,$w,$h,$c)=>imagefilledrectangle($im,$x,$y,$x+$w,$y+$h,$c);
$dot=fn($x,$y,$r,$c)=>imagefilledellipse($im,$x,$y,$r,$r,$c);
$line=function($x,$y,$a,$b,$w,$c)use($im){imagesetthickness($im,$w);imageline($im,$x,$y,$a,$b,$c);};
for($x=50;$x<900;$x+=50)for($y=50;$y<900;$y+=50)$dot($x,$y,4,0xc0d2df);
if($i==1||$i==2){$box(245,165,430,580,$nav);$box(236,156,430,580,$white);$box(225,145,430,580,$i==1?$blue:$teal);$box(225,145,24,580,$nav);
foreach([195,225,255] as $y)$box(290,$y,570-$y,15,$white);$box(290,655,155,15,$white);}
if(in_array($i,[0,1,2,4])){
$d=($i==1||$i==2)?85:180;
foreach([-1,1] as $a)foreach([-1,1] as $b){$x=450+$d*$a;$y=450+$d*$b;
$line(450,450,$x,$y,$d*.3,$nav);$dot($x,$y,$i==4?90:1.75*$d,$nav);$dot($x,$y,$i==4?36:1.60*$d,$white);
if($i!=4){$line($x-$d*.5,$y-$d*.35*$a,$x+$d*.5,$y+$d*.35*$a,$d*.25,$blue);$dot($x,$y,$d*.32,$teal);}}
$box(450-$d*.4,450-$d*.75,.8*$d,1.5*$d,$nav);$box(450-$d*.25,450-$d*.5,$d*.5,$d*.4,$teal);}
else{
foreach([275,625] as $x)$line($x,380,$x+($x<450?-65:65),180,24,$nav);
$box(135,320,630,265,$nav);
foreach([280,620] as $x){$dot($x,485,300,$nav);$dot($x,475,215,$blue);$dot($x,475,158,$nav);$dot($x,475,75,$teal);if($i==5){$line($x,475,$x+30,420,26,$white);$dot($x+30,420,54,$white);$box($x-74,605,148,94,$nav);}}
$box(414,350,72,16,$teal);}
$file=wp_upload_bits("sky-$sku.png",null,(function()use($im){ob_start();imagepng($im);return ob_get_clean();})());
$id=wp_insert_attachment(['post_mime_type'=>'image/png','post_title'=>$p->get_name(),'post_excerpt'=>'Ilustracja poglądowa • AI (Codex)','post_status'=>'inherit'],$file['file'],$p->get_id());
wp_update_attachment_metadata($id,wp_generate_attachment_metadata($id,$file['file']));update_post_meta($id,'_wp_attachment_image_alt',$p->get_name().' — ilustracja produktu na jasnym tle');$p->set_image_id($id);$p->save();echo "$sku $id\n";
}
