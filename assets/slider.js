(function(){
	function init(root){
		const track = root.querySelector('.kks-track');
		const slides = Array.from(root.querySelectorAll('.kks-slide'));
		const dotsWrap = root.querySelector('.kks-dots');
		const prev = root.querySelector('.kks-prev');
		const next = root.querySelector('.kks-next');
		if(!track || slides.length === 0) return;

		const autoplay = root.getAttribute('data-autoplay') === '1';
		const interval = Math.max(2000, Number(root.getAttribute('data-interval') || 6000));
		const showDots = root.getAttribute('data-dots') === '1';
		const pauseHover = root.getAttribute('data-pause-hover') === '1';

		let i = 0;
		let t = null;

		function apply(){
			track.style.transform = 'translate3d(' + (-i * 100) + '%,0,0)';
			if(showDots){
				Array.from(dotsWrap.children).forEach((d, idx) => d.classList.toggle('is-active', idx === i));
			}
		}

		function goTo(idx, user){
			i = Math.max(0, Math.min(slides.length - 1, idx));
			apply();
			if(user) restart();
		}

		function buildDots(){
			if(!showDots || !dotsWrap) return;
			dotsWrap.innerHTML = '';
			slides.forEach((_, idx) => {
				const b = document.createElement('button');
				b.type = 'button';
				b.className = 'kks-dot' + (idx === i ? ' is-active' : '');
				b.setAttribute('aria-label', 'Slide ' + (idx + 1));
				b.addEventListener('click', () => goTo(idx, true));
				dotsWrap.appendChild(b);
			});
		}

		function stop(){
			if(t) window.clearInterval(t);
			t = null;
		}
		function start(){
			if(!autoplay || slides.length < 2) return;
			stop();
			t = window.setInterval(() => goTo((i + 1) % slides.length, false), interval);
		}
		function restart(){
			stop();
			start();
		}

		if(prev) prev.addEventListener('click', () => goTo(i - 1, true));
		if(next) next.addEventListener('click', () => goTo(i + 1, true));

		if(pauseHover){
			root.addEventListener('mouseenter', stop);
			root.addEventListener('mouseleave', start);
		}

		buildDots();
		apply();
		start();
	}

	function boot(){
		document.querySelectorAll('.kks-slider').forEach(init);
	}

	if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
	else boot();
})();
