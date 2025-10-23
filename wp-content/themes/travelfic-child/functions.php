<?php
// Enqueue parent styles
add_action('wp_enqueue_scripts', function ()
{
    wp_enqueue_style('travelfic-parent-style', get_template_directory_uri() . '/style.css');
});

?>