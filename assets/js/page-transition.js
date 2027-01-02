/* Page transition. Clicking a link to another page of this site grows a circle from the clicked
   point until it covers the screen, then navigates. The next page starts covered (the inline
   head script adds html.jn-pt-in) and opens from the same point once it has loaded.
   Skipped for new tabs, downloads, other sites, same-page anchors, the Elementor editor and
   reduced motion. */
(() => {
  const KEY = 'jn-pt';
  const COVER_MS = 560;
  const OPEN_MS = 700;
  const LOAD_WAIT_MS = 600;
  const MIN_HOLD_MS = 350;
  const FALLBACK_MS = 8000;
  const COVER_EASE = 'cubic-bezier(.76,0,.24,1)';
  const OPEN_EASE = 'cubic-bezier(.65,0,.35,1)';
  const FILE = /\.(pdf|zip|rar|jpe?g|png|gif|webp|svg|mp4|mov|mp3|docx?|xlsx?|pptx?|csv|txt)$/i;

  const root = document.documentElement;
  const reduce = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : { matches: false };
  const supported = !!(window.CSS && window.CSS.registerProperty) && window.self === window.top;

  const wait = ms => new Promise(resolve => setTimeout(resolve, ms));
  const far = (x, y) => Math.hypot(Math.max(x, window.innerWidth - x), Math.max(y, window.innerHeight - y)) + 2;

  let layer = null;
  let busy = false;
  let fallback = 0;
  let last = null;
  let covered = 0; // When the cover is complete, on either page.

  const getLayer = () => {
    if (!layer) {
      layer = document.createElement('div');
      layer.className = 'jn-pt';
      layer.setAttribute('aria-hidden', 'true');
      document.body.appendChild(layer);
    }
    return layer;
  };

  const setPoint = (el, x, y) => {
    el.style.setProperty('--jn-pt-x', x + 'px');
    el.style.setProperty('--jn-pt-y', y + 'px');
  };

  // The light on the logo starts halfway through the cover and keeps its rhythm on the next page.
  const setLight = el => el.style.setProperty('--jn-pt-delay', (covered - COVER_MS / 2 - Date.now()) + 'ms');

  // Animates a registered length property (--jn-pt-r or --jn-pt-h) between two values.
  const tween = (el, prop, from, to, ms, ease) => {
    el.style.transition = 'none';
    el.style.setProperty(prop, from + 'px');
    el.getBoundingClientRect();
    el.style.transition = prop + ' ' + ms + 'ms ' + ease;
    el.style.setProperty(prop, to + 'px');
    return wait(ms);
  };

  const reset = el => {
    el.className = 'jn-pt';
    el.style.transition = 'none';
    el.style.setProperty('--jn-pt-r', '0px');
    el.style.setProperty('--jn-pt-h', '0px');
    busy = false;
  };

  const loaded = () => new Promise(resolve => {
    if (document.readyState === 'complete') resolve();
    else window.addEventListener('load', resolve, { once: true });
  });

  // Opens the covered screen from (x, y).
  const open = async (x, y, holdUntil) => {
    busy = true;
    const el = getLayer();
    setPoint(el, x, y);
    el.style.transition = 'none';
    el.style.setProperty('--jn-pt-r', far(x, y) + 'px');
    setLight(el);
    el.className = 'jn-pt is-on';
    root.classList.remove('jn-pt-in');
    root.removeAttribute('data-jn-pt');
    if (holdUntil) {
      await Promise.all([
        wait(Math.max(0, holdUntil - Date.now())),
        Promise.race([loaded(), wait(LOAD_WAIT_MS)]),
      ]);
    }
    el.classList.add('is-opening');
    await tween(el, '--jn-pt-h', 0, far(x, y), OPEN_MS, OPEN_EASE);
    reset(el);
  };

  const leave = async (href, x, y) => {
    busy = true;
    last = { x, y };
    covered = Date.now() + COVER_MS;
    try {
      window.sessionStorage.setItem(KEY, JSON.stringify({ x: x / window.innerWidth, y: y / window.innerHeight, t: covered }));
    } catch (error) { /* The next page then simply appears without the opening. */ }
    const el = getLayer();
    setPoint(el, x, y);
    setLight(el);
    el.className = 'jn-pt is-on';
    await tween(el, '--jn-pt-r', 0, far(x, y), COVER_MS, COVER_EASE);
    window.location.href = href;
    // If the link turns out to be a download, the page never unloads: open it again.
    fallback = setTimeout(() => {
      try { window.sessionStorage.removeItem(KEY); } catch (error) { /* ignore */ }
      open(x, y, 0);
    }, FALLBACK_MS);
  };

  const eligible = link => {
    if (link.target && link.target !== '_self') return false;
    if (link.hasAttribute('download')) return false;
    if (link.closest('[data-no-transition], #wpadminbar')) return false;
    let url;
    try { url = new URL(link.href, window.location.href); } catch (error) { return false; }
    if (url.protocol !== 'http:' && url.protocol !== 'https:') return false;
    if (url.origin !== window.location.origin) return false;
    if (/\/wp-(admin|login)/.test(url.pathname) || FILE.test(url.pathname)) return false;
    if (url.hash && url.pathname === window.location.pathname && url.search === window.location.search) return false;
    return true;
  };

  if (!supported || reduce.matches) {
    root.classList.remove('jn-pt-in');
    return;
  }

  document.addEventListener('click', event => {
    if (busy || event.defaultPrevented || event.button !== 0) return;
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    if (reduce.matches || document.body.classList.contains('elementor-editor-active')) return;
    const link = event.target && event.target.closest ? event.target.closest('a[href]') : null;
    if (!link || !eligible(link)) return;
    event.preventDefault();
    let x = event.clientX;
    let y = event.clientY;
    if (!event.detail) { // Keyboard: start from the middle of the link.
      const box = link.getBoundingClientRect();
      x = box.left + box.width / 2;
      y = box.top + box.height / 2;
    }
    leave(link.href, x, y);
  });

  // Back/forward cache restores this page as it was left: covered.
  window.addEventListener('pageshow', event => {
    if (!event.persisted) return;
    clearTimeout(fallback);
    try { window.sessionStorage.removeItem(KEY); } catch (error) { /* ignore */ }
    if (layer && layer.classList.contains('is-on')) {
      if (last) open(last.x, last.y, 0); else reset(layer);
    }
  });

  const arrive = () => {
    if (!root.classList.contains('jn-pt-in')) return;
    // "x,y,t": the click point as fractions of the viewport and when the cover was complete.
    const [fx, fy, t] = (root.getAttribute('data-jn-pt') || '').split(',').map(Number);
    const x = (Number.isFinite(fx) ? fx : 0.5) * window.innerWidth;
    const y = (Number.isFinite(fy) ? fy : 0.5) * window.innerHeight;
    // Keep the logo on screen for a moment, even when the page loads at once.
    covered = Number.isFinite(t) && t > 0 ? t : Date.now();
    open(x, y, covered + MIN_HOLD_MS);
  };

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', arrive, { once: true });
  else arrive();
})();
