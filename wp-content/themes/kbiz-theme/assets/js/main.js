(function () {
  'use strict';

  // === Active Navigation (PHP also handles this via class, JS handles SPA-like navigation) ===
  var path = window.location.pathname;
  var navMap = {
    services: ['services', 'consulting'],
    projects: ['projects', 'case-'],
    about:    ['about-us']
  };
  Object.keys(navMap).forEach(function (key) {
    var isActive = navMap[key].some(function (k) { return path.indexOf(k) !== -1; });
    if (isActive) {
      var link = document.querySelector('[data-nav="' + key + '"]');
      if (link) {
        link.classList.remove('text-[#005E2C]', 'hover:text-[#B800FF]');
        link.classList.add('text-[#B800FF]', 'active');
      }
    }
  });

  // === Sticky Header ===
  var header = document.getElementById('site-header');
  if (header) {
    window.addEventListener('scroll', function () {
      header.classList.toggle('scrolled', window.scrollY > 8);
    }, { passive: true });
  }

  // === Mobile Menu Toggle ===
  var mobileMenuBtn = document.getElementById('mobile-menu-btn');
  var mobileNav     = document.getElementById('mobile-nav');
  var iconOpen      = document.getElementById('menu-icon-open');
  var iconClose     = document.getElementById('menu-icon-close');

  if (mobileMenuBtn) {
    var menuOpen = false;
    mobileMenuBtn.addEventListener('click', function () {
      menuOpen = !menuOpen;
      mobileMenuBtn.setAttribute('aria-expanded', menuOpen);
      mobileNav.classList.toggle('hidden', !menuOpen);
      iconOpen.classList.toggle('hidden', menuOpen);
      iconClose.classList.toggle('hidden', !menuOpen);
      document.body.style.overflow = menuOpen ? 'hidden' : '';
    });
  }

  // === Mobile Services Dropdown ===
  var svcBtn      = document.getElementById('mobile-services-btn');
  var svcDropdown = document.getElementById('mobile-services-dropdown');
  var svcArrow    = document.getElementById('mobile-services-arrow');

  if (svcBtn) {
    var svcOpen = false;
    svcBtn.addEventListener('click', function () {
      svcOpen = !svcOpen;
      svcDropdown.classList.toggle('hidden', !svcOpen);
      svcArrow.classList.toggle('rotate-180', svcOpen);
    });
  }

  // === Scroll Animations ===
  if ('IntersectionObserver' in window) {
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('in');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

    document.querySelectorAll('[data-animate], [data-animate-scale]').forEach(function (el) {
      observer.observe(el);
    });
  }

})();
