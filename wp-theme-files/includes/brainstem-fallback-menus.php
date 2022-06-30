<?php
if(!defined('ABSPATH')){ exit; }

function brainstem_header_fallback_menu(){ ?>
  <ul class="navbar-nav py-2">
    <li class="nav-item<?php if(is_page('about-brainstem')){ echo ' active'; } ?>">
      <a href="<?php echo esc_url(home_url('about-brainstem')); ?>" class="nav-link"><?php echo esc_html__('About Brainstem', 'brainstem'); ?></a>
    </li>
    <li class="nav-item<?php if(is_page('browse-videos')){ echo ' active'; } ?>">
      <a href="<?php echo esc_url(home_url('browse-videos')); ?>" class="nav-link"><?php echo esc_html__('Browse Videos', 'brainstem'); ?></a>
    </li>
    <li class="nav-item<?php if(is_page('submit-videos')){ echo ' active'; } ?>">
      <a href="<?php echo esc_url(home_url('submit-videos')); ?>" class="nav-link"><?php echo esc_html__('Submit Videos', 'brainstem'); ?></a>
    </li>
    <li class="nav-item">
      <a href="https://guardianplatform.io/marketer" class="nav-link" target="_blank"><?php echo esc_html__('Marketer Hub', 'brainstem'); ?></a>
    </li>
    <li class="nav-item<?php if(is_page('contact-us')){ echo ' active'; } ?>">
      <a href="<?php echo esc_url(home_url('contact-us')); ?>" class="nav-link"><?php echo esc_html__('Contact Us', 'brainstem'); ?></a>
    </li>
  </ul>
<?php }

function brainstem_footer_fallback_menu(){ ?>
  <ul class="footer-nav navbar-nav mx-auto ms-md-auto">
    <li class="nav-item<?php if(is_page('about-brainstem')){ echo ' active'; } ?>">
      <a href="<?php echo esc_url(home_url('about-brainstem')); ?>" class="nav-link"><?php echo esc_html__('About Brainstem', 'brainstem'); ?></a>
    </li>
    <li class="nav-item<?php if(is_page('browse-videos')){ echo ' active'; } ?>">
      <a href="<?php echo esc_url(home_url('browse-videos')); ?>" class="nav-link"><?php echo esc_html__('Browse Videos', 'brainstem'); ?></a>
    </li>
    <li class="nav-item<?php if(is_page('submit-videos')){ echo ' active'; } ?>">
      <a href="<?php echo esc_url(home_url('submit-videos')); ?>" class="nav-link"><?php echo esc_html__('Submit Videos', 'brainstem'); ?></a>
    </li>
    <li class="nav-item">
      <a href="https://guardianplatform.io/marketer" class="nav-link" target="_blank"><?php echo esc_html__('Marketer Hub', 'brainstem'); ?></a>
    </li>
    <li class="nav-item<?php if(is_page('contact-us')){ echo ' active'; } ?>">
      <a href="<?php echo esc_url(home_url('contact-us')); ?>" class="nav-link"><?php echo esc_html__('Contact Us', 'brainstem'); ?></a>
    </li>
  </ul>
<?php }