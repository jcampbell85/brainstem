<?php if(!empty($args['image_url'])): ?>
  <span class="img-play-btn">
    <img src="<?php echo esc_url($args['image_url']); ?>" alt="<?php echo esc_attr($args['image_alt']); ?>" />
    <a href="<?php echo esc_url($args['link_url']); ?>" class="btn-play" target="<?php echo esc_attr($args['link_target']); ?>">
      <svg class="play-icon">
        <use xlink:href="#icon-play" />
      </svg>
    </a>
  </span>
<?php endif; ?>