<?php
/**
 * PHP port of read-more-page.js — full-width layout.
 * Requires $read_more_data set before include().
 */
$d           = isset( $read_more_data ) ? $read_more_data : array();
$headline    = isset( $d['headline'] )   ? $d['headline']   : get_the_title();
$intro       = isset( $d['intro'] )      ? $d['intro']      : '';
$sections    = isset( $d['sections'] )   ? $d['sections']   : array();
$back_href   = isset( $d['back_href'] )  ? $d['back_href']  : home_url( '/' );
$back_label  = isset( $d['back_label'] ) ? $d['back_label'] : 'Back';
?>

<!-- 1. Purple gradient headline + mint intro -->
<section class="w-full">
  <div class="w-full px-8 py-12 md:px-16 md:py-16 lg:px-24" style="background: linear-gradient(90deg, #7B00AA 0%, #B800FF 100%);">
    <h1 class="text-[28px] font-bold leading-tight text-white md:text-[40px] lg:text-[50px] hero-animate">
      <?php echo esc_html( $headline ); ?>
    </h1>
  </div>
  <?php if ( $intro ) : ?>
  <div class="w-full bg-[#E8FFF3] px-8 py-10 md:px-16 md:py-12 lg:px-24">
    <div class="max-w-4xl text-base leading-[1.8] text-[#0C0C0C] space-y-5 hero-animate hero-animate-delay-1">
      <?php echo wp_kses_post( $intro ); ?>
    </div>
  </div>
  <?php endif; ?>
</section>

<!-- 2. Back link -->
<div class="w-full bg-white border-b border-gray-100">
  <div class="flex w-full">
    <div class="w-[8.5%] shrink-0 bg-white"></div>
    <div class="flex-1 py-6 pl-8 md:pl-10">
      <a href="<?php echo esc_url( $back_href ); ?>"
         class="text-[#005E2C] font-bold text-sm hover:underline inline-flex items-center gap-2"
         data-animate>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <path d="M19 12H5M12 19l-7-7 7-7"/>
        </svg>
        <?php echo esc_html( $back_label ); ?>
      </a>
    </div>
    <div class="w-[8.5%] shrink-0 bg-white"></div>
  </div>
</div>

<!-- 3. Sections -->
<?php
$total = count( $sections );
foreach ( $sections as $i => $section ) :
    $img_url     = isset( $section['image_url'] )   ? $section['image_url']   : '';
    $img_alt     = isset( $section['image_alt'] )   ? $section['image_alt']   : '';
    $caption     = isset( $section['caption'] )     ? $section['caption']     : '';
    $sec_title   = isset( $section['title'] )       ? $section['title']       : '';
    $sec_body    = isset( $section['body'] )        ? $section['body']        : '';
    $text_bg     = isset( $section['text_bg'] )     ? $section['text_bg']     : '';
    $title_small = ! empty( $section['title_small'] );
    $text_only   = ! empty( $section['text_only'] );
    $is_last     = ( $i === $total - 1 );
    $border      = $is_last ? '' : ' border-b border-gray-100';
    $image_first = ( $i % 2 === 0 );

    $title_cls = $title_small
        ? 'mb-6 text-xl font-bold text-[#0C0C0C] md:text-[22px]'
        : 'mb-6 text-3xl font-bold text-[#0C0C0C] md:text-[40px] lg:text-[46px] leading-[1.15] tracking-tight';

    $bg_cls = ( $text_bg === 'mint' ) ? 'bg-[#E8FFF3]' : 'bg-white';
?>

<?php if ( $text_only ) : ?>
<section class="w-full bg-white<?php echo $border; ?>">
  <div class="px-6 py-12 md:px-16 md:py-20 lg:px-24 lg:py-28 max-w-4xl">
    <?php if ( $sec_title ) : ?>
    <h2 class="<?php echo $title_cls; ?>" data-animate><?php echo esc_html( $sec_title ); ?></h2>
    <?php endif; ?>
    <div class="space-y-5 text-sm md:text-base leading-relaxed text-[#0C0C0C] opacity-90" data-animate>
      <?php echo wp_kses_post( $sec_body ); ?>
    </div>
  </div>
</section>

<?php elseif ( $image_first ) : ?>
<section class="w-full bg-white<?php echo $border; ?>">
  <div class="grid grid-cols-1 md:grid-cols-2 items-stretch">
    <?php if ( $img_url ) : ?>
    <figure class="relative w-full h-[360px] md:h-full min-h-[360px] overflow-hidden" data-animate>
      <img src="<?php echo esc_url( $img_url ); ?>"
           alt="<?php echo esc_attr( $img_alt ); ?>"
           class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 hover:scale-105" />
      <?php if ( $caption ) : ?>
      <figcaption class="absolute bottom-0 left-0 right-0 bg-black/50 px-4 py-2 text-xs text-white">
        <?php echo esc_html( $caption ); ?>
      </figcaption>
      <?php endif; ?>
    </figure>
    <?php endif; ?>
    <div class="flex flex-col justify-start px-6 py-10 md:px-12 md:py-12 lg:px-16 lg:py-14 <?php echo $bg_cls; ?>">
      <?php if ( $sec_title ) : ?>
      <h2 class="<?php echo $title_cls; ?>" data-animate><?php echo esc_html( $sec_title ); ?></h2>
      <?php endif; ?>
      <div class="space-y-5 text-sm md:text-base leading-relaxed text-[#0C0C0C] opacity-90" data-animate>
        <?php echo wp_kses_post( $sec_body ); ?>
      </div>
    </div>
  </div>
</section>

<?php else : ?>
<section class="w-full bg-white<?php echo $border; ?>">
  <div class="grid grid-cols-1 md:grid-cols-2 items-stretch">
    <div class="flex flex-col justify-start px-6 py-10 md:px-12 md:py-12 lg:px-16 lg:py-14 <?php echo $bg_cls; ?> order-2 md:order-1">
      <?php if ( $sec_title ) : ?>
      <h2 class="<?php echo $title_cls; ?>" data-animate><?php echo esc_html( $sec_title ); ?></h2>
      <?php endif; ?>
      <div class="space-y-5 text-sm md:text-base leading-relaxed text-[#0C0C0C] opacity-90" data-animate>
        <?php echo wp_kses_post( $sec_body ); ?>
      </div>
    </div>
    <?php if ( $img_url ) : ?>
    <figure class="relative w-full h-[360px] md:h-full min-h-[360px] overflow-hidden order-1 md:order-2" data-animate>
      <img src="<?php echo esc_url( $img_url ); ?>"
           alt="<?php echo esc_attr( $img_alt ); ?>"
           class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 hover:scale-105" />
      <?php if ( $caption ) : ?>
      <figcaption class="absolute bottom-0 left-0 right-0 bg-black/50 px-4 py-2 text-xs text-white">
        <?php echo esc_html( $caption ); ?>
      </figcaption>
      <?php endif; ?>
    </figure>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php endforeach; ?>

<?php if ( empty( $sections ) ) : ?>
<div class="w-full max-w-4xl mx-auto px-8 py-12">
  <?php the_content(); ?>
</div>
<?php endif; ?>

<!-- 4. CTA -->
<?php get_template_part( 'template-parts/cta-section' ); ?>
