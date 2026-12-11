<?php

namespace Database\Seeders;

use App\Models\Styliste;
use Illuminate\Database\Seeder;

class InitialStylisteSeeder extends Seeder
{
    public function run(): void
    {
        // Never overwrite a profile that the administrator has edited or deleted.
        if (Styliste::withTrashed()->exists()) {
            return;
        }

        Styliste::create([
            'nom' => "Wilfried N’Dri",
            'fonction' => 'Styliste-modéliste',
            'presentation' => 'Une écriture contemporaine du vêtement, nourrie par les savoir-faire textiles ivoiriens et la richesse du pagne tissé.',
            'histoire' => "Créateur ivoirien, Wilfried N’Dri inscrit son travail dans une mode contemporaine attentive aux savoir-faire textiles de Côte d’Ivoire. Son approche donne une place particulière au pagne tissé, aux matières et à la construction des silhouettes.\n\nDistingué par le premier prix lors de la deuxième édition du Zaady Fashion Day, il fait partie de cette génération qui remet le patrimoine artisanal au centre de la création.\n\nÀ travers l’univers de SOPHIS Officiel, cette recherche se prolonge dans le stylisme, le modélisme et les tenues sur mesure, avec une attention portée à l’allure et aux détails.",
            'specialites' => "Stylisme\nModélisme\nSur mesure\nTenues de cérémonie",
            'localisation' => 'Abidjan, Côte d’Ivoire',
            'instagram' => 'https://www.instagram.com/sophisofficiel/',
            'ordre' => 0,
            'statut' => true,
        ]);
    }
}
