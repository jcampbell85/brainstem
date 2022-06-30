<?php get_header(); ?>
<main id="main">
  <?php
    if(have_posts()){
      if(is_singular()){
        while(have_posts()){
          the_post();
          the_content();
        }
      }
      else{
        echo '<div class="container-fluid"><div class="generic-loop my-4">';
          while(have_posts()){
            the_post();
            echo '<div class="generic-loop-item my-4">';
              echo '<h3>' . esc_html(get_the_title()) . '</h3>';
              the_excerpt();
              echo '<a href="' . esc_url(get_permalink()) . '" class="read-more">' . esc_html__('Read More...', 'brainstem') . '</a>';
            echo '</div>';
          }
        echo '</div>';
      }
    }
    else{
      get_template_part('partials/content', 'none'); 
    }
  ?>
</main>
<?php get_footer();