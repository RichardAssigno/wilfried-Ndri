import { Menu, X } from 'lucide-react';
import { Link, NavLink } from 'react-router-dom';
import { useEffect, useState } from 'react';
import { useSiteContent } from '../SiteContentContext';

const links = [
  ['/', 'Accueil'],
  ['/a-propos', 'À propos'],
  ['/collections', 'Collections'],
  ['/contact', 'Contact'],
];

function Brand({ settings }) {
  if (settings.logo) {
    return <img src={settings.logo} alt={settings.site_name || 'SOPHIS Officiel'} />;
  }

  const name = (settings.site_name || 'SOPHIS Officiel').replace(/\s+Officiel$/i, '');

  return (
    <>
      <span>{name}</span>
      <small>OFFICIEL</small>
    </>
  );
}

export default function DynamicHeader() {
  const { settings } = useSiteContent();
  const [open, setOpen] = useState(false);
  const [scrolled, setScrolled] = useState(false);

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
          {links.map(([to, label]) => (
            <NavLink key={to} to={to} onClick={() => setOpen(false)} className={({ isActive }) => isActive ? 'active' : ''}>
              {label}
            </NavLink>
          ))}
          <Link className="nav-cta" to="/commande" onClick={() => setOpen(false)}>Commander</Link>
        </nav>
        <button className="menu-toggle" onClick={() => setOpen(!open)} aria-label="Menu">
          {open ? <X /> : <Menu />}
        </button>
      </div>
    </header>
  );
}
