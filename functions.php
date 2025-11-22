<?php
function my_custom_theme_assets() {

  wp_enqueue_style(
    'style',
    get_stylesheet_directory_uri() .'/style.css',
    array(),
    wp_get_theme()->get('Version')
  );

  wp_enqueue_script(
    'script',
    get_stylesheet_directory_uri() .'/scripts.js',
    array(),
    wp_get_theme()->get('Version'),
    true
  );
}
add_action('wp_enqueue_scripts', 'my_custom_theme_assets');
?>