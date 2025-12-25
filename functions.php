<?php

// Frontend: Enqueue Tailwind
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'tailwind',
        get_template_directory_uri() . '/output/output.css',
        [],
        filemtime(get_template_directory() . '/output/output.css')
    );
});

// Editor: Enqueue Tailwind CHO GUTENBERG (quan trọng nhất để preview đẹp)
add_action('enqueue_block_editor_assets', function () {
    wp_enqueue_style(
        'tailwind-editor',
        get_template_directory_uri() . '/output/output.css',
        array('wp-edit-blocks'), // dependency để load đúng thứ tự
        filemtime(get_template_directory() . '/output/output.css')
    );
});

// Register ACF Blocks
add_action('acf/init', function () {
    if (!function_exists('acf_register_block_type')) return;

    // Lấy danh sách block từ file blocks.php
    $blocks = require get_stylesheet_directory() . '/inc/blocks.php';

    foreach ($blocks as $block) {
        acf_register_block_type($block);
    }
});
wp_enqueue_style(
    'theme-style',
    get_stylesheet_uri(),
    array(),
    filemtime(get_stylesheet_directory() . '/style.css')  // Thêm dòng này
);
add_theme_support('align-wide');
