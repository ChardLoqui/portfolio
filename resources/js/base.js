// The folder the site lives in: '' locally, '/portfolio' on GitHub Pages.
export const base = (window.__BASE__ || '').replace(/\/$/, '');

// Path to a file in /public, e.g. asset('/images/richard.jpg').
export const asset = (path) => base + path;
