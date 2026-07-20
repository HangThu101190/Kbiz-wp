<?php
$services_posts = get_posts( array(
    'post_type'   => 'kbiz_service',
    'numberposts' => 10,
    'orderby'     => 'menu_order',
    'order'       => 'ASC',
) );

$is_services = is_page( 'services' ) || is_singular( 'kbiz_service' );
$is_projects = is_page( 'projects' ) || is_singular( 'kbiz_case_study' ) || is_post_type_archive( 'kbiz_case_study' );
$is_about    = is_page( 'about-us' ) || is_page( 'about' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" href="<?php echo get_template_directory_uri(); ?>/assets/images/favicon.svg" type="image/svg+xml" />
  <?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-white antialiased text-[#0C0C0C]' ); ?>>

<div class="flex w-full flex-col items-center font-sans">

<header id="site-header" class="sticky top-0 z-[100] w-full border-b border-white/30 bg-[#DBFDEB]">
  <div class="flex h-[88px] w-full items-center justify-between px-6 md:px-10 lg:px-14">

    <a href="<?php echo home_url( '/' ); ?>" class="flex shrink-0 items-center">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="K-Biz Consulting" class="h-14 w-auto object-contain md:h-20" />
    </a>

    <div class="flex h-full shrink-0 items-center gap-8 md:gap-10">

      <!-- Desktop nav -->
      <nav class="hidden h-full items-center gap-8 md:flex" aria-label="Primary">

        <!-- Services with dropdown -->
        <div class="group relative flex h-full items-center">
          <a href="<?php echo home_url( '/services/' ); ?>" data-nav="services"
             class="nav-link flex h-full items-center text-sm font-bold tracking-wide <?php echo $is_services ? 'text-[#B800FF] active' : 'text-[#005E2C]'; ?> transition-colors duration-200 hover:text-[#B800FF]">
            Services
          </a>
          <?php if ( $services_posts ) : ?>
          <div class="pointer-events-none absolute right-0 top-full z-[200] flex min-w-[260px] flex-col gap-4 bg-[#3D0055] px-8 py-7 opacity-0 shadow-xl transition-all duration-200 group-hover:pointer-events-auto group-hover:opacity-100">
            <?php foreach ( $services_posts as $svc ) : ?>
            <a href="<?php echo get_permalink( $svc->ID ); ?>" class="text-left text-sm font-bold text-[#E7AAFF] transition-all hover:text-white hover:underline whitespace-nowrap">
              <?php echo esc_html( $svc->post_title ); ?>
            </a>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>

        <a href="<?php echo home_url( '/projects/' ); ?>" data-nav="projects"
           class="nav-link flex h-full items-center text-sm font-bold tracking-wide <?php echo $is_projects ? 'text-[#B800FF] active' : 'text-[#005E2C]'; ?> transition-colors duration-200 hover:text-[#B800FF]">
          Projects
        </a>

        <a href="<?php echo home_url( '/about-us/' ); ?>" data-nav="about"
           class="nav-link flex h-full items-center text-sm font-bold tracking-wide <?php echo $is_about ? 'text-[#B800FF] active' : 'text-[#005E2C]'; ?> transition-colors duration-200 hover:text-[#B800FF]">
          About us
        </a>
      </nav>

      <a href="<?php echo home_url( '/contact/' ); ?>" class="hidden md:inline-block rounded-none px-8 py-3 text-sm font-bold uppercase tracking-widest text-white bg-[#3D0055] hover:bg-[#5C2D82] transition-colors duration-200">
        Contact
      </a>

      <!-- Mobile hamburger -->
      <button type="button" id="mobile-menu-btn" class="p-2 text-[#005E2C] md:hidden cursor-pointer" aria-label="Open menu" aria-expanded="false">
        <svg id="menu-icon-open" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M4 7h16M4 12h16M4 17h16"/>
        </svg>
        <svg id="menu-icon-close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="hidden">
          <path d="M6 6l12 12M18 6L6 18"/>
        </svg>
      </button>
    </div>
  </div>

  <!-- Mobile nav -->
  <nav id="mobile-nav" class="hidden border-t border-white/30 bg-[#DBFDEB] px-6 py-4 md:hidden" aria-label="Mobile">
    <button type="button" id="mobile-services-btn" class="flex w-full items-center justify-between py-3 text-sm font-bold text-[#005E2C]" aria-expanded="false">
      <span>Services</span>
      <svg id="mobile-services-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="transition-transform">
        <path d="M6 9l6 6 6-6"/>
      </svg>
    </button>
    <div id="mobile-services-dropdown" class="hidden mb-2 ml-3 flex flex-col gap-2 border-l-2 border-[#E7AAFF] pl-4">
      <?php if ( $services_posts ) : ?>
        <?php foreach ( $services_posts as $svc ) : ?>
        <a href="<?php echo get_permalink( $svc->ID ); ?>" class="py-1 text-sm font-bold text-[#005E2C]">
          <?php echo esc_html( $svc->post_title ); ?>
        </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
    <a href="<?php echo home_url( '/projects/' ); ?>" class="block py-3 text-sm font-bold text-[#005E2C]">Projects</a>
    <a href="<?php echo home_url( '/about-us/' ); ?>" class="block py-3 text-sm font-bold text-[#005E2C]">About us</a>
    <a href="<?php echo home_url( '/contact/' ); ?>" class="mt-2 inline-block bg-[#3D0055] px-6 py-3 text-sm font-bold uppercase tracking-widest text-white">Contact</a>
  </nav>
</header>
