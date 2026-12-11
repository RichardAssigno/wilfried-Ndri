<?php

namespace App\Support;

final class StorefrontHeader
{
    public static function defaults(array $settings = []): array
    {
        return [
            'hero_media_type' => 'video',
            'hero_video' => '/videos/sophis-hero.mp4',
            'hero_image' => '/images/instagram/la-fin-du-monde.jpg',
            'hero_eyebrow' => 'Styliste-modéliste · '.($settings['address'] ?? 'Abidjan, Côte d’Ivoire'),
            'hero_title' => 'L’élégance',
            'hero_title_accent' => 'réinventée.',
            'hero_description' => $settings['short_description'] ?? 'Des silhouettes sur mesure où l’héritage africain rencontre l’audace contemporaine.',
            'hero_primary_label' => 'Découvrir les créations',
            'hero_primary_url' => '/collections',
            'hero_secondary_label' => 'Commander un modèle',
            'hero_secondary_url' => '/commande',
            'hero_video_label' => 'Film SOPHIS',
            'hero_scroll_label' => 'Défiler',
            'hero_scroll_url' => '#maison',
            'hero_footer_label' => 'Maison de création',
            'hero_signature' => 'CI',
            'hero_show_year' => '1',
            'header_brand_subtitle' => 'OFFICIEL',
            'header_home_label' => 'Accueil',
            'header_home_url' => '/',
            'header_about_label' => 'À propos',
            'header_about_url' => '/a-propos',
            'header_collections_label' => 'Collections',
            'header_collections_url' => '/collections',
            'header_contact_label' => 'Contact',
            'header_contact_url' => '/contact',
            'header_cta_label' => 'Commander',
            'header_cta_url' => '/commande',
        ];
    }

    public static function values(array $settings): array
    {
        return array_replace(self::defaults($settings), $settings);
    }
}
