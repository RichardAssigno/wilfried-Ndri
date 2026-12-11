<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Modele;
use App\Models\ModeleImage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = collect([
            ['libelle' => 'Homme', 'slug' => 'homme'], ['libelle' => 'Femme', 'slug' => 'femme'],
            ['libelle' => 'Couple', 'slug' => 'couple'], ['libelle' => 'Mariage', 'slug' => 'mariage'],
            ['libelle' => 'Cérémonie', 'slug' => 'ceremonie'], ['libelle' => 'Tenue traditionnelle', 'slug' => 'traditionnelle'],
            ['libelle' => 'Collection spéciale', 'slug' => 'collection-speciale'],
        ])->mapWithKeys(fn ($item) => [$item['slug'] => Category::firstOrCreate(['slug' => $item['slug']], $item)]);

        $items = [
            ['femme','Aurêa','aurea','Une silhouette sculpturale où l’ivoire rencontre l’or dans un jeu de plis architecturaux.','/images/instagram/resonance-urbaine.webp',285000,'3 à 4 semaines','Bazin riche, soie, broderies dorées'],
            ['couple','Alliance','alliance','Deux silhouettes pensées comme une seule histoire, entre noir profond et terre brûlée.','/images/instagram/vitraux-collection.webp',425000,'4 à 5 semaines','Laine froide, coton tissé, passementerie'],
            ['mariage','Céleste','celeste','Une robe de mariée contemporaine à la construction pure et au mouvement majestueux.','/images/instagram/vitraux-piece-maitresse.webp',null,'6 à 8 semaines','Mikado de soie, tulle, perles'],
            ['homme','Héritage','heritage','Une veste longue de cérémonie, précise et intemporelle, soulignée de détails graphiques.','/images/instagram/la-fin-du-monde.jpg',225000,'3 à 4 semaines','Laine froide, coton tissé artisanal'],
            ['ceremonie','Éclat d’Abidjan','eclat-abidjan','Une tenue de soirée lumineuse, taillée pour les instants qui comptent.','/images/instagram/resonance-urbaine.webp',320000,'4 semaines','Bazin, soie sauvage, perles'],
            ['collection-speciale','Nocturne 26','nocturne-26','Pièce manifeste de la collection 2026 : lignes franches, matière et présence.','/images/instagram/vitraux-collection.webp',null,'5 à 6 semaines','Velours, coton tissé, fil métallisé'],
        ];

        foreach ($items as [$cat,$nom,$slug,$description,$image,$prix,$delai,$matieres]) {
            $modele = Modele::updateOrCreate(['slug' => $slug], ['categories_id' => $categories[$cat]->id, 'nom' => $nom, 'slug' => $slug,
                'description' => $description, 'image_principale' => $image, 'prix' => $prix, 'delai_confection' => $delai, 'matieres' => $matieres]);
            ModeleImage::updateOrCreate(['modeles_id' => $modele->id], ['image' => $image]);
        }

        $officialPhotos = [
            'aurea' => ['nom' => 'Résonance Urbaine', 'category' => 'collection-speciale', 'image' => '/images/instagram/resonance-urbaine.webp', 'description' => 'Collection capsule de prêt-à-porter inspirée du mouvement, des lignes et de l’énergie d’Abidjan.'],
            'alliance' => ['nom' => 'Collection Vitraux', 'category' => 'collection-speciale', 'image' => '/images/instagram/vitraux-collection.webp', 'description' => 'Une collection graphique et colorée où la géométrie devient une signature de style.'],
            'celeste' => ['nom' => 'Pièce maîtresse Vitraux', 'category' => 'femme', 'image' => '/images/instagram/vitraux-piece-maitresse.webp', 'description' => 'La pièce manifeste de Vitraux, entre couleur, construction géométrique et allure avant-gardiste.'],
            'heritage' => ['nom' => 'La Fin du Monde', 'category' => 'collection-speciale', 'image' => '/images/instagram/la-fin-du-monde.jpg', 'description' => 'Une vision éditoriale puissante : quand le ciel s’assombrit, le style s’élève.'],
            'eclat-abidjan' => ['nom' => 'Charismatique', 'category' => 'homme', 'image' => '/images/instagram/charismatique.jpg', 'description' => 'Une silhouette masculine forte et théâtrale, pensée pour imposer sa présence.'],
            'nocturne-26' => ['nom' => 'Pantalon SIM', 'category' => 'homme', 'image' => '/images/instagram/pantalon-sim.webp', 'description' => 'Pièce maîtresse de Résonance Urbaine : volume architectural, denim bleu nuit et détails upcyclés.'],
        ];

        foreach ($officialPhotos as $slug => $data) {
            $modele = Modele::where('slug', $slug)->firstOrFail();
            $modele->update(['nom' => $data['nom'], 'categories_id' => $categories[$data['category']]->id, 'image_principale' => $data['image'], 'description' => $data['description']]);
            ModeleImage::updateOrCreate(['modeles_id' => $modele->id], ['image' => $data['image']]);
        }

        $this->call([AdminUserSeeder::class, TestimonialSeeder::class, SettingSeeder::class, AboutSectionSeeder::class, AwardSeeder::class, InitialStylisteSeeder::class, InitialHeaderMediaSeeder::class]);
    }
}
