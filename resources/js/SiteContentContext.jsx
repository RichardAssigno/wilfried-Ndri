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
