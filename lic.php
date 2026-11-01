<?php
include "Connections/conexionNew.php";
session_start();

$consM0km = $conexionNew->query("SELECT * FROM Muestro0km WHERE idM0km=1");
$filasM0km = mysqli_fetch_array($consM0km);
$posicion1      = $filasM0km['posicion1'];

$st0kP1 = $conexionNew->prepare("SELECT * FROM 0km WHERE id_0km=?");
$p_posicion1 = (string)$posicion1;
$st0kP1->bind_param('s', $p_posicion1);
$st0kP1->execute();
$cons0kP1 = $st0kP1->get_result();
$filasP1 = mysqli_fetch_array($cons0kP1);
$foto1P1      = $filasP1['foto1_0km'];

$consMusa = $conexionNew->query("SELECT * FROM MuestroUsados WHERE idMUsado=1");
$filasMUsa = mysqli_fetch_array($consMusa);
$posicion2      = $filasMUsa['posicion1'];

$stUsP1 = $conexionNew->prepare("SELECT * FROM usados WHERE id_usado=?");
$p_posicion2 = (string)$posicion2;
$stUsP1->bind_param('s', $p_posicion2);
$stUsP1->execute();
$consUsP1 = $stUsP1->get_result();
$filaP1 = mysqli_fetch_array($consUsP1);
$foto1P2      = $filaP1['foto1_usado'];

?>
<!DOCTYPE html>
<html lang="en-US">
<head>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<meta http-equiv="X-UA-Compatible" content="ie=edge" />
	<meta name="Keywords"
		content="taxi, taxis, coches, autos, venta, compra, Barzola, taxis barzola, barzola, licencias, consignacion" />
	<title>TAXIS BARZOLA desde 1970 junto al gremio</title>
	<link rel="author" 	href="humans.txt" type="text/plain"/>
	<link rel="sitemap" type="aplication/xml" title="Sitemap" href="sitemap.xml" />
	<link rel="shortcut icon" href="favicon.ico" type="image/x-icon" />
	<link rel="apple-touch-icon" sizes="120x120" href="/img/cuadrado-banner-new2-120-min.png" /> 
	<link rel="apple-touch-icon" sizes="152x152" href="/img/cuadrado-banner-new2-152-min.png" />	
	<link rel="stylesheet" href="css/style.css" />
	<link rel="stylesheet" href="css/bootstrap.css" />
	<link rel="stylesheet" href="css/floating-wpp.css" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" />	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.2/animate.min.css">
	<script src="/js/jquery.validate.js"></script>
	<script src="/js/formulario.js"></script>
	<script src="js/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
	<script src="js/floating-wpp.min.js"></script>	
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazyload/1.9.1/jquery.lazyload.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
</head>
<!--
<head>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<meta http-equiv="X-UA-Compatible" content="ie=edge" />
	<meta name="Keywords"
		content="taxi, taxis, coches, autos, venta, compra, Barzola, taxis barzola, barzola, licencias, consignacion" />
	<title>TAXIS BARZOLA desde 1970 junto al gremio</title>
	<link rel="author" 	href="humans.txt" type="text/plain"/>
	<link rel="sitemap" type="aplication/xml" title="Sitemap" href="sitemap.xml" />
	<link rel="shortcut icon" href="/favicon.ico" type="image/x-icon" />
	<link rel="apple-touch-icon" sizes="120x120" href="/img/cuadrado-banner-new2-120-min.png" /> 
	<link rel="apple-touch-icon" sizes="152x152" href="/img/cuadrado-banner-new2-152-min.png" />	
	<link rel="stylesheet" href="css/style.css" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" />	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.2/animate.min.css">
	<link rel="stylesheet" href="css/bootstrap.css" />
	<link rel="stylesheet" href="css/floating-wpp.min.css" />
	<script src="/js/floating-wpp.min.js"></script>
	<script src="/js/jquery.validate.js"></script>
	<script src="/js/formulario.js"></script>
	<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazyload/1.9.1/jquery.lazyload.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
</head>
-->
<body>
	<div id="wspButton"></div>
	<?php include "menuLogo.html"; ?>
	<?php include "sec-Inicio.php"; ?>
	<?php include "sec-Compra-Venta.php"; ?>
	<?php include "sec-0km.php"; ?>
	<?php include "sec-Usados.php"; ?>
	<?php include "sec-Licencias.php"; ?>
	<?php include "sec-Contactos.php"; ?>
	<?php include "sec-Fotos.php"; ?>
	<?php include "sec-Footer.php"; ?>
	<?php include "sec-Menu3.php"; ?>
	<?php // include "sec-Script.php"; ?>
	<script src="js/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo"
		crossorigin="anonymous">
	</script>
	<script src="js/bootstrap.min.js"
		integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous">
	</script>
<!--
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
-->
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
	<script type="text/javascript">
	$("[data-fancybox]").fancybox({});
	</script>	
	<script>
		$(function() {
			$("img.lazy").lazyload();
		});
	</script>		
</body>
</html>