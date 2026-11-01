<?php 
include "Connections/conexionNew.php"; 
session_start();
$consUsados = $conexionNew->query("SELECT * FROM usados");
$cant_regUsa=mysqli_num_rows($consUsados);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<meta http-equiv="X-UA-Compatible" content="ie=edge" />
	<meta name="Keywords"
		content="taxi, taxis, coches, autos, venta, compra, Barzola, taxis barzola, barzola, licencias, consignacion" />
	<title>TAXIS BARZOLA desde 1970 junto al gremio</title>

	<link rel="stylesheet" href="css/style.css" />

	<link rel="stylesheet" href="css/animate.css" />
	<link rel="stylesheet" href="css/bootstrap.css" />
	
	<link rel="stylesheet" href="css/floating-wpp.css" />

	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Titillium+Web:wght@400;700&display=swap" />

	<script src="js/jquery-3.4.1.slim.min.js"
		integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous">
	</script>
	<script src="js/floating-wpp.min.js"></script>
	

</head>
<body>
	<nav class="fixed-top navbar navbar-expand-lg navbar-dark bg-dark d-none d-md-block">
		<div class="container">
			<a class="navbar-brand" href="/" style="color: gold; font-size: 25px;">
			  <strong style="color: gold; font-size: 20px;">TAXIS BARZOLA</strong><strong
			  style="color: #FFFFFF; font-size: 10px;"> desde 1970 junto al gremio</strong> <img class="img-fluid animated zoomInRight" style="animation-delay: 1s"
				width="100" height="66" src="img/cuadrado-banner-new2b.png" />
			</a>
			<button class=" navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive"
				aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarResponsive">
				<ul class=" navbar-nav ml-auto">
					<li class="nav-item">
						<a class="nav-link" data-scroll href="index.php">Inicio</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-scroll href="index.php#sec-cv">Compra - Venta</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-scroll href="index.php#sec-0km">0KM</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-scroll href="index.php#sec-usa">Usados</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-scroll href="index.php#sec-lic">Licencias</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-scroll href="index.php#sec-con">Contacto</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-scroll href="index.php#sec-fot">Fotos</a>
					</li>
				</ul>
			</div>
		</div>
	</nav>
	<nav class="fixed-top navbar navbar-expand-lg navbar-dark bg-dark d-sm d-sx d-md-none">
		<div class="container">
			<a class="navbar-brand" href="/" style="color: gold; font-size: 33px; font-weight: bold;">TAXIS BARZOLA</a>
			<button class=" navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive"
				aria-controls="navbarResponsive" aria-expanded="false"
				aria-label="Toggle navigation d-sm d-sx d-md-none">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarResponsive">
				<ul class=" navbar-nav ml-auto">
					<li class="nav-item">
						<a class="nav-link" data-scroll href="index.php">Inicio</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-scroll href="index.php#sec-cv">Compra - Venta</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-scroll href="index.php#sec-0km">0KM</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-scroll href="index.php#sec-usa">Usados</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-scroll href="index.php#sec-lic">Licencias</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-scroll href="index.php#sec-con">Contacto</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-scroll href="index.php#sec-fot">Fotos</a>
					</li>
				</ul>
			</div>
		</div>
	</nav>
	<div id="wspButton"></div>	
    <section id="sec-usa-muestro">
        <div class="container my-5">
            <div class="row">
                <div class="col-md-12 align-content-center mt-5">
                    <h1 style="font-weight: bold;" class="display-4 text-center">USADO</h1>
                </div>
                <?php
                	for($ii=0;$ii<$cant_regUsa;$ii++){ 
                    $filasUsa=mysqli_fetch_array($consUsados); 
			        $foto1      =$filasUsa['foto1_usado'];
                    $idusado    =$filasUsa['id_usado'];
        			$idMarca	=$filasUsa['marca_usado'];
		        	$idModelo	=$filasUsa['mod_usado'];	
			        $combustible=$filasUsa['combustible_usado'];
			        $anio       =$filasUsa['anio_usado'];
 
					$stMar = $conexionNew->prepare("SELECT * FROM marcas WHERE id_marca=?");
					$p_idMarca = (string)$idMarca;
					$stMar->bind_param('s', $p_idMarca);
					$stMar->execute();
					$conMar = $stMar->get_result();
                    $filasMar=mysqli_fetch_array($conMar);
                    $cant_regMar=mysqli_num_rows($conMar);
                    $nombreMarca=$filasMar['marca'];

                    $stMod = $conexionNew->prepare("SELECT * FROM modelos WHERE id_marca=? and id_modelo=?");
                    $p_idMarca = (string)$idMarca;
                    $p_idModelo = (string)$idModelo;
                    $stMod->bind_param('ss', $p_idMarca, $p_idModelo);
                    $stMod->execute();
                    $conMod = $stMod->get_result();
                    $filasMod=mysqli_fetch_array($conMod);
                    $cant_regMod=mysqli_num_rows($conMod);
                    $nombreModelo=$filasMod['nombre_modelo'];	
                  
                ?>
                <div class="col-xs-12 col-sm-6 col-md-4">
                    <div class="header-content-center">
                        <img src="images/usados/big<?php echo htmlspecialchars((string)$foto1, ENT_QUOTES, 'UTF-8');?>" class="d-block img-fluid img-thumbnail w-100" alt="Taxis Barzola" />
                        <div>
                            <p align="center"><strong><?php echo $nombreMarca ?></strong></p>
                            <p align="center"><?php echo $nombreModelo ?></p>
                            <p align="center"><?php echo $combustible ?></p>
                        </div>
                        <form action="usadosDetalles.php" method="POST" name="Volver" id="Volver">
                            <input name="idusado2" type="hidden" value="<?php echo $idusado; ?>" />
                            <input class="btn  btn-outline-dark mt-2 btn-block" type="submit" name="button" id="button"
                                value="Detalles">
                        </form>
                        <br>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>
    <?php include "pie.php"; ?>
    <script src="js/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo"
        crossorigin="anonymous">
    </script>
    <script src="js/bootstrap.min.js"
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

    /*		
    		ScrollReveal().reveal('.squares');
    		ScrollReveal().reveal('.triangles');
    		ScrollReveal().reveal('.circles');
    */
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
            showPopup: true,
            showOnIE: false,
            headerTitle: 'Bienvenido a Taxis Bazola!',
            headerColor: '#59d600',
            backgroundColor: '#59d600',
            buttonImage: '<img src="img/whatsapp.svg" />',
            position: 'right', //Position: left | right,
        });
    });
    </script>
</body>
</html>