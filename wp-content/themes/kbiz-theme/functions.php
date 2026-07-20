<?php

// ─── Force page templates by slug (bypasses Polylang/CPT routing conflicts) ────
add_filter( 'template_include', function ( $template ) {
    // Map: page slug → template file
    $slug_map = array(
        'projects' => 'page-projects.php',
        'services' => 'page-services.php',
        'about-us' => 'page-about.php',
        'contact'  => 'page-contact.php',
    );

    $uri  = isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '';
    $base = rtrim( parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
    $rel  = trim( str_replace( $base, '', parse_url( $uri, PHP_URL_PATH ) ), '/' );

    foreach ( $slug_map as $slug => $file ) {
        if ( $rel === $slug ) {
            $path = get_template_directory() . '/' . $file;
            if ( file_exists( $path ) ) {
                // Fix query flags so conditional tags work inside the template
                global $wp_query, $post;
                $page = get_page_by_path( $slug );
                if ( $page ) {
                    $post = $page;
                    setup_postdata( $post );
                    $wp_query->is_home      = false;
                    $wp_query->is_archive   = false;
                    $wp_query->is_singular  = true;
                    $wp_query->is_page      = true;
                }
                return $path;
            }
        }
    }
    return $template;
}, 99 );

// ─── ACF Field Groups ──────────────────────────────────────────────────────────
add_action( 'acf/init', function () {
    require_once get_template_directory() . '/inc/acf-fields.php';
} );

// ─── Theme Setup ───────────────────────────────────────────────────────────────
function kbiz_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    register_nav_menus( array( 'primary' => __( 'Primary Menu', 'kbiz-theme' ) ) );
}
add_action( 'after_setup_theme', 'kbiz_theme_setup' );

// ─── Tailwind CDN + Google Fonts (in <head> before everything) ─────────────────
function kbiz_head_scripts() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com" />' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />' . "\n";
    echo '<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@400;500;600;700&family=Azeret+Mono:wght@400;500&display=swap" rel="stylesheet" />' . "\n";
    echo '<script src="https://cdn.tailwindcss.com"></script>' . "\n";
    echo '<script>tailwind.config={theme:{extend:{fontFamily:{sans:["Montserrat","Inter","system-ui","sans-serif"],mono:["Azeret Mono","monospace"],helv:["Helvetica Neue","Helvetica","Arial","sans-serif"]}}}}</script>' . "\n";
}
add_action( 'wp_head', 'kbiz_head_scripts', 1 );

// ─── Enqueue Assets ────────────────────────────────────────────────────────────
function kbiz_enqueue_assets() {
    $uri = get_template_directory_uri();
    $dir = get_template_directory();

    // Version theo filemtime để trình duyệt tự lấy bản mới khi file thay đổi
    wp_enqueue_style( 'kbiz-main', $uri . '/assets/css/main.css', array(), (string) @filemtime( $dir . '/assets/css/main.css' ) );
    wp_enqueue_script( 'kbiz-main', $uri . '/assets/js/main.js', array(), (string) @filemtime( $dir . '/assets/js/main.js' ), true );
    wp_enqueue_script( 'kbiz-sliders', $uri . '/assets/js/sliders.js', array( 'kbiz-main' ), (string) @filemtime( $dir . '/assets/js/sliders.js' ), true );

    // Always pass themeUrl; add slider data on front page
    $localize = array( 'themeUrl' => $uri );

    if ( is_front_page() ) {
        $theme_img = get_template_directory_uri() . '/assets/images';

        // Case Studies
        $case_studies = array();
        $cs = new WP_Query( array( 'post_type' => 'kbiz_case_study', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
        while ( $cs->have_posts() ) {
            $cs->the_post();
            $cs_thumb = get_post_meta( get_the_ID(), 'thumbnail_filename', true );
            $case_studies[] = array(
                'eyebrow'     => 'CASE STUDIES',
                'title'       => get_the_title(),
                'description' => wp_trim_words( get_the_excerpt() ? get_the_excerpt() : wp_strip_all_tags( get_the_content() ), 40, '...' ),
                'image'       => $cs_thumb ? $theme_img . '/' . $cs_thumb : '',
                'href'        => get_permalink(),
            );
        }
        wp_reset_postdata();

        // Projects
        $projects = array();
        $pq = new WP_Query( array( 'post_type' => 'kbiz_project', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
        while ( $pq->have_posts() ) {
            $pq->the_post();
            $proj_img = get_post_meta( get_the_ID(), 'image_filename', true );
            $projects[] = array(
                'image'    => $proj_img ? $theme_img . '/' . $proj_img : '',
                'title'    => get_the_title(),
                'subtitle' => get_post_meta( get_the_ID(), 'subtitle', true ),
            );
        }
        wp_reset_postdata();

        // Testimonials
        $testimonials = array();
        $tq = new WP_Query( array( 'post_type' => 'kbiz_testimonial', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
        while ( $tq->have_posts() ) {
            $tq->the_post();
            $testimonials[] = array(
                'quote' => wp_strip_all_tags( get_the_content() ),
                'name'  => get_the_title(),
                'info'  => get_post_meta( get_the_ID(), 'company', true ),
            );
        }
        wp_reset_postdata();

        // Team
        $team = array();
        $tmq = new WP_Query( array( 'post_type' => 'kbiz_team', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
        while ( $tmq->have_posts() ) {
            $tmq->the_post();
            $tm_thumb = get_post_meta( get_the_ID(), 'thumbnail_filename', true );
            $team[] = array(
                'name'  => get_the_title(),
                'image' => $tm_thumb ? $theme_img . '/' . $tm_thumb : '',
            );
        }
        wp_reset_postdata();

        $localize['caseStudies']  = $case_studies;
        $localize['projects']     = $projects;
        $localize['testimonials'] = $testimonials;
        $localize['team']         = $team;
    }

    wp_localize_script( 'kbiz-sliders', 'kbizData', $localize );
}
add_action( 'wp_enqueue_scripts', 'kbiz_enqueue_assets' );

// ─── Register Custom Post Types ────────────────────────────────────────────────
function kbiz_register_cpts() {
    $cpts = array(
        'kbiz_service' => array(
            'name'        => 'Services',
            'singular'    => 'Service',
            'icon'        => 'dashicons-awards',
            'public'      => true,
            'archive'     => false,
            'slug'        => 'services',
            'supports'    => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
        ),
        'kbiz_case_study' => array(
            'name'        => 'Case Studies',
            'singular'    => 'Case Study',
            'icon'        => 'dashicons-analytics',
            'public'      => true,
            'archive'     => 'case-studies',
            'slug'        => 'case-studies',
            'supports'    => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
        ),
        'kbiz_team' => array(
            'name'        => 'Team Members',
            'singular'    => 'Team Member',
            'icon'        => 'dashicons-groups',
            'public'      => false,
            'show_ui'     => true,
            'archive'     => false,
            'slug'        => 'team',
            'supports'    => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
        ),
        'kbiz_testimonial' => array(
            'name'        => 'Testimonials',
            'singular'    => 'Testimonial',
            'icon'        => 'dashicons-format-quote',
            'public'      => false,
            'show_ui'     => true,
            'archive'     => false,
            'slug'        => 'testimonials',
            'supports'    => array( 'title', 'editor', 'page-attributes' ),
        ),
        'kbiz_project' => array(
            'name'        => 'Projects',
            'singular'    => 'Project',
            'icon'        => 'dashicons-portfolio',
            'public'      => true,
            'archive'     => false,
            'slug'        => 'projects',
            'supports'    => array( 'title', 'thumbnail', 'page-attributes' ),
        ),
        'kbiz_message' => array(
            'name'        => 'Messages',
            'singular'    => 'Message',
            'icon'        => 'dashicons-email-alt',
            'public'      => false,
            'show_ui'     => true,
            'archive'     => false,
            'slug'        => 'messages',
            'supports'    => array( 'title' ),
        ),
    );

    foreach ( $cpts as $post_type => $c ) {
        $args = array(
            'labels' => array(
                'name'          => $c['name'],
                'singular_name' => $c['singular'],
                'add_new_item'  => 'Add New ' . $c['singular'],
                'edit_item'     => 'Edit ' . $c['singular'],
            ),
            'public'       => $c['public'],
            'show_ui'      => isset( $c['show_ui'] ) ? $c['show_ui'] : $c['public'],
            'has_archive'  => $c['archive'],
            'supports'     => $c['supports'],
            'menu_icon'    => $c['icon'],
            'rewrite'      => array( 'slug' => $c['slug'] ),
            'show_in_rest' => false,
        );
        register_post_type( $post_type, $args );
    }
}
add_action( 'init', 'kbiz_register_cpts' );

// ─── Messages: admin list columns ──────────────────────────────────────────────
add_filter( 'manage_kbiz_message_posts_columns', function ( $cols ) {
    return array(
        'cb'      => $cols['cb'],
        'status'  => '',
        'title'   => 'Name',
        'email'   => 'Email',
        'phone'   => 'Phone',
        'preview' => 'Message',
        'date'    => 'Date',
    );
} );

add_action( 'manage_kbiz_message_posts_custom_column', function ( $col, $post_id ) {
    switch ( $col ) {
        case 'status':
            $read = get_post_meta( $post_id, 'msg_read', true );
            if ( $read ) {
                echo '<span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#ccc;" title="Read"></span>';
            } else {
                echo '<span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#d63638;" title="Unread"></span>';
            }
            break;
        case 'email':
            $e = get_post_meta( $post_id, 'msg_email', true );
            echo '<a href="mailto:' . esc_attr( $e ) . '">' . esc_html( $e ) . '</a>';
            break;
        case 'phone':
            echo esc_html( get_post_meta( $post_id, 'msg_phone', true ) );
            break;
        case 'preview':
            echo esc_html( wp_trim_words( get_post_meta( $post_id, 'msg_message', true ), 12, '…' ) );
            break;
    }
}, 10, 2 );

add_filter( 'manage_edit-kbiz_message_sortable_columns', function ( $cols ) {
    $cols['date'] = 'date';
    return $cols;
} );

// Column width hint
add_action( 'admin_head', function () {
    $screen = get_current_screen();
    if ( ! $screen || $screen->post_type !== 'kbiz_message' ) return;
    echo '<style>
        .column-status { width:20px; }
        .column-email  { width:200px; }
        .column-phone  { width:140px; }
        .column-preview{ width:auto; }
        .column-date   { width:120px; }
        #the-list tr.read-msg td { color:#999; }
    </style>';
} );

// ─── Messages: detail meta box ────────────────────────────────────────────────
add_action( 'add_meta_boxes', function () {
    add_meta_box(
        'kbiz_message_detail',
        'Message Details',
        'kbiz_message_meta_box_cb',
        'kbiz_message',
        'normal',
        'high'
    );
} );

function kbiz_message_meta_box_cb( $post ) {
    // Mark as read when opened
    if ( ! get_post_meta( $post->ID, 'msg_read', true ) ) {
        update_post_meta( $post->ID, 'msg_read', true );
    }
    $email   = get_post_meta( $post->ID, 'msg_email',   true );
    $phone   = get_post_meta( $post->ID, 'msg_phone',   true );
    $message = get_post_meta( $post->ID, 'msg_message', true );
    ?>
    <style>
      .kbiz-msg-table { width:100%; border-collapse:collapse; font-size:13px; }
      .kbiz-msg-table th { text-align:left; padding:10px 12px; width:130px; color:#555; font-weight:600; border-bottom:1px solid #f0f0f0; }
      .kbiz-msg-table td { padding:10px 12px; border-bottom:1px solid #f0f0f0; color:#1d2327; }
      .kbiz-msg-body { white-space:pre-wrap; background:#f6f7f7; padding:14px 16px; border-radius:3px; line-height:1.7; margin:0; font-size:13px; }
    </style>
    <table class="kbiz-msg-table">
      <tr>
        <th>Name</th>
        <td><?php echo esc_html( get_the_title( $post->ID ) ); ?></td>
      </tr>
      <tr>
        <th>Email</th>
        <td><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></td>
      </tr>
      <tr>
        <th>Phone</th>
        <td><?php echo esc_html( $phone ?: '—' ); ?></td>
      </tr>
      <tr>
        <th>Date</th>
        <td><?php echo get_the_date( 'd/m/Y H:i', $post->ID ); ?></td>
      </tr>
      <tr>
        <th style="vertical-align:top;padding-top:14px;">Message</th>
        <td><pre class="kbiz-msg-body"><?php echo esc_html( $message ); ?></pre></td>
      </tr>
    </table>
    <?php
}

// Hide the title + editor metaboxes for cleaner view
add_action( 'admin_head', function () {
    $screen = get_current_screen();
    if ( ! $screen || $screen->post_type !== 'kbiz_message' || $screen->base !== 'post' ) return;
    echo '<style>
        #titlediv, #postdivrich, #postdiv { display:none; }
        #kbiz_message_detail { margin-top:0; }
    </style>';
} );

// ─── Messages: unread count badge in admin menu ───────────────────────────────
add_action( 'admin_menu', function () {
    $unread = (int) ( new WP_Query( array(
        'post_type'      => 'kbiz_message',
        'posts_per_page' => -1,
        'no_found_rows'  => false,
        'meta_query'     => array( array(
            'key'     => 'msg_read',
            'compare' => 'NOT EXISTS',
        ) ),
        'fields' => 'ids',
    ) ) )->found_posts;

    if ( $unread > 0 ) {
        global $menu;
        foreach ( $menu as &$item ) {
            if ( isset( $item[2] ) && $item[2] === 'edit.php?post_type=kbiz_message' ) {
                $item[0] .= ' <span class="update-plugins count-' . $unread . '"><span class="plugin-count">' . $unread . '</span></span>';
                break;
            }
        }
    }
}, 999 );
