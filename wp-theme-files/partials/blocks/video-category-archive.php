<?php
$vfilter = (isset($_GET['vfilter'])) ? $_GET['vfilter'] : '';

$video_cats = get_terms(array(
  'taxonomy' => 'video_category',
  'hide_empty' => false
));

if($video_cats): ?>
  <div class="category-link-cloud">
    <a href="<?php echo esc_url(add_query_arg('vfilter', 'all')); ?>" 
        class="btn-main btn-cat<?php echo ($vfilter == '' || $vfilter == 'all') ? ' active' : ''; ?>">
      <?php echo esc_html__('All Videos', 'brainstem'); ?>
    </a>
    <a href="<?php echo esc_url(add_query_arg('vfilter', 'featured')); ?>" 
        class="btn-main btn-cat<?php echo ($vfilter == 'featured') ? ' active' : ''; ?>">
      <?php echo esc_html__('Featured', 'brainstem'); ?>
    </a>
    <a href="<?php echo esc_url(add_query_arg('vfilter', 'latest')); ?>" 
        class="btn-main btn-cat<?php echo ($vfilter == 'latest') ? ' active' : ''; ?>">
      <?php echo esc_html__('Latest', 'brainstem'); ?>
    </a>

    <?php foreach($video_cats as $video_cat): ?>
      <?php 
        $active = ($video_cat->slug == $vfilter) ? ' active' : ''; 
        $video_cat_link = add_query_arg('vfilter', $video_cat->slug);
      ?>
      <a href="<?php echo esc_url($video_cat_link); ?>" class="btn-main btn-cat<?php echo $active; ?>">
        <?php echo esc_html($video_cat->name); ?>
      </a>
    <?php endforeach; ?>
  </div>

  <select class="category-link-select form-select">
    <option value="<?php echo esc_url(add_query_arg('vfilter', 'all')); ?>"
        <?php echo ($vfilter == '' || $vfilter == 'all') ? ' selected="selected"' : ''; ?>>
      <?php echo esc_html__('All Videos', 'brainstem'); ?>
    </option>
    <option value="<?php echo esc_url(add_query_arg('vfilter', 'featured')); ?>"
        <?php echo ($vfilter == 'featured') ? ' selected="selected"' : ''; ?>>
      <?php echo esc_html__('Featured', 'brainstem'); ?>
    </option>
    <option value="<?php echo esc_url(add_query_arg('vfilter', 'latest')); ?>"
        <?php echo ($vfilter == 'latest') ? ' selected="selected"' : ''; ?>>
      <?php echo esc_html__('Latest', 'brainstem')  ; ?>
    </option>

    <?php foreach($video_cats as $video_cat): ?>
      <?php
        $selected = ($video_cat->slug == $vfilter) ? ' selected="selected"' : '';
        $video_cat_link = add_query_arg('vfilter', $video_cat->slug);
      ?>
      <option value="<?php echo esc_url($video_cat_link); ?>"<?php echo $selected; ?>>
        <?php echo esc_html($video_cat->name); ?>
      </option>
    <?php endforeach; ?>
  </select>

  <nav class="video-breadcrumb" aria-label="breadcrumb">
    <ol class="breadcrumb">
      <?php if($vfilter == '' || $vfilter == 'all'): ?>
        <li class="breadcrumb-item active" aria-current="page">Videos</li>
      <?php else: ?>
        <li class="breadcrumb-item">
          <a href="<?php echo esc_url(add_query_arg('vfilter', 'all')); ?>">Videos</a>
        </li>

        <?php if($vfilter == 'featured'): ?>
          <li class="breadcrumb-item active" aria-current="page"><?php echo esc_html__('Featured', 'brainstem'); ?></li>
        <?php elseif($vfilter == 'latest'): ?>
          <li class="breadcrumb-item active" aria-current="page"><?php echo esc_html__('Latest', 'brainstem'); ?></li>
        <?php else: ?>
          <?php $vid_cat = get_term_by('slug', $vfilter, 'video_category'); ?>
          <li class="breadcrumb-item active" aria-current="page"><?php echo esc_html($vid_cat->name); ?></li>
        <?php endif; ?>
      <?php endif; ?>
    </ol>
  </nav>

  <?php
    $paged = get_query_var('paged') ? get_query_var('paged'): 1;

    $video_args = array(
      'post_type' => 'video',
      'post_status' => 'publish',
      'paged' => $paged,
      'posts_per_page' => 9
    );

    if($vfilter !== '' && $vfilter !== 'all' && $vfilter !== 'latest'){
      if($vfilter == 'featured'){
        $video_args['meta_key'] = 'featured_video';
        $video_args['meta_value'] = '1';
      }
      else{
        $video_args['tax_query'] = array(
          array(
            'taxonomy' => 'video_category',
            'field' => 'slug',
            'terms' => $vfilter
          )
        );
      }
    }

    $videos = new WP_Query($video_args);
    if($videos->have_posts()){
      echo '<div class="video-grid">';

        while($videos->have_posts()){
          $videos->the_post();
          get_template_part('partials/content', 'video_card');
        }

      echo '</div>';
      if(function_exists('wp_pagenavi')){
        echo '<div class="pager">';
          wp_pagenavi(array('query' => $videos));
        echo '</div>';
      }
    }
  ?>
<?php else: ?>
  <?php get_template_part('partials/content', 'none'); ?>
<?php endif;