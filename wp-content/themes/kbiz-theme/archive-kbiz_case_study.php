<?php get_header(); ?>

<main class="w-full bg-white px-6 md:px-10 py-16 md:py-24">
  <h1 class="mb-10 text-3xl font-bold text-[#7700BB] md:text-4xl" data-animate>Case Studies &amp; Discussions</h1>
  <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
    <?php if ( have_posts() ) :
        $d = 1;
        while ( have_posts() ) : the_post();
            $thumb = get_the_post_thumbnail_url( null, 'large' );
    ?>
    <article data-animate data-animate-delay="<?php echo $d % 3 + 1; ?>" class="flex flex-col">
      <div class="mb-4 aspect-[4/3] w-full overflow-hidden">
        <?php if ( $thumb ) : ?>
        <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>" class="h-full w-full object-cover hover:scale-105 transition-transform duration-500" />
        <?php endif; ?>
      </div>
      <h2 class="mb-3 text-base font-bold leading-snug text-[#3D0055]"><?php the_title(); ?></h2>
      <p class="mb-6 flex-1 text-sm leading-[1.5] text-[#0C0C0C]"><?php the_excerpt(); ?></p>
      <a href="<?php the_permalink(); ?>" class="inline-block w-fit bg-[#3D0055] px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-white transition-colors hover:bg-[#5C2D82]">Read More</a>
    </article>
    <?php   $d++;
        endwhile;
    endif; ?>
  </div>
  <?php the_posts_pagination( array( 'class' => 'mt-12' ) ); ?>
</main>

<?php get_footer(); ?>
