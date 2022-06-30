<?php if(have_rows('image_gallery')): ?>
<section class="image-gallery">
  <?php while(have_rows('image_gallery')): the_row(); ?>
    <?php
      $image = get_sub_field('gallery_image');
      $link = get_sub_field('gallery_image_link');
      if($link): ?>
        <a href="<?php echo esc_url($link['url']); ?>" target="_blank">
    <?php endif; ?>
      <img src="<?php echo esc_url($image['url']); ?>" class="" alt="<?php echo esc_attr($image['alt']); ?>" />
    <?php if($link): ?>
      </a>
    <?php endif; ?>
  <?php endwhile; ?>
</section>
<?php endif; ?>