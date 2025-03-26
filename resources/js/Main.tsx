import { createRoot } from 'react-dom/client';
import React, { StrictMode } from 'react';
import App from './app.jsx';

// TODO: fix the magin of layout

createRoot(document.getElementById('root')).render(
  <StrictMode>
    <App />
  </StrictMode>
)