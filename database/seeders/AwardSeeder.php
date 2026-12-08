<?php
namespace Database\Seeders;
use App\Models\Award;
use Illuminate\Database\Seeder;
class AwardSeeder extends Seeder { public function run(): void { Award::updateOrCreate(['evenement'=>'Zaady’s Fashion Day','annee'=>2026],['titre'=>'Vainqueur Zaady’s Fashion Day 2026','description'=>'Une distinction qui récompense la créativité, la précision et la vision contemporaine de SOPHIS Officiel.','statut'=>true]); } }
