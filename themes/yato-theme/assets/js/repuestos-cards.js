document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.repuesto-card').forEach(function (card, i) {
    var sliderEl = card.querySelector('.repuesto-card-slider');
    var swiper = null;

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

      // Flechas < > (manejadas aquí para que no disparen la navegación de la card)
      sliderEl.querySelector('.repuesto-nav-prev').addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        swiper.slidePrev();
      });
      sliderEl.querySelector('.repuesto-nav-next').addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        swiper.slideNext();
      });
    }

    // Toda la card lleva al producto
    card.addEventListener('click', function (e) {
      if (e.target.closest('.repuesto-nav, .swiper-pagination')) return;
      // Si el usuario acaba de arrastrar el slider, no navegar
      if (swiper && !swiper.allowClick) return;
      window.location.href = card.dataset.href;
    });

    card.addEventListener('keydown', function (e) {
      if (e.target !== card) return;
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        window.location.href = card.dataset.href;
      }
    });
  });
});
