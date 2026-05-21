<?php

session_start();

if(!isset($_SESSION['usuario'])){

header("Location: login.php");

}

?>

<?php

include("conexion.php");

$mensaje = "";

if(isset($_POST['enviar'])){

$nombre = $_POST['nombre'];

$correo = $_POST['correo'];

$mensajeUsuario = $_POST['mensaje'];

$sql = "INSERT INTO contactos(nombre,correo,mensaje)

VALUES('$nombre','$correo','$mensajeUsuario')";

$conexion->query($sql);

$mensaje = "
<div class='alert alert-success text-center'>
✅ Mensaje enviado correctamente
</div>
";

}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Contacto - Zyntex</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f1f3f6;
font-family:Arial;
min-height:100vh;
display:flex;
flex-direction:column;
}

.contacto-container{
flex:1;
display:flex;
justify-content:center;
align-items:center;
padding:40px 20px;
}

.contacto-box{

width:100%;
max-width:650px;

background:white;

padding:40px;

border-radius:20px;

box-shadow:0 5px 20px rgba(0,0,0,0.1);

}

.form-control{
padding:14px;
border-radius:10px;
}

.btn{
padding:12px;
border-radius:10px;
font-weight:bold;
}

</style>

</head>

<body>

<div class="contacto-container">

<div class="contacto-box">

<button
onclick="history.back()"
class="btn btn-dark mb-4"
>

⬅ Volver atrás

</button>

<h1 class="text-center mb-4">
📩 Contáctanos
</h1>

<p class="text-center text-muted mb-4">

¿Necesitas ayuda?
Escríbenos y te responderemos pronto.

</p>

<?php echo $mensaje; ?>

<form method="POST">

<input
type="text"
name="nombre"
class="form-control mb-3"
placeholder="Tu nombre"
required
>

<input
type="email"
name="correo"
class="form-control mb-3"
placeholder="Tu correo"
required
>

<textarea
name="mensaje"
class="form-control mb-3"
rows="5"
placeholder="Escribe tu mensaje..."
required
></textarea>

<button
type="submit"
name="enviar"
class="btn btn-primary w-100"
>

Enviar mensaje

</button>

</form>

</div>

</div>

</body>
</html>