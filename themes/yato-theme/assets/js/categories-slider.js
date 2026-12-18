document.addEventListener('DOMContentLoaded', function () {
  if (typeof Swiper === 'undefined') return;

  // Slider de categorías del home: cards apiladas en profundidad
  var stack = document.querySelector('.categories-stack');
  if (stack) {
    var total = parseInt(stack.dataset.total, 10) || 0;
    var stackSwiper = new Swiper(stack, {
      effect: 'coverflow',
      centeredSlides: true,
      slidesPerView: 'auto',
      loop: total > 2,
      loopedSlides: total,
      grabCursor: true,
      speed: 700,
      slideToClickedSlide: true,
      coverflowEffect: {
        rotate: 0,
        stretch: 70, // acerca las cards laterales para que se solapen
        depth: 180, // las empuja hacia atrás (se ven más pequeñas)
        modifier: 1,
        slideShadows: false,
      },
      breakpoints: {
        985: {
          coverflowEffect: { rotate: 0, stretch: 90, depth: 200, modifier: 1, slideShadows: false },
        },
      },
      autoplay: {
        delay: 3500,
        disableOnInteraction: false,
        pauseOnMouseEnter: true,
      },
      pagination: {
        el: '.categories-stack-pagination',
        clickable: true,
      },
      navigation: {
        nextEl: '.categories-stack-next',
        prevEl: '.categories-stack-prev',
      },
      watchSlidesProgress: true,
      on: {
        // Solo 2 cards visibles a cada lado; las demás se desvanecen
        progress: function (s) {
          s.slides.forEach(function (slide) {
            var p = Math.abs(slide.progress);
            slide.style.opacity = p > 2.4 ? 0 : p > 1.5 ? 0.85 : 1;
            slide.style.visibility = p > 2.9 ? 'hidden' : 'visible';
            slide.style.pointerEvents = p > 2.4 ? 'none' : '';
          });
        },
      },
    });
  }

  // Slider antiguo (otras plantillas)
  if (document.querySelector('.categories-slider')) {
    new Swiper('.categories-slider', {
      effect: 'coverflow',
      slidesPerView: 1,
      spaceBetween: 30,
      loop: true,
      coverflowEffect: {
        rotate: 0,
        stretch: 0,
        depth: 0,
        modifier: 1,
        slideShadows: false,
      },
      navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
      },
      breakpoints: {
        640: { slidesPerView: 2 },
        740: { slidesPerView: 2 },
        1130: { slidesPerView: 3 },
        1440: { slidesPerView: 4 },
      },
      autoplay: {
        delay: 3000,
        disableOnInteraction: false,
      },
    });
  }
});
