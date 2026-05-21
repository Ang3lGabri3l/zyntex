<?php

session_start();

include("conexion.php");

$mensaje = "";

$nombre = "";
$correo = "";

if(isset($_POST['registrar'])){

$nombre = $_POST['nombre'];

$correo = $_POST['correo'];

$contrasena = $_POST['contrasena'];

$confirmar = $_POST['confirmar'];

if($contrasena != $confirmar){

$mensaje = "
<div class='alert alert-danger text-center'>
❌ Las contraseñas no coinciden
</div>
";

}else{

$sql = "SELECT * FROM usuarios
WHERE correo='$correo'";

$verificar = $conexion->query($sql);

if($verificar->num_rows > 0){

$mensaje = "
<div class='alert alert-warning text-center'>
⚠ Ese correo ya está registrado
</div>
";

}else{

$sql = "INSERT INTO usuarios(nombre,correo,contrasena)

VALUES('$nombre','$correo','$contrasena')";

$conexion->query($sql);

$_SESSION['usuario'] = $nombre;

header("Location:index.php");

}

}

}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro - Zyntex</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

height:100vh;

background:
linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
url('img/banner.jpg');

background-size:cover;
background-position:center;

display:flex;
justify-content:center;
align-items:center;
}

.card{

width:420px;

padding:40px;

border-radius:20px;

border:none;

box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

.form-control{
border-radius:10px;
padding:12px;
}

.btn{
border-radius:10px;
padding:12px;
font-weight:bold;
}

</style>

</head>

<body>

<div class="card">

<h2 class="text-center mb-4">
🚀 Crear Cuenta
</h2>

<?php echo $mensaje; ?>

<form method="POST">

<input
type="text"
name="nombre"
class="form-control mb-3"
placeholder="Nombre"
required

value="<?php echo $nombre; ?>"
>

<input
type="email"
name="correo"
class="form-control mb-3"
placeholder="Correo"
required

value="<?php echo $correo; ?>"
>

<input
type="password"
name="contrasena"
class="form-control mb-3"
placeholder="Contraseña"
required
>

<input
type="password"
name="confirmar"
class="form-control mb-3"
placeholder="Confirmar contraseña"
required
>

<button
type="submit"
name="registrar"
class="btn btn-primary w-100"
>

Registrarse

</button>

</form>

<p class="text-center mt-3">

¿Ya tienes cuenta?

<a href="login.php">
Inicia sesión
</a>

</p>

</div>

</body>
</html>