import { Menu, X } from 'lucide-react';
import { Link, NavLink } from 'react-router-dom';
import { useEffect, useState } from 'react';
import { useSiteContent } from '../SiteContentContext';
import StorefrontLink, { safeHeaderUrl } from './StorefrontLink';

function Brand({ settings }) {
  if (settings.logo) {
    return <img src={settings.logo} alt={settings.site_name || 'SOPHIS Officiel'} />;
  }

  const name = (settings.site_name || 'SOPHIS Officiel').replace(/\s+Officiel$/i, '');

  return (
    <>
      <span>{name}</span>
      {settings.header_brand_subtitle && <small>{settings.header_brand_subtitle}</small>}
    </>
  );
}

export default function DynamicHeader() {
  const { settings } = useSiteContent();
  const [open, setOpen] = useState(false);
  const [scrolled, setScrolled] = useState(false);
  const links = ['home', 'about', 'collections', 'contact']
    .map(key => [settings[`header_${key}_url`], settings[`header_${key}_label`], key])
    .filter(([to, label]) => label && safeHeaderUrl(to));

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 28);
    onScroll();
    window.addEventListener('scroll', onScroll);

    return () => window.removeEventListener('scroll', onScroll);
  }, []);

  return (
    <header className={`site-header ${scrolled ? 'is-scrolled' : ''}`}>
      <div className="header-inner">
        <Link className={`brand ${settings.logo ? 'brand-logo' : ''}`} to="/" aria-label={settings.site_name}>
          <Brand settings={settings} />
        </Link>
        <nav className={open ? 'nav open' : 'nav'} aria-label="Navigation principale">
          {links.map(([to, label, key]) => /^\/(?!\/)/.test(to) ? (
            <NavLink key={key} to={to} onClick={() => setOpen(false)} className={({ isActive }) => isActive ? 'active' : ''}>{label}</NavLink>
          ) : <StorefrontLink key={key} to={to} onClick={() => setOpen(false)}>{label}</StorefrontLink>)}
          {settings.header_cta_label && <StorefrontLink className="nav-cta" to={settings.header_cta_url} onClick={() => setOpen(false)}>{settings.header_cta_label}</StorefrontLink>}
        </nav>
        <button className="menu-toggle" onClick={() => setOpen(!open)} aria-label="Menu">
          {open ? <X /> : <Menu />}
        </button>
      </div>
    </header>
  );
}
