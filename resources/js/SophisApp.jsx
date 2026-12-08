import { Route, Routes, useLocation } from 'react-router-dom';
import { useEffect, useLayoutEffect } from 'react';
import Header from './components/DynamicHeader';
import Footer from './components/DynamicFooter';
import WhatsAppButton from './components/DynamicWhatsAppButton';
import Home from './pages/Home';
import About from './pages/DynamicAbout';
import Collections from './pages/Collections';
import ModelDetails from './pages/ModelDetails';
import Order from './pages/Order';
import Contact from './pages/DynamicContact';
import { SiteContentProvider } from './SiteContentContext';

function ScrollToTop() {
  const { pathname } = useLocation();

  useEffect(() => {
    window.scrollTo({ top: 0, left: 0, behavior: 'auto' });
  }, [pathname]);

  return null;
}

function RevealOnScroll() {
  const { pathname } = useLocation();

  useLayoutEffect(() => {
    const main = document.querySelector('main');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!main || reduceMotion || !('IntersectionObserver' in window)) {
      return;
    }

    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, {
      threshold: 0.12,
      rootMargin: '0px 0px -8% 0px',
    });

    const observeSections = () => {
      main.querySelectorAll(':scope > section:not(:first-child)').forEach((section) => {
        if (section.dataset.scrollRevealObserved) {
          return;
        }

        section.dataset.scrollRevealObserved = 'true';
        section.classList.add('scroll-reveal');
        observer.observe(section);
      });
    };

    observeSections();

    const mutationObserver = new MutationObserver(observeSections);
    mutationObserver.observe(main, { childList: true });

    return () => {
      mutationObserver.disconnect();
      observer.disconnect();
    };
  }, [pathname]);

  return null;
}

export default function SophisApp() {
  const { pathname } = useLocation();
  return <SiteContentProvider><ScrollToTop /><RevealOnScroll /><Header /><main key={pathname} className="page-transition">
    <Routes>
      <Route path="/" element={<Home />} /><Route path="/a-propos" element={<About />} />
      <Route path="/collections" element={<Collections />} /><Route path="/collections/:slug" element={<ModelDetails />} />
      <Route path="/commande" element={<Order />} /><Route path="/contact" element={<Contact />} />
      <Route path="*" element={<Home />} />
    </Routes>
  </main><Footer /><WhatsAppButton /></SiteContentProvider>;
}
