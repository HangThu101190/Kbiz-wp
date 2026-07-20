<?php get_header(); ?>

<main class="flex w-full flex-col items-center font-sans">
  <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <div class="w-full px-6 py-20 md:px-10">
      <?php the_content(); ?>
    </div>
  <?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>
