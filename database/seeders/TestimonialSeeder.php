<?php
namespace Database\Seeders;
use App\Models\Temoignage;
use Illuminate\Database\Seeder;
class TestimonialSeeder extends Seeder { public function run(): void { foreach ([['nom'=>'Aïcha K.','fonction'=>'Mariée, Abidjan','message'=>'Une écoute rare et une coupe qui tombe parfaitement. Je me suis sentie unique du premier essayage au grand jour.'],['nom'=>'Yann M.','fonction'=>'Entrepreneur','message'=>'SOPHIS a transformé mon idée en une tenue forte, précise, qui me ressemble vraiment.']] as $item) Temoignage::updateOrCreate(['nom'=>$item['nom']],$item); } }
