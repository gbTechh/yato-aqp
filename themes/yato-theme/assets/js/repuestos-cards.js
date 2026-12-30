document.addEventListener('DOMContentLoaded', function () {
  var lightbox = initLightbox();

  function initCard(card, i) {
    var sliderEl = card.querySelector('.repuesto-card-slider');

    // Fotos de la card (sin los duplicados que crea el loop de Swiper)
    function fotos() {
      var seen = {};
      var list = [];
      card.querySelectorAll('.repuesto-zoomable').forEach(function (img) {
        var idx = img.dataset.index;
        if (seen[idx]) return;
        seen[idx] = true;
        list[+idx] = { src: img.dataset.full || img.src, alt: img.alt };
      });
      return list.filter(Boolean);
    }

    var swiper = null;

    // Clic en el título: abre el modal en la foto que la card está mostrando
    var abrirBtn = card.querySelector('.repuesto-open');
    if (abrirBtn) {
      abrirBtn.addEventListener('click', function () {
        if (lightbox) lightbox.open(fotos(), swiper ? swiper.realIndex : 0, card.dataset.title || '');
      });
    }

    if (sliderEl && typeof Swiper !== 'undefined') {
      swiper = new Swiper(sliderEl, {
        slidesPerView: 1,
        loop: true,
        grabCursor: true,
        speed: 600,
        autoplay: {
          // Desfase para que no cambien todas las cards a la vez
          delay: 3000 + (i % 4) * 400,
          disableOnInteraction: false,
          pauseOnMouseEnter: true,
        },
        pagination: {
          el: sliderEl.querySelector('.repuesto-card-pagination'),
          clickable: true,
        },
      });

      // Flechas < >
      sliderEl.querySelector('.repuesto-nav-prev').addEventListener('click', function () {
        swiper.slidePrev();
      });
      sliderEl.querySelector('.repuesto-nav-next').addEventListener('click', function () {
        swiper.slideNext();
      });
    }
  }

  document.querySelectorAll('.repuesto-card').forEach(initCard);
  initScrollInfinito(initCard);
});

/* =========================================================
   Scroll infinito: al acercarse al final pide la siguiente tanda.
   Si falla la red, queda el enlace para reintentar con un clic.
   ========================================================= */
function initScrollInfinito(initCard) {
  var grid = document.querySelector('[data-productos-grid]');
  var mas = document.querySelector('[data-productos-mas]');
  if (!grid || !mas) return;

  var link = mas.querySelector('a');
  var cargando = false;
  var observer = null;

  function cargar() {
    if (cargando) return;
    cargando = true;
    mas.classList.add('is-loading');
    link.textContent = 'Cargando...';
    if (observer) observer.unobserve(mas);

    fetch(link.href)
      .then(function (res) {
        if (!res.ok) throw new Error('HTTP ' + res.status);
        return res.text();
      })
      .then(function (html) {
        var doc = new DOMParser().parseFromString(html, 'text/html');
        var nuevas = doc.querySelectorAll('[data-productos-grid] > article');
        var siguiente = doc.querySelector('[data-productos-mas] a');
        var antes = grid.children.length;

        nuevas.forEach(function (card) {
          grid.insertAdjacentHTML('beforeend', card.outerHTML);
        });
        Array.prototype.slice.call(grid.children, antes).forEach(function (card, i) {
          if (card.classList.contains('repuesto-card')) initCard(card, antes + i);
        });

        cargando = false;
        if (!siguiente || !nuevas.length) {
          mas.remove();
          return;
        }
        link.href = siguiente.href;
        link.textContent = 'Ver más';
        mas.classList.remove('is-loading');
        if (observer) observer.observe(mas); // vuelve a comprobar si sigue a la vista
      })
      .catch(function () {
        cargando = false;
        mas.classList.remove('is-loading');
        link.textContent = 'No se pudo cargar. Reintentar';
      });
  }

  link.addEventListener('click', function (e) {
    e.preventDefault();
    cargar();
  });

  if ('IntersectionObserver' in window) {
    observer = new IntersectionObserver(function (entries) {
      if (entries.some(function (en) { return en.isIntersecting; })) cargar();
    }, { rootMargin: '200px' });
    observer.observe(mas);
  }
}

/* =========================================================
   Modal con zoom para las fotos de los repuestos
   ========================================================= */
function initLightbox() {
  var dlg = document.getElementById('repuesto-lightbox');
  if (!dlg) return null;

  var stage = dlg.querySelector('.rl-stage');
  var img = dlg.querySelector('.rl-img');
  var title = dlg.querySelector('.rl-title');
  var counter = dlg.querySelector('.rl-counter');
  var level = dlg.querySelector('.rl-zoom-level');
  var prev = dlg.querySelector('.rl-prev');
  var next = dlg.querySelector('.rl-next');

  var MIN = 1, MAX = 5;
  var items = [], index = 0;
  var scale = 1, tx = 0, ty = 0;
  var pointers = {}, pinchDist = 0, pinchScale = 1, panStart = null, moved = false;

  function apply() {
    img.style.transform = 'translate(' + tx + 'px,' + ty + 'px) scale(' + scale + ')';
    level.textContent = Math.round(scale * 100) + '%';
    stage.classList.toggle('is-zoomed', scale > 1);
  }

  // Mantiene la imagen dentro de su caja original (no se "escapa" al moverla)
  function clamp() {
    var w = img.offsetWidth, h = img.offsetHeight;
    tx = Math.min(0, Math.max(w - w * scale, tx));
    ty = Math.min(0, Math.max(h - h * scale, ty));
  }

  // Zoom manteniendo fijo el punto (cx, cy) de la pantalla
  function zoomAt(newScale, cx, cy) {
    newScale = Math.min(MAX, Math.max(MIN, newScale));
    var r = img.getBoundingClientRect();
    var ox = r.left - tx, oy = r.top - ty; // posición sin transformar
    var px = (cx - ox - tx) / scale, py = (cy - oy - ty) / scale;
    scale = newScale;
    tx = cx - ox - scale * px;
    ty = cy - oy - scale * py;
    if (scale === 1) { tx = 0; ty = 0; }
    clamp();
    apply();
  }

  function zoomCenter(factor) {
    var r = img.getBoundingClientRect();
    zoomAt(scale * factor, r.left + r.width / 2, r.top + r.height / 2);
  }

  function reset() { scale = 1; tx = 0; ty = 0; apply(); }

  function show(i) {
    index = (i + items.length) % items.length;
    reset();
    img.src = items[index].src;
    img.alt = items[index].alt;
    counter.textContent = items.length > 1 ? (index + 1) + ' / ' + items.length : '';
    prev.hidden = next.hidden = items.length < 2;
  }

  // Rueda del mouse
  stage.addEventListener('wheel', function (e) {
    e.preventDefault();
    stage.classList.add('no-anim');
    zoomAt(scale * (e.deltaY < 0 ? 1.15 : 1 / 1.15), e.clientX, e.clientY);
    clearTimeout(stage._t);
    stage._t = setTimeout(function () { stage.classList.remove('no-anim'); }, 150);
  }, { passive: false });

  // Doble clic: acercar / volver
  stage.addEventListener('dblclick', function (e) {
    if (scale > 1) reset(); else zoomAt(2.5, e.clientX, e.clientY);
  });

  // Arrastrar (1 dedo o mouse) y pellizcar (2 dedos)
  stage.addEventListener('pointerdown', function (e) {
    stage.setPointerCapture(e.pointerId);
    pointers[e.pointerId] = { x: e.clientX, y: e.clientY };
    moved = false;
    var ids = Object.keys(pointers);
    if (ids.length === 2) {
      var a = pointers[ids[0]], b = pointers[ids[1]];
      pinchDist = Math.hypot(a.x - b.x, a.y - b.y);
      pinchScale = scale;
      panStart = null;
    } else if (scale > 1) {
      panStart = { x: e.clientX - tx, y: e.clientY - ty };
      stage.classList.add('is-panning');
    }
  });

  stage.addEventListener('pointermove', function (e) {
    if (!pointers[e.pointerId]) return;
    pointers[e.pointerId] = { x: e.clientX, y: e.clientY };
    var ids = Object.keys(pointers);
    if (ids.length === 2 && pinchDist) {
      var a = pointers[ids[0]], b = pointers[ids[1]];
      stage.classList.add('no-anim');
      zoomAt(pinchScale * Math.hypot(a.x - b.x, a.y - b.y) / pinchDist, (a.x + b.x) / 2, (a.y + b.y) / 2);
      moved = true;
    } else if (panStart) {
      tx = e.clientX - panStart.x;
      ty = e.clientY - panStart.y;
      clamp();
      apply();
      moved = true;
    }
  });

  function endPointer(e) {
    delete pointers[e.pointerId];
    if (Object.keys(pointers).length < 2) pinchDist = 0;
    if (!Object.keys(pointers).length) {
      panStart = null;
      stage.classList.remove('is-panning', 'no-anim');
    }
  }
  stage.addEventListener('pointerup', endPointer);
  stage.addEventListener('pointercancel', endPointer);

  // Clic fuera de la imagen (sin arrastrar) cierra el modal
  stage.addEventListener('click', function (e) {
    if (!moved && e.target === stage) dlg.close();
  });

  dlg.querySelector('.rl-zoom-in').addEventListener('click', function () { zoomCenter(1.5); });
  dlg.querySelector('.rl-zoom-out').addEventListener('click', function () { zoomCenter(1 / 1.5); });
  dlg.querySelector('.rl-close').addEventListener('click', function () { dlg.close(); });
  prev.addEventListener('click', function () { show(index - 1); });
  next.addEventListener('click', function () { show(index + 1); });

  dlg.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowLeft' && items.length > 1) show(index - 1);
    if (e.key === 'ArrowRight' && items.length > 1) show(index + 1);
    if (e.key === '+' || e.key === '=') zoomCenter(1.5);
    if (e.key === '-') zoomCenter(1 / 1.5);
    if (e.key === '0') reset();
  });

  // Sin scroll de la página de fondo mientras el modal está abierto
  dlg.addEventListener('close', function () { document.documentElement.style.overflow = ''; });

  return {
    open: function (list, i, t) {
      if (!list.length) return;
      items = list;
      title.textContent = t;
      document.documentElement.style.overflow = 'hidden';
      dlg.showModal();
      dlg.focus(); // sin resaltar ningún botón al abrir
      show(i);
    },
  };
}
