import { ArrowUpRight, Camera } from 'lucide-react';
import { Link } from 'react-router-dom';
import { sophisConfig } from '../config';
export default function Footer(){return <footer className="footer"><div className="footer-main container">
  <div><div className="brand brand-light"><span>SOPHIS</span><small>OFFICIEL</small></div><p>L’élégance sur mesure, entre créativité<br/>et identité africaine.</p></div>
  <div><span className="footer-label">Explorer</span><Link to="/a-propos">La maison</Link><Link to="/collections">Les créations</Link><Link to="/commande">Commander</Link></div>
  <div><span className="footer-label">Nous suivre</span><a href={sophisConfig.instagram} target="_blank" rel="noreferrer">Instagram <Camera size={14}/></a><a href={sophisConfig.zaady} target="_blank" rel="noreferrer">Zaady Fashion Day <ArrowUpRight size={14}/></a></div>
</div><div className="footer-bottom container"><span>© 2026 SOPHIS Officiel</span><span>Abidjan · Côte d’Ivoire</span></div></footer>}
