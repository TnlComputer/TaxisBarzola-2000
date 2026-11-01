	<script type="text/javascript">
	$("[data-fancybox]").fancybox({});
	</script>
	<script src="/js/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo"
		crossorigin="anonymous">
	</script>
	<script src="/js/bootstrap.min.js"
		integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous">
	</script>
	<script>
	window.sr = ScrollReveal();
	sr.reveal('.navbar', {
		duration: 2000,
		origin: 'bottom',
		reset: true
	});
	sr.reveal('#inicio', {
		duration: 2000,
		origin: 'rigth',
		distance: '300px',
		viewFactor: 0.2,
		reset: true
	});
	sr.reveal('#sec-cv', {
		duration: 2000,
		origin: 'left',
		distance: '300px',
		viewFactor: 0.2,
		reset: true
	});

	sr.reveal('#sec-0km .header-content-left', {
		duration: 2000,
		origin: 'top',
		distance: '300px',
		reset: true
	});
	sr.reveal('#sec-0km .header-content-right', {
		duration: 2000,
		origin: 'right',
		distance: '300px',
		reset: true
	});
	sr.reveal('#sec-usa .header-content-left', {
		duration: 2000,
		origin: 'botton',
		distance: '300px',
		reset: true
	});
	sr.reveal('#sec-usa .header-content-right', {
		duration: 2000,
		origin: 'top',
		distance: '300px',
		reset: true
	});
	sr.reveal('.header-btn', {
		duration: 2000,
		delay: 1000,
		origin: 'bottom',
		reset: true
	});
	sr.reveal('#sec-lic div', {
		duration: 2000,
		origin: 'left',
		distance: '300px',
		viewFactor: 0.2,
		reset: true
	});
	sr.reveal('#sec-con div', {
		duration: 2000,
		origin: 'right',
		distance: '300px',
		viewFactor: 0.2,
		reset: true
	});
	sr.reveal('#sec-fot', {
		duration: 2000,
		delay: 1000,
		origin: 'bottom',
		reset: true
	});

	document.querySelectorAll('a[href^="#"]').forEach(anchor => {
		anchor.addEventListener('click', function(e) {
			e.preventDefault();

			document.querySelector(this.getAttribute('href')).scrollIntoView({
				behavior: 'smooth'
			});
		});
	});
	</script>
	<script type="text/javascript">
	$(function() {
		$('#wspButton').floatingWhatsApp({
			phone: '5491125314698',
			popupMessage: 'Hola, en que podemos ayudarte?',
			message: '',
			showPopup: false,
			showOnIE: false,
			headerTitle: 'Bienvenido a Taxis Bazola!',
			headerColor: '#59d600',
			backgroundColor: '#59d600',
			buttonImage: '<img src="/img/whatsapp.svg" />',
			position: 'right', //Position: left | right,
		});
	});
	</script>
	
	<script>
		$(function() {
			$("img.lazy").lazyload();
		});
	</script>	

