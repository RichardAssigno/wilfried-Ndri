<?php
namespace Database\Seeders;
use App\Models\Setting;
use Illuminate\Database\Seeder;
class SettingSeeder extends Seeder { public function run(): void { $items=[
    'site_name'=>['SOPHIS Officiel','text'], 'slogan'=>['L’élégance sur mesure, entre créativité et identité africaine','text'],
    'short_description'=>['Des silhouettes sur mesure où l’héritage africain rencontre l’audace contemporaine.','textarea'],
    'whatsapp'=>['2250700000000','text'], 'contact_email'=>['contact@sophisofficiel.ci','email'], 'address'=>['Abidjan, Côte d’Ivoire','text'],
    'instagram'=>['https://www.instagram.com/sophisofficiel','url'], 'zaady_instagram'=>['https://www.instagram.com/zaadyfashionday','url'],
    'about_text'=>['SOPHIS Officiel imagine une mode qui parle avant les mots, entre précision du modélisme, richesse des matières et vision ivoirienne du style.','textarea'],
    'victory_text'=>['Une victoire qui célèbre une vision : faire rayonner le savoir-faire ivoirien avec une mode exigeante, libre et tournée vers demain.','textarea'],
    'hero_image'=>['/images/instagram/la-fin-du-monde.jpg','image'], 'logo'=>[null,'image'], 'favicon'=>[null,'image'],
]; foreach($items as $key=>[$value,$type]) Setting::updateOrCreate(['key'=>$key],['value'=>$value,'type'=>$type]); } }
