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
});