import Swiper, { Pagination, Navigation, EffectCoverflow } from 'swiper';

const initSwiper = () => {
  const swiperConfigs = [
    { selector: '.m-marcas-carousel .swiper',
      modules: [Pagination, EffectCoverflow, Navigation],
      effect: 'coverflow',
      slidesPerView: 'auto',
      loop: true,
      centeredSlides: true,
			preventClicks: true,
			preventClicksPropagation: true,
      spaceBetween: 0,
      coverflowEffect: {
        rotate: 0,
        stretch: 0,
        depth: 150,
        modifier: 1.3,
        slideShadows: true,
      },
      pagination: {
        el: '.m-marcas-carousel .swiper-pagination',
        clickable: false,
      },
			navigation: {
			 	nextEl: '.m-marcas-carousel .swiper-button-next',
  			prevEl: '.m-marcas-carousel .swiper-button-prev',
			},
      breakpoints: {
        1081: {
          coverflowEffect: {
            rotate: 0,
            depth: 100,
            modifier: 1.7,
          }
        }
      }
    },
    { selector: '.m-embalagens-carousel .swiper',
      modules: [Pagination, EffectCoverflow, Navigation],
      effect: 'coverflow',
      slidesPerView: 'auto',
      centeredSlides: true,
      loop: true,
      coverflowEffect: {
        rotate: 0,
        stretch: 0,
        depth: 150,
        modifier: 1.3,
        slideShadows: true,
      },
      pagination: {
        el: '.m-embalagens-carousel .swiper-pagination',
        clickable: true,
      },
			navigation: {
			 	nextEl: '.m-embalagens-carousel .swiper-button-next',
  			prevEl: '.m-embalagens-carousel .swiper-button-prev',
			},
      breakpoints: {
        1081: {
          coverflowEffect: {
            rotate: 0,
            depth: 100,
            modifier: 1.7,
          }
        }
      }
    },
    { selector: '.m-eventos-carousel .swiper',
      modules: [Pagination, EffectCoverflow, Navigation],
      effect: 'coverflow',
      slidesPerView: 'auto',
      centeredSlides: true,
      loop: true,
      spaceBetween: 0,
      initialSlide: 1,
      coverflowEffect: {
        rotate: 0,
        stretch: 0,
        depth: 150,
        modifier: 1.3,
        slideShadows: true,
      },
      pagination: {
        el: '.m-eventos-carousel .swiper-pagination',
        clickable: false,
      },
			navigation: {
			 	nextEl: '.m-eventos-carousel .swiper-button-next',
  			prevEl: '.m-eventos-carousel .swiper-button-prev',
			},
      breakpoints: {
        1081: {
          coverflowEffect: {
            rotate: 0,
            depth: 100,
            modifier: 1.7,
          }
        }
      }
    },
    { selector: '.m-depoimentos-carousel .swiper',
      modules: [Pagination, Navigation, EffectCoverflow],
      effect: 'coverflow',
      slidesPerView: 'auto',
      loop: true,
      centeredSlides: true,
      initialSlide: 1,
      spaceBetween: window.innerWidth * (50 / 1080),
      coverflowEffect: {
        rotate: 0,
        stretch: 0,
        depth: 55,
        modifier: 2,
        slideShadows: false,
      },
      pagination: {
        el: '.m-depoimentos-carousel .swiper-pagination',
        clickable: false,
      },
			navigation: {
			 	nextEl: document.querySelector('.m-depoimentos .swiper-button-next'),
  			prevEl: document.querySelector('.m-depoimentos .swiper-button-prev'),
			},
      breakpoints: {
        1081: {
          spaceBetween: window.innerWidth * (40 / 1920),
          coverflowEffect: {
            depth: 150,
            modifier: 1,
          }
        },
        1600: {
          spaceBetween: 40,
          coverflowEffect: {
            depth: 55,
            modifier: 2,
          }
        }
      }
    },
    { selector: '.m-videos-carousel .swiper',
      modules: [Pagination, EffectCoverflow, Navigation],
      effect: 'coverflow',
      slidesPerView: 'auto',
      centeredSlides: true,
      loop: true,
      spaceBetween: 0,
      initialSlide: 1,
      coverflowEffect: {
        rotate: 0,
        stretch: 0,
        depth: 150,
        modifier: 1.3,
        slideShadows: true,
      },
      pagination: {
        el: '.m-videos-carousel .swiper-pagination',
        clickable: false,
      },
			navigation: {
			 	nextEl: '.m-videos-carousel .swiper-button-next',
  			prevEl: '.m-videos-carousel .swiper-button-prev',
			},
      breakpoints: {
        1081: {
          coverflowEffect: {
            depth: 350,
            modifier: 1.7,
          }
        }
      }
    }
  ];

  swiperConfigs.forEach((config) => {
    new Swiper(config.selector, config);
  });

}


export { initSwiper } ;
