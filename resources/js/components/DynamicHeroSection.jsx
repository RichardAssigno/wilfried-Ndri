import { useEffect, useRef, useState } from 'react';
import {
  ArrowDown,
  ArrowUpRight,
  Pause,
  Play,
  Volume2,
  VolumeX,
} from 'lucide-react';
import StorefrontLink from './StorefrontLink';
import { useSiteContent } from '../SiteContentContext';

export default function DynamicHeroSection() {
  const { settings } = useSiteContent();
  const videoRef = useRef(null);
  const [isPlaying, setIsPlaying] = useState(true);
  const [isMuted, setIsMuted] = useState(true);
  const [videoUnavailable, setVideoUnavailable] = useState(false);
  const videoUrl = settings.hero_video;
  const isVideo = settings.hero_media_type === 'video' && Boolean(videoUrl);

  useEffect(() => {
    setVideoUnavailable(false);
    setIsMuted(true);
    setIsPlaying(true);
  }, [videoUrl, settings.hero_media_type]);

  useEffect(() => {
    const video = videoRef.current;

    if (!video) {
      return;
    }

    video.muted = true;
    video.play().catch(() => setIsPlaying(false));
  }, [videoUrl, isVideo, videoUnavailable]);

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
      {!isVideo || videoUnavailable ? (
        <img
          className="hero-bg"
          src={settings.hero_image}
          alt={`Création ${settings.site_name}`}
        />
      ) : (
        <video
          key={videoUrl}
          ref={videoRef}
          className="hero-bg hero-video"
          autoPlay
          loop
          muted={isMuted}
          playsInline
          preload="metadata"
          poster={settings.hero_image}
          src={videoUrl}
          aria-hidden="true"
          onPlay={() => setIsPlaying(true)}
          onPause={() => setIsPlaying(false)}
          onError={() => setVideoUnavailable(true)}
        />
      )}

      <div className="hero-overlay" />

      <div className="hero-content container">
        {settings.hero_eyebrow && <p className="eyebrow light">{settings.hero_eyebrow}</p>}
        <h1>
          {settings.hero_title}
          {settings.hero_title_accent && <><br /><em>{settings.hero_title_accent}</em></>}
        </h1>
        {settings.hero_description && <p className="hero-lead">{settings.hero_description}</p>}
        <div className="hero-actions">
          {settings.hero_primary_label && <StorefrontLink className="btn btn-gold" to={settings.hero_primary_url}>
            {settings.hero_primary_label} <ArrowUpRight size={17} />
          </StorefrontLink>}
          {settings.hero_secondary_label && <StorefrontLink className="btn btn-ghost" to={settings.hero_secondary_url}>
            {settings.hero_secondary_label}
          </StorefrontLink>}
        </div>
      </div>

      {isVideo && !videoUnavailable && (
        <div className="hero-media-controls" role="group" aria-label="Contrôles de la vidéo">
          {settings.hero_video_label && <span className="hero-media-label">{settings.hero_video_label}</span>}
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

      {settings.hero_scroll_label && <StorefrontLink className="scroll-hint" to={settings.hero_scroll_url}>
        <ArrowDown size={17} /> {settings.hero_scroll_label}
      </StorefrontLink>}
      <div className="hero-index">
        <span>{settings.hero_footer_label}</span>
        <strong>{[settings.hero_signature, String(settings.hero_show_year) === '1' ? new Date().getFullYear() : null].filter(Boolean).join(' · ')}</strong>
      </div>
    </section>
  );
}
