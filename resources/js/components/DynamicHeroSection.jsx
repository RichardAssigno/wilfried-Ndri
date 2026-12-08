import { useEffect, useRef, useState } from 'react';
import {
  ArrowDown,
  ArrowUpRight,
  Pause,
  Play,
  Volume2,
  VolumeX,
} from 'lucide-react';
import { Link } from 'react-router-dom';
import { useSiteContent } from '../SiteContentContext';

const HERO_VIDEO = '/videos/sophis-hero.mp4';

export default function DynamicHeroSection() {
  const { settings } = useSiteContent();
  const videoRef = useRef(null);
  const [isPlaying, setIsPlaying] = useState(true);
  const [isMuted, setIsMuted] = useState(true);
  const [videoUnavailable, setVideoUnavailable] = useState(false);

  useEffect(() => {
    const video = videoRef.current;

    if (!video) {
      return;
    }

    video.muted = true;
    video.play().catch(() => setIsPlaying(false));
  }, []);

  const togglePlayback = async () => {
    const video = videoRef.current;

    if (!video) {
      return;
    }

    if (video.paused) {
      try {
        await video.play();
      } catch {
        setIsPlaying(false);
      }
    } else {
      video.pause();
    }
  };

  const toggleSound = () => {
    const video = videoRef.current;

    if (!video) {
      return;
    }

    const nextMutedState = !video.muted;
    video.muted = nextMutedState;
    setIsMuted(nextMutedState);
  };

  return (
    <section className="hero">
      {videoUnavailable ? (
        <img
          className="hero-bg"
          src={settings.hero_image}
          alt={`Création ${settings.site_name}`}
        />
      ) : (
        <video
          ref={videoRef}
          className="hero-bg hero-video"
          autoPlay
          loop
          muted={isMuted}
          playsInline
          preload="metadata"
          poster={settings.hero_image}
          aria-hidden="true"
          onPlay={() => setIsPlaying(true)}
          onPause={() => setIsPlaying(false)}
          onError={() => setVideoUnavailable(true)}
        >
          <source src={HERO_VIDEO} type="video/mp4" />
        </video>
      )}

      <div className="hero-overlay" />

      <div className="hero-content container">
        <p className="eyebrow light">Styliste-modéliste · {settings.address}</p>
        <h1>
          L’élégance
          <br />
          <em>réinventée.</em>
        </h1>
        <p className="hero-lead">{settings.short_description}</p>
        <div className="hero-actions">
          <Link className="btn btn-gold" to="/collections">
            Découvrir les créations <ArrowUpRight size={17} />
          </Link>
          <Link className="btn btn-ghost" to="/commande">
            Commander un modèle
          </Link>
        </div>
      </div>

      {!videoUnavailable && (
        <div className="hero-media-controls" role="group" aria-label="Contrôles de la vidéo">
          <span className="hero-media-label">Film SOPHIS</span>
          <button
            type="button"
            className="hero-media-button"
            onClick={togglePlayback}
            aria-label={isPlaying ? 'Mettre la vidéo en pause' : 'Lire la vidéo'}
            aria-pressed={isPlaying}
            title={isPlaying ? 'Pause' : 'Lecture'}
          >
            {isPlaying ? <Pause size={17} /> : <Play size={17} />}
          </button>
          <button
            type="button"
            className="hero-media-button"
            onClick={toggleSound}
            aria-label={isMuted ? 'Activer le son' : 'Couper le son'}
            aria-pressed={!isMuted}
            title={isMuted ? 'Activer le son' : 'Couper le son'}
          >
            {isMuted ? <VolumeX size={17} /> : <Volume2 size={17} />}
          </button>
        </div>
      )}

      <a className="scroll-hint" href="#maison">
        <ArrowDown size={17} /> Défiler
      </a>
      <div className="hero-index">
        <span>Maison de création</span>
        <strong>CI · {new Date().getFullYear()}</strong>
      </div>
    </section>
  );
}
