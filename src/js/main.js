import 'normalize.css';
import 'swiper/css';
import 'glightbox/dist/css/glightbox.css';
import '../fonts/style.css';
import GLightbox from 'glightbox';
import '../scss/main.scss';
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
