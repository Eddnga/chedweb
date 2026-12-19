// Google Analytics 4 + CHEDCODES events.
// Loaded only when a Measurement ID is set in Admin → Analytics & search, and never for people
// signed in to the admin. Event names follow GA4's recommended names where one exists,
// so they show up in the standard reports (generate_lead and sign_up can be marked as key events).
(function () {
  'use strict';
  var s = document.currentScript, id = s && s.getAttribute('data-ga');
  if (!id) return;
  var D = function (k) { return s.getAttribute('data-' + k) || ''; };
  window.dataLayer = window.dataLayer || [];
  var gtag = window.gtag = function () { window.dataLayer.push(arguments); };
  var pageType = D('page-type') || 'page';
  gtag('js', new Date());
  gtag('config', id, { content_group: pageType, page_type: pageType });

  var send = function (name, params) { gtag('event', name, params || {}); };
  var text = function (el) { return (el.textContent || el.getAttribute('aria-label') || '').replace(/\s+/g, ' ').trim().slice(0, 100); };
  var where = function (el) {
    if (el.closest('.site-header')) return 'header';
    if (el.closest('.site-footer')) return 'footer';
    if (el.closest('.hero')) return 'hero';
    if (el.closest('#contact, #request')) return 'request_form';
    if (el.closest('#products, .product')) return 'products';
    return 'page';
  };

  // ----- the page itself -----
  var item = D('item-name');
  if (item) send('view_item', { items: [{ item_name: item, item_category: D('item-category') }] });
  if (pageType === 'not_found') send('page_not_found', { page_path: location.pathname, page_referrer: document.referrer });

  // ----- clicks -----
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a, button');
    if (!a) return;
    var href = a.getAttribute('href') || '';

    if (a.hasAttribute('data-theme-toggle')) return send('theme_switch', { to: document.documentElement.getAttribute('data-theme-now') === 'light' ? 'dark' : 'light' });
    if (a.closest('.meta-line') && /wa\.me|linkedin|facebook|x\.com/.test(href)) {
      return send('share', { method: (href.match(/wa\.me|linkedin|facebook|x\.com/) || ['other'])[0].replace('wa.me', 'whatsapp').replace('x.com', 'x'), content_type: pageType, item_id: location.pathname });
    }
    if (/wa\.me|whatsapp/.test(href)) return send('whatsapp_click', { location: where(a), button_text: text(a) });
    if (href.indexOf('tel:') === 0) return send('contact_click', { method: 'phone', location: where(a) });
    if (href.indexOf('mailto:') === 0) return send('contact_click', { method: 'email', location: where(a) });

    var card = a.closest('.product, .work-card, .post-card');
    if (card && a.tagName === 'A') {
      var list = card.classList.contains('product') ? 'products' : card.classList.contains('work-card') ? 'work' : 'blog';
      var name = card.querySelector('h3, b') || a;
      if (card.classList.contains('product') && a.classList.contains('btn')) {
        return send('product_cta_click', { item_name: text(name), button_text: text(a), page_type: pageType });
      }
      return send('select_item', { item_list_name: list + ' · ' + pageType, items: [{ item_name: text(name) }] });
    }
    if (a.closest('.hero') && a.classList.contains('btn')) return send('hero_cta_click', { button_text: text(a), link_url: href });
    if (a.closest('.tags') && a.classList.contains('tag')) return send('filter_used', { filter_value: text(a), page_type: pageType });
    if (a.closest('.site-header, .site-footer, .crumbs') && a.tagName === 'A') {
      return send('navigation_click', { link_text: text(a), menu: a.closest('.crumbs') ? 'breadcrumb' : where(a), link_url: href });
    }
    if (a.classList.contains('menu-btn')) return send('menu_open', {});
    if (a.tagName === 'A' && a.hostname && a.hostname !== location.hostname) return send('outbound_click', { link_url: href, link_text: text(a) });
  }, true);

  // ----- forms -----
  document.addEventListener('submit', function (e) {
    var f = e.target, action = f.getAttribute('action') || '';
    if (/\/request$/.test(action)) {
      var need = f.querySelector('[name="need"]');
      return send('generate_lead', { method: 'website_form', item_name: f.getAttribute('data-item') || (need ? need.value : 'General request'), location: where(f), page_type: pageType });
    }
    if (/\/subscribe$/.test(action)) return send('sign_up', { method: 'newsletter', page_type: pageType });
  }, true);

  // ----- how far people read an article, product or project -----
  if (pageType === 'blog_post' || pageType === 'product' || pageType === 'project') {
    var marks = [25, 50, 75, 100], done = {};
    window.addEventListener('scroll', function () {
      var h = document.documentElement, pct = (h.scrollTop + innerHeight) / h.scrollHeight * 100;
      marks.forEach(function (m) { if (pct >= m - 1 && !done[m]) { done[m] = 1; send('read_depth', { percent: m, page_type: pageType, item_name: item }); } });
    }, { passive: true });
  }
})();
