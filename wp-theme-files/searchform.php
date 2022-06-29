<form id="search-form" action="<?php echo esc_url(home_url()); ?>" method="get">
  <div class="input-group d-flex navbar-search mx-4">
    <input type="text" name="s" class="form-control pe-5" placeholder="<?php echo esc_html__('Search...', 'brainstem'); ?>" />
    <span class="input-group-text">
      <svg class="search-icon">
        <use xlink:href="#icon-search" />
      </svg>
    </span>
  </div>
</form>