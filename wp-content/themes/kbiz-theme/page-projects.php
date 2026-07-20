<?php
/*
 * Template Name: Projects
 */
get_header();
$img = get_template_directory_uri() . '/assets/images';
$vid = content_url( 'uploads/kbiz-videos' );

$projects_q = new WP_Query( array(
    'post_type'      => 'kbiz_project',
    'posts_per_page' => -1,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
    'no_found_rows'  => true,
) );

$cases_q = new WP_Query( array(
    'post_type'      => 'kbiz_case_study',
    'posts_per_page' => -1,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
    'no_found_rows'  => true,
) );

// Build projects data for JS lightbox
$projects_js = array();
if ( $projects_q->have_posts() ) {
    while ( $projects_q->have_posts() ) {
        $projects_q->the_post();
        $img_file = get_post_meta( get_the_ID(), 'image_filename', true );
        $projects_js[] = array(
            'image'    => $img_file ? $img . '/' . $img_file : '',
            'title'    => get_the_title(),
            'subtitle' => get_post_meta( get_the_ID(), 'subtitle', true ),
        );
    }
    wp_reset_postdata();
}
?>

<main class="w-full bg-white flex flex-col font-sans">

  <!-- ── Hero video ──────────────────────────────────────────────────────── -->
  <section class="relative flex min-h-screen w-full items-end overflow-hidden bg-black">
    <video autoplay muted loop playsinline
      poster="<?php echo $img; ?>/projects.jpg"
      class="absolute inset-0 h-full w-full object-cover z-10">
      <source src="<?php echo $vid; ?>/projects.mp4" type="video/mp4" />
    </video>
    <div class="absolute inset-0 bg-black/35 z-10"></div>
    <div class="relative z-20 w-full pb-12 pt-24 px-6 md:px-10 pointer-events-none">
      <div class="mb-3 flex items-center gap-2">
        <svg width="10" height="10" viewBox="0 0 24 24" fill="white" class="opacity-90"><path d="M8 5v14l11-7z"/></svg>
        <span class="text-xs font-bold uppercase tracking-[0.25em] text-white opacity-90 hero-animate">Our Projects</span>
      </div>
      <h1 class="whitespace-nowrap text-5xl font-bold leading-tight text-[#B9FCD8] md:text-[72px] md:leading-[1.1] hero-animate hero-animate-delay-1">
        We build projects that last
      </h1>
    </div>
  </section>

  <!-- ── Project lightbox modal ─────────────────────────────────────────── -->
  <div id="project-lightbox" class="hidden fixed inset-0 z-[999] flex h-full w-full flex-col bg-[#DBFDEB]/95 justify-between p-4 md:p-8">
    <div class="flex w-full items-center justify-between z-10">
      <div class="text-[#005E2C] opacity-75">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg>
      </div>
      <button id="close-lightbox-btn" class="text-[#005E2C] hover:scale-110 transition-all duration-200 cursor-pointer" aria-label="Close">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <div class="relative flex flex-1 items-center justify-center w-full my-4 min-h-0">
      <button id="prev-project-btn" class="absolute left-0 md:left-4 z-20 flex h-11 w-11 md:h-12 md:w-12 items-center justify-center rounded-full bg-white/80 text-[#005E2C] shadow-md cursor-pointer" aria-label="Previous">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
      </button>
      <div class="flex h-full w-full items-center justify-center max-w-4xl mx-auto px-10 md:px-16 min-h-0">
        <img id="lightbox-img" src="" alt="" class="max-h-[48vh] md:max-h-[60vh] w-auto max-w-full object-contain rounded-sm shadow-xl bg-white border border-gray-100 transition-all duration-300" />
      </div>
      <button id="next-project-btn" class="absolute right-0 md:right-4 z-20 flex h-11 w-11 md:h-12 md:w-12 items-center justify-center rounded-full bg-white/80 text-[#005E2C] shadow-md cursor-pointer" aria-label="Next">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
      </button>
    </div>
    <div class="w-full text-center pb-4 md:pb-6 z-10 px-4">
      <h3 id="lightbox-title" class="text-lg md:text-xl font-bold tracking-wide text-[#005E2C] uppercase mb-1"></h3>
      <p  id="lightbox-subtitle" class="text-xs md:text-sm text-[#005E2C] opacity-85 max-w-xl mx-auto leading-relaxed"></p>
    </div>
  </div>

  <!-- ── About + Mission / Vision ───────────────────────────────────────── -->
  <section class="w-full">
    <div class="grid grid-cols-1 md:grid-cols-2">
      <div data-animate class="flex items-center bg-gradient-to-r from-[#E7AAFF] to-white px-20 py-16 md:px-28 md:py-24">
        <p class="text-lg leading-[1.6] text-[#0C0C0C]">
          <span class="text-[#B800FF] font-semibold">Over 20 years of experience</span> in the Vietnamese market, K-Biz provides comprehensive legal, financial, and business development support services.
        </p>
      </div>
      <div class="flex flex-col">
        <div data-animate class="flex flex-1 flex-col justify-center bg-[#B9FCD8] px-14 py-12 md:px-20 md:py-16">
          <h2 class="mb-4 text-2xl font-bold text-[#B800FF] md:text-[28px]">Our Mission</h2>
          <p class="text-base leading-[1.5] text-[#0C0C0C]">Empowering businesses in Khánh Hòa and beyond through innovative solutions, expert guidance, and unwavering support.</p>
        </div>
        <div data-animate class="flex flex-1 flex-col justify-center bg-[#E7AAFF] px-14 py-12 md:px-20 md:py-16">
          <h2 class="mb-4 text-2xl font-bold text-[#B800FF] md:text-[28px]">Our Vision</h2>
          <p class="text-base leading-[1.5] text-[#0C0C0C]">To be the indispensable partner for businesses in Khánh Hòa and Nationwide, fostering growth, innovation, and success.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ── Projects masonry grid ──────────────────────────────────────────── -->
  <section class="w-full bg-white pt-16 pb-12 md:pt-24 md:pb-16 px-6 md:px-10">
    <h2 data-animate class="mb-10 text-3xl font-bold text-[#A000C4] md:text-4xl">Projects We Worked</h2>
    <?php if ( $projects_q->have_posts() || ! empty( $projects_js ) ) : ?>
    <div class="grid grid-cols-1 gap-0 md:grid-cols-12 md:grid-rows-2">
      <?php
      $proj_idx   = 0;
      $span_map   = array( 'md:col-span-5 md:row-span-2 md:min-h-[520px]', 'md:col-span-3 md:row-span-1 md:min-h-[250px]', 'md:col-span-4 md:row-span-1 md:min-h-[250px]', 'md:col-span-3 md:row-span-1 md:min-h-[250px]', 'md:col-span-4 md:row-span-1 md:min-h-[250px]' );
      $proj_data  = ! empty( $projects_js ) ? $projects_js : array();

      foreach ( $proj_data as $p ) :
          $span    = isset( $span_map[ $proj_idx ] ) ? $span_map[ $proj_idx ] : 'md:col-span-3 md:min-h-[250px]';
          $delay   = $proj_idx;
      ?>
      <div class="cursor-pointer group relative overflow-hidden <?php echo $span; ?> project-item" data-index="<?php echo $proj_idx; ?>" data-animate data-animate-delay="<?php echo $delay; ?>">
        <?php if ( $p['image'] ) : ?>
        <img src="<?php echo esc_url( $p['image'] ); ?>" alt="<?php echo esc_attr( $p['title'] ); ?>"
             class="h-full min-h-[280px] w-full object-cover transition-all duration-500 filter group-hover:grayscale group-hover:brightness-50 group-hover:scale-105" />
        <?php endif; ?>
        <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
        <div class="absolute bottom-6 left-6 right-6 z-10 opacity-0 group-hover:opacity-100 transform translate-y-3 group-hover:translate-y-0 transition-all duration-300 pointer-events-none">
          <p class="text-sm md:text-base font-bold uppercase tracking-wider text-[#B7FCD7] leading-snug">
            <?php echo esc_html( $p['title'] ); ?>
          </p>
        </div>
      </div>
      <?php
          $proj_idx++;
          if ( $proj_idx >= 5 ) break;
      endforeach; ?>
    </div>
    <?php endif; ?>
  </section>

  <!-- ── Case Studies ───────────────────────────────────────────────────── -->
  <section class="w-full bg-white pt-10 pb-16 md:pt-14 md:pb-24 px-6 md:px-10">
    <h2 data-animate class="mb-10 text-3xl font-bold text-[#A000C4] md:text-4xl">Case Studies &amp; Discussions</h2>
    <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
      <?php if ( $cases_q->have_posts() ) :
          $c_delay = 1;
          while ( $cases_q->have_posts() ) : $cases_q->the_post();
              $thumb_file = get_post_meta( get_the_ID(), 'thumbnail_filename', true );
              $thumb = $thumb_file ? $img . '/' . $thumb_file : '';
      ?>
      <article data-animate data-animate-delay="<?php echo $c_delay; ?>" class="flex flex-col items-center text-center">
        <div class="mb-4 aspect-[4/3] w-full overflow-hidden">
          <?php if ( $thumb ) : ?>
          <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>" class="h-full w-full object-cover hover:scale-105 transition-transform duration-500" />
          <?php endif; ?>
        </div>
        <h3 class="mb-3 sm:min-h-[84px] text-lg md:text-xl font-bold leading-snug text-[#A000C4]"><?php the_title(); ?></h3>
        <div class="flex-1 px-2 text-sm leading-[1.5] text-[#0C0C0C] [&>p]:m-0"><?php the_excerpt(); ?></div>
        <a href="<?php the_permalink(); ?>" class="mt-8 inline-block w-fit bg-[#3D0055] px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-white transition-colors hover:bg-[#5C2D82]">Read More</a>
      </article>
      <?php
          $c_delay++;
          endwhile;
          wp_reset_postdata();
      endif; ?>
    </div>
  </section>

  <!-- ── CTA ────────────────────────────────────────────────────────────── -->
  <?php get_template_part( 'template-parts/cta-section' ); ?>

</main>

<?php get_footer(); ?>

<script>
(function () {
  var projects = <?php echo wp_json_encode( $projects_js ); ?>;
  var modal    = document.getElementById('project-lightbox');
  var lbImg    = document.getElementById('lightbox-img');
  var lbTitle  = document.getElementById('lightbox-title');
  var lbSub    = document.getElementById('lightbox-subtitle');
  var closeBtn = document.getElementById('close-lightbox-btn');
  var prevBtn  = document.getElementById('prev-project-btn');
  var nextBtn  = document.getElementById('next-project-btn');
  var current  = 0;

  function open(idx) {
    current = idx;
    var p = projects[idx];
    if (!p) return;
    lbImg.src = p.image; lbImg.alt = p.title;
    if (lbTitle) lbTitle.textContent = p.title;
    if (lbSub)   lbSub.textContent   = p.subtitle;
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
  }
  function close() { modal.classList.add('hidden'); document.body.style.overflow = ''; }
  function nav(idx) { open((idx + projects.length) % projects.length); }

  document.querySelectorAll('.project-item').forEach(function (el) {
    el.addEventListener('click', function () { open(parseInt(el.dataset.index, 10)); });
  });
  if (closeBtn) closeBtn.addEventListener('click', close);
  if (prevBtn)  prevBtn.addEventListener('click',  function () { nav(current - 1); });
  if (nextBtn)  nextBtn.addEventListener('click',  function () { nav(current + 1); });
  document.addEventListener('keydown', function (e) {
    if (!modal.classList.contains('hidden')) {
      if (e.key === 'Escape')     close();
      if (e.key === 'ArrowLeft')  nav(current - 1);
      if (e.key === 'ArrowRight') nav(current + 1);
    }
  });
})();
</script>
