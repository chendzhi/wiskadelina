// ── Config ──────────────────────────────────────────────
// WordPress REST API endpoint — guarda consultas en MySQL
const API_URL = '/wp-json/wiskadelina/v1/lead';

// ── Hero carousel ──────────────────────────────────────
(function () {
  var track = document.querySelector('#heroCarousel');
  var dotsContainer = document.querySelector('#carouselDots');
  if (!track || !dotsContainer) return;

  var slides = track.querySelectorAll('.carousel-slide');
  var total = slides.length;
  var current = 0;
  var interval;
  var DELAY = 3500;

  // Build dots
  for (var i = 0; i < total; i++) {
    var btn = document.createElement('button');
    btn.setAttribute('aria-label', 'Imagen ' + (i + 1) + ' de ' + total);
    if (i === 0) btn.classList.add('active');
    btn.addEventListener('click', (function (index) {
      return function () { goTo(index); };
    })(i));
    dotsContainer.appendChild(btn);
  }

  var dots = dotsContainer.querySelectorAll('button');

  function goTo(index) {
    slides[current].classList.remove('active');
    dots[current].classList.remove('active');
    current = index;
    slides[current].classList.add('active');
    dots[current].classList.add('active');
  }

  function next() {
    goTo((current + 1) % total);
  }

  function startAuto() {
    stopAuto();
    interval = setInterval(next, DELAY);
  }

  function stopAuto() {
    if (interval) { clearInterval(interval); interval = null; }
  }

  // Pause on hover / focus
  track.addEventListener('mouseenter', stopAuto);
  track.addEventListener('mouseleave', startAuto);
  dotsContainer.addEventListener('mouseenter', stopAuto);
  dotsContainer.addEventListener('mouseleave', startAuto);

  startAuto();
})();

// ── Gallery carousel ────────────────────────────────────
(function () {
  var viewport = document.querySelector('.gallery-viewport');
  var track = document.querySelector('#galleryTrack');
  var dotsContainer = document.querySelector('#galleryDots');
  var prevBtn = document.querySelector('#galleryPrev');
  var nextBtn = document.querySelector('#galleryNext');
  if (!track || !dotsContainer || !viewport) return;

  var slides = track.querySelectorAll('.gallery-slide');
  var total = slides.length;
  var current = 0;
  var interval;
  var DELAY = 4000;
  var GAP = 8;
  var slideWidth = 0;
  var stepSize = 0;
  var visible = 3;

  function getVisible() {
    return window.innerWidth <= 760 ? 1 : 3;
  }

  function initSizes() {
    visible = getVisible();
    var vw = viewport.clientWidth;
    slideWidth = (vw - GAP * (visible - 1)) / visible;
    stepSize = slideWidth + GAP;

    for (var i = 0; i < slides.length; i++) {
      slides[i].style.width = slideWidth + 'px';
    }
    track.style.width = (total * slideWidth + (total - 1) * GAP) + 'px';

    rebuildDots();
    goTo(current, false);
  }

  function rebuildDots() {
    dotsContainer.innerHTML = '';
    var max = total - visible;
    for (var i = 0; i <= max; i++) {
      var btn = document.createElement('button');
      btn.setAttribute('aria-label', 'Imagenes ' + (i + 1) + ' a ' + (i + visible));
      if (i === current) btn.classList.add('active');
      btn.addEventListener('click', (function (index) {
        return function () { stopAuto(); goTo(index, true); startAuto(); };
      })(i));
      dotsContainer.appendChild(btn);
    }
  }

  function goTo(index, animate) {
    var max = total - visible;
    if (index < 0) index = 0;
    if (index > max) index = max;
    current = index;

    track.style.transition = animate === false ? 'none' : 'transform 0.45s ease';
    track.style.transform = 'translateX(-' + (current * stepSize) + 'px)';

    var dots = dotsContainer.querySelectorAll('button');
    for (var d = 0; d < dots.length; d++) {
      dots[d].classList.toggle('active', d === current);
    }
  }

  function next() {
    var max = total - visible;
    if (current >= max) { goTo(0, true); }
    else { goTo(current + 1, true); }
  }

  function prev() {
    var max = total - visible;
    if (current <= 0) { goTo(max, true); }
    else { goTo(current - 1, true); }
  }

  function startAuto() { stopAuto(); interval = setInterval(next, DELAY); }
  function stopAuto() { if (interval) { clearInterval(interval); interval = null; } }

  // Init — wait for layout to settle before measuring
  function tryInit() {
    if (viewport.clientWidth > 0) {
      initSizes();
      startAuto();
    } else {
      requestAnimationFrame(tryInit);
    }
  }
  tryInit();

  // Arrows
  if (prevBtn) { prevBtn.addEventListener('click', function () { stopAuto(); prev(); startAuto(); }); }
  if (nextBtn) { nextBtn.addEventListener('click', function () { stopAuto(); next(); startAuto(); }); }

  // Pause on hover
  var carousel = document.querySelector('.gallery-carousel');
  if (carousel) {
    carousel.addEventListener('mouseenter', stopAuto);
    carousel.addEventListener('mouseleave', startAuto);
  }

  // Touch swipe
  var touchStartX = 0;
  viewport.addEventListener('touchstart', function (e) {
    touchStartX = e.touches[0].clientX;
    stopAuto();
  }, { passive: true });
  viewport.addEventListener('touchend', function (e) {
    var diff = touchStartX - e.changedTouches[0].clientX;
    if (Math.abs(diff) > 40) {
      if (diff > 0) { next(); } else { prev(); }
    }
    startAuto();
  });

  // Recalculate on resize
  var resizeTimer;
  window.addEventListener('resize', function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function () {
      initSizes();
    }, 250);
  });
})();

// ── Mobile menu ────────────────────────────────────────
const menuToggle = document.querySelector('.menu-toggle');
const mobileNav = document.querySelector('.mobile-nav');

if (menuToggle && mobileNav) {
  menuToggle.addEventListener('click', () => {
    const isOpen = mobileNav.classList.toggle('is-open');
    menuToggle.setAttribute('aria-expanded', String(isOpen));
  });

  mobileNav.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
      mobileNav.classList.remove('is-open');
      menuToggle.setAttribute('aria-expanded', 'false');
    });
  });
}

// ── Pre-select model from pricing cards ─────────────────
document.querySelectorAll('[data-model]').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var modelSelect = document.querySelector('select[name="model"]');
    if (modelSelect) {
      modelSelect.value = this.getAttribute('data-model');
    }
  });
});

// ── Form validation ────────────────────────────────────
const form = document.querySelector('#leadForm');
const statusNode = document.querySelector('.form-status');

const repeatedDigits = /^(\+?\d)\1{7,}$/;
const simpleSequence = /^(?:\+?\s*)?(?:12345678|123456789|1234567890|00000000|11111111|99999999)$/;

function normalizePhone(value) {
  return value.replace(/[\s()-]/g, '');
}

function setStatus(message, isError) {
  statusNode.textContent = message;
  statusNode.classList.toggle('error', !!isError);
}

function validateForm(data) {
  const model = data.get('model').trim();
  const name = data.get('name').trim();
  const phone = normalizePhone(data.get('whatsapp').trim());
  const country = data.get('country').trim();
  const city = data.get('city').trim();
  const address = data.get('address').trim();
  const year = data.get('carYear').trim();

  if (!model) {
    return 'Selecciona un modelo de pantalla.';
  }

  if (name.length < 2) {
    return 'Ingresa tu nombre completo.';
  }

  if (!/^\+?\d{8,15}$/.test(phone)) {
    return 'Ingresa un telefono valido con codigo de pais.';
  }

  if (repeatedDigits.test(phone) || simpleSequence.test(phone)) {
    return 'Ingresa un numero de telefono real.';
  }

  if (!country) {
    return 'Selecciona tu pais.';
  }

  if (city.length < 2) {
    return 'Ingresa tu ciudad.';
  }

  if (address.length < 3) {
    return 'Ingresa tu direccion o zona.';
  }

  if (year) {
    var numericYear = Number(year);
    if (!Number.isInteger(numericYear) || numericYear < 1990 || numericYear > 2026) {
      return 'El ano del auto debe estar entre 1990 y 2026.';
    }
  }

  return '';
}

// ── Form submission ────────────────────────────────────
if (form) {
  form.addEventListener('submit', function (event) {
    event.preventDefault();

    var data = new FormData(form);
    var error = validateForm(data);

    if (error) {
      setStatus(error, true);
      return;
    }

    var submitButton = form.querySelector('.form-submit');
    submitButton.disabled = true;
    submitButton.textContent = 'Enviando...';
    setStatus('');

    // Build payload
    var payload = {
      model: data.get('model').trim(),
      name: data.get('name').trim(),
      phone: normalizePhone(data.get('whatsapp').trim()),
      country: data.get('country').trim(),
      city: data.get('city').trim(),
      address: data.get('address').trim(),
      carBrand: data.get('carBrand').trim() || null,
      carModel: data.get('carModel').trim() || null,
      carYear: data.get('carYear').trim() || null,
      message: data.get('message').trim() || null,
      submittedAt: new Date().toISOString()
    };

    // If no backend configured, show success and stop
    if (!API_URL) {
      submitButton.textContent = 'Consulta enviada';
      setStatus('Gracias. Recibimos tu consulta. Un asesor te contactara pronto.');
      return;
    }

    // POST to backend
    fetch(API_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    })
      .then(function (res) {
        if (!res.ok) throw new Error('Error ' + res.status);
        return res.json().catch(function () { return {}; });
      })
      .then(function () {
        submitButton.textContent = 'Consulta enviada';
        setStatus('Gracias. Recibimos tu consulta. Un asesor te contactara pronto.');
        form.reset();
      })
      .catch(function () {
        submitButton.disabled = false;
        submitButton.textContent = 'Enviar consulta';
        setStatus('Error al enviar. Intenta de nuevo o contactanos por email.', true);
      });
  });
}

// ── Country-based pricing ────────────────────────────────
var PRICE_MAP = {
  MX: { cur: 'MXN', sym: '$', prefix: true,  p49: 980,   o49: 1580,  p79: 1580,  o79: 2380 },
  CO: { cur: 'COP', sym: '$', prefix: true,  p49: 206000,o49: 332000, p79: 332000, o79: 500000 },
  PE: { cur: 'PEN', sym: 'S/', prefix: true, p49: 185,   o49: 298,   p79: 295,   o79: 445 },
  CL: { cur: 'CLP', sym: '$', prefix: true,  p49: 47000,  o49: 75800, p79: 76000,  o79: 114500 },
  GT: { cur: 'GTQ', sym: 'Q', prefix: true,  p49: 385,   o49: 620,   p79: 615,   o79: 930 },
  CR: { cur: 'CRC', sym: '₡', prefix: true,  p49: 26000,  o49: 41900, p79: 42000,  o79: 63300 },
  EC: { cur: 'USD', sym: '$', prefix: true,  p49: 49,    o49: 79,    p79: 79,    o79: 119 },
  PA: { cur: 'USD', sym: '$', prefix: true,  p49: 49,    o49: 79,    p79: 79,    o79: 119 },
  _default: { cur: 'USD', sym: '$', prefix: true, p49: 49, o49: 79, p79: 79, o79: 119 }
};

function formatPrice(amount, info) {
  var num = amount.toLocaleString ? amount.toLocaleString() : String(amount);
  return info.prefix ? info.sym + num : num + ' ' + info.sym;
}

function updatePrices(countryCode) {
  var info = PRICE_MAP[countryCode] || PRICE_MAP._default;

  // Update hero badge: "Desde $49 USD" → "Desde S/185 PEN" etc.
  var badge = document.querySelector('[data-price-usd][data-price-label]');
  if (badge) {
    var usdVal = parseInt(badge.getAttribute('data-price-usd'), 10);
    var localPrice = usdVal === 49 ? info.p49 : info.p79;
    var label = badge.getAttribute('data-price-label') === 'desde' ? 'Desde ' : '';
    badge.textContent = label + formatPrice(localPrice, info) + ' ' + info.cur;
  }

  // Update pricing card current prices
  var priceEls = document.querySelectorAll('[data-price-usd]');
  for (var i = 0; i < priceEls.length; i++) {
    var el = priceEls[i];
    if (el.hasAttribute('data-price-label')) continue;
    var usd = parseInt(el.getAttribute('data-price-usd'), 10);
    var local = usd === 49 ? info.p49 : info.p79;
    el.textContent = formatPrice(local, info);
  }

  // Update pricing card original (strikethrough) prices
  var origEls = document.querySelectorAll('[data-price-original-usd]');
  for (var k = 0; k < origEls.length; k++) {
    var origEl = origEls[k];
    var origUsd = parseInt(origEl.getAttribute('data-price-original-usd'), 10);
    var origLocal = origUsd === 79 ? info.o49 : info.o79;
    origEl.textContent = formatPrice(origLocal, info);
  }

  // Update currency labels
  var currencies = document.querySelectorAll('.price-currency');
  for (var j = 0; j < currencies.length; j++) {
    currencies[j].textContent = info.cur;
  }
}

function autoTranslate(code) {
  // Auto-translate for non-Spanish-speaking countries
  var tl = null;
  if (code === 'BR') { tl = 'pt'; }
  else if (code === 'US' || code === 'CA' || code === 'GB' || code === 'AU') { tl = 'en'; }
  if (tl) {
    try {
      document.cookie = 'googtrans=/es/' + tl + ';path=/;SameSite=Lax';
    } catch (e) {}
    // Reload Google Translate if already loaded
    if (window.google && google.translate) {
      location.reload();
    }
  }
}

(function detectCountry() {
  // Check cache first (sessionStorage, valid this tab session)
  try {
    var cached = sessionStorage.getItem('cp_country');
    if (cached) { updatePrices(cached); autoTranslate(cached); return; }
  } catch (e) {}

  // Fetch country from IP geolocation API (free, no key)
  var xhr = new XMLHttpRequest();
  xhr.open('GET', 'https://ipapi.co/json/', true);
  xhr.timeout = 5000;
  xhr.onload = function () {
    if (xhr.status !== 200) return;
    try {
      var data = JSON.parse(xhr.responseText);
      var code = (data.country_code || '').toUpperCase();
      if (PRICE_MAP[code] || code) {
        updatePrices(code);
        autoTranslate(code);
        try { sessionStorage.setItem('cp_country', code); } catch (e) {}
      }
    } catch (e) {}
  };
  xhr.send();
})();
