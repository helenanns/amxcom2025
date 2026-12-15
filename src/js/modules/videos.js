const initVideos = () => {
	document.addEventListener('click', e => {
		const trigger = e.target.closest('.lazy-video');
		if (!trigger) return;

		const container = trigger.closest('.lazy-video');
		const videoURL = container.dataset.video;

		let video = container.querySelector('video');

		if (video) {
			if (video.paused) {
				video.play();
				trigger.style.display = 'none';
			} else {
				video.pause();
				trigger.style.display = 'flex';
			}

			return;
		}

		video = document.createElement('video');
		video.controls = true;
		video.autoplay = true;
		video.muted = true;
		video.playsInline = true;
		video.setAttribute('title', 'Depoimento do cliente');

		const source = document.createElement('source');
		source.src = videoURL;
		source.type = 'video/mp4';

		video.appendChild(source);

		// Remove apenas o poster
		const poster = container.querySelector('.lazy-poster');
		if (poster) {
			poster.remove();
		}

		container.insertBefore(video, trigger);

		trigger.style.display = 'none';

		video.play().catch(error => {
			console.error('Erro ao reproduzir vídeo:', error);
			trigger.style.display = 'flex';
		});
	});
};

export { initVideos };
