<?php $bg_image = get_field('hero_background_image'); ?>
<section id="hero" style="background-image: url(<?php echo esc_url($bg_image['url']); ?>);">
  <?php echo '<InnerBlocks />'; ?>
</section>