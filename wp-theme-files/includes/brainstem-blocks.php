<?php
if(!defined('ABSPATH')){ exit; }

function brainstem_register_blocks(){
  if(function_exists('acf_register_block_type')){
    acf_register_block_type(array(
      'name' => 'prestyled-button',
      'title' => esc_html__('Pre-Styled Button', 'brainstem'),
      'description' => esc_html__('Add a pre-styled button', 'brainstem'),
      'category' => 'brainstem-custom-blocks',
      'icon' => 'button',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/prestyled-button.php'
    ));

    acf_register_block_type(array(
      'name' => 'hero-section',
      'title' => esc_html__('Hero Section', 'brainstem'),
      'description' => esc_html__('Add a hero section', 'brainstem'),
      'category' => 'brainstem-custom-blocks',
      'icon' => 'superhero',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/hero-section.php',
      'supports' => array(
        'jsx' => true
      )
    ));

    acf_register_block_type(array(
      'name' => 'hero-content-box-slider',
      'title' => esc_html__('Hero Content Box Slider', 'brainstem'),
      'description' => esc_html__('Create a slider of simple Hero Content Boxes', 'brainstem'),
      'category' => 'brainstem-custom-blocks',
      'icon' => 'slides',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/hero-content-box-slider.php'
    ));

    acf_register_block_type(array(
      'name' => 'hero-content-box',
      'title' => esc_html__('Hero Content Box', 'brainstem'),
      'description' => esc_html__('Create a hero content box with flexible content', 'brainstem'),
      'category' => 'brainstem-custom-blocks',
      'icon' => 'screenoptions',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/hero-content-box.php',
      'supports' => array(
        'jsx' => true
      )
    ));

    acf_register_block_type(array(
      'name' => 'placeholder-play-link',
      'title' => esc_html__('Placeholder Image with Play Link', 'brainstem'),
      'description' => esc_html__('Show a video placeholder image with a linked play icon.', 'brainstem'),
      'category' => 'brainstem-custom-blocks',
      'icon' => 'video-alt3',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/placeholder-play-link.php'
    ));

    acf_register_block_type(array(
      'name' => 'rounded-card',
      'title' => esc_html__('Rounded Card', 'brainstem'),
      'description' => esc_html__('A card with background color and rounded corners.', 'brainstem'),
      'category' => 'brainstem-custom-blocks',
      'icon' => 'screenoptions',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/rounded-card.php',
      'supports' => array(
        'jsx' => true
      )
    ));

    acf_register_block_type(array(
      'name' => 'team',
      'title' => esc_html__('Team', 'brainstem'),
      'description' => esc_html__('Show a section of Team members', 'brainstem'),
      'category' => 'brainstem-custom-blocks',
      'icon' => 'screenoptions',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/team.php'
    ));

    acf_register_block_type(array(
      'name' => 'icon-content',
      'title' => esc_html__('Icon Content', 'brainstem'),
      'description' => esc_html__('Create a block with and icon on the left and content on the right', 'brainstem'),
      'category' => 'brainstem-custom-blocks',
      'icon' => 'screenoptions',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/icon-content.php',
      'supports' => array(
        'jsx' => true
      )
    ));

    acf_register_block_type(array(
      'name' => 'video-category-archive',
      'title' => esc_html__('Video Category Archive' ,'brainstem'),
      'description' => esc_html__('Show an archive of videos filtered by category', 'brainstem'),
      'category' => 'brainstem-custom-blocks',
      'icon' => 'screenoptions',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/video-category-archive.php'
    ));

    acf_register_block_type(array(
      'name' => 'image-gallery',
      'title' => esc_html__('Image Gallery', 'brainstem'),
      'description' => esc_html__('show a gallery of images', 'brainstem'),
      'category' => 'brainstem-custom-blocks',
      'icon' => 'screenoptions',
      'align' => 'full',
      'render_template' => get_stylesheet_directory() . '/partials/blocks/image-gallery.php'
    ));
  }
}