<?php
defined('ABSPATH') || exit;
require_once ABSPATH.'wp-admin/includes/image.php';
foreach(['START'=>'Mikrodron z osłonami śmigieł, kontroler i gogle','FRAME'=>'Karbonowa rama z czterema ramionami i fioletowymi wspornikami','VIEW'=>'Czarne gogle z dwiema antenami i fioletowym paskiem','RADIO'=>'Grafitowy kontroler z dwoma drążkami i anteną','BOOK'=>'Fioletowa okładka podręcznika pilota FPV','MAG'=>'Zimowa okładka magazynu FPV z dronem nad górami'] as $sku=>$alt){
 $p=wc_get_product(wc_get_product_id_by_sku("SKY-$sku"));
 if(!$p)continue;
 $id=$p->get_meta('_sky_ai_photo');
 if(!$id || !get_attached_file($id)){
 $bytes=file_get_contents(__DIR__."/$sku.png");
 if(!$bytes)throw new Exception($sku);
 $file=wp_upload_bits("sky-ai-$sku.png",null,$bytes);
 if($file['error'])throw new Exception($file['error']);
 $id=wp_insert_attachment(['post_mime_type'=>'image/png','post_title'=>$p->get_name().' • AI','post_excerpt'=>'Wizualizacja wygenerowana przez AI (OpenAI ImageGen).','post_status'=>'inherit'],$file['file'],$p->get_id(),true);
 if(is_wp_error($id))throw new Exception($id->get_error_message());
 wp_update_attachment_metadata($id,wp_generate_attachment_metadata($id,$file['file']));
 $p->update_meta_data('_sky_ai_photo',$id);
 }
 update_post_meta($id,'_wp_attachment_image_alt',$alt.' — wizualizacja AI');
 $p->set_image_id($id);$p->save();echo "$sku $id\n";
}
