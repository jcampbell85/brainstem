<?php
/**
 * Template Name: Search Page
 */
get_header(); ?>
<main id="main">
  <div class="container-fluid">
    <div class="search-form-container my-4">
      <?php get_search_form(); ?>
    </div>

    <?php $result = get_search_query(); ?>
    <h2 class="my-4"><?php echo sprintf(esc_html__('Showing results for "%s"', 'brainstem'), $result); ?></h2>
    <?php
      if(have_posts()){
        echo '<div class="generic-loop my-5">';
          while(have_posts()){
            the_post();
            echo '<div class="generic-loop-item mb-4">';
              echo '<h3>' . esc_html(get_the_title()) . '</h3>';
              the_excerpt();
              echo '<a href="' . esc_url(get_permalink()) '" class="read-more">' . esc_html__('Read More...', 'brainstem') . '</a>';
            echo '</div>';
          }
        echo '</div>';

        if(function_exists('wp_pagenavi')){
          echo '<div class="pager">';
            wp_pagenavi();
          echo '</div>';
        }
      }
      else{
        get_template_part('partials/content', 'none');
      }
    ?>
  </div>
</main>
<?php get_footer();