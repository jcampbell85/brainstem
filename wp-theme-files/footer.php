  <footer id="footer">
    <div class="footer-top">
      <div class="container-fluid">
        <div id="footer-nav" class="navbar navbar-expand-md">
          <a href="<?php echo esc_url(home_url()); ?>" class="navbar-brand">
            <?php 
              $footer_logo = get_field('footer_logo', 'option');
              if($footer_logo): ?>
                <img src="<?php echo esc_url($footer_logo['url']); ?>" alt="<?php echo esc_attr($footer_logo['alt']); ?>" />
            <?php else: ?>
              <h2><?php echo esc_html(bloginfo('name')); ?></h2>
            <?php endif; ?>
          </a>

          <?php
            $footer_nav_args = array(
              'theme_location' => 'footer-nav',
              'menu' => '',
              'container' => '',
              'container_id' => '',
              'container_class' => '',
              'menu_id' => '',
              'menu_class' => 'footer-nav navbar-nav mx-auto ms-md-auto',
              'echo' => true,
              'fallback_cb' => 'brainstem_footer_fallback_menu',
              'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
              'depth' => 0,
              'walker' => new bootstrap_5_wp_nav_menu_walker()
            );
            wp_nav_menu($footer_nav_args);
          ?>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-8 order-lg-2">
            <div class="row">
              <div class="col-md-6">
                <ul class="nav">
                  <li>
                    <a href="<?php echo esc_url(home_url('privacy-policy')); ?>"><?php echo esc_html__('Privacy Policy', 'brainstem'); ?></a>
                  </li>
                  <li>
                    <a href="<?php echo esc_url(home_url('terms-conditions')); ?>"><?php echo esc_html__('Terms & Conditions', 'brainstem'); ?></a>
                  </li>
                </ul>
              </div>
              <div class="col-md-6">
                <div class="social">
                  <?php get_template_part('partials/social_links'); ?>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4 order-lg-1">
            <div class="copyright">
              <span class="pe-5">&copy;<?php echo date('Y'); ?> <?php echo esc_html(bloginfo('name')); ?>. <?php echo esc_html__('All Rights Reserved.', 'brainstem'); ?></span>
              <span class="d-inline-block">website by <a href="https://childressagency.com" target="_blank">Childress Agency</a></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <?php 
    if(is_page('about-brainstem')){
      get_template_part('partials/modal', 'player'); 
    }
  ?>
  <?php get_template_part('partials/sprites.svg'); ?>
  <?php wp_footer(); ?>
</body>
</html>