<?php

session_start();

include("conexion.php");

if(isset($_POST['comprar'])){

$usuario = $_SESSION['usuario'];

$productos = $_POST['productos'];

$total = $_POST['total'];

$sql = "INSERT INTO compras(usuario, productos, total)

VALUES('$usuario','$productos','$total')";

if($conexion->query($sql)){

echo "

<!DOCTYPE html>
<html lang='es'>

<head>

<meta charset='UTF-8'>

<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>

<style>

body{

height:100vh;

display:flex;
justify-content:center;
align-items:center;

background:#f1f3f6;

font-family:Arial;

}

.card{

padding:50px;

border:none;

border-radius:20px;

box-shadow:0 5px 20px rgba(0,0,0,0.2);

text-align:center;

}

</style>

</head>

<body>

<div class='card'>

<h1 class='text-success'>
✅ Compra realizada
</h1>

<p class='mt-3'>

Tu compra se realizó exitosamente 🔥

</p>

<a href='productos.php'
class='btn btn-primary mt-3'>

Volver a productos

</a>

</div>

</body>

</html>

";

}

}

?>