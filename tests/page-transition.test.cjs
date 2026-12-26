const { test } = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

const source = fs.readFileSync(path.join(__dirname, '../assets/js/page-transition.js'), 'utf8');
const flush = () => new Promise(resolve => setImmediate(resolve));

function fakeElement() {
  const classes = new Set();
  const attrs = {};
  const props = {};
  return {
    classes, attrs, props,
    style: { setProperty: (key, value) => { props[key] = value; } },
    classList: { add: key => classes.add(key), remove: key => classes.delete(key), contains: key => classes.has(key) },
    get className() { return [...classes].join(' '); },
    set className(value) { classes.clear(); value.split(/\s+/).filter(Boolean).forEach(key => classes.add(key)); },
    setAttribute: (key, value) => { attrs[key] = String(value); },
    getAttribute: key => (key in attrs ? attrs[key] : null),
    removeAttribute: key => { delete attrs[key]; },
    hasAttribute: key => key in attrs,
    getBoundingClientRect: () => ({ left: 100, top: 50, width: 80, height: 20 }),
  };
}

function setup({ reduced = false, arriving = null } = {}) {
  const root = fakeElement();
  if (arriving) { root.classList.add('jn-pt-in'); root.setAttribute('data-jn-pt', arriving); }
  const layers = [];
  const handlers = {};
  const storage = {};
  const timers = [];
  const document = {
    readyState: 'complete',
    documentElement: root,
    body: { classList: { contains: () => false }, appendChild: el => layers.push(el) },
    createElement: () => fakeElement(),
    addEventListener: (type, fn) => { handlers[type] = fn; },
  };
  const location = { href: 'https://jednotka.studio/sluzby/', origin: 'https://jednotka.studio', pathname: '/sluzby/', search: '' };
  const win = {
    document, location, URL, Promise, Math, Number, JSON, Date,
    innerWidth: 1000, innerHeight: 800,
    CSS: { registerProperty() {} },
    matchMedia: () => ({ matches: reduced }),
    sessionStorage: { setItem: (k, v) => { storage[k] = v; }, getItem: k => storage[k] ?? null, removeItem: k => { delete storage[k]; } },
    addEventListener() {},
    setTimeout: (fn, ms) => { if (ms >= 5000) { timers.push(fn); return 1; } setImmediate(fn); return 1; },
    clearTimeout() {},
  };
  win.window = win; win.self = win; win.top = win;
  vm.runInNewContext(source, win);
  return { root, layers, handlers, storage, timers, location };
}

function link(href, attrs = {}) {
  const el = fakeElement();
  el.href = new URL(href, 'https://jednotka.studio/sluzby/').href;
  el.target = attrs.target || '';
  for (const [key, value] of Object.entries(attrs)) if (key !== 'target') el.setAttribute(key, value);
  el.closest = selector => (selector === 'a[href]' ? el : null);
  return el;
}

function click(env, a, extra = {}) {
  let prevented = false;
  env.handlers.click({ button: 0, clientX: 300, clientY: 200, detail: 1, target: a, defaultPrevented: false, preventDefault: () => { prevented = true; }, ...extra });
  return prevented;
}

test('a link to another page covers the screen from the click point, then navigates', async () => {
  const env = setup();
  assert.equal(click(env, link('/kontakt/')), true);
  const layer = env.layers[0];
  assert.equal(layer.props['--jn-pt-x'], '300px');
  assert.equal(layer.props['--jn-pt-y'], '200px');
  assert.ok(layer.classList.contains('is-on'));
  const saved = JSON.parse(env.storage['jn-pt']);
  assert.equal(saved.x, 0.3);
  assert.equal(saved.y, 0.25);
  await flush(); await flush();
  assert.equal(env.location.href, 'https://jednotka.studio/kontakt/');
  assert.equal(env.timers.length, 1, 'a fallback reopens the page if it never unloads');
});

test('new tabs, downloads, other sites, anchors, files and modified clicks are left alone', () => {
  const env = setup();
  const cases = [
    link('/kontakt/', { target: '_blank' }),
    link('/kontakt/', { download: '' }),
    link('https://example.com/'),
    link('mailto:info@example.com'),
    link('tel:+421900000000'),
    link('#faq'),
    link('/wp-content/uploads/cennik.pdf'),
    link('/wp-admin/'),
  ];
  for (const a of cases) assert.equal(click(env, a), false, a.href);
  assert.equal(click(env, link('/kontakt/'), { ctrlKey: true }), false);
  assert.equal(click(env, link('/kontakt/'), { button: 1 }), false);
  assert.equal(click(env, link('/kontakt/'), { defaultPrevented: true }), false);
  assert.equal(env.layers.length, 0);
});

test('links inside an opt-out container are left alone', () => {
  const env = setup();
  const a = link('/kontakt/');
  a.closest = selector => (selector === 'a[href]' || selector.includes('data-no-transition') ? a : null);
  assert.equal(click(env, a), false);
});

test('reduced motion turns the transition off', () => {
  const env = setup({ reduced: true });
  assert.equal(env.handlers.click, undefined);
});

test('the next page starts covered and opens from the saved point', async () => {
  const env = setup({ arriving: '0.3,0.25,' + (Date.now() - 1000) });
  const layer = env.layers[0];
  assert.ok(layer, 'the cover layer is created');
  assert.equal(env.root.classList.contains('jn-pt-in'), false);
  assert.equal(layer.props['--jn-pt-x'], '300px');
  assert.equal(layer.props['--jn-pt-y'], '200px');
  await flush(); await flush(); await flush();
  assert.ok(layer.props['--jn-pt-h'] !== undefined);
});
