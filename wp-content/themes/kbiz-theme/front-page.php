<?php get_header(); ?>

<?php
$img = get_template_directory_uri() . '/assets/images';

// Services loop
$services_q = new WP_Query( array(
    'post_type'      => 'kbiz_service',
    'posts_per_page' => 3,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
    'no_found_rows'  => true,
) );
?>

  <!-- ── Hero ─────────────────────────────────────────────────────────────── -->
  <section class="relative flex min-h-screen w-full flex-col overflow-hidden">
    <div class="absolute inset-0 z-10" style="background: linear-gradient(90deg, rgba(178,0,255,0.85) 0%, rgba(184,0,255,0.62) 30%, rgba(184,0,255,0.22) 52%, rgba(184,0,255,0) 70%);"></div>
    <div class="absolute inset-0 z-0">
      <img src="<?php echo $img; ?>/hero-nhatrang.jpg" alt="Nha Trang city skyline" class="h-full w-full object-cover object-[50%_44%]" />
    </div>
    <div class="relative z-20 flex h-full w-full flex-col justify-center px-6 md:px-[100px]" style="min-height: inherit;">
      <h1 class="hero-animate max-w-[720px] font-helv text-4xl font-medium leading-tight tracking-[-1px] text-white md:text-[68px] md:leading-[1.22]">
        INNOVATIVE CONSULTING FOR A SMARTER GROWTH
      </h1>
      <p class="hero-animate hero-animate-delay-1 mt-4 md:mt-6 max-w-[700px] font-helv text-base leading-6 text-white md:text-[28px] md:leading-[40px]">
        As experts from Khánh Hòa, we're here to be your consulting partner on the business journey
      </p>
      <div class="hero-animate hero-animate-delay-2 mt-8 md:mt-12">
        <a href="<?php echo home_url( '/projects/' ); ?>" class="group flex items-center gap-4 md:gap-6">
          <div class="flex h-11 w-11 md:h-[60px] md:w-[60px] items-center justify-center transition-colors duration-300 bg-[#B7FCD7] text-[#0C0C0C] group-hover:bg-white">
            <svg width="24" height="24" viewBox="20 41.091 160 117.822" fill="currentColor">
              <path d="M28 92h-8v16h8V92zm149.657 13.657a8 8 0 0 0 0-11.314l-50.912-50.912a8 8 0 0 0-11.314 11.314L160.687 100l-45.255 45.255a8 8 0 0 0 11.314 11.314l50.911-50.912zM28 108h144V92H28v16z" />
            </svg>
          </div>
          <span class="font-mono text-xs md:text-base uppercase tracking-[0.18em] text-[#B7FCD7] group-hover:opacity-80">View Projects</span>
        </a>
      </div>
    </div>
  </section>

  <!-- ── Services ──────────────────────────────────────────────────────────── -->
  <section id="services" class="relative w-full bg-[#E8FFF3] py-20">

    <!-- Shape divider top -->
    <div class="pointer-events-none absolute left-0 z-10 w-full overflow-hidden top-0" style="height: 72px; opacity: 0.84;">
      <div class="absolute left-0 w-full" style="height: 72px; opacity: 0.25; background-image: url('data:image/svg+xml,%3Csvg preserveAspectRatio=\'none\' viewBox=\'0 100 1920 200\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath fill=\'%23B800FF\' d=\'M1920 300 0 100v200h1920z\'/%3E%3C/svg%3E'); background-size: 100% 100%; transform: scale(-1,-1); top: 0;"></div>
      <div class="absolute left-0 w-full" style="height: 58px; opacity: 0.33; background-image: url('data:image/svg+xml,%3Csvg preserveAspectRatio=\'none\' viewBox=\'0 100 1920 200\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath fill=\'%23B800FF\' d=\'M1920 300 0 100v200h1920z\'/%3E%3C/svg%3E'); background-size: 100% 100%; transform: scale(-1,-1); top: 0;"></div>
      <div class="absolute left-0 w-full" style="height:  44px; opacity: 0.50; background-image: url('data:image/svg+xml,%3Csvg preserveAspectRatio=\'none\' viewBox=\'0 100 1920 200\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath fill=\'%23B800FF\' d=\'M1920 300 0 100v200h1920z\'/%3E%3C/svg%3E'); background-size: 100% 100%; transform: scale(-1,-1); top: 0;"></div>
      <div class="absolute left-0 w-full" style="height:  30px; opacity: 1.00; background-image: url('data:image/svg+xml,%3Csvg preserveAspectRatio=\'none\' viewBox=\'0 100 1920 200\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath fill=\'%23B800FF\' d=\'M1920 300 0 100v200h1920z\'/%3E%3C/svg%3E'); background-size: 100% 100%; transform: scale(-1,-1); top: 0; z-index: 1;"></div>
    </div>

    <div class="relative z-20 w-full px-6 md:px-10 mt-16">
      <div class="mb-2 flex items-center gap-2" data-animate>
        <svg width="16" height="16" viewBox="2.665 2.667 10.667 10.666" fill="#005E2C"><path d="M7.999 2.667 13.332 8l-5.333 5.333H2.665V2.667z"/></svg>
        <h2 class="text-sm font-bold uppercase tracking-[0.2em] text-[#005E2C]">Our Services</h2>
      </div>
      <h3 class="mb-12 text-3xl leading-tight text-[#A000C4] md:text-4xl" data-animate>
        Diverse solutions tailored to your business
      </h3>

      <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
        <?php if ( $services_q->have_posts() ) :
            $delay = 1;
            while ( $services_q->have_posts() ) : $services_q->the_post();
                $thumb_file = get_post_meta( get_the_ID(), 'thumbnail_filename', true );
                $thumb = $thumb_file ? $img . '/' . $thumb_file : '';
        ?>
        <div class="flex flex-col items-center text-center" data-animate data-animate-delay="<?php echo $delay; ?>">
          <div class="mb-6 aspect-[4/3] w-full overflow-hidden">
            <?php if ( $thumb ) : ?>
            <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>" class="h-full w-full object-cover" />
            <?php endif; ?>
          </div>
          <h4 class="mb-3 flex min-h-14 items-center justify-center px-2 text-xl md:text-2xl font-bold uppercase tracking-wider text-[#A000C4]">
            <?php the_title(); ?>
          </h4>
          <div class="mb-4 min-h-[88px] px-4 text-sm leading-[22px] text-gray-600 [&>p]:m-0">
            <?php the_excerpt(); ?>
          </div>
          <a href="<?php the_permalink(); ?>" class="mt-auto rounded-lg bg-[#A000C4] px-8 py-3 text-sm font-bold text-white transition-colors hover:bg-[#8600A4]">
            Read More
          </a>
        </div>
        <?php   $delay++;
            endwhile;
            wp_reset_postdata();
        endif; ?>
      </div>
    </div>
  </section>

  <!-- ── Stripe band (top of About banner) ─────────────────────────────────── -->
  <div class="relative h-[56px] w-full bg-[#E8FFF3]">
    <div class="pointer-events-none absolute left-0 z-10 w-full overflow-hidden bottom-0" style="height: 56px;">
      <div class="absolute left-0 w-full" style="height:  56px; opacity: 0.25; background-image: url('data:image/svg+xml,%3Csvg preserveAspectRatio=\'none\' viewBox=\'0 100 1920 200\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath fill=\'%23B800FF\' d=\'M1920 300 0 100v200h1920z\'/%3E%3C/svg%3E'); background-size: 100% 100%; bottom: 0;"></div>
      <div class="absolute left-0 w-full" style="height:  42px; opacity: 0.33; background-image: url('data:image/svg+xml,%3Csvg preserveAspectRatio=\'none\' viewBox=\'0 100 1920 200\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath fill=\'%23B800FF\' d=\'M1920 300 0 100v200h1920z\'/%3E%3C/svg%3E'); background-size: 100% 100%; bottom: 0;"></div>
      <div class="absolute left-0 w-full" style="height:  28px; opacity: 0.50; background-image: url('data:image/svg+xml,%3Csvg preserveAspectRatio=\'none\' viewBox=\'0 100 1920 200\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath fill=\'%23B800FF\' d=\'M1920 300 0 100v200h1920z\'/%3E%3C/svg%3E'); background-size: 100% 100%; bottom: 0;"></div>
      <div class="absolute left-0 w-full" style="height:  14px; opacity: 1.00; background-image: url('data:image/svg+xml,%3Csvg preserveAspectRatio=\'none\' viewBox=\'0 100 1920 200\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath fill=\'%23B800FF\' d=\'M1920 300 0 100v200h1920z\'/%3E%3C/svg%3E'); background-size: 100% 100%; bottom: 0; z-index: 1;"></div>
    </div>
  </div>

  <!-- ── Work with Passion (About banner + background slideshow) ───────────── -->
  <?php
  // Slides: ảnh local trong assets/images
  $about_slides = array(
      'about-slide-1.jpg',
      'about-slide-2.jpg',
      'about-slide-3.jpg',
      'about-slide-4.jpg',
      'about-slide-5.jpg',
      'about-slide-6.jpg',
      'about-slide-7.jpg',
      'about-slide-8.jpg',
      'about-slide-9.png',
  );
  ?>
  <section id="about" class="relative flex h-[520px] md:h-[720px] w-full flex-col overflow-hidden">
    <div class="absolute inset-0 z-0">
      <?php foreach ( $about_slides as $i => $slide ) :
          if ( ! file_exists( get_template_directory() . '/assets/images/' . $slide ) ) continue;
          $src = $img . '/' . $slide;
      ?>
      <img src="<?php echo esc_url( $src ); ?>" alt="K-Biz team" <?php echo $i > 0 ? 'loading="lazy"' : ''; ?>
           class="about-slide absolute inset-0 h-full w-full object-cover transition-opacity duration-1000 <?php echo $i === 0 ? 'opacity-100' : 'opacity-0'; ?>" />
      <?php endforeach; ?>
    </div>
    <div class="absolute inset-0 z-10" style="background: linear-gradient(90deg, rgba(123,0,170,0.7) 0%, rgba(184,0,255,0.31) 62%, rgba(184,0,255,0.28) 72%, rgba(243,248,240,0) 85%);"></div>
    <div class="relative z-20 flex h-full w-full flex-col justify-center px-6 md:px-[70px]">
      <div class="mb-3 flex items-center gap-3" data-animate>
        <svg width="14" height="14" viewBox="2.665 2.667 10.667 10.666" fill="#DBFDEB"><path d="M7.999 2.667 13.332 8l-5.333 5.333H2.665V2.667z"/></svg>
        <h2 class="font-mono text-base uppercase tracking-[0.05em] text-[#DBFDEB] md:text-[20px]">About K-Biz Consulting</h2>
      </div>
      <h2 class="mb-5 font-helv text-4xl font-normal leading-none tracking-[-1.5px] text-[#DBFDEB] md:text-[42px]" data-animate>WORK WITH PASSION</h2>
      <p class="max-w-[760px] font-helv text-base leading-6 tracking-[-0.6px] text-[#DBFDEB] md:text-[20px]" data-animate>
        With decades of extensive industry experience supporting organisations through critical challenges, our teams of professionals provide concrete, actionable advice to design and guide strategy.
      </p>
      <a href="<?php echo home_url( '/about-us/' ); ?>" class="group mt-14 flex items-center gap-5 md:mt-24" data-animate>
        <div class="flex h-10 w-10 items-center justify-center transition-colors duration-300 bg-[#B7FCD7] text-[#0C0C0C] group-hover:bg-white">
          <svg width="18" height="18" viewBox="20 41.091 160 117.822" fill="currentColor">
            <path d="M28 92h-8v16h8V92zm149.657 13.657a8 8 0 0 0 0-11.314l-50.912-50.912a8 8 0 0 0-11.314 11.314L160.687 100l-45.255 45.255a8 8 0 0 0 11.314 11.314l50.911-50.912zM28 108h144V92H28v16z"/>
          </svg>
        </div>
        <span class="font-mono text-xs uppercase tracking-[0.15em] text-[#DBFDEB] group-hover:opacity-80 md:text-sm">Learn More</span>
      </a>
    </div>
    <button type="button" id="prev-about-btn" class="absolute left-4 top-1/2 z-30 -translate-y-1/2 cursor-pointer p-2 text-black opacity-70 transition-opacity hover:opacity-100 md:left-[56px]" aria-label="Previous slide">
      <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
    </button>
    <button type="button" id="next-about-btn" class="absolute right-4 top-1/2 z-30 -translate-y-1/2 cursor-pointer p-2 text-black opacity-70 transition-opacity hover:opacity-100 md:right-[56px]" aria-label="Next slide">
      <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
    </button>
  </section>

  <!-- ── Stripe band (bottom of About banner) ──────────────────────────────── -->
  <div class="relative h-[56px] w-full bg-[#DBFDEB]">
    <div class="pointer-events-none absolute left-0 z-10 w-full overflow-hidden top-0" style="height: 56px;">
      <div class="absolute left-0 w-full" style="height:  56px; opacity: 0.25; background-image: url('data:image/svg+xml,%3Csvg preserveAspectRatio=\'none\' viewBox=\'0 100 1920 200\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath fill=\'%23B800FF\' d=\'M1920 300 0 100v200h1920z\'/%3E%3C/svg%3E'); background-size: 100% 100%; transform: scale(-1,-1); top: 0;"></div>
      <div class="absolute left-0 w-full" style="height:  42px; opacity: 0.33; background-image: url('data:image/svg+xml,%3Csvg preserveAspectRatio=\'none\' viewBox=\'0 100 1920 200\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath fill=\'%23B800FF\' d=\'M1920 300 0 100v200h1920z\'/%3E%3C/svg%3E'); background-size: 100% 100%; transform: scale(-1,-1); top: 0;"></div>
      <div class="absolute left-0 w-full" style="height:  28px; opacity: 0.50; background-image: url('data:image/svg+xml,%3Csvg preserveAspectRatio=\'none\' viewBox=\'0 100 1920 200\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath fill=\'%23B800FF\' d=\'M1920 300 0 100v200h1920z\'/%3E%3C/svg%3E'); background-size: 100% 100%; transform: scale(-1,-1); top: 0;"></div>
      <div class="absolute left-0 w-full" style="height:  14px; opacity: 1.00; background-image: url('data:image/svg+xml,%3Csvg preserveAspectRatio=\'none\' viewBox=\'0 100 1920 200\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath fill=\'%23B800FF\' d=\'M1920 300 0 100v200h1920z\'/%3E%3C/svg%3E'); background-size: 100% 100%; transform: scale(-1,-1); top: 0; z-index: 1;"></div>
    </div>
  </div>

  <!-- ── Case Studies & Projects ───────────────────────────────────────────── -->
  <!-- Section header: Recent Projects (khối nền nhạt, tách riêng) -->
  <div class="w-full bg-[#DBFDEB]">
    <div class="w-full px-10 pt-10 pb-10 md:pt-14 md:pb-12" data-animate>
      <div class="mb-3 flex items-center gap-3">
        <svg width="14" height="14" viewBox="2.665 2.667 10.667 10.666" fill="#0C0C0C"><path d="M7.999 2.667 13.332 8l-5.333 5.333H2.665V2.667z"/></svg>
        <h2 class="font-mono text-sm uppercase tracking-[0.1em] text-[#0C0C0C] md:text-base">Recent Projects</h2>
      </div>
      <h3 class="font-helv text-3xl font-normal leading-tight tracking-[-1px] text-[#A000C4] md:text-[40px]">
        Discover our latest projects &amp; case studies
      </h3>
    </div>
  </div>

  <section id="projects" class="relative w-full bg-[#D0FCE5] pb-6 md:pb-8">
    <div class="w-full px-10">

      <!-- Slider 1: Case Studies -->
      <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 pt-6 md:pt-8">
        <div class="flex flex-col justify-between min-h-[420px] lg:col-span-5 pr-0 lg:pr-8">
          <div id="case-studies-text-container" class="animate-fade-in" data-animate>
            <!-- Populated by sliders.js -->
          </div>
          <div class="mt-12 flex self-start bg-white shadow-sm">
            <button type="button" id="prev-case-study-btn" class="border-r border-gray-100 px-6 py-4 text-black transition-colors hover:bg-gray-50 cursor-pointer" aria-label="Previous slide">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            </button>
            <button type="button" id="next-case-study-btn" class="px-6 py-4 text-black transition-colors hover:bg-gray-50 cursor-pointer" aria-label="Next slide">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
          </div>
        </div>
        <div class="h-[380px] overflow-hidden shadow-lg lg:col-span-7 md:h-[480px]" id="case-studies-image-container" data-animate>
          <!-- Populated by sliders.js -->
        </div>
      </div>

    </div>

  </section>

  <!-- ── Our Projects: header + collage gallery ────────────────────────────── -->
  <div class="w-full bg-[#DBFDEB]">
    <div class="w-full px-10 pt-10 pb-8 md:pt-14 md:pb-10" data-animate>
      <div class="mb-3 flex items-center gap-3">
        <svg width="14" height="14" viewBox="2.665 2.667 10.667 10.666" fill="#0C0C0C"><path d="M7.999 2.667 13.332 8l-5.333 5.333H2.665V2.667z"/></svg>
        <h2 class="font-mono text-sm uppercase tracking-[0.1em] text-[#0C0C0C] md:text-base">Recent Projects</h2>
      </div>
      <h3 class="font-helv text-3xl font-normal leading-tight tracking-[-1px] text-[#A000C4] md:text-[40px]">Our Projects</h3>
    </div>
  </div>

  <div class="relative w-full bg-white px-2 py-2" data-animate>
    <div id="projects-gallery" class="no-scrollbar flex h-[420px] gap-2 overflow-x-auto scroll-smooth md:h-[520px]">

      <!-- Cột A: Vân Phong lớn + 2 ô nhỏ bên dưới -->
      <div class="flex h-full w-[85vw] shrink-0 flex-col gap-2 md:w-[41vw]">
        <div class="h-[59%] overflow-hidden"><img src="<?php echo $img; ?>/project-vanphong.jpg" alt="Van Phong 1 BOT Thermal Power Plant" class="h-full w-full object-cover" /></div>
        <div class="flex h-[41%] gap-2">
          <div class="w-1/2 overflow-hidden"><img src="<?php echo $img; ?>/project-australis.jpg" alt="Australis Aquaculture" loading="lazy" class="h-full w-full object-cover" /></div>
          <div class="w-1/2 overflow-hidden"><img src="<?php echo $img; ?>/project-khanhhoa.jpg" alt="Khanh Hoa General Hospital" loading="lazy" class="h-full w-full object-cover" /></div>
        </div>
      </div>

      <!-- Cột B: 2 ô đứng + Ana Mandara ngang bên dưới -->
      <div class="flex h-full w-[70vw] shrink-0 flex-col gap-2 md:w-[32vw]">
        <div class="flex h-[59%] gap-2">
          <div class="w-1/2 overflow-hidden"><img src="<?php echo $img; ?>/project-hospital.png" alt="Saigon Nha Trang General Hospital" loading="lazy" class="h-full w-full object-cover" /></div>
          <div class="w-1/2 overflow-hidden"><img src="<?php echo $img; ?>/project-olympia.jpg" alt="Olympia General Clinic" loading="lazy" class="h-full w-full object-cover" /></div>
        </div>
        <div class="h-[41%] overflow-hidden"><img src="<?php echo $img; ?>/project-anamandara.jpg" alt="Ana Mandara Resort" loading="lazy" class="h-full w-full object-cover" /></div>
      </div>

      <!-- Cột C: Mia + logo Karmsund -->
      <div class="flex h-full w-[45vw] shrink-0 flex-col gap-2 md:w-[20vw]">
        <div class="h-[59%] overflow-hidden"><img src="<?php echo $img; ?>/project-mia.jpg" alt="Mia Resort Nha Trang" loading="lazy" class="h-full w-full object-cover" /></div>
        <div class="h-[41%] overflow-hidden bg-white"><img src="<?php echo $img; ?>/project-karmsund.jpg" alt="Karmsund Maritime Vietnam" loading="lazy" class="h-full w-full object-contain" /></div>
      </div>

      <!-- Cột D -->
      <div class="flex h-full w-[45vw] shrink-0 flex-col gap-2 md:w-[20vw]">
        <div class="h-[59%] overflow-hidden"><img src="<?php echo $img; ?>/project-ecotourism.jpg" alt="Ecotourism Project" loading="lazy" class="h-full w-full object-cover" /></div>
        <div class="h-[41%] overflow-hidden"><img src="<?php echo $img; ?>/project-vinhphat.jpg" alt="Vinh Phat Flour" loading="lazy" class="h-full w-full object-cover" /></div>
      </div>

      <!-- Cột E -->
      <div class="flex h-full w-[45vw] shrink-0 flex-col gap-2 md:w-[20vw]">
        <div class="h-[59%] overflow-hidden"><img src="<?php echo $img; ?>/project-cho-dam.jpg" alt="Cho Dam Market" loading="lazy" class="h-full w-full object-cover" /></div>
        <div class="h-[41%] overflow-hidden"><img src="<?php echo $img; ?>/project-z596.jpg" alt="K-Biz project" loading="lazy" class="h-full w-full object-cover" /></div>
      </div>

    </div>
    <button type="button" id="gallery-prev" class="absolute left-4 top-1/2 z-10 -translate-y-1/2 cursor-pointer p-2 text-white drop-shadow-md opacity-80 transition-opacity hover:opacity-100" aria-label="Previous">
      <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
    </button>
    <button type="button" id="gallery-next" class="absolute right-4 top-1/2 z-10 -translate-y-1/2 cursor-pointer p-2 text-white drop-shadow-md opacity-80 transition-opacity hover:opacity-100" aria-label="Next">
      <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
    </button>
  </div>

  <!-- ── Testimonials ───────────────────────────────────────────────────────── -->
  <section class="relative w-full bg-gradient-to-b from-[#D0FCE5] to-[#E9D6FF] py-20 md:py-24 overflow-hidden">
    <div class="relative mx-auto w-full max-w-[1440px] px-10">
      <div class="flex items-center justify-between mb-8 relative z-20">
        <div class="flex-1 text-center">
          <span class="text-xs font-bold uppercase tracking-[0.25em] text-[#9B7C56]">WHAT CLIENTS SAY</span>
        </div>
        <div class="absolute right-0 top-0 flex items-center bg-transparent gap-3 md:gap-4">
          <button type="button" id="prev-testimonial-btn" class="text-black hover:opacity-70 transition-opacity cursor-pointer p-1" aria-label="Previous testimonial">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
          </button>
          <button type="button" id="next-testimonial-btn" class="text-black hover:opacity-70 transition-opacity cursor-pointer p-1" aria-label="Next testimonial">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </button>
        </div>
      </div>
      <div id="testimonial-container" class="mx-auto max-w-[1000px] text-center px-4 relative z-10" data-animate>
        <h3 id="testimonial-quote" class="mb-8 text-2xl font-bold leading-snug tracking-[-1px] text-[#3D0055] md:text-[36px] md:leading-[52px]"></h3>
        <p  id="testimonial-name" class="text-base font-bold text-[#3D0055] md:text-lg"></p>
        <p  id="testimonial-info" class="mt-1 text-sm font-medium text-[#3D0055] opacity-80 md:text-base"></p>
      </div>
    </div>
  </section>

  <!-- ── Stripe band (top of Expert section) ───────────────────────────────── -->
  <div class="relative h-[120px] w-full bg-[#D0FCE5] overflow-hidden">
    <div class="ejT4cR urGGgL" style="--divider-height__: 50px; --divider-pin-layer-height__: 20px; --divider-layers-y__: 1; --divider-layers-x__: 0px; --divider-offset-x__: 0px; --divider-pin-border__: 0px; --divider-top-color: #E9D6FF; --divider-top-image: url(&quot;data:image/svg+xml,%3Csvg preserveAspectRatio='none' viewBox='0 0 1920 120' xmlns='http://www.w3.org/2000/svg'%3E%3Cpolygon fill='%23E9D6FF' points='0,0 1920,0 960,120' /%3E%3C/svg%3E&quot;); --divider-top-size: 100% 100%; --divider-height-container: 120px;">
      <div style="--divider-layer-i: 3" class="MjZwZE"></div>
      <div style="--divider-layer-i: 2" class="MjZwZE"></div>
      <div style="--divider-layer-i: 1" class="MjZwZE"></div>
      <div style="--divider-layer-i: 0" class="MjZwZE"></div>
    </div>
  </div>

  <!-- ── Meet Our Expert ───────────────────────────────────────────────────── -->
  <section class="relative w-full bg-[#D0FCE5] py-16">
    <div class="w-full px-10">
      <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 w-full">

        <div class="relative flex items-center justify-center min-h-[420px] lg:col-span-7 w-full" data-animate>
          <div class="absolute inset-0 flex flex-col justify-center items-center pointer-events-none select-none z-0" style="padding-left: 18%;">
            <span class="text-[72px] md:text-[100px] lg:text-[115px] font-black leading-[0.95] text-[#B800FF] tracking-tight text-center">
              MEET<br />OUR<br />EXPERT
            </span>
          </div>
          <div class="absolute left-0 top-1/2 -translate-y-1/2 z-10 w-full max-w-[360px] pointer-events-none pr-4">
            <div class="mb-4 flex items-center gap-2">
              <svg width="8" height="8" viewBox="0 0 24 24" fill="#005E2C"><path d="M8 5v14l11-7z"/></svg>
              <span class="text-xs font-extrabold uppercase tracking-[0.25em] text-[#005E2C]">K-BIZ MEMBERS</span>
            </div>
            <p class="text-sm md:text-base font-semibold leading-relaxed text-[#005E2C]">
              We've successfully supported numerous projects, contributed to local reforms, and built a strong reputation for trust and expertise.
            </p>
          </div>
        </div>

        <div class="lg:col-span-5 flex justify-center w-full" data-animate>
          <div class="relative w-[340px] h-[340px] md:w-[420px] md:h-[420px] bg-[#B7FCD7] overflow-hidden rounded-sm shadow-md flex items-center justify-center">
            <div class="absolute top-5 left-5 z-20 opacity-70">
              <img src="<?php echo $img; ?>/logo.png" alt="K-Biz Logo" class="h-9 object-contain" />
            </div>
            <div class="absolute inset-y-0 left-0 w-1/3 z-0 flex items-center justify-start opacity-[0.22] pl-3">
              <svg width="100" height="200" viewBox="0 0 100 200" fill="none" stroke="#B800FF" stroke-width="24" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 20l60 80-60 80"/>
              </svg>
            </div>
            <img id="expert-img" src="<?php echo $img; ?>/avatar-hang.png" alt="K-Biz Expert" class="absolute inset-0 h-full w-full object-cover z-10" />
            <div class="absolute bottom-5 right-5 z-20 flex gap-2">
              <button type="button" id="prev-expert-btn" class="flex h-8 w-8 items-center justify-center rounded-full border border-white/60 text-white hover:border-white hover:bg-white/10 transition-all cursor-pointer" aria-label="Previous expert">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 19l-7-7 7-7"/></svg>
              </button>
              <button type="button" id="next-expert-btn" class="flex h-8 w-8 items-center justify-center rounded-full border border-white/60 text-white hover:border-white hover:bg-white/10 transition-all cursor-pointer" aria-label="Next expert">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 5l7 7-7 7"/></svg>
              </button>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- CTA -->
  <?php get_template_part( 'template-parts/cta-section' ); ?>

<?php get_footer(); ?>
