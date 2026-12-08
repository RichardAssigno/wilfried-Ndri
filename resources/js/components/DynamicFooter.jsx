import { ArrowUpRight, Camera } from 'lucide-react';
import { Link } from 'react-router-dom';
import { useSiteContent } from '../SiteContentContext';

function FooterBrand({ settings }) {
  if (settings.logo) {
    return <img src={settings.logo} alt={settings.site_name || 'SOPHIS Officiel'} />;
  }

  return (
    <>
      <span>{(settings.site_name || 'SOPHIS').replace(/\s+Officiel$/i, '')}</span>
      <small>OFFICIEL</small>
    </>
  );
}

export default function DynamicFooter() {
  const { settings } = useSiteContent();

  return (
    <footer className="footer">
      <div className="footer-main container">
        <div>
          <Link className={`brand brand-light ${settings.logo ? 'brand-logo' : ''}`} to="/" aria-label={settings.site_name}>
            <FooterBrand settings={settings} />
          </Link>
          <p>{settings.slogan}</p>
        </div>
        <div>
          <span className="footer-label">Explorer</span>
          <Link to="/a-propos">La maison</Link>
          <Link to="/collections">Les créations</Link>
          <Link to="/commande">Commander</Link>
        </div>
        <div>
          <span className="footer-label">Nous suivre</span>
          <a href={settings.instagram} target="_blank" rel="noreferrer">Instagram <Camera size={14} /></a>
          <a href={settings.zaady_instagram} target="_blank" rel="noreferrer">Zaady Fashion Day <ArrowUpRight size={14} /></a>
        </div>
      </div>
      <div className="footer-bottom container">
        <span>© {new Date().getFullYear()} {settings.site_name}</span>
        <span>{settings.address}</span>
      </div>
    </footer>
  );
}
