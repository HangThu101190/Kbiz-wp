<?php
/**
 * ACF local field group definitions.
 * Loaded from functions.php. Requires ACF plugin.
 */
if ( ! function_exists( 'acf_add_local_field_group' ) ) return;

// ─────────────────────────────────────────────────────────────────────────────
// Helper: build repeating section fields for a given prefix & field-key prefix.
// ─────────────────────────────────────────────────────────────────────────────
function kbiz_acf_section_fields( $n, $key_prefix, $has_text_bg = false, $has_title_small = false, $has_image_alt = false, $has_text_only = false ) {
    $label = 'Section ' . ( $n + 1 );
    $p     = 'sections_' . $n . '_';  // meta key prefix
    $k     = $key_prefix . $n . '_';  // ACF field key prefix

    $fields = array(
        array(
            'key'           => $k . 'tab',
            'label'         => $label,
            'name'          => '',
            'type'          => 'tab',
            'placement'     => 'top',
            'endpoint'      => 0,
        ),
        array(
            'key'           => $k . 'title',
            'label'         => $label . ': Title',
            'name'          => $p . 'title',
            'type'          => 'text',
            'instructions'  => 'E.g. "1. Investment Certificate Applications"',
            'required'      => 0,
        ),
        array(
            'key'           => $k . 'body',
            'label'         => $label . ': Body text',
            'name'          => $p . 'body',
            'type'          => 'wysiwyg',
            'tabs'          => 'all',
            'toolbar'       => 'basic',
            'media_upload'  => 0,
            'required'      => 0,
        ),
        array(
            'key'           => $k . 'img',
            'label'         => $label . ': Image filename',
            'name'          => $p . 'image_filename',
            'type'          => 'text',
            'instructions'  => 'Filename only, e.g. "indus.jpg". Must exist in theme/assets/images/.',
            'required'      => 0,
        ),
        array(
            'key'           => $k . 'cap',
            'label'         => $label . ': Image caption',
            'name'          => $p . 'caption',
            'type'          => 'text',
            'required'      => 0,
        ),
    );

    if ( $has_image_alt ) {
        $fields[] = array(
            'key'           => $k . 'alt',
            'label'         => $label . ': Image alt text',
            'name'          => $p . 'image_alt',
            'type'          => 'text',
            'required'      => 0,
        );
    }

    if ( $has_text_bg ) {
        $fields[] = array(
            'key'           => $k . 'bg',
            'label'         => $label . ': Text area background',
            'name'          => $p . 'text_bg',
            'type'          => 'select',
            'choices'       => array( '' => 'White (default)', 'mint' => 'Mint green (#E8FFF3)' ),
            'default_value' => '',
            'required'      => 0,
        );
    }

    if ( $has_title_small ) {
        $fields[] = array(
            'key'           => $k . 'tsm',
            'label'         => $label . ': Use small title style?',
            'name'          => $p . 'title_small',
            'type'          => 'true_false',
            'ui'            => 1,
            'default_value' => 0,
            'required'      => 0,
        );
    }

    if ( $has_text_only ) {
        $fields[] = array(
            'key'           => $k . 'tonly',
            'label'         => $label . ': Text only (no image)?',
            'name'          => $p . 'text_only',
            'type'          => 'true_false',
            'ui'            => 1,
            'default_value' => 0,
            'required'      => 0,
        );
    }

    return $fields;
}

// ─────────────────────────────────────────────────────────────────────────────
// 1. kbiz_service
// ─────────────────────────────────────────────────────────────────────────────
$svc_fields = array(
    array(
        'key'       => 'field_kbiz_svc_tab_main',
        'label'     => 'Main',
        'name'      => '',
        'type'      => 'tab',
        'placement' => 'top',
        'endpoint'  => 0,
    ),
    array(
        'key'          => 'field_kbiz_svc_headline',
        'label'        => 'Headline (tagline)',
        'name'         => 'headline',
        'type'         => 'text',
        'instructions' => 'Shown in the purple banner. E.g. "K-Biz: Investment guidance, value growth"',
        'required'     => 0,
    ),
    array(
        'key'          => 'field_kbiz_svc_catlabel',
        'label'        => 'Category label',
        'name'         => 'category_label',
        'type'         => 'text',
        'instructions' => 'E.g. "INVESTMENT CONSULTING"',
        'default_value'=> '',
        'required'     => 0,
    ),
    array(
        'key'          => 'field_kbiz_svc_intro',
        'label'        => 'Introduction text',
        'name'         => 'intro',
        'type'         => 'wysiwyg',
        'tabs'         => 'all',
        'toolbar'      => 'basic',
        'media_upload' => 0,
        'instructions' => 'Shown in the mint-green intro block below the banner.',
        'required'     => 0,
    ),
    array(
        'key'          => 'field_kbiz_svc_sec_count',
        'label'        => 'Number of sections',
        'name'         => 'sections',
        'type'         => 'number',
        'instructions' => 'How many sections to display (1–3).',
        'default_value'=> 3,
        'min'          => 1,
        'max'          => 3,
        'required'     => 0,
    ),
);

for ( $i = 0; $i < 3; $i++ ) {
    $svc_fields = array_merge(
        $svc_fields,
        kbiz_acf_section_fields( $i, 'field_kbiz_svc_s', true, true, false, false )
    );
}

acf_add_local_field_group( array(
    'key'      => 'group_kbiz_service',
    'title'    => 'Service Content',
    'fields'   => $svc_fields,
    'location' => array( array( array(
        'param'    => 'post_type',
        'operator' => '==',
        'value'    => 'kbiz_service',
    ) ) ),
    'menu_order'            => 0,
    'position'              => 'normal',
    'style'                 => 'default',
    'label_placement'       => 'top',
    'instruction_placement' => 'label',
    'active'                => true,
) );

// ─────────────────────────────────────────────────────────────────────────────
// 2. kbiz_case_study
// ─────────────────────────────────────────────────────────────────────────────
$cs_fields = array(
    array(
        'key'       => 'field_kbiz_cs_tab_main',
        'label'     => 'Main',
        'name'      => '',
        'type'      => 'tab',
        'placement' => 'top',
        'endpoint'  => 0,
    ),
    array(
        'key'          => 'field_kbiz_cs_catlabel',
        'label'        => 'Category label',
        'name'         => 'category_label',
        'type'         => 'text',
        'default_value'=> 'CASE STUDIES',
        'required'     => 0,
    ),
    array(
        'key'          => 'field_kbiz_cs_thumbnail',
        'label'        => 'Card thumbnail filename',
        'name'         => 'thumbnail_filename',
        'type'         => 'text',
        'instructions' => 'Shown on the Projects page card. E.g. "blog-busan.jpg". Must exist in theme/assets/images/.',
        'required'     => 0,
    ),
    array(
        'key'          => 'field_kbiz_cs_intro',
        'label'        => 'Introduction text',
        'name'         => 'intro',
        'type'         => 'wysiwyg',
        'tabs'         => 'all',
        'toolbar'      => 'basic',
        'media_upload' => 0,
        'instructions' => 'Shown in the mint-green intro block.',
        'required'     => 0,
    ),
    array(
        'key'          => 'field_kbiz_cs_sec_count',
        'label'        => 'Number of sections',
        'name'         => 'sections',
        'type'         => 'number',
        'instructions' => 'How many sections to display (1–3).',
        'default_value'=> 3,
        'min'          => 1,
        'max'          => 3,
        'required'     => 0,
    ),
);

for ( $i = 0; $i < 3; $i++ ) {
    $cs_fields = array_merge(
        $cs_fields,
        kbiz_acf_section_fields( $i, 'field_kbiz_cs_s', false, false, true, true )
    );
}

acf_add_local_field_group( array(
    'key'      => 'group_kbiz_case_study',
    'title'    => 'Case Study Content',
    'fields'   => $cs_fields,
    'location' => array( array( array(
        'param'    => 'post_type',
        'operator' => '==',
        'value'    => 'kbiz_case_study',
    ) ) ),
    'menu_order'            => 0,
    'position'              => 'normal',
    'style'                 => 'default',
    'label_placement'       => 'top',
    'instruction_placement' => 'label',
    'active'                => true,
) );

// ─────────────────────────────────────────────────────────────────────────────
// 3. kbiz_team
// ─────────────────────────────────────────────────────────────────────────────
acf_add_local_field_group( array(
    'key'    => 'group_kbiz_team',
    'title'  => 'Team Member Details',
    'fields' => array(
        array(
            'key'          => 'field_kbiz_team_img',
            'label'        => 'Photo filename',
            'name'         => 'thumbnail_filename',
            'type'         => 'text',
            'instructions' => 'E.g. "team-huynh-thi-hang.png". Must exist in theme/assets/images/.',
            'required'     => 0,
        ),
        array(
            'key'          => 'field_kbiz_team_role',
            'label'        => 'Role / Department',
            'name'         => 'role',
            'type'         => 'text',
            'instructions' => 'E.g. "Head of Investment Advisory Department – Co-founder"',
            'required'     => 0,
        ),
    ),
    'location' => array( array( array(
        'param'    => 'post_type',
        'operator' => '==',
        'value'    => 'kbiz_team',
    ) ) ),
    'menu_order'            => 0,
    'position'              => 'normal',
    'style'                 => 'default',
    'label_placement'       => 'top',
    'instruction_placement' => 'label',
    'active'                => true,
) );

// ─────────────────────────────────────────────────────────────────────────────
// 4. kbiz_project
// ─────────────────────────────────────────────────────────────────────────────
acf_add_local_field_group( array(
    'key'    => 'group_kbiz_project',
    'title'  => 'Project Details',
    'fields' => array(
        array(
            'key'          => 'field_kbiz_proj_img',
            'label'        => 'Image filename',
            'name'         => 'image_filename',
            'type'         => 'text',
            'instructions' => 'E.g. "project-vanphong.jpg". Must exist in theme/assets/images/.',
            'required'     => 0,
        ),
        array(
            'key'          => 'field_kbiz_proj_subtitle',
            'label'        => 'Lightbox subtitle',
            'name'         => 'subtitle',
            'type'         => 'textarea',
            'rows'         => 3,
            'instructions' => 'Short description shown when clicking the project photo.',
            'required'     => 0,
        ),
    ),
    'location' => array( array( array(
        'param'    => 'post_type',
        'operator' => '==',
        'value'    => 'kbiz_project',
    ) ) ),
    'menu_order'            => 0,
    'position'              => 'normal',
    'style'                 => 'default',
    'label_placement'       => 'top',
    'instruction_placement' => 'label',
    'active'                => true,
) );
