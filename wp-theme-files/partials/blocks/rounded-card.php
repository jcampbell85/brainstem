<?php $bg_color = get_field('background_color'); ?>
<div class="rounded-card" style="background-color:<?php echo esc_attr($bg_color); ?>">
  <?php echo '<InnerBlocks />'; ?>
</div>