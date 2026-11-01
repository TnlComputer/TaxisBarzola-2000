<?php

//session_start();
date_default_timezone_set('America/Argentina/Buenos_Aires');
$tohorais = date("H:i");
$todayis = date("d-m-Y");

//$t_empresa=$_POST['t_empresa'];
$t_nombre=$_POST['txtNombre'];
$t_telefono=$_POST['txtTelefono'];
//$t_cargo=$_POST['t_cargo'];
$t_email=$_POST['txtEmail'];
$t_asunto=$_POST['txtAsunto'];
$t_mensaje=$_POST['txtMensaje'];


// $ip = $_POST['ip'];
// $httpref = $_POST['httpref'];
// $httpagent = $_POST['httpagent'];

// $thank = "contacto.php";
// Validar email y evitar inyeccion de cabeceras
$t_email = trim(str_replace(array("\r", "\n"), '', (string)$t_email));
if (!filter_var($t_email, FILTER_VALIDATE_EMAIL)) {
	header("Location: " .'index.php');
	exit;
}
// Destinatarios en Connections/credenciales.php (no se sube a git)
$credenciales = require __DIR__ . "/Connections/credenciales.php";
$mail = $credenciales["mail_destino"];

$subject = "Contacto desde Taxis Barzola";

/*$message = "
$todayis  \n
Empresa : ".$t_empresa." 
Nombre : ".$t_nombre." 
Cargo : ".$t_cargo." 
Email : ".$t_email." 
Asunto : ".$t_asunto." 
Mensaje : ".$t_mensaje." 
";*/

$message = "
".$todayis.", ".$tohorais."  \n
Nombre : ".$t_nombre."
Telefono : ".$t_telefono."
Email : ".$t_email."
Asunto : ".$t_asunto."
Mensaje : ".$t_mensaje."
";

$cabeceras  = 'From: TAXIS BARZOLA <web@taxisbarzola.com.ar>' . "\r\n";
$cabeceras .= 'Reply-To: ' . $t_email . "\r\n";

if (!empty($credenciales["mail_bcc"])) {
	$cabeceras .= 'Bcc: ' . $credenciales["mail_bcc"] . "\r\n";
}
$cabeceras .= 'MIME-Version: 1.0' . "\r\n";
$cabeceras .= 'Content-Type: text/plain; charset=UTF-8';
//$cabeceras .= 'Bcc: birthdaycheck@example.com' . "\r\n";

mail($mail, $subject, $message, $cabeceras);
//echo $mail .'<br>'. $subject.'<br>'. $message.'<br>'.$from;

header("Location: " .'index.php');
exit;
?>