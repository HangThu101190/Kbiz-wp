<?php
/*
 * Template Name: Services
 */
get_header();
$img = get_template_directory_uri() . '/assets/images';
$vid = content_url( 'uploads/kbiz-videos' );

$services_q = new WP_Query( array(
    'post_type'      => 'kbiz_service',
    'posts_per_page' => -1,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
    'no_found_rows'  => true,
) );
?>

<main class="w-full bg-white flex flex-col">

  <!-- ── Hero video ──────────────────────────────────────────────────────── -->
  <section class="relative flex min-h-screen w-full items-end overflow-hidden bg-black">
    <video autoplay muted loop playsinline
      poster="<?php echo $img; ?>/services.jpg"
      class="absolute inset-0 h-full w-full object-cover z-10">
      <source src="<?php echo $vid; ?>/services.mp4" type="video/mp4" />
    </video>
    <div class="absolute inset-0 bg-black/35 z-10"></div>
    <div class="relative z-20 w-full pb-12 pt-24 px-6 md:px-10 pointer-events-none">
      <div class="mb-3 flex items-center gap-2">
        <svg width="10" height="10" viewBox="0 0 24 24" fill="white" class="opacity-90"><path d="M8 5v14l11-7z"/></svg>
        <span class="text-xs font-bold uppercase tracking-[0.25em] text-white opacity-90 hero-animate">Our Services</span>
      </div>
      <h1 class="whitespace-nowrap text-4xl font-bold leading-tight text-[#B9FCD8] md:text-[56px] md:leading-[1.1] hero-animate hero-animate-delay-1">
        Joining forces, transforming business
      </h1>
    </div>
  </section>

  <!-- ── Service pillars ────────────────────────────────────────────────── -->
  <section class="w-full">
    <div class="grid grid-cols-1 md:grid-cols-5">
      <div data-animate class="md:col-span-2 flex items-center bg-gradient-to-r from-[#E7AAFF] to-white px-10 py-16 md:py-20">
        <p class="text-lg font-bold leading-[1.6] text-[#0C0C0C]">
          We are a team of experienced professionals dedicated to providing comprehensive business support services to clients across various industries.
        </p>
      </div>
      <div data-animate class="flex flex-col items-center justify-center text-center bg-gradient-to-br from-[#B9FCD8] to-[#E7AAFF] px-8 py-16 md:py-20">
        <h2 class="mb-4 text-base font-bold text-[#0C0C0C]">Investment Consulting</h2>
        <p class="text-sm leading-[1.6] text-[#0C0C0C]">Comprehensive support from feasibility analysis and business planning to licensing and capital mobilization.</p>
      </div>
      <div data-animate class="flex flex-col items-center justify-center text-center bg-gradient-to-br from-[#E7AAFF] to-[#B9FCD8] px-8 py-16 md:py-20">
        <h2 class="mb-4 text-base font-bold text-[#0C0C0C]">New Business Launching</h2>
        <p class="text-sm leading-[1.6] text-[#0C0C0C]">End-to-end support to turn business ideas into successful, market-ready ventures.</p>
      </div>
      <div data-animate class="flex flex-col items-center justify-center text-center bg-gradient-to-br from-[#B9FCD8] to-[#E7AAFF] px-8 py-16 md:py-20">
        <h2 class="mb-4 text-base font-bold text-[#0C0C0C]">Business Supporting</h2>
        <p class="text-sm leading-[1.6] text-[#0C0C0C]">Trusted support for legal, admin, and project needs - built to keep your business moving forward.</p>
      </div>
    </div>
  </section>

  <!-- ── Services cards ─────────────────────────────────────────────────── -->
  <section class="w-full bg-white py-16 md:py-24 px-6 md:px-16 lg:px-28 xl:px-40 2xl:px-52">
    <h2 data-animate class="mb-10 text-3xl font-bold text-[#A000C4] md:text-4xl">Our Services</h2>
    <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
      <?php if ( $services_q->have_posts() ) :
          $svc_delay = 1;
          while ( $services_q->have_posts() ) : $services_q->the_post();
              $thumb_file = get_post_meta( get_the_ID(), 'thumbnail_filename', true );
              $thumb = $thumb_file ? $img . '/' . $thumb_file : '';
      ?>
      <article data-animate data-animate-delay="<?php echo $svc_delay; ?>" class="flex flex-col items-center text-center">
        <div class="mb-6 aspect-[4/3] w-full overflow-hidden">
          <?php if ( $thumb ) : ?>
          <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>" class="h-full w-full object-cover" />
          <?php endif; ?>
        </div>
        <h3 class="mb-6 flex min-h-14 items-center justify-center px-2 text-xl md:text-2xl font-bold uppercase tracking-wider text-[#A000C4]"><?php the_title(); ?></h3>
        <div class="mb-8 flex-1 px-4 text-sm leading-[1.8] text-[#0C0C0C] [&>p]:m-0"><?php the_excerpt(); ?></div>
        <a href="<?php the_permalink(); ?>" class="mt-auto inline-block w-fit bg-[#A000C4] px-8 py-2.5 text-sm text-white transition-colors hover:bg-[#8600A4]">Read more</a>
      </article>
      <?php
          $svc_delay++;
          endwhile;
          wp_reset_postdata();
      endif; ?>
    </div>
  </section>

  <!-- ── CTA ────────────────────────────────────────────────────────────── -->
  <?php get_template_part( 'template-parts/cta-section' ); ?>

</main>

<?php get_footer(); ?>
