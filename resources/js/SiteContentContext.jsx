import { createContext, useContext, useEffect, useState } from 'react';
import api from './api';

const defaults = {
  site_name: 'SOPHIS Officiel',
  slogan: 'L’élégance sur mesure, entre créativité et identité africaine',
  short_description: 'Des silhouettes sur mesure où l’héritage africain rencontre l’audace contemporaine.',
  whatsapp: '2250700000000',
  contact_email: 'contact@sophisofficiel.ci',
  address: 'Abidjan, Côte d’Ivoire',
  instagram: 'https://www.instagram.com/sophisofficiel',
  zaady_instagram: 'https://www.instagram.com/zaadyfashionday',
  about_text: 'SOPHIS Officiel imagine une mode qui parle avant les mots.',
  victory_text: 'Une victoire qui célèbre le savoir-faire ivoirien.',
  hero_image: '/images/instagram/la-fin-du-monde.jpg',
  hero_media_type: 'video',
  hero_video: '/videos/sophis-hero.mp4',
  hero_eyebrow: 'Styliste-modéliste · Abidjan, Côte d’Ivoire',
  hero_title: 'L’élégance',
  hero_title_accent: 'réinventée.',
  hero_description: 'Des silhouettes sur mesure où l’héritage africain rencontre l’audace contemporaine.',
  hero_primary_label: 'Découvrir les créations',
  hero_primary_url: '/collections',
  hero_secondary_label: 'Commander un modèle',
  hero_secondary_url: '/commande',
  hero_video_label: 'Film SOPHIS',
  hero_scroll_label: 'Défiler',
  hero_scroll_url: '#maison',
  hero_footer_label: 'Maison de création',
  hero_signature: 'CI',
  hero_show_year: '1',
  header_brand_subtitle: 'OFFICIEL',
  header_home_label: 'Accueil',
  header_home_url: '/',
  header_about_label: 'À propos',
  header_about_url: '/a-propos',
  header_collections_label: 'Collections',
  header_collections_url: '/collections',
  header_contact_label: 'Contact',
  header_contact_url: '/contact',
  header_cta_label: 'Commander',
  header_cta_url: '/commande',
  logo: null,
  favicon: '/favicon.ico',
};

const SiteContentContext = createContext({ settings: defaults, awards: [] });

export function SiteContentProvider({ children }) {
  const [settings, setSettings] = useState(defaults);
  const [awards, setAwards] = useState([]);

  useEffect(() => {
    let active = true;

    const loadContent = async () => {
      try {
        const fresh = Date.now();
        const [settingsResponse, awardsResponse] = await Promise.all([
          api.get('/settings', { params: { fresh } }),
          api.get('/awards', { params: { fresh } }),
        ]);

        if (active) {
          setSettings({ ...defaults, ...settingsResponse.data });
          setAwards(awardsResponse.data);
        }
      } catch {
        // Keep the safe defaults when the public content API is unavailable.
      }
    };

    loadContent();
    window.addEventListener('focus', loadContent);

    return () => {
      active = false;
      window.removeEventListener('focus', loadContent);
    };
  }, []);

  useEffect(() => {
    const favicon = document.querySelector('#site-favicon');

    if (favicon) {
      favicon.setAttribute('href', settings.favicon || defaults.favicon);
    }
  }, [settings.favicon]);

  return (
    <SiteContentContext.Provider value={{ settings, awards }}>
      {children}
    </SiteContentContext.Provider>
  );
}

export const useSiteContent = () => useContext(SiteContentContext);
