const thumbsSwiper = new Swiper(".equipment-gallery-thumbs", {
  spaceBetween: 8,
  slidesPerView: 4,
  freeMode: true,
  watchSlidesProgress: true,
});

const gallerySwiper = new Swiper(".equipment-gallery-main", {
  spaceBetween: 8,

  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },

  thumbs: {
    swiper: thumbsSwiper,
  },
});
