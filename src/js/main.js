import { toggleMenu, toggleHeaderOnScroll } from './modules/header';
import { initSwiper } from './modules/carousel';
import { initVideos } from './modules/videos';
import { loadImages } from './modules/images';

document.addEventListener('DOMContentLoaded', () => {
  toggleMenu();
  toggleHeaderOnScroll();
  initSwiper();
  initVideos();
  loadImages();

  GLightbox({
    selector: '.glightbox',
    touchNavigation: true,
    loop: false,
    autoplayVideos: true,
    closeOnOutsideClick: true,
  });

});