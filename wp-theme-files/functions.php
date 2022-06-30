<?php
if(!defined('ABSPATH')){ exit; }

if(WP_DEBUG === true){
  add_action('wp_footer', 'show_template');
}
function show_template() {
	global $template;
	print_r($template);
}

//hide acf Custom Fields menu item (uncomment next line)
//add_filter('acf/settings/show_admin', '__return_false');

/**
 * customize the color palette
 */
function brainstem_color_palette(){
  $color_palette = array(
    'color_main'  => '#A28C0B',
    'color_alt_1' => '#223D62',
    'color_alt_2' => '#f2f2f2',
    'color_alt_3' => '#9D9D9D',
    'color_alt_4' => '#707070',
    'black'       => '#000000',
    'white'       => '#ffffff'
  );

  return $color_palette;
}

/**
 * customize the font sizes
 */
function brainstem_font_sizes(){
  $font_sizes = array(
    'XS'  => 16,
    'S'   => 18,
    'N'   => 20,
    'M'   => 28,
    'L'   => 40,
    'XL'  => 54,
    'XXL' => 60
  );

  return $font_sizes;
}

/**
 * Use cdn jquery instead of WordPress'
 */
add_action('wp_enqueue_scripts', 'jquery_cdn');
function jquery_cdn(){
  if(!is_admin()){
    wp_deregister_script('jquery');
    wp_register_script('jquery', 'https://code.jquery.com/jquery-3.6.0.min.js', false, null, true);
    wp_enqueue_script('jquery');
  }
}

/**
 * Enqueue scripts
 */
add_action('wp_enqueue_scripts', 'brainstem_scripts');
function brainstem_scripts(){
  wp_register_script(
    'bootstrap-scripts',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js',
    array('jquery'),
    '',
    true
  );

  wp_register_script(
    'brainstem-scripts',
    get_stylesheet_directory_uri() . '/js/custom-scripts.min.js',
    array('jquery', 'bootstrap-scripts'),
    '',
    true
  );

  wp_enqueue_script('bootstrap-scripts');
  wp_enqueue_script('brainstem-scripts');
}

/**
 * Add integrity check to cdn scripts
 */
add_filter('script_loader_tag', 'brainstem_add_script_meta', 10, 2);
function brainstem_add_script_meta($tag, $handle){
  switch($handle){
    case 'jquery':
      $tag = str_replace('></script>', ' integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>', $tag);
      break;

    case 'bootstrap-scripts':
      $tag = str_replace('></script>', ' integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>', $tag);
      break;
  }

  return $tag;
}

/**
 * Enqueue styles
 */
add_action('wp_enqueue_scripts', 'brainstem_styles');
function brainstem_styles(){
  wp_register_style(
    'brainstem-css',
    get_stylesheet_directory_uri() . '/style.css'
  );

  wp_enqueue_style('brainstem-css');
}

/**
 * Setup theme options and support
 */
add_action('after_setup_theme', 'brainstem_setup');
function brainstem_setup(){
  add_theme_support('post-thumbnails');

  add_theme_support(
    'html5',
    array(
      'comment-form',
      'comment-list',
      'gallery',
      'caption',
      'style',
      'script',
      'navigation-widgets'
    )
  );

  add_theme_support('editor-styles');
  add_theme_support('wp-block-styles');
  add_theme_support('responsive-embeds');
  add_theme_support('align-wide');
  add_theme_support('custom-line-height');
  add_theme_support('custom-spacing');

  add_editor_style('editor.css');

  /**
   * Define editor font sizes for blocks
   */

  $font_sizes = brainstem_font_sizes();

  add_theme_support(
    'editor-font-sizes',
    array(
      array(
        'name' => esc_html__('Extra small', 'brainstem'),
        'shortName' => esc_html_x('XS', 'Font size', 'brainstem'),
        'size' => $font_sizes['XS'],
        'slug' => 'extra-small'
      ),
      array(
        'name' => esc_html__('Small', 'brainstem'),
        'shortName' => esc_html_x('S', 'Font size', 'brainstem'),
        'size' => $font_sizes['S'],
        'slug' => 'small'
      ),
      array(
        'name' => esc_html__('Normal', 'brainstem'),
        'shortName' => esc_html_x('N', 'Font size', 'brainstem'),
        'size' => $font_sizes['N'],
        'slug' => 'normal'
      ),
      array(
        'name' => esc_html__('Medium', 'brainstem'),
        'shortName' => esc_html_x('M', 'Font size', 'brainstem'),
        'size' => $font_sizes['M'],
        'slug' => 'medium'
      ),
      array(
        'name' => esc_html__('Large', 'brainstem'),
        'shortName' => esc_html_x('L', 'Font size', 'brainstem'),
        'size' => $font_sizes['L'],
        'slug' => 'large'
      ),
      array(
        'name' => esc_html__('Extra Large', 'brainstem'),
        'shortName' => esc_html_x('XL', 'Font size', 'brainstem'),
        'size' => $font_sizes['XL'],
        'slug' => 'extra-large'
      ),
      array(
        'name' => esc_html__('Huge', 'brainstem'),
        'shortName' => esc_html_x('XXL', 'Font size', 'brainstem'),
        'size' => $font_sizes['XXL'],
        'slug' => 'huge'
      )
    )
  );

  /**
   * Define custom color palette for blocks
   */

  $color_palette = brainstem_color_palette();

  add_theme_support(
    'editor-color-palette',
    array(
      array(
        'name' => esc_html__('Color Main', 'brainstem'),
        'slug' => 'color-main',
        'color' => $color_palette['color_main']
      ),
      array(
        'name' => esc_html__('Color Alt 1', 'brainstem'),
        'slug' => 'color-alt-1',
        'color' => $color_palette['color_alt_1']
      ),
      array(
        'name' => esc_html__('Color Alt 2', 'brainstem'),
        'slug' => 'color-alt-2',
        'color' => $color_palette['color_alt_2']
      ),
      array(
        'name' => esc_html__('Color Alt 3', 'brainstem'),
        'slug' => 'color-alt-3',
        'color' => $color_palette['color_alt_3']
      ),
      array(
        'name' => esc_html__('Color Alt 4', 'brainstem'),
        'slug' => 'color-alt-4',
        'color' => $color_palette['color_alt_4']
      ),
      array(
        'name' => esc_html__('Black', 'brainstem'),
        'slug' => 'black',
        'color' => $color_palette['black']
      ),
      array(
        'name' => esc_html__('White', 'brainstem'),
        'slug' => 'white',
        'color' => $color_palette['white']
      )
    )
  );  

  /**
   * Register Navs
   */
  register_nav_menus(array(
    'header-nav' => 'Header Navigation',
    'footer-nav' => 'Footer Navigation',
  ));

  load_theme_textdomain('brainstem', get_stylesheet_directory_uri() . '/languages');
}

/**
 * required files
 */
require_once dirname(__FILE__) . '/includes/class-wp-bootstrap-navwalker.php';
require_once dirname(__FILE__) . '/includes/brainstem-fallback-menus.php';
require_once dirname(__FILE__) . '/includes/brainstem-custom-post-types.php';
require_once dirname(__FILE__) . '/includes/brainstem-blocks.php';
require_once dirname(__FILE__) . '/includes/brainstem-options-pages.php';
require_once dirname(__FILE__) . '/includes/brainstem-shortcodes.php';

add_action('init', 'brainstem_create_post_types');

/**
 * Add reusable blocks menu item
 */
add_action('admin_menu', 'brainstem_reusable_blocks_admin_menu');
function brainstem_reusable_blocks_admin_menu(){
  add_menu_page(
    esc_html__('Reusable Blocks', 'brainstem'),
    esc_html__('Reusable Blocks', 'brainstem'),
    'edit_posts',
    'edit.php?post_type=wp_block',
    '',
    'dashicons-editor-table',
    22
  );
}

/**
 * Create custom block category
 */
add_filter('block_categories_all', 'brainstem_custom_block_categories', 10, 2);
function brainstem_custom_block_categories($categories, $post){
  return array_merge(
    $categories,
    array(
      array(
        'title' => esc_html__('Brainstem Custom Blocks', 'brainstem'),
        'slug' => 'brainstem-custom-blocks',
        'icon' => get_stylesheet_directory_uri() . '/images/icon-brainstem.png'
      )
    )
  );
}

/**
 * Register custom blocks
 */
add_action('acf/init', 'brainstem_register_blocks');

/**
 * Create acf options pages
 */
add_action('acf/init', 'brainstem_acf_options_pages');

/**
 * register shortcode
 */
add_action('init', 'brainstem_register_shortcode');

/**
 * Custom login logo
 */
add_action('login_enqueue_scripts', 'brainstem_login_logo');
function brainstem_login_logo(){ ?>
  <style>
	  #login{
		  width: 525px !important;
	  }
    #login h1 a, 
    .login h1 a{
      background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/images/logo.png);
      height: 110px;
      width: 525px;
      background-size: contain;
      background-repeat: no-repeat;
      padding-bottom: 30px;
    }
  </style>
<?php }

add_action('acf/input/admin_footer', 'brainstem_acf_color_palette');
function brainstem_acf_color_palette(){
  $color_palette = brainstem_color_palette();
  $acf_palette = array();
  foreach($color_palette as $key => $value){
    $acf_palette[] = $value;
  } ?>

  <script>
    (function($){
      acf.add_filter('color_picker_args', function(args, field){
        args.palettes = <?php echo wp_json_encode($acf_palette); ?>

        return args;
      });
    })(jQuery);
  </script>
<?php }