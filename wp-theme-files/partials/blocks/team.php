<?php if(have_rows('team')): ?>
  <div class="team">
    <?php while(have_rows('team')): the_row(); ?>
      <?php
        $player_name = get_sub_field('team_member_name');
        $player_nickname = get_sub_field('team_member_nickname');
        $player_title = get_sub_field('team_member_title');
        $player_bio = get_sub_field('team_member_bio');
        $player_image = get_sub_field('team_member_image');

        if(!$player_image){
          $player_image = get_field('default_team_member_image', 'option');
        }
      ?>
      <a href="#player-modal"
          class="player"
          role="button"
          data-bs-toggle="modal"
          data-player_name="<?php echo esc_attr($player_name); ?>"
          data-player_nickname="<?php echo esc_attr($player_nickname); ?>"
          data-player_bio="<?php echo esc_attr($player_bio); ?>"
          data-player_image="<?php echo esc_attr($player_image['sizes']['medium']); ?>">
        <div class="player-image" style="background-image:url(<?php echo esc_url($player_image['sizes']['medium']); ?>);"></div>  
        <h3 class="player-name"><?php echo esc_html($player_name); ?><span class="d-block">"<?php echo esc_html($player_nickname); ?>"</span></h3>
      </a>
    <?php endwhile; ?>
  </div>
<?php endif; 