<?php
/**
 * Hero video section template part.
 * Requires $hero_video_data array:
 *   video_src  (string) – URL to .mp4
 *   poster     (string) – poster image URL
 *   eyebrow    (string)
 *   headline   (string)
 *   headline_color (string, default '#B9FCD8')
 */
$hv           = isset( $hero_video_data ) ? $hero_video_data : array();
$video_src    = isset( $hv['video_src'] )      ? $hv['video_src']      : '';
$poster       = isset( $hv['poster'] )         ? $hv['poster']         : '';
$eyebrow      = isset( $hv['eyebrow'] )        ? $hv['eyebrow']        : '';
$headline     = isset( $hv['headline'] )       ? $hv['headline']       : '';
$h_color      = isset( $hv['headline_color'] ) ? $hv['headline_color'] : '#B9FCD8';
?>
<section class="relative flex min-h-screen w-full items-end overflow-hidden bg-black">
  <?php if ( $video_src ) : ?>
  <video autoplay muted loop playsinline
    <?php if ( $poster ) echo 'poster="' . esc_url( $poster ) . '"'; ?>
    class="absolute inset-0 h-full w-full object-cover z-10">
    <source src="<?php echo esc_url( $video_src ); ?>" type="video/mp4" />
  </video>
  <?php elseif ( $poster ) : ?>
  <img src="<?php echo esc_url( $poster ); ?>" alt="" class="absolute inset-0 h-full w-full object-cover z-10" />
  <?php endif; ?>
  <div class="absolute inset-0 bg-black/35 z-10"></div>
  <div class="relative z-20 w-full pb-12 pt-24 px-6 md:px-10 pointer-events-none">
    <?php if ( $eyebrow ) : ?>
    <div class="mb-3 flex items-center gap-2">
      <svg width="10" height="10" viewBox="0 0 24 24" fill="white" class="opacity-90"><path d="M8 5v14l11-7z"/></svg>
      <span class="text-xs font-bold uppercase tracking-[0.25em] text-white opacity-90 hero-animate"><?php echo esc_html( $eyebrow ); ?></span>
    </div>
    <?php endif; ?>
    <?php if ( $headline ) : ?>
    <h1 class="whitespace-nowrap text-4xl font-bold leading-tight hero-animate hero-animate-delay-1 md:text-[56px] md:leading-[1.1]" style="color: <?php echo esc_attr( $h_color ); ?>">
      <?php echo esc_html( $headline ); ?>
    </h1>
    <?php endif; ?>
  </div>
</section>
