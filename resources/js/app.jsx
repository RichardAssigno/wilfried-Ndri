import React from 'react';
import { createRoot } from 'react-dom/client';
import { BrowserRouter } from 'react-router-dom';
import SophisApp from './SophisApp';
import '../css/app.css';
import '../css/branding.css';
import '../css/hero-video.css';
import '../css/stylistes.css';

createRoot(document.getElementById('root')).render(<BrowserRouter><SophisApp /></BrowserRouter>);
