(() => {
  'use strict';
  const id = 76740871;
  const key = 'legal-site-metrika-consent-v1';
  const panel = document.getElementById('metrika-consent');
  const settings = document.getElementById('metrika-settings');
  if (!panel || !settings) return;
  let active = false;
  function read() { try { return localStorage.getItem(key); } catch { return null; } }
  function save(value) { try { localStorage.setItem(key, value); } catch { /* session only */ } }
  function start() {
    if (active) return;
    active = true;
    window.ym = window.ym || function () { (window.ym.a = window.ym.a || []).push(arguments); };
    window.ym.l = Date.now();
    const tag = document.createElement('script');
    tag.async = true;
    tag.src = 'https://mc.yandex.ru/metrika/tag.js?id=' + id;
    document.head.appendChild(tag);
    window.ym(id, 'init', { defer: true, webvisor: false, clickmap: false, trackLinks: false, accurateTrackBounce: false });
    window.ym(id, 'hit', location.origin + location.pathname);
  }
  function show() { panel.hidden = false; settings.hidden = true; }
  function close() { panel.hidden = true; settings.hidden = false; }
  function choose(choice) {
    save(choice);
    close();
    if (choice === 'yes') start();
    else if (active) {
      window.ym(id, 'destruct');
      location.reload();
    }
  }
  document.getElementById('metrika-yes').addEventListener('click', () => choose('yes'));
  document.getElementById('metrika-no').addEventListener('click', () => choose('no'));
  settings.addEventListener('click', show);
  const existing = read();
  if (existing === 'yes') { close(); start(); }
  else if (existing === 'no') close();
  else show();
})();
