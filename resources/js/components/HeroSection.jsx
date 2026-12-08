import { ArrowDown, ArrowUpRight } from 'lucide-react';
import { Link } from 'react-router-dom';
export default function HeroSection(){return <section className="hero">
  <img className="hero-bg" src="/images/instagram/la-fin-du-monde.jpg" alt="Collection La Fin du Monde par SOPHIS Officiel"/><div className="hero-overlay" />
  <div className="hero-content container"><p className="eyebrow light">Styliste-modéliste · Abidjan</p><h1>L’élégance<br/><em>réinventée.</em></h1><p className="hero-lead">Des silhouettes sur mesure où l’héritage africain rencontre l’audace contemporaine.</p><div className="hero-actions"><Link className="btn btn-gold" to="/collections">Découvrir les créations <ArrowUpRight size={17}/></Link><Link className="btn btn-ghost" to="/commande">Commander un modèle</Link></div></div>
  <a className="scroll-hint" href="#maison"><ArrowDown size={17}/> Défiler</a><div className="hero-index"><span>Maison de création</span><strong>CI · 2026</strong></div>
</section>}
