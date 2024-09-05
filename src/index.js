// src/index.js
import React from 'react';
import ReactDOM from 'react-dom/client'; // Import createRoot from react-dom/client
import App from './App';

const rootElement = document.getElementById('root'); // Get the root DOM element
const root = ReactDOM.createRoot(rootElement); // Create a React root

root.render(
  <React.StrictMode>
    <App />
  </React.StrictMode>
);
