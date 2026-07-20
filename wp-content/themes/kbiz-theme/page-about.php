<?php
/*
 * Template Name: About Us
 */
get_header();
$img = get_template_directory_uri() . '/assets/images';
$vid = content_url( 'uploads/kbiz-videos' );

// Collect all team members upfront so we can split the layout
$team_members = array();
$team_q = new WP_Query( array(
    'post_type'      => 'kbiz_team',
    'posts_per_page' => -1,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
    'no_found_rows'  => true,
) );
while ( $team_q->have_posts() ) {
    $team_q->the_post();
    $thumb_file = get_post_meta( get_the_ID(), 'thumbnail_filename', true );
    $team_members[] = array(
        'name'  => get_the_title(),
        'image' => $thumb_file ? $img . '/' . $thumb_file : '',
        'role'  => get_post_meta( get_the_ID(), 'role', true ),
    );
}
wp_reset_postdata();
?>

<main class="w-full bg-white flex flex-col items-center">

  <!-- ── Hero image ───────────────────────────────────────────────────────── -->
  <section class="relative flex min-h-screen w-full items-end overflow-hidden bg-black">
    <img src="<?php echo $img; ?>/about-office.jpg" alt="K-Biz Office"
         class="absolute inset-0 h-full w-full object-cover z-10" />
    <div class="absolute inset-0 bg-black/35 z-10"></div>
    <div class="relative z-20 w-full pb-12 pt-24 px-6 md:px-10">
      <div class="mb-3 flex items-center gap-2">
        <svg width="10" height="10" viewBox="0 0 24 24" fill="white" class="opacity-90"><path d="M8 5v14l11-7z"/></svg>
        <span class="text-xs font-bold uppercase tracking-[0.25em] text-white opacity-90 hero-animate">ABOUT KBIZ CONSULTING</span>
      </div>
      <h1 class="whitespace-nowrap text-5xl font-bold leading-tight text-[#B800FF] md:text-[72px] md:leading-[1.1] hero-animate hero-animate-delay-1">
        We build projects that last
      </h1>
    </div>
  </section>

  <!-- ── Intro + Mission / Vision ───────────────────────────────────────── -->
  <section class="w-full">
    <div class="grid grid-cols-1 md:grid-cols-2">
      <div class="flex flex-col justify-center bg-gradient-to-r from-[#e5afff] to-[#fcf4ff] px-10 py-12 md:px-16 md:py-16 gap-5" data-animate>
        <p class="text-lg leading-[1.7] text-black font-semibold">
          <strong class="text-[#b70dfc]">Established in 2005,</strong> K-Biz is Khánh Hòa's first business consulting firm, specializing in comprehensive development services for both domestic and international businesses in the region. Whether you are a startup founder or a potential investor, we help you navigate every step efficiently — connecting the right people with the right opportunities. Our office is in the heart of Nha Trang.
        </p>
        <p class="text-base leading-[1.7] text-black font-medium">
          K-Biz's core principle is to grow alongside our clients. We work closely with each business to deliver practical, tailored solutions that resolve existing challenges and open the door to new opportunities.
        </p>
      </div>
      <div class="flex flex-col">
        <div class="bg-[#b9fcd8] px-6 py-10 md:px-10 md:py-12 flex-1" data-animate>
          <h2 class="mb-4 text-2xl font-normal text-[#b70dfc] md:text-[28px]">Our Mission</h2>
          <p class="text-base leading-[1.5] text-black font-medium">
            To be a trusted partner for businesses in Khánh Hòa — helping them achieve sustainable growth, maintain full legal compliance, and minimize legal risk.
          </p>
        </div>
        <div class="bg-[#e6aafd] px-6 py-10 md:px-10 md:py-12 flex-1" data-animate>
          <h2 class="mb-4 text-2xl font-normal text-[#b70dfc] md:text-[28px]">Our Vision</h2>
          <p class="text-base leading-[1.5] text-black font-medium">
            To foster the sustainable development of Khánh Hòa's business environment and contribute to the overall growth of the broader business community. Through high-quality consulting, local expertise, and a dedicated team, K-Biz delivers reliable support every step of the way.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- ── About K-Biz: track record + civic role ─────────────────────────── -->
  <section class="w-full bg-white py-14 md:py-20 px-6 md:px-16 lg:px-28 xl:px-40">
    <div class="grid grid-cols-1 gap-10 md:grid-cols-2 md:gap-16">
      <div data-animate>
        <h2 class="mb-5 text-2xl font-bold text-[#3D0055] md:text-3xl">Who Is K-Biz?</h2>
        <p class="text-base leading-[1.8] text-[#0C0C0C]">
          Since our founding, K-Biz has successfully supported numerous startups and investment projects across Khánh Hòa. We help investors launch business operations quickly and efficiently, saving valuable time. We guide clients to proactively select and apply legal regulations in a way that suits their scale of operations, industry sector, and business plan.
        </p>
      </div>
      <div data-animate>
        <h2 class="mb-5 text-2xl font-bold text-[#3D0055] md:text-3xl">Our Role in the Community</h2>
        <p class="text-base leading-[1.8] text-[#0C0C0C]">
          Beyond consulting, K-Biz actively contributes to improving the local business environment. We serve as a bridge between businesses and local authorities, and between businesses themselves. We participate in annual government-led surveys on business environment assessment and administrative procedure reform — helping shape a more transparent, efficient ecosystem for everyone.
        </p>
      </div>
    </div>
  </section>

  <!-- ── Photo gallery ──────────────────────────────────────────────────── -->
  <section class="w-full bg-white py-12 md:py-16 px-6 md:px-10">
    <div class="flex flex-col gap-2">
      <div class="grid grid-cols-2 gap-2 md:grid-cols-4">
        <?php
        $gallery_row1 = array(
            array( 'src' => 'team-1.jpg',    'alt' => 'K-Biz team at office' ),
            array( 'src' => 'team-2.jpg',    'alt' => 'K-Biz team meeting' ),
            array( 'src' => 'team-3.jpg',    'alt' => 'K-Biz team on site visit' ),
            array( 'src' => 'gallery-1.jpg', 'alt' => 'K-Biz team group photo' ),
        );
        foreach ( $gallery_row1 as $i => $g ) : ?>
        <div class="aspect-[4/5] cursor-pointer overflow-hidden group gallery-item" data-index="<?php echo $i; ?>" data-animate data-animate-delay="<?php echo $i + 1; ?>">
          <img src="<?php echo $img; ?>/<?php echo $g['src']; ?>" alt="<?php echo esc_attr( $g['alt'] ); ?>" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105" />
        </div>
        <?php endforeach; ?>
      </div>
      <div class="grid grid-cols-2 gap-2 md:grid-cols-4">
        <?php
        $gallery_row2 = array(
            array( 'src' => 'gallery-2.jpg',    'alt' => 'K-Biz team at project site' ),
            array( 'src' => 'gallery-3.jpg',    'alt' => 'K-Biz team discussion' ),
            array( 'src' => 'team-group.jpg',   'alt' => 'K-Biz team celebration' ),
            array( 'src' => 'about-office.jpg', 'alt' => 'K-Biz office' ),
        );
        foreach ( $gallery_row2 as $i => $g ) : ?>
        <div class="aspect-video cursor-pointer overflow-hidden group gallery-item" data-index="<?php echo $i + 4; ?>" data-animate data-animate-delay="<?php echo $i + 1; ?>">
          <img src="<?php echo $img; ?>/<?php echo $g['src']; ?>" alt="<?php echo esc_attr( $g['alt'] ); ?>" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105" />
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ── Lightbox ───────────────────────────────────────────────────────── -->
  <div id="lightbox-modal" class="hidden fixed inset-0 z-[999] flex h-full w-full flex-col bg-white">
    <div class="flex w-full items-center justify-between p-6">
      <button class="text-gray-400 hover:text-gray-600 transition-colors" aria-label="Maximize">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg>
      </button>
      <button id="close-lightbox-btn" class="text-gray-400 hover:text-gray-600 transition-colors cursor-pointer" aria-label="Close">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <div class="relative flex flex-1 items-center justify-center px-4 pb-10 min-h-0">
      <button id="prev-lightbox-btn" class="absolute left-0 md:left-4 z-20 flex h-11 w-11 md:h-12 md:w-12 items-center justify-center rounded-full bg-black/5 hover:bg-black/15 text-gray-600 hover:text-black transition-all duration-200 cursor-pointer shadow-sm" aria-label="Previous image">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
      </button>
      <div class="flex h-full w-full max-w-5xl flex-col items-center justify-center gap-4 md:flex-row md:items-center md:gap-8 px-10 md:px-16 min-h-0">
        <div class="flex-1 flex items-center justify-center min-h-0">
          <img id="lightbox-img" src="" alt="" class="max-h-[48vh] md:max-h-[65vh] w-auto max-w-full object-contain rounded-sm shadow-md border border-gray-100 transition-all duration-300" />
        </div>
        <div class="w-full md:w-60 lg:w-72 flex-shrink-0 text-center md:text-left pb-4 md:pb-0">
          <p id="lightbox-caption" class="text-[#0C0C0C] text-xs md:text-sm font-medium leading-relaxed bg-gray-50 md:bg-transparent p-3 md:p-0 rounded-sm">Caption</p>
        </div>
      </div>
      <button id="next-lightbox-btn" class="absolute right-0 md:right-4 z-20 flex h-11 w-11 md:h-12 md:w-12 items-center justify-center rounded-full bg-black/5 hover:bg-black/15 text-gray-600 hover:text-black transition-all duration-200 cursor-pointer shadow-sm" aria-label="Next image">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
      </button>
    </div>
  </div>

  <!-- ── Why Choose K-Biz? ─────────────────────────────────────────────── -->
  <section class="w-full bg-white pb-16 md:pb-20 px-6 md:px-10">
    <h2 class="mb-10 text-center text-3xl font-bold text-[#005E2C] md:text-4xl" data-animate>Our Key Differentiators</h2>
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <?php
      $differentiators = array(
          array(
              'bg'    => 'bg-[#E8FFF3]',
              'title' => 'Local Knowledge',
              'icon'  => '<path d="M12 21s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
              'text'  => 'As a firm established in Khánh Hòa, K-Biz brings deep knowledge of the local business environment in Nha Trang – Khánh Hòa. Our consultants are local professionals with up-to-date expertise in law, investment, finance, and taxation — helping clients navigate regulations and market entry with confidence.',
          ),
          array(
              'bg'    => 'bg-[#E7AAFF]',
              'title' => 'Business Connections',
              'icon'  => '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.59 13.51l6.83 3.98M15.41 6.51l-6.82 3.98"/>',
              'text'  => "At K-Biz, you gain access to Khánh Hòa's business community — our partners, clients, and peers. Building mutual understanding creates opportunities for business-to-business cooperation and stronger ties between businesses and local authorities.",
          ),
          array(
              'bg'    => 'bg-[#E8FFF3]',
              'title' => 'Depth of Experience',
              'icon'  => '<circle cx="12" cy="9" r="6"/><path d="M9 14.8V22l3-3 3 3v-7.2"/>',
              'text'  => 'Our consulting team holds at least 15 years of experience in their respective fields, with a strong record advising foreign-invested enterprises. K-Biz has also been selected by local government agencies to conduct business environment and administrative reform surveys.',
          ),
          array(
              'bg'    => 'bg-[#E7AAFF]',
              'title' => 'Time & Cost Savings',
              'icon'  => '<circle cx="12" cy="12" r="10"/><path d="M9 12l2 2 4-4"/>',
              'text'  => 'Working with K-Biz saves you significant time and resources. We handle legal and administrative procedures end-to-end — and, more importantly, guide you on how to apply regulations in a way that best aligns with your investment goals and business plan.',
          ),
          array(
              'bg'    => 'bg-[#E8FFF3]',
              'title' => 'Commitment & Responsibility',
              'icon'  => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
              'text'  => 'We collaborate in a spirit of goodwill and partnership, with a high standard of commitment and accountability. We want each client — empowered with the right knowledge and confidence — to choose the solution that best drives their own success.',
          ),
      );
      foreach ( $differentiators as $d_idx => $d ) : ?>
      <div class="flex flex-col items-center rounded-2xl px-10 py-14 md:px-12 md:py-16 text-center <?php echo $d['bg']; ?>" data-animate data-animate-delay="<?php echo $d_idx + 1; ?>">
        <div class="mb-5">
          <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#0C0C0C" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><?php echo $d['icon']; ?></svg>
        </div>
        <h3 class="mb-4 text-xl font-bold text-[#0C0C0C]"><?php echo esc_html( $d['title'] ); ?></h3>
        <p class="text-sm leading-[1.5] text-[#0C0C0C]"><?php echo esc_html( $d['text'] ); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- ── Team ───────────────────────────────────────────────────────────── -->
  <?php if ( ! empty( $team_members ) ) : ?>
  <section class="w-full bg-white pb-16 md:pb-20 px-6 md:px-10">
    <div class="mb-12 text-center" data-animate>
      <h2 class="mb-4 text-3xl font-bold text-[#3D0055] md:text-4xl">K-Biz Team</h2>
      <p class="mx-auto max-w-2xl text-base leading-[1.8] text-[#0C0C0C]">
        Meet the dedicated professionals behind K-Biz. Our team combines decades of local expertise across law, investment, accounting, and business development — working together with a shared commitment to your success.
      </p>
    </div>
    <?php
    $row1 = array_slice( $team_members, 0, 4 );
    $row2 = array_slice( $team_members, 4 );
    ?>
    <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
      <?php foreach ( $row1 as $t_idx => $t ) : ?>
      <article class="flex flex-col items-center text-center" data-animate data-animate-delay="<?php echo $t_idx + 1; ?>">
        <div class="relative mb-6 flex w-full overflow-hidden">
          <?php if ( $t['image'] ) : ?>
          <img src="<?php echo esc_url( $t['image'] ); ?>" alt="<?php echo esc_attr( $t['name'] ); ?>" class="w-full h-auto object-cover" />
          <?php endif; ?>
        </div>
        <h3 class="mb-2 text-lg font-bold text-[#0C0C0C]"><?php echo esc_html( $t['name'] ); ?></h3>
        <?php if ( $t['role'] ) : ?>
        <p class="text-sm text-gray-600"><?php echo esc_html( $t['role'] ); ?></p>
        <?php endif; ?>
      </article>
      <?php endforeach; ?>
    </div>
    <?php if ( ! empty( $row2 ) ) : ?>
    <div class="mx-auto mt-8 grid max-w-[720px] grid-cols-1 gap-8 sm:grid-cols-2">
      <?php foreach ( $row2 as $t_idx => $t ) : ?>
      <article class="flex flex-col items-center text-center" data-animate data-animate-delay="<?php echo $t_idx + 1; ?>">
        <div class="relative mb-6 flex w-full overflow-hidden">
          <?php if ( $t['image'] ) : ?>
          <img src="<?php echo esc_url( $t['image'] ); ?>" alt="<?php echo esc_attr( $t['name'] ); ?>" class="w-full h-auto object-cover" />
          <?php endif; ?>
        </div>
        <h3 class="mb-2 text-lg font-bold text-[#0C0C0C]"><?php echo esc_html( $t['name'] ); ?></h3>
        <?php if ( $t['role'] ) : ?>
        <p class="text-sm text-gray-600"><?php echo esc_html( $t['role'] ); ?></p>
        <?php endif; ?>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </section>
  <?php endif; ?>

  <!-- ── CTA ────────────────────────────────────────────────────────────── -->
  <?php get_template_part( 'template-parts/cta-section' ); ?>

</main>

<?php get_footer(); ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var galleryImages = [
    { src: '<?php echo $img; ?>/team-1.jpg',       caption: 'K-Biz team at office' },
    { src: '<?php echo $img; ?>/team-2.jpg',       caption: 'K-Biz team meeting' },
    { src: '<?php echo $img; ?>/team-3.jpg',       caption: 'K-Biz team on site visit' },
    { src: '<?php echo $img; ?>/gallery-1.jpg',    caption: 'K-Biz team group photo' },
    { src: '<?php echo $img; ?>/gallery-2.jpg',    caption: 'K-Biz team at project site' },
    { src: '<?php echo $img; ?>/gallery-3.jpg',    caption: 'K-Biz team discussion' },
    { src: '<?php echo $img; ?>/team-group.jpg',   caption: 'K-Biz team celebration' },
    { src: '<?php echo $img; ?>/about-office.jpg', caption: 'K-Biz office' },
  ];
  var modal      = document.getElementById('lightbox-modal');
  var lbImg      = document.getElementById('lightbox-img');
  var lbCaption  = document.getElementById('lightbox-caption');
  var closeBtn   = document.getElementById('close-lightbox-btn');
  var prevBtn    = document.getElementById('prev-lightbox-btn');
  var nextBtn    = document.getElementById('next-lightbox-btn');
  var currentIdx = 0;

  function openLightbox(idx) {
    currentIdx = idx;
    lbImg.src = galleryImages[idx].src;
    lbCaption.textContent = galleryImages[idx].caption;
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
  }
  function closeLightbox() { modal.classList.add('hidden'); document.body.style.overflow = ''; }
  function showLightbox(idx) {
    currentIdx = (idx + galleryImages.length) % galleryImages.length;
    lbImg.src = galleryImages[currentIdx].src;
    lbCaption.textContent = galleryImages[currentIdx].caption;
  }

  document.querySelectorAll('.gallery-item').forEach(function (el) {
    el.addEventListener('click', function () { openLightbox(parseInt(el.dataset.index, 10)); });
  });
  if (closeBtn) closeBtn.addEventListener('click', closeLightbox);
  if (prevBtn)  prevBtn.addEventListener('click',  function () { showLightbox(currentIdx - 1); });
  if (nextBtn)  nextBtn.addEventListener('click',  function () { showLightbox(currentIdx + 1); });
  document.addEventListener('keydown', function (e) {
    if (!modal.classList.contains('hidden')) {
      if (e.key === 'Escape')     closeLightbox();
      if (e.key === 'ArrowLeft')  showLightbox(currentIdx - 1);
      if (e.key === 'ArrowRight') showLightbox(currentIdx + 1);
    }
  });
});
</script>
