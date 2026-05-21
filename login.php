<?php

session_start();

include("conexion.php");

$mensaje = "";
$correo = "";

if(isset($_POST['login'])){

$correo = $_POST['correo'];

$contrasena = $_POST['contrasena'];

$sql = "SELECT * FROM usuarios
WHERE correo='$correo'
AND contrasena='$contrasena'";

$resultado = $conexion->query($sql);

if($resultado->num_rows > 0){

$usuario = $resultado->fetch_assoc();

$_SESSION['usuario'] = $usuario['nombre'];

header("Location:index.php");

}else{

$mensaje = "
<div class='alert alert-danger text-center'>
❌ Correo o contraseña incorrectos
</div>
";

}

}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login - Zyntex</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
margin:0;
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

.login-card{

width:400px;

background:white;

padding:40px;

border-radius:20px;

box-shadow:0 10px 30px rgba(0,0,0,0.3);

}

.form-control{
padding:12px;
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

<div class="login-card">

<h2 class="text-center mb-4">
🔐 Iniciar Sesión
</h2>

<?php echo $mensaje; ?>

<form method="POST">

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

<button
type="submit"
name="login"
class="btn btn-primary w-100"
>

Entrar

</button>

</form>

<p class="text-center mt-3">

¿No tienes cuenta?

<a href="registro.php">
Crear cuenta
</a>

</p>

</div>

</body>
</html>