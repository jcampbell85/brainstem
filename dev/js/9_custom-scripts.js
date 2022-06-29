/*!
 * theme custom scripts
*/

jQuery(function($){
  const heroSlider = new Swiper('.hero-slider.swiper', {
    loop: true,
    autoplay: false,
    slidesPerView: 1,
    spaceBetween: 40,
    navigation: {
      nextEl: '.hero-slider-nav.swiper-button-next',
      prevEl: '.hero-slider-nav.swiper-button-prev'
    }
  });

  $('#player-modal').on('shown.bs.modal', function (event) {
    var player = $(event.relatedTarget);
    var modal = $(this);
    var playerName = player.data('player_name');
    var playerNickname = player.data('player_nickname');
    var playerTitle = player.data('player_title');
    var playerBio = player.data('player_bio');
    var playerImage = player.data('player_image');

    playerName = playerName + ' "' + playerNickname + '"';

    //modal.find('#player-modal_image').attr('src', playerImage);
    modal.find('#player-modal_image')
      .css('background-image', 'url(' + playerImage + ')');
    modal.find('#player-modal_name').html(playerName);
    modal.find('#player-modal_title').text(playerTitle);
    modal.find('#player-modal_bio').html(playerBio);
  });

  $('#player-modal').on('hidden.bs.modal', function () {
    var modal = $(this);
    //modal.find('#player-modal_image').attr('src', '');
    modal.find('#player-modal_image').css('background-image', '');
    modal.find('#player-modal_name').text('');
    modal.find('#player-modal_title').text('');
    modal.find('#player-modal_bio').html('');
  });
  
  $('.category-link-select').on('change', function(){
    window.location.href = $(this).val();
  });
});