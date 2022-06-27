<?php
$args = array();
$image = get_sub_field('placeholder_image');
$link = get_sub_field('placeholder_link');

$args['image_url'] = $image['url'];
$args['image_alt'] = $image['alt'];
$args['link_url'] = $image['url'];
$args['link_target'] = ($link['target']) ? $link['target'] : '_self';

get_template_part('partials/content', 'placeholder_play_link', $args);