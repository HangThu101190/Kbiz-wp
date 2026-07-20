document.addEventListener('DOMContentLoaded', function () {
  'use strict';

  var kbiz     = window.kbizData || {};
  var themeUrl = kbiz.themeUrl || '';

  // ─── Fallback data (used until Phase 5 content is entered) ──────────────────
  var fallbackCaseStudies = [
    { eyebrow: 'CASE STUDIES', title: 'Perspective on Traditional Market Model – Part 1: The fish market in Busan',       description: 'When tourists visit any destination, they often want to learn about the local culture, history, standard of living, and customs. Traditional markets are an integral part of that experience...', image: themeUrl + '/assets/images/blog-busan.jpg',       href: '#' },
    { eyebrow: 'CASE STUDIES', title: 'Perspective on Traditional Market Model – Part 2: The market in Vietnam',           description: 'Following Part 1\'s look at Busan\'s fish market, Part 2 turns to Vietnam\'s traditional markets — particularly those in Nha Trang and Khánh Hòa...',                              image: themeUrl + '/assets/images/blog-chodam.jpg',      href: '#' },
    { eyebrow: 'CASE STUDIES', title: 'Perspective on Traditional Market Model – Part 3: Shopping at market or supermarket?', description: 'Analyzing consumer behavior transitions in fast-developing coastal urban cities. How traditional markets retain their competitive edge through cultural connection...',        image: themeUrl + '/assets/images/blog-supermarket.jpg', href: '#' },
    { eyebrow: 'CASE STUDIES', title: 'Thinh Vuong 2 Market – Revitalizing a Traditional Market in Khánh Hòa',            description: 'K-Biz Consulting partnered with Thinh Vuong Market Management to reimagine the market\'s future...',                                                                          image: themeUrl + '/assets/images/blog-thinhvuong.jpg',  href: '#' },
  ];

  var fallbackProjects = [
    { image: themeUrl + '/assets/images/project-vanphong.jpg',   title: 'VAN PHONG 1 BOT THERMAL POWER PLANT',  subtitle: 'Investment Consulting - 2021' },
    { image: themeUrl + '/assets/images/project-australis.jpg',  title: 'AUSTRALIS AQUACULTURE VIETNAM',         subtitle: 'Investment Consulting - 2019' },
    { image: themeUrl + '/assets/images/project-hospital.png',   title: 'SAIGON NHA TRANG GENERAL HOSPITAL',     subtitle: 'Investment Consulting - 2019' },
    { image: themeUrl + '/assets/images/project-hospital.png',   title: 'KHANH HOA GENERAL HOSPITAL',            subtitle: 'Investment Consulting - 2020' },
    { image: themeUrl + '/assets/images/project-olympia.jpg',    title: 'OLYMPIA GENERAL CLINIC',                subtitle: 'Investment Consulting - 2017–2020' },
    { image: themeUrl + '/assets/images/project-anamandara.jpg', title: 'ANA MANDARA RESORT NHA TRANG',          subtitle: 'Investment Registration - 2015' },
    { image: themeUrl + '/assets/images/project-mia.jpg',        title: 'MIA RESORT NHA TRANG',                  subtitle: 'Supporting Development - 2003' },
    { image: themeUrl + '/assets/images/project-karmsund.jpg',   title: 'KARMSUND MARITIME VIETNAM',             subtitle: 'Investment Consulting - 2012' },
    { image: themeUrl + '/assets/images/project-vinhphat.jpg',   title: 'VINH PHAT FLOUR CO., LTD',              subtitle: 'Investment Registration - 2013' },
    { image: themeUrl + '/assets/images/project-ecotourism.jpg', title: 'ECOTOURISM PROJECT',                    subtitle: 'Investment Consulting - 2021' },
  ];

  var fallbackTestimonials = [
    { quote: '"I could not have performed any of these tasks with a successful outcome, without the professional work performed by K-Biz\'s team."', name: 'Mr. Paul Anthony Hinkley',      info: '(Properties Management, 2014 - 2015)' },
    { quote: '"I\'ve had the pleasure of working with the K-Biz team and appreciate their valuable insights on investment and law in Nha Trang."', name: 'Mr. Peter Allen – Managing Partner', info: 'NT Ventures' },
    { quote: '"I\'m grateful to K-Biz for helping me start my business in Khanh Hoa. To future clients, I confidently recommend the K-Biz Team."', name: 'Mr. Sim Hyun Woo',             info: 'Former Director S-Global Vietnam Co., Ltd' },
  ];

  var fallbackTeam = [
    { name: 'Huỳnh Thị Hằng',        image: themeUrl + '/assets/images/avatar-hang.png' },
    { name: 'Nguyễn Trần Khánh Hiệp', image: themeUrl + '/assets/images/avatar-hiep.png' },
    { name: 'Từ Ngọc Thùy Nhi',       image: themeUrl + '/assets/images/avatar-nhi.png' },
    { name: 'Hà Thái Sơn',            image: themeUrl + '/assets/images/avatar-son.png' },
    { name: 'Nguyễn Thị Hải Anh',     image: themeUrl + '/assets/images/avatar-anh.png' },
    { name: 'Bùi Kim Khánh',          image: themeUrl + '/assets/images/avatar-khanh.png' },
  ];

  var caseStudies  = (kbiz.caseStudies  && kbiz.caseStudies.length)  ? kbiz.caseStudies  : fallbackCaseStudies;
  var projects     = (kbiz.projects     && kbiz.projects.length)     ? kbiz.projects     : fallbackProjects;
  var testimonials = (kbiz.testimonials && kbiz.testimonials.length) ? kbiz.testimonials : fallbackTestimonials;
  var team         = (kbiz.team         && kbiz.team.length)         ? kbiz.team         : fallbackTeam;

  // ─── 1. CASE STUDIES SLIDER ─────────────────────────────────────────────────
  var csText  = document.getElementById('case-studies-text-container');
  var csImg   = document.getElementById('case-studies-image-container');
  var csPrev  = document.getElementById('prev-case-study-btn');
  var csNext  = document.getElementById('next-case-study-btn');
  var csIndex = 0;

  function renderCaseStudy() {
    if (!csText || !csImg || !caseStudies.length) return;
    var s = caseStudies[csIndex];
    csText.innerHTML =
      '<p class="mb-4 text-xs font-bold uppercase tracking-[0.15em] text-[#B800FF]">' + (s.eyebrow || 'CASE STUDIES') + '</p>' +
      '<h3 class="mb-5 text-3xl font-bold leading-tight tracking-[-1.5px] text-[#3D0055] md:text-[38px]">' + s.title + '</h3>' +
      '<p class="mb-8 max-w-[480px] text-sm leading-[22px] text-[#005E2C] md:text-base md:leading-[26px]">' + s.description + '</p>' +
      '<a href="' + s.href + '" class="inline-block rounded-sm bg-[#B800FF] px-8 py-3 text-sm font-bold text-white transition-all duration-300 hover:bg-[#9900FF]">Read more</a>';
    csImg.innerHTML =
      '<img src="' + s.image + '" alt="' + s.title + '" class="h-full w-full object-cover transition-all duration-500 ease-in-out animate-fade-in" />';
    csText.classList.remove('animate-fade-in');
    void csText.offsetWidth;
    csText.classList.add('animate-fade-in');
  }

  renderCaseStudy();
  if (csPrev) csPrev.addEventListener('click', function () { csIndex = (csIndex - 1 + caseStudies.length) % caseStudies.length; renderCaseStudy(); });
  if (csNext) csNext.addEventListener('click', function () { csIndex = (csIndex + 1) % caseStudies.length;                       renderCaseStudy(); });


  // ─── 2. PROJECT BANNER SLIDER ───────────────────────────────────────────────
  var projImg      = document.getElementById('project-slide-img');
  var projTitle    = document.getElementById('project-slide-title');
  var projSubtitle = document.getElementById('project-slide-subtitle');
  var projText     = document.getElementById('project-slide-text');
  var projPrev     = document.getElementById('prev-proj-btn');
  var projNext     = document.getElementById('next-proj-btn');
  var projIndex    = 0;

  function renderProject() {
    if (!projImg || !projects.length) return;
    var p = projects[projIndex];
    if (p.image)    { projImg.src = p.image; projImg.alt = p.title; }
    if (projTitle)    projTitle.textContent    = p.title;
    if (projSubtitle) projSubtitle.textContent = p.subtitle;
    projImg.classList.remove('animate-fade-in');
    if (projText) projText.classList.remove('animate-fade-in');
    void projImg.offsetWidth;
    projImg.classList.add('animate-fade-in');
    if (projText) projText.classList.add('animate-fade-in');
  }

  renderProject();
  if (projPrev) projPrev.addEventListener('click', function () { projIndex = (projIndex - 1 + projects.length) % projects.length; renderProject(); });
  if (projNext) projNext.addEventListener('click', function () { projIndex = (projIndex + 1) % projects.length;                   renderProject(); });


  // ─── 3. TESTIMONIALS SLIDER ─────────────────────────────────────────────────
  var testQuote = document.getElementById('testimonial-quote');
  var testName  = document.getElementById('testimonial-name');
  var testInfo  = document.getElementById('testimonial-info');
  var testWrap  = document.getElementById('testimonial-container');
  var testPrev  = document.getElementById('prev-testimonial-btn');
  var testNext  = document.getElementById('next-testimonial-btn');
  var testIndex = 0;

  function renderTestimonial() {
    if (!testQuote || !testimonials.length) return;
    var t = testimonials[testIndex];
    testQuote.textContent = t.quote;
    if (testName)  testName.textContent  = t.name;
    if (testInfo)  testInfo.textContent  = t.info;
    if (testWrap) { testWrap.classList.remove('animate-fade-in'); void testWrap.offsetWidth; testWrap.classList.add('animate-fade-in'); }
  }

  renderTestimonial();
  if (testPrev) testPrev.addEventListener('click', function () { testIndex = (testIndex - 1 + testimonials.length) % testimonials.length; renderTestimonial(); });
  if (testNext) testNext.addEventListener('click', function () { testIndex = (testIndex + 1) % testimonials.length;                       renderTestimonial(); });


  // ─── 4. TEAM / EXPERT SLIDER ────────────────────────────────────────────────
  var expertImg  = document.getElementById('expert-img');
  var expertPrev = document.getElementById('prev-expert-btn');
  var expertNext = document.getElementById('next-expert-btn');
  var expertIdx  = 0;

  function renderExpert() {
    if (!expertImg || !team.length) return;
    var m = team[expertIdx];
    if (m.image) { expertImg.src = m.image; expertImg.alt = m.name; }
    expertImg.classList.remove('animate-fade-in');
    void expertImg.offsetWidth;
    expertImg.classList.add('animate-fade-in');
  }

  renderExpert();
  if (expertPrev) expertPrev.addEventListener('click', function (e) { e.stopPropagation(); expertIdx = (expertIdx - 1 + team.length) % team.length; renderExpert(); });
  if (expertNext) expertNext.addEventListener('click', function (e) { e.stopPropagation(); expertIdx = (expertIdx + 1) % team.length;               renderExpert(); });


  // ─── 5. ABOUT BACKGROUND SLIDESHOW (crossfade) ──────────────────────────────
  var aboutSlides = document.querySelectorAll('.about-slide');
  var aboutPrev   = document.getElementById('prev-about-btn');
  var aboutNext   = document.getElementById('next-about-btn');
  var aboutIdx    = 0;
  var aboutTimer  = null;

  function showAboutSlide(n) {
    if (!aboutSlides.length) return;
    aboutSlides[aboutIdx].classList.remove('opacity-100');
    aboutSlides[aboutIdx].classList.add('opacity-0');
    aboutIdx = (n + aboutSlides.length) % aboutSlides.length;
    aboutSlides[aboutIdx].classList.remove('opacity-0');
    aboutSlides[aboutIdx].classList.add('opacity-100');
  }

  function aboutAutoplay() {
    clearInterval(aboutTimer);
    aboutTimer = setInterval(function () { showAboutSlide(aboutIdx + 1); }, 5500);
  }

  if (aboutSlides.length > 1) {
    aboutAutoplay();
    if (aboutPrev) aboutPrev.addEventListener('click', function () { showAboutSlide(aboutIdx - 1); aboutAutoplay(); });
    if (aboutNext) aboutNext.addEventListener('click', function () { showAboutSlide(aboutIdx + 1); aboutAutoplay(); });
  }


  // ─── 6. OUR PROJECTS GALLERY (horizontal scroll) ────────────────────────────
  var gallery     = document.getElementById('projects-gallery');
  var galleryPrev = document.getElementById('gallery-prev');
  var galleryNext = document.getElementById('gallery-next');

  if (gallery) {
    var step = function () { return Math.round(gallery.clientWidth * 0.8); };
    if (galleryPrev) galleryPrev.addEventListener('click', function () { gallery.scrollBy({ left: -step(), behavior: 'smooth' }); });
    if (galleryNext) galleryNext.addEventListener('click', function () { gallery.scrollBy({ left:  step(), behavior: 'smooth' }); });
  }

});
