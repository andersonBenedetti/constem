const differencesSwiper = new Swiper(".differences-swiper", {
  slidesPerView: 1.1,
  spaceBetween: 0,
  grabCursor: true,

  breakpoints: {
    768: {
      slidesPerView: 2.1,
    },

    1200: {
      slidesPerView: 3.1,
    },
  },
});
