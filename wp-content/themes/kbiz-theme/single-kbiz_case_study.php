<?php get_header(); the_post(); ?>

<?php
$pid       = get_the_ID();
$theme_img = get_template_directory_uri() . '/assets/images';

$intro_acf     = get_post_meta( $pid, 'intro', true );
$cat_label     = get_post_meta( $pid, 'category_label', true );
$section_count = (int) get_post_meta( $pid, 'sections', true );

$sections = array();
for ( $i = 0; $i < $section_count; $i++ ) {
    $img_file = get_post_meta( $pid, 'sections_' . $i . '_image_filename', true );
    $sections[] = array(
        'title'       => get_post_meta( $pid, 'sections_' . $i . '_title',      true ),
        'body'        => get_post_meta( $pid, 'sections_' . $i . '_body',       true ),
        'image_url'   => $img_file ? $theme_img . '/' . $img_file : '',
        'image_alt'   => get_post_meta( $pid, 'sections_' . $i . '_image_alt',  true ),
        'caption'     => get_post_meta( $pid, 'sections_' . $i . '_caption',    true ),
        'text_only'   => (bool) get_post_meta( $pid, 'sections_' . $i . '_text_only', true ),
        'text_bg'     => '',
        'title_small' => false,
    );
}

$read_more_data = array(
    'headline'   => get_the_title(),
    'intro'      => $intro_acf ? $intro_acf : get_the_excerpt(),
    'sections'   => $sections,
    'back_href'  => home_url( '/projects/' ),
    'back_label' => 'Back to Projects',
);
?>

<main class="w-full bg-white flex flex-col">
  <?php include get_template_directory() . '/template-parts/read-more-layout.php'; ?>
</main>

<?php get_footer(); ?>
