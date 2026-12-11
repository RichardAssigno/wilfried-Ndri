import { useEffect, useState } from 'react';
import { ArrowUpRight, Camera, Globe, MapPin } from 'lucide-react';
import api from '../api';

const publicLink = value => typeof value === 'string' && /^https?:\/\//i.test(value);

function Portrait({ profile }) {
  const [failed, setFailed] = useState(false);
  const initials = profile.nom.trim().split(/\s+/).map(part => part[0]).slice(0, 2).join('');
  const photo = profile.photo && !failed;

  return (
    <figure className={`stylist-portrait${photo ? '' : ' stylist-portrait--monogram'}`}>
      {photo ? (
        <img src={profile.photo} alt={`Portrait de ${profile.nom}`} loading="lazy" decoding="async" onError={() => setFailed(true)} />
      ) : (
        <div className="stylist-monogram" role="img" aria-label={`Monogramme de ${profile.nom}`}>
          <span aria-hidden="true">{initials}</span>
        </div>
      )}
      <figcaption>{profile.fonction || 'Styliste-modéliste'}</figcaption>
    </figure>
  );
}

export default function StylistProfiles() {
  const [profiles, setProfiles] = useState([]);

  useEffect(() => {
    const controller = new AbortController();
    let version = 0;
    const load = async () => {
      const current = ++version;
      try {
        const { data } = await api.get('/stylistes', { signal: controller.signal });
        if (!controller.signal.aborted && current === version) setProfiles(Array.isArray(data) ? data : []);
      } catch {
        // A failed refresh keeps the last successfully loaded profiles.
      }
    };
    load();
    window.addEventListener('focus', load);
    return () => { controller.abort(); window.removeEventListener('focus', load); };
  }, []);

  if (!profiles.length) return null;

  return (
    <section className="section stylist-profiles" aria-labelledby="stylist-profiles-title">
      <div className="container">
        <div className="stylist-section-heading">
          <p className="eyebrow">Derrière les créations</p>
          <h2 id="stylist-profiles-title">{profiles.length > 1 ? 'Des personnalités, une même exigence.' : 'Une histoire, une signature.'}</h2>
        </div>
        <div className="stylist-profile-list">
          {profiles.map((profile, index) => {
            const specialties = [...new Set((profile.specialites || '').split(/\r?\n/).map(value => value.trim()).filter(Boolean))];
            const paragraphs = profile.histoire.split(/\n\s*\n/).filter(text => text.trim());
            return (
              <article className="stylist-profile" key={profile.id} aria-labelledby={`stylist-name-${profile.id}`}>
                <Portrait key={profile.photo || profile.id} profile={profile} />
                <div className="stylist-profile-copy">
                  <p className="stylist-role"><span>{String(index + 1).padStart(2, '0')}</span>{profile.fonction || 'Styliste-modéliste'}</p>
                  <h3 id={`stylist-name-${profile.id}`}>{profile.nom}</h3>
                  {profile.localisation && <p className="stylist-location"><MapPin size={15} aria-hidden="true" />{profile.localisation}</p>}
                  {profile.presentation && <p className="stylist-introduction">{profile.presentation}</p>}
                  <div className="stylist-story"><h4>Son histoire</h4>{paragraphs.map((text, paragraph) => <p key={paragraph}>{text}</p>)}</div>
                  {specialties.length > 0 && <div className="stylist-specialties"><h4>Son univers</h4><ul>{specialties.map(specialty => <li key={specialty}>{specialty}</li>)}</ul></div>}
                  {profile.citation && <blockquote className="stylist-quote">« {profile.citation} »</blockquote>}
                  {(publicLink(profile.instagram) || publicLink(profile.site_web)) && <div className="stylist-links">
                    {publicLink(profile.instagram) && <a href={profile.instagram} target="_blank" rel="noopener noreferrer"><Camera size={17} aria-hidden="true" />Instagram<ArrowUpRight size={15} aria-hidden="true" /></a>}
                    {publicLink(profile.site_web) && <a href={profile.site_web} target="_blank" rel="noopener noreferrer"><Globe size={17} aria-hidden="true" />Site web<ArrowUpRight size={15} aria-hidden="true" /></a>}
                  </div>}
                </div>
              </article>
            );
          })}
        </div>
      </div>
    </section>
  );
}
