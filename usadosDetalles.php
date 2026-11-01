<?php 
include "Connections/conexionNew.php"; 
session_start();
if(!empty($_POST['idusado2'])){
	$_SESSION['id_usado']=$_POST['idusado2'] ;
}
			$id_usado=$_SESSION['id_usado'] ;
	  		$consUsado = $conexionNew->prepare("SELECT * FROM usados WHERE id_usado=?");
			$p_id_usado = (string)$id_usado;
			$consUsado->bind_param('s', $p_id_usado);
			$consUsado->execute();
			$ejecutar_consUsado = $consUsado->get_result();
			$filaUsado=$ejecutar_consUsado->fetch_assoc();
			$id_marca=$filaUsado['marca_usado'];
			$id_modelo=$filaUsado['mod_usado'];			
			$combustible=$filaUsado['combustible_usado'];
			$kilometraje=$filaUsado['kilometraje_usado'];
			$anio=$filaUsado['anio_usado'];
			$_SESSION['foto1']=$filaUsado['foto1_usado'];
			$_SESSION['foto2']=$filaUsado['foto2_usado'];
			$_SESSION['foto3']=$filaUsado['foto3_usado'];
			$_SESSION['foto4']=$filaUsado['foto4_usado'];
			$_SESSION['foto5']=$filaUsado['foto5_usado'];
			$_SESSION['foto6']=$filaUsado['foto6_usado'];
			$_SESSION['foto7']=$filaUsado['foto7_usado'];
			$_SESSION['foto8']=$filaUsado['foto8_usado'];
			$_SESSION['foto9']=$filaUsado['foto9_usado'];
			$_SESSION['foto10']=$filaUsado['foto10_usado'];
			$_SESSION['foto11']=$filaUsado['foto11_usado'];
			$_SESSION['foto12']=$filaUsado['foto12_usado'];
			$_SESSION['foto13']=$filaUsado['foto13_usado'];
			$_SESSION['foto14']=$filaUsado['foto14_usado'];
			$_SESSION['foto15']=$filaUsado['foto15_usado'];
			$_SESSION['foto16']=$filaUsado['foto16_usado'];
			$_SESSION['foto17']=$filaUsado['foto17_usado'];
			$_SESSION['foto18']=$filaUsado['foto18_usado'];
			$_SESSION['foto19']=$filaUsado['foto19_usado'];
			$_SESSION['foto20']=$filaUsado['foto20_usado'];
			
			
	  		$consMarca = $conexionNew->prepare("SELECT * FROM marcas WHERE id_marca=?");
			$p_id_marca = (string)$id_marca;
			$consMarca->bind_param('s', $p_id_marca);
			$consMarca->execute();
			$ejecutar_consMarca = $consMarca->get_result();
			$filaMarca=$ejecutar_consMarca->fetch_assoc();
			$nombre_marca=$filaMarca['marca'];  

	  		$consMod = $conexionNew->prepare("SELECT * FROM modelos WHERE id_modelo=?");
			$p_id_modelo = (string)$id_modelo;
			$consMod->bind_param('s', $p_id_modelo);
			$consMod->execute();
			$ejecutar_consMod = $consMod->get_result();
			$filaMod=$ejecutar_consMod->fetch_assoc();  
			$nombre_modelo=$filaMod['nombre_modelo'];  

	  		$consDet = $conexionNew->prepare("SELECT * FROM detallesUsado WHERE id_marca=? AND id_modelo=? AND anio=?");
			$p_id_marca = (string)$id_marca;
			$p_id_modelo = (string)$id_modelo;
			$p_anio = (string)$anio;
			$consDet->bind_param('sss', $p_id_marca, $p_id_modelo, $p_anio);
			$consDet->execute();
			$ejecutar_consDet = $consDet->get_result();
			$filaDet=$ejecutar_consDet->fetch_assoc();  
			
			$aAcon			=$filaDet['AireAcondicionado'];			
			$alarma			=$filaDet['alarma'];
			$cierreP		=$filaDet['cierraCentralizado'];
			$conEst			=$filaDet['controlEstabilidad'];
			$conTrac		=$filaDet['controlTraccion'];
			$direccion		=$filaDet['direccionAsistida'];
			$espejo			=$filaDet['espejosElectricos'];
			$frenos			=$filaDet['frenosABS'];
			$nombreMarca	=$filaMarca['marca'];
			$nombreModelo	=$filaMod['nombre_modelo'];
			$inmo			=$filaDet['inmovilizadorMotor'];
			$vidrios		=$filaDet['levantaVidriosElectricos'];
			$stop3			=$filaDet['luzStop3'];
			$puertas		=$filaDet['puertas'];
			$kilometros		=$filaDet['kilometros'];
	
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
    <link rel="stylesheet" href="css/bootstrap.css" />
    <!--    <link rel="stylesheet" href="css/bootstrap.min.css" />	-->
    <link rel="stylesheet" href="css/floating-wpp.css" />

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Titillium+Web:wght@400;700&display=swap" />

    <script src="js/jquery-3.4.1.slim.min.js"
        integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous">
    </script>
    <script src="js/floating-wpp.min.js"></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"
        integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous">
    </script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"
        integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous">
    </script> -->
    <!-- <script src="js/scrollreveal.min.js"></script> -->
    <!-- <script>
    smoothScroll.init({
        selector: '[data-scroll]', // Selector for links (must be a class, ID, data attribute, or element tag)
        selectorHeader: null, // Selector for fixed headers (must be a valid CSS selector) [optional]
        speed: 2000, // Integer. How fast to complete the scroll in milliseconds
        easing: 'easeInOutCubic', // Easing pattern to use
        offset: 0, // Integer. How far to offset the scrolling anchor location in pixels
        callback: function(anchor, toggle) {}, // Function to run after scrolling
    });
    </script> -->

</head>

<body>
    <div id="wspButton"></div>
    <nav class=" fixed-top navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/" style="color: gold; font-size: 30px; font-weight: bold;">
                <!--                <img class="img-fluid" src="img/cuadrado-banner-new7.png" />-->
                TAXIS BARZOLA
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
    <section id="sec-usa-muestro">
        <div class="container my-5">
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12 text-gray-dark mt-5">
                    <h1 style="font-weight: bold;" class="display-4 text-center">USADO</h1>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-6">
                    <div class="col-md-12">
                        <div id="carousel-1" class="carousel slide" data-ride="carousel">
                            <ol class="carousel-indicators">
                                <li data-target="#carousel-1" data-slide-to="0" class="active"></li>
                                <?php if ($_SESSION['foto2']<>'NULL'){ ?>
                                <li data-target="#carousel-1" data-slide-to="1"></li>
                                <?php } ?>
                                <?php if ($_SESSION['foto3']<>'NULL'){ ?>
                                <li data-target="#carousel-1" data-slide-to="2"></li>
                                <?php } ?>
                                <?php if ($_SESSION['foto4']<>'NULL'){ ?>
                                <li data-target="#carousel-1" data-slide-to="3"></li>
                                <?php } ?>
                                <?php if ($_SESSION['foto5']<>'NULL'){ ?>
                                <li data-target="#carousel-1" data-slide-to="4"></li>
                                <?php } ?>
                                <?php if ($_SESSION['foto6']<>'NULL'){ ?>
                                <li data-target="#carousel-1" data-slide-to="5"></li>
                                <?php } ?>
                                <?php if ($_SESSION['foto7']<>'NULL'){ ?>
                                <li data-target="#carousel-1" data-slide-to="6"></li>
                                <?php } ?>
                                <?php if ($_SESSION['foto8']<>'NULL'){ ?>
                                <li data-target="#carousel-1" data-slide-to="7"></li>
                                <?php } ?>
                                <?php if ($_SESSION['foto9']<>'NULL'){ ?>
                                <li data-target="#carousel-1" data-slide-to="8"></li>
                                <?php } ?>
                                <?php if ($_SESSION['foto10']<>'NULL'){ ?>
                                <li data-target="#carousel-1" data-slide-to="9"></li>
                                <?php } ?>
                                <?php if ($_SESSION['foto11']<>'NULL'){ ?>
                                <li data-target="#carousel-1" data-slide-to="10"></li>
                                <?php } ?>
                                <?php if ($_SESSION['foto12']<>'NULL'){ ?>
                                <li data-target="#carousel-1" data-slide-to="11"></li>
                                <?php } ?>
                                <?php if ($_SESSION['foto13']<>'NULL'){ ?>
                                <li data-target="#carousel-1" data-slide-to="12"></li>
                                <?php } ?>
                                <?php if ($_SESSION['foto14']<>'NULL'){ ?>
                                <li data-target="#carousel-1" data-slide-to="13"></li>
                                <?php } ?>
                                <?php if ($_SESSION['foto15']<>'NULL'){ ?>
                                <li data-target="#carousel-1" data-slide-to="14"></li>
                                <?php } ?>
                                <?php if ($_SESSION['foto16']<>'NULL'){ ?>
                                <li data-target="#carousel-1" data-slide-to="15"></li>
                                <?php } ?>
                                <?php if ($_SESSION['foto17']<>'NULL'){ ?>
                                <li data-target="#carousel-1" data-slide-to="16"></li>
                                <?php } ?>
                                <?php if ($_SESSION['foto18']<>'NULL'){ ?>
                                <li data-target="#carousel-1" data-slide-to="17"></li>
                                <?php } ?>
                                <?php if ($_SESSION['foto19']<>'NULL'){ ?>
                                <li data-target="#carousel-1" data-slide-to="18"></li>
                                <?php } ?>
                                <?php if ($_SESSION['foto20']<>'NULL'){ ?>
                                <li data-target="#carousel-1" data-slide-to="19"></li>
                                <?php } ?>
                            </ol>
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="images/usados/big<?php echo htmlspecialchars((string)$_SESSION['foto1'], ENT_QUOTES, 'UTF-8');?>" class="d-block w-100"
                                        alt="...">
                                </div>
                                <?php if ($_SESSION['foto2']<>'NULL'){ ?>
                                <div class="carousel-item">
                                    <img src="images/usados/big<?php echo htmlspecialchars((string)$_SESSION['foto2'], ENT_QUOTES, 'UTF-8');?>" class="d-block w-100"
                                        alt="...">
                                </div>
                                <?php } ?>
                                <?php if ($_SESSION['foto3']<>'NULL'){ ?>
                                <div class="carousel-item">
                                    <img src="images/usados/big<?php echo htmlspecialchars((string)$_SESSION['foto3'], ENT_QUOTES, 'UTF-8');?>" class="d-block w-100"
                                        alt="...">
                                </div>
                                <?php } ?>
                                <?php if ($_SESSION['foto4']<>'NULL'){ ?>
                                <div class="carousel-item">
                                    <img src="images/usados/big<?php echo htmlspecialchars((string)$_SESSION['foto4'], ENT_QUOTES, 'UTF-8');?>" class="d-block w-100"
                                        alt="...">
                                </div>
                                <?php } ?>
                                <?php if ($_SESSION['foto5']<>'NULL'){ ?>
                                <div class="carousel-item">
                                    <img src="images/usados/big<?php echo htmlspecialchars((string)$_SESSION['foto5'], ENT_QUOTES, 'UTF-8');?>" class="d-block w-100"
                                        alt="...">
                                </div>
                                <?php } ?>
                                <?php if ($_SESSION['foto6']<>'NULL'){ ?>
                                <div class="carousel-item">
                                    <img src="images/usados/big<?php echo htmlspecialchars((string)$_SESSION['foto6'], ENT_QUOTES, 'UTF-8');?>" class="d-block w-100"
                                        alt="...">
                                </div>
                                <?php } ?>
                                <?php if ($_SESSION['foto7']<>'NULL'){ ?>
                                <div class="carousel-item">
                                    <img src="images/usados/big<?php echo htmlspecialchars((string)$_SESSION['foto7'], ENT_QUOTES, 'UTF-8');?>" class="d-block w-100"
                                        alt="...">
                                </div>
                                <?php } ?>
                                <?php if ($_SESSION['foto8']<>'NULL'){ ?>
                                <div class="carousel-item">
                                    <img src="images/usados/big<?php echo htmlspecialchars((string)$_SESSION['foto8'], ENT_QUOTES, 'UTF-8');?>" class="d-block w-100"
                                        alt="...">
                                </div>
                                <?php } ?>
                                <?php if ($_SESSION['foto9']<>'NULL'){ ?>
                                <div class="carousel-item">
                                    <img src="images/usados/big<?php echo htmlspecialchars((string)$_SESSION['foto9'], ENT_QUOTES, 'UTF-8');?>" class="d-block w-100"
                                        alt="...">
                                </div>
                                <?php } ?>
                                <?php if ($_SESSION['foto10']<>'NULL'){ ?>
                                <div class="carousel-item">
                                    <img src="images/usados/big<?php echo htmlspecialchars((string)$_SESSION['foto10'], ENT_QUOTES, 'UTF-8');?>" class="d-block w-100"
                                        alt="...">
                                </div>
                                <?php } ?>
                                <?php if ($_SESSION['foto11']<>'NULL'){ ?>
                                <div class="carousel-item">
                                    <img src="images/usados/big<?php echo htmlspecialchars((string)$_SESSION['foto11'], ENT_QUOTES, 'UTF-8');?>" class="d-block w-100"
                                        alt="...">
                                </div>
                                <?php } ?>
                                <?php if ($_SESSION['foto12']<>'NULL'){ ?>
                                <div class="carousel-item">
                                    <img src="images/usados/big<?php echo htmlspecialchars((string)$_SESSION['foto12'], ENT_QUOTES, 'UTF-8');?>" class="d-block w-100"
                                        alt="...">
                                </div>
                                <?php } ?>
                                <?php if ($_SESSION['foto13']<>'NULL'){ ?>
                                <div class="carousel-item">
                                    <img src="images/usados/big<?php echo htmlspecialchars((string)$_SESSION['foto13'], ENT_QUOTES, 'UTF-8');?>" class="d-block w-100"
                                        alt="...">
                                </div>
                                <?php } ?>
                                <?php if ($_SESSION['foto14']<>'NULL'){ ?>
                                <div class="carousel-item">
                                    <img src="images/usados/big<?php echo htmlspecialchars((string)$_SESSION['foto14'], ENT_QUOTES, 'UTF-8');?>" class="d-block w-100"
                                        alt="...">
                                </div>
                                <?php } ?>
                                <?php if ($_SESSION['foto15']<>'NULL'){ ?>
                                <div class="carousel-item">
                                    <img src="images/usados/big<?php echo htmlspecialchars((string)$_SESSION['foto15'], ENT_QUOTES, 'UTF-8');?>" class="d-block w-100"
                                        alt="...">
                                </div>
                                <?php } ?>
                                <?php if ($_SESSION['foto16']<>'NULL'){ ?>
                                <div class="carousel-item">
                                    <img src="images/usados/big<?php echo htmlspecialchars((string)$_SESSION['foto16'], ENT_QUOTES, 'UTF-8');?>" class="d-block w-100"
                                        alt="...">
                                </div>
                                <?php } ?>
                                <?php if ($_SESSION['foto17']<>'NULL'){ ?>
                                <div class="carousel-item">
                                    <img src="images/usados/big<?php echo htmlspecialchars((string)$_SESSION['foto17'], ENT_QUOTES, 'UTF-8');?>" class="d-block w-100"
                                        alt="...">
                                </div>
                                <?php } ?>
                                <?php if ($_SESSION['foto18']<>'NULL'){ ?>
                                <div class="carousel-item">
                                    <img src="images/usados/big<?php echo htmlspecialchars((string)$_SESSION['foto18'], ENT_QUOTES, 'UTF-8');?>" class="d-block w-100"
                                        alt="...">
                                </div>
                                <?php } ?>
                                <?php if ($_SESSION['foto19']<>'NULL'){ ?>
                                <div class="carousel-item">
                                    <img src="images/usados/big<?php echo htmlspecialchars((string)$_SESSION['foto19'], ENT_QUOTES, 'UTF-8');?>" class="d-block w-100"
                                        alt="...">
                                </div>
                                <?php } ?>
                                <?php if ($_SESSION['foto20']<>'NULL'){ ?>
                                <div class="carousel-item">
                                    <img src="images/usados/big<?php echo htmlspecialchars((string)$_SESSION['foto20'], ENT_QUOTES, 'UTF-8');?>" class="d-block w-100"
                                        alt="...">
                                </div>
                                <?php } ?>
                            </div>
                            <a class="carousel-control-prev" href="#carousel-1" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#carousel-1" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>
                    </div>
                    <br>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-6 align-content-sm-center">
                    <p align="center"><?php echo strtoupper($nombreMarca) ?></p>
                    <p align="center"><?php echo strtoupper($nombreModelo) ?></p>
                    <p align="center"><?php echo strtoupper($combustible) ?></p>
                    <br>
                    <table width="100%" border="0">
                        <tr>
                            <td bgcolor="#000000" style="color: aliceblue">Especificaciones</td>
                            <td bgcolor="#000000" style="color: aliceblue"></td>
                        </tr>
                        <?php if ($anio != NULL) { ?>
                        <tr>
                            <td class="m-2" align="left">Año</td>
                            <td>
                                <?php echo $anio; ?>
                            </td>
                        </tr>
                        <?php } ?>

                        <?php if ($kilometros != NULL) { ?>
                        <tr>
                            <td class="m-2" align="left">Kilometraje</td>
                            <td>
                                <?php echo $kilometros; ?>
                            </td>
                        </tr>
                        <?php } ?>
                        <?php if ($puertas != NULL) { ?>
                        <tr>
                            <td class="m-2" align="left">Cant. de puertas</td>
                            <td>
                                <?php echo $puertas; ?>
                            </td>
                        </tr>
                        <?php } ?>
                        <?php if ($direccion != NULL) { ?>
                        <tr>
                            <td class="m-2" align="left">Dirección Asistida</td>
                            <td>
                                <?php echo $direccion; ?>
                            </td>
                        </tr>
                        <?php } ?>
                        <?php if ($stop3 != NULL) { ?>
                        <tr>
                            <td class="m-2" align="left">Tercer stop </td>
                            <td>
                                <?php echo $stop3; ?>
                            </td>
                        </tr>
                        <?php } ?>
                        <?php if ($frenos != NULL) { ?>
                        <tr>
                            <td class="m-2" align="left">Frenos ABS</td>
                            <td>
                                <?php echo $frenos; ?>
                            </td>
                        </tr>
                        <?php } ?>
                        <?php if ($alarma != NULL) { ?>
                        <tr>
                            <td class="m-2" align="left">Alarma</td>
                            <td>
                                <?php echo $alarma; ?>
                            </td>
                        </tr>
                        <?php } ?>
                        <?php if ($conTrac != NULL) { ?>
                        <tr>
                            <td class="m-2" align="left">Control de tracción</td>
                            <td>
                                <?php echo $conTrac; ?>
                            </td>
                        </tr>
                        <?php } ?>
                        <?php if ($conEst != NULL) { ?>
                        <tr>
                            <td class="m-2" align="left">Control de estabilidad</td>
                            <td>
                                <?php echo $conEst; ?>
                            </td>
                        </tr>
                        <?php } ?>
                        <?php if ($inmo != NULL) { ?>
                        <tr>
                            <td class="m-2" align="left">Inmovilizador de motor</td>
                            <td>
                                <?php echo $inmo; ?>
                            </td>
                        </tr>
                        <?php } ?>
                        <?php if ($aAcon != NULL) { ?>
                        <tr>
                            <td class="m-2" align="left">Aire acondicionado</td>
                            <td>
                                <?php echo $aAcon; ?>
                            </td>
                        </tr>
                        <?php } ?>
                        <?php if ($vidrios != NULL) { ?>
                        <tr>
                            <td class="m-2" align="left">Levanta Vidrios El&eacute;ctricos</td>
                            <td>
                                <?php echo $vidrios; ?>
                            </td>
                        </tr>
                        <?php } ?>
                        <?php if ($cierreP != NULL) { ?>
                        <tr>
                            <td class="m-2" align="left">Cierre centralizado de puertas</td>
                            <td>
                                <?php echo $cierreP; ?>
                            </td>
                        </tr>
                        <?php } ?>
                        <?php if ($espejo != NULL) { ?>
                        <tr>
                            <td class="m-2" align="left">Espejos eléctricos</td>
                            <td>
                                <?php echo $espejo; ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </table>

                    <br />
                </div>
            </div>
            <form action="usados.php" method="POST">
                <div><input class="btn btn-outline-dark mt-2 btn-block" type="submit" name="button" id="button"
                        value="Volver">
                </div>
            </form>
            <br>

        </div>
        <br>
    </section>
    <?php include "pie.php"; ?>
    </div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <!--
    <script src="js/jquery-3.4.1.slim.min.js"
        integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous">
    </script>
-->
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