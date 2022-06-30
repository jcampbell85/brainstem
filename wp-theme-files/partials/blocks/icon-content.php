<?php
  $class = 'icon-content d-flex py-4';
  if(!empty($block['className'])){
    $class .= ' ' . $block['className'];
  }
?>
<div class="<?php echo esc_attr($class); ?>">
  <div class="flex-shrink-0 pt-1">
    <?php
      $icon = get_field('icon');
      if($icon): ?>
        <img src="<?php echo esc_url($icon['url']); ?>" alt="<?php echo esc_attr($icon['alt']); ?>" />
    <?php endif; ?>
  </div>
  <div class="flex-grow-1 ms-3">
    <?php echo '<InnerBlocks />'; ?>
  </div>
</div>