<?php
namespace Database\Seeders;
use App\Models\AboutSection;
use Illuminate\Database\Seeder;
class AboutSectionSeeder extends Seeder { public function run(): void { AboutSection::updateOrCreate(['titre'=>'Notre histoire'],['contenu'=>'SOPHIS Officiel est né d’une conviction simple : un vêtement réussi ne se contente pas d’habiller. Il révèle une allure, raconte une origine et accompagne les moments qui deviennent des souvenirs.','ordre'=>1,'statut'=>true]); AboutSection::updateOrCreate(['titre'=>'Notre vision'],['contenu'=>'Faire rayonner une mode africaine libre, précise et profondément actuelle.','ordre'=>2,'statut'=>true]); } }
