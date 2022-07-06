<?php if(have_rows('slides')): ?>
  <div class="hero-slider swiper">
    <div class="swiper-wrapper">
      <?php while(have_rows('slides')): the_row(); ?>
        <div class="swiper-slide">
          <div class="hero-content-box">
            <div class="row">
              <div class="col-lg-6">
                <?php 
                  if(have_rows('slide_left_content')){
                    while(have_rows('slide_left_content')){
                      the_row();
                      $style = get_row_layout();

                      switch($style){
                        case 'iframe':
                          echo '<div class="ratio ratio-16x9">';
                            the_sub_field('video_iframe');
                          echo '</div>';
                          break;

                        case 'embed_link':
                          echo '<div class="ratio ratio-16x9">';
                            the_sub_field('video_embed_link');
                          echo '</div>';
                          break;

                        case 'placeholder_play_link':
                          $args = array();
                          $image = get_sub_field('placeholder_image');
                          $link = get_sub_field('placeholder_link');

                          $args['image_url'] = $image['url'];
                          $args['image_alt'] = $image['alt'];
                          $args['link_url'] = $link['url'];
                          $args['link_target'] = ($link['target']) ? $link['target'] : '_self';

                          get_template_part('partials/content', 'placeholder_play_link', $args);
                          break;

                        case 'wysiwyg':
                          echo '<div class="hero-content-box_caption">';
                            the_sub_field('wysiwyg_content');
                          echo '</div>';
                          break;

                        case 'self_hosted':
                          $video_url = get_sub_field('video_url');
                          echo '<div class="ratio ratio-16x9">';
                            echo '<video controls><source src="' . esc_url($video_url) . '" type="video/mp4"></video>';
                          echo '</div>';
                          break;
                        
                        default:
                      }
                    }
                  }
                ?>
              </div>
              <div class="col-lg-6">
                <?php
                  if(have_rows('slide_right_content')){
                    while(have_rows('slide_right_content')){
                      the_row();
                      $style = get_row_layout();

                      switch($style){
                        case 'iframe':
                          echo '<div class="ratio ratio-16x9">';
                            the_sub_field('video_iframe');
                          echo '</div>';
                          break;

                        case 'embed_link':
                          echo '<div class="ratio ratio-16x9">';
                            the_sub_field('video_embed_link');
                          echo '</div>';
                          break;
                          
                        case 'placeholder_play_link':
                          $args = array();
                          $image = get_sub_field('placeholder_image');
                          $link = get_sub_field('placeholder_link');

                          $args['image_url'] = $image['url'];
                          $args['image_alt'] = $image['alt'];
                          $args['link_url'] = $link['url'];
                          $args['link_target'] = ($link['target']) ? $link['target'] : '_self';

                          get_template_part('partials/content', 'placeholder_play_link', $args);
                          break;

                        case 'wysiwyg':
                          echo '<div class="hero-content-box_caption">';
                            the_sub_field('wysiwyg_content');
                          echo '</div>';
                          break;

                        case 'self_hosted':
                          $video_url = get_sub_field('video_url');
                          echo '<div class="ratio ratio-16x9">';
                            echo '<video controls><source src="' . esc_url($video_url) . '" type="video/mp4"></video>';
                          echo '</div>';
                          break;

                        default:
                      }
                    }
                  }
                ?>
              </div>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
    <div class="hero-slider-nav swiper-button-next">
      <svg class="slider-arrow">
        <use xlink:href="#arrow-right" />
      </svg>
    </div>
    <div class="hero-slider-nav swiper-button-prev">
      <svg class="slider-arrow">
        <use xlink:href="#arrow-left" />
      </svg>
    </div>
  </div>
<?php endif; ?>