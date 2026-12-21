(function () {
  var prose = document.querySelector('.ss-prose');
  if (!prose) return;
  var bar = document.querySelector('.ss-progress span');
  var toc = document.querySelector('.ss-toc');
  var heads = prose.querySelectorAll(':scope > h2.wp-block-heading, :scope > h2');
  var links = [];
  if (toc && heads.length > 2) {
    var ol = toc.querySelector('ol');
    heads.forEach(function (h, i) {
      if (h.closest('.ss-cta-box, .ss-takeaways')) return;
      if (!h.id) h.id = 'sec-' + (i + 1);
      var li = document.createElement('li');
      var a = document.createElement('a');
      a.href = '#' + h.id; a.textContent = h.textContent;
      li.appendChild(a); ol.appendChild(li); links.push({ a: a, h: h });
    });
    if (links.length > 2) toc.hidden = false;
  }
  function onScroll() {
    var rect = prose.getBoundingClientRect();
    var total = rect.height - window.innerHeight * 0.5;
    var done = Math.min(1, Math.max(0, (-rect.top + window.innerHeight * 0.2) / Math.max(total, 1)));
    if (bar) bar.style.transform = 'scaleX(' + done + ')';
    var current = null;
    links.forEach(function (l) { if (l.h.getBoundingClientRect().top < window.innerHeight * 0.35) current = l; });
    links.forEach(function (l) { l.a.classList.toggle('is-active', l === current); });
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
})();
