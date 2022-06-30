<?php
if(!defined('ABSPATH')){ exit; }

function brainstem_acf_options_pages(){
  if(function_exists('acf_add_options_page')){
    acf_add_options_page(array(
      'page_title' => 'Brainstem Settings',
      'menu_title' => 'Brainstem Settings',
      'menu_slug' => 'brainstem-settings',
      'parent_slug' => '',
      'capability' => 'customize'
    ));

    acf_add_options_sub_page(array(
      'page_title' => 'Company Information',
      'menu_title' => 'Company Information',
      'parent_slug' => 'brainstem-settings'
    ));

    acf_add_options_sub_page(array(
      'page_title' => 'Site Defaults',
      'menu_title' => 'Site Defaults',
      'parent_slug' => 'brainstem-settings'
    ));
  }
}