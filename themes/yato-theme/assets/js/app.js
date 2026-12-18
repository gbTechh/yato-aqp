document.addEventListener('DOMContentLoaded', function () {
  const header = document.querySelector('.main-header'); 
  const whatsappLabel = document.querySelector('.js-whatsapp-label');
  const siteFooter = document.querySelector('#site-footer');
 
  // Función para manejar el scroll del header
  window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;

    if (header && currentScroll > 50) {
      header.classList.add('bg-white')
      header.querySelectorAll('nav').forEach(element => {
        element.style.color = '#000'
      });
    } else if (header) {
      header.classList.remove('bg-white')
      header.querySelectorAll('nav').forEach(element => {
        element.removeAttribute("style");
      });
    }

    lastScroll = currentScroll;
  });

  const toggleWhatsappLabelByFooter = () => {
    if (!whatsappLabel || !siteFooter) {
      return;
    }

    const footerTop = siteFooter.getBoundingClientRect().top;
    const isNearFooter = footerTop <= window.innerHeight + 120;

    whatsappLabel.classList.toggle('opacity-100', isNearFooter);
    whatsappLabel.classList.toggle('opacity-0', !isNearFooter);
  };

  window.addEventListener('scroll', toggleWhatsappLabelByFooter);
  window.addEventListener('resize', toggleWhatsappLabelByFooter);
  toggleWhatsappLabelByFooter();

})

/* YATO - ENCABEZADO INTELIGENTE */

document.addEventListener('DOMContentLoaded', function () {

    const header = document.querySelector('.main-header');
    const mobileMenu = document.getElementById('mobile-menu');

    if (!header) return;

    header.classList.add('yato-smart-header');

    let lastScroll = Math.max(0, window.scrollY);

    function updateHeaderSize() {

        header.style.setProperty(
            '--yato-header-height',
            header.offsetHeight + 'px'
        );

        const adminBar = document.getElementById('wpadminbar');

        const offset = adminBar &&
            getComputedStyle(adminBar).position === 'fixed'
            ? adminBar.offsetHeight : 0;

        header.style.setProperty(
            '--yato-admin-offset',
            offset + 'px'
        );
    }

    updateHeaderSize();

    window.addEventListener('resize', updateHeaderSize);

    if ('ResizeObserver' in window) {
        new ResizeObserver(updateHeaderSize).observe(header);
    }

    window.addEventListener('scroll', function () {

        const currentScroll = Math.max(0, window.scrollY);

        const menuOpen = mobileMenu &&
            getComputedStyle(mobileMenu).display !== 'none';

        header.classList.toggle(
            'yato-header-scrolled',
            currentScroll > 50
        );

        if (currentScroll <= 12 || menuOpen) {

            header.classList.remove('yato-header-hidden');
            lastScroll = currentScroll;
            return;
        }

        if (currentScroll > lastScroll + 6) {

            // Bajando: ocultar encabezado
            header.classList.add('yato-header-hidden');
            lastScroll = currentScroll;

        } else if (currentScroll < lastScroll - 6) {

            // Subiendo: mostrar encabezado
            header.classList.remove('yato-header-hidden');
            lastScroll = currentScroll;
        }

    }, { passive: true });

    header.addEventListener('focusin', function () {
        header.classList.remove('yato-header-hidden');
    });

});