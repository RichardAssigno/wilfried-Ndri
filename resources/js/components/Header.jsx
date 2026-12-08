import { Menu, X } from 'lucide-react';
import { NavLink, Link } from 'react-router-dom';
import { useEffect, useState } from 'react';

const links = [['/','Accueil'],['/a-propos','À propos'],['/collections','Collections'],['/contact','Contact']];
export default function Header() {
  const [open,setOpen] = useState(false); const [scrolled,setScrolled] = useState(false);
  useEffect(() => { const onScroll=()=>setScrolled(window.scrollY>28); onScroll(); addEventListener('scroll',onScroll); return()=>removeEventListener('scroll',onScroll); },[]);
  return <header className={`site-header ${scrolled?'is-scrolled':''}`}><div className="header-inner">
    <Link className="brand" to="/" aria-label="SOPHIS Officiel"><span>SOPHIS</span><small>OFFICIEL</small></Link>
    <nav className={open?'nav open':'nav'} aria-label="Navigation principale">{links.map(([to,label])=><NavLink key={to} to={to} onClick={()=>setOpen(false)} className={({isActive})=>isActive?'active':''}>{label}</NavLink>)}<Link className="nav-cta" to="/commande" onClick={()=>setOpen(false)}>Commander</Link></nav>
    <button className="menu-toggle" onClick={()=>setOpen(!open)} aria-label="Ouvrir le menu">{open?<X/>:<Menu/>}</button>
  </div></header>;
}
