<div class="video-grid_card">
  <?php
    $video_id = get_the_ID();
    $card_style = get_field('choose_card_style', $video_id);

    switch($card_style){
      case 'iframe':
        echo '<div class="ratio ratio-16x9">';
          the_field('video_iframe', $video_id);
        echo '</div>';
        break;

      case 'embed_link':
        echo '<div class="ratio ratio-16x9">';
          the_field('video_embed_link', $video_id);
        echo '</div>';
        echo '<h3>' . esc_html(get_the_title($video_id)) . '</h3>';
        echo '<span class="video-length">' . esc_html(get_field('video_length', $video_id)) . '</span>';
        break;

      case 'video_link':
        $video_image = get_field('video_placeholder_image', $video_id);
        $video_link = get_field('video_link', $video_id);
        $video_length = get_field('video_length', $video_id);

        if($video_image){
          echo '<img src="' . esc_url($video_image['url']) . '" alt="' . esc_attr($video_image['alt']) . '" />';
        }
        if($video_link){
          echo '<h3><a href="' . esc_url($video_link['url']) . '" class="stretched-link">' . esc_html(get_the_title($video_id)) . '</a></h3>';
        }
        if($video_length){
          echo '<span class="video-length">' . esc_html($video_length) . '</span>';
        }
        break;

      default:
    }
  ?>
</div>