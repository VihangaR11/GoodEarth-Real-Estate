(function () {
  'use strict';
  const key = 'goodearth-theme';
  const root = document.documentElement;
  const button = document.getElementById('geThemeToggle');
  const label = document.getElementById('geThemeLabel');
  const icon = document.getElementById('geThemeIcon');
  function currentTheme() { return root.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light'; }
  function refresh() {
    const dark = currentTheme() === 'dark';
    if (button) {
      button.setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
      button.setAttribute('title', dark ? 'Switch to light mode' : 'Switch to dark mode');
      button.setAttribute('aria-pressed', String(dark));
    }
    if (label) label.textContent = dark ? 'Light mode' : 'Dark mode';
    if (icon) icon.textContent = dark ? '☀' : '☾';
  }
  if (button) button.addEventListener('click', function () {
    const next = currentTheme() === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-bs-theme', next);
    try { localStorage.setItem(key, next); } catch (_) {}
    refresh();
  });
  refresh();
})();
