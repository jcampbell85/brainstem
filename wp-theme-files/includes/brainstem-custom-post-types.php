<?php
if(!defined('ABSPATH')){ exit; }

function brainstem_create_post_types(){
  $cpt_video_args = array(
    'capability_type' => 'post',
    'public' => true,
    'exclude_from_search' => false,
    'publicly_queryable' => true,
    'menu_position' => 6,
    'menu_icon' => 'dashicons-video-alt',
    'query_var' => 'video',
    'has_archive' => false,
    'show_in_rest' => true,
    'supports' => array(
      'title',
      //'editor',
      'custom-fields',
      'revisions',
      'thumbnail'
    ),
    'labels' => array(
      'name' => esc_html_x('Videos', 'post type name', 'brainstem'),
      'singular_name' => esc_html_x('Video', 'post type singular name', 'brainstem'),
      'menu_name' => esc_html_x('Videos', 'post type menu name', 'brainstem'),
      'add_new_item' => esc_html__('Add New Video', 'brainstem'),
      'search_items' => esc_html__('Search Videos', 'brainstem'),
      'edit_item' => esc_html__('Edit Video', 'brainstem'),
      'view_item' => esc_html__('View Video', 'brainstem'),
      'all_items' => esc_html__('All Videos', 'brainstem'),
      'not_found' => esc_html__('No Videos Found', 'brainstem')
    )
  );
  register_post_type('video', $cpt_video_args);

  $tax_video_cat_args = array(
    'hierarchical' => true,
    'show_admin_column' => true,
    'public' => true,
    'show_in_rest' => true,
    'labels' => array(
      'name' => esc_html_x('Video Categories', 'taxonomy name', 'brainstem'),
      'singular_name' => esc_html_x('Video Category', 'taxonomy singular name', 'brainstem'),
      'all_items' => esc_html__('All Video Categories', 'brainstem'),
      'edit_item' => esc_html__('Edit Video Category', 'brainstem'),
      'view_item' => esc_html__('View Video Category', 'brainstem'),
      'update_item' => esc_html__('Update Video Category', 'brainstem'),
      'add_new_item' => esc_html__('Add New Video Category', 'brainstem'),
      'parent_item' => esc_html__('Parent Video Category', 'brainstem'),
      'search_items' => esc_html__('Search Video Categories', 'brainstem'),
      'popular_items' => esc_html__('Popular Video Categories', 'brainstem'),
      'add_or_remove_item' => esc_html__('Add or Remove Video Category', 'brainstem'),
      'not_found' => esc_html__('No Video Categories Found', 'brainstem'),
      'back_to_items' => esc_html__('Back to Video Categories', 'brainstem')
    )
  );
  register_taxonomy('video_category', 'video', $tax_video_cat_args);

  $tax_video_tag_args = array(
    'hierarchical' => false,
    'show_admin_column' => true,
    'public' => true,
    'show_in_rest' => true,
    'labels' => array(
      'name' => esc_html_x('Video Tags', 'taxonomy name', 'brainstem'),
      'singular_name' => esc_html_x('Video Tag', 'taxonomy singular name', 'brainstem'),
      'all_items' => esc_html__('All Video Tags', 'brainstem'),
      'edit_item' => esc_html__('Edit Video Tags', 'brainstem'),
      'view_item' => esc_html__('View Video Tags', 'brainstem'),
      'update_item' => esc_html__('Update Video Tags', 'brainstem'),
      'add_new_item' => esc_html__('Add New Video Tag', 'brainstem'),
      'search_items' => esc_html__('Search Video Tags', 'brainstem'),
      'popular_items' => esc_html__('Popular Video Tags', 'brainstem'),
      'add_or_remove_item' => esc_html__('Add or Remove Video Tag', 'brainstem'),
      'not_found' => esc_html__('No Video Tags Found', 'brainstem'),
      'back_to_items' => esc_html__('Back to Video Tags', 'brainstem')
    )
  );
  register_taxonomy('video_tag', 'video', $tax_video_tag_args);
}