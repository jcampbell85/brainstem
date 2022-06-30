<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <meta http-equiv="cache-control" content="public">
  <meta http-equiv="cache-control" content="private">

  <title><?php echo esc_html(bloginfo('name')); ?></title>

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>
  <header id="header">
    <div class="navbar navbar-expand-lg header-top">
      <div class="container-fluid">
        <a href="<?php echo esc_url(home_url()); ?>" class="navbar-brand">
          <?php
            $header_logo = get_field('header_logo', 'option');
            if($header_logo): ?>
              <img src="<?php echo esc_url($header_logo['url']); ?>" alt="<?php echo esc_attr($header_logo['alt']); ?>" />
          <?php else: ?>
            <h1><?php echo esc_html(bloginfo('name')); ?></h1>
          <?php endif; ?>
        </a>

        <form id="search-form" action="<?php echo esc_url(home_url()); ?>" method="get">
          <div class="input-group d-none d-lg-flex mx-4 navbar-search">
            <input type="text" name="s" class="form-control pe-5" placeholder="<?php echo esc_html__('Search...', 'brainstem'); ?>" />
            <span class="input-group-text">
              <svg class="search-icon">
                <use xlink:href="#icon-search" />
              </svg>
            </span>
          </div>
        </form>

        <?php if(have_rows('header_family_links', 'option')): ?>
          <div class="family-links d-none d-lg-flex">
            <?php while(have_rows('header_family_links', 'option')): the_row(); ?>
              <?php
                $family_link = get_sub_field('family_link');
                $family_image = get_sub_field('family_image');
              ?>
              <a href="<?php echo esc_url($family_link['url']); ?>" target="_blank">
                <img src="<?php echo esc_url($family_image['url']); ?>" alt="<?Php echo esc_attr($family_image['alt']); ?>" />
              </a>
            <?php endwhile; ?>
          </div>
        <?php endif; ?>

        <button type="button"
            class="navbar-toggler collapsed"
            data-bs-toggle="collapse"
            data-bs-target="#header-nav"
            aria-controls="header-nav"
            aria-expanded="false"
            aria-label="<?php echo esc_html__('Toggle Navigation', 'brainstem'); ?>">
          <svg class="icon-bars">
            <use xlink:href="#icon-bars" />
          </svg>  
        </button>
      </div>
    </div>
    <nav class="navbar navbar-expand-lg header-bottom py-0">
      <div class="container-fluid">
        <div id="header-nav" class="collapse navbar-collapse justify-content-lg-center py-4 py-lg-0">
          <form id="search-form" action="<?php echo esc_url(home_url()); ?>" method="get">
            <div class="input-group d-flex d-lg-none navbar-search">
              <input type="text" name="s" class="form-control pe-5" placeholder="<?php echo esc_html__('Search...', 'brainstem'); ?>" />
              <span class="input-group-text">
                <svg class="search-icon">
                  <use xlink:href="#icon-search" />
                </svg>
              </span>
            </div>
          </form>

          <?php
            $header_nav_args = array(
              'theme_location' => 'header-nav',
              'menu' => '',
              'container' => '',
              'container_id' => '',
              'menu_id' => '',
              'menu_class' => 'navbar-nav py-2',
              'echo' => true,
              'fallback_cb' => 'brainstem_header_fallback_menu',
              'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
              'depth' => 2,
              'walker' => new bootstrap_5_wp_nav_menu_walker()
            );
            wp_nav_menu($header_nav_args);
          ?>

          <?php if(have_rows('header_family_links', 'option')): ?>
            <div class="family-links d-flex d-lg-none">
              <?php while(have_rows('header_family_links', 'option')): the_row(); ?>
                <?php 
                  $family_link = get_sub_field('family_link');
                  $family_logo = get_sub_field('family_logo');
                ?>
                <a href="<?php echo esc_url($family_link['url']); ?>" target="_blank">
                  <img src="<?php echo esc_url($family_logo['url']); ?>" alt="<?php echo esc_attr($family_logo['alt']); ?>" />
                </a>
              <?php endwhile; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </nav>
  </header>