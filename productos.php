<?php

session_start();

if(!isset($_SESSION['usuario'])){

header("Location: login.php");

}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Productos - Zyntex</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f1f3f6;
font-family:Arial;
}

/* TITULO */

.titulo{
text-align:center;
margin-top:40px;
margin-bottom:40px;
}

.titulo h1{
font-weight:bold;
}

/* TARJETAS */

.card-producto{

border:none;

border-radius:20px;

overflow:hidden;

background:white;

box-shadow:0 5px 20px rgba(0,0,0,0.1);

transition:0.3s;

height:100%;
}

.card-producto:hover{
transform:translateY(-8px);
}

/* IMAGEN */

.card-producto img{

height:250px;

width:100%;

object-fit:contain;

padding:20px;

background:white;
}

/* BOTÓN */

.btn-comprar{
border-radius:10px;
}

/* BOTÓN CARRITO */

.btn-carrito{

position:fixed;

top:90px;
right:20px;

width:60px;
height:60px;

border-radius:50%;

border:none;

background:#0d6efd;

color:white;

font-size:25px;

box-shadow:0 5px 20px rgba(0,0,0,0.3);

z-index:1000;

transition:0.3s;

}

.btn-carrito:hover{
transform:scale(1.1);
}

/* CONTADOR */

.contador-carrito{

position:absolute;

top:-5px;
right:-5px;

background:red;

width:25px;
height:25px;

border-radius:50%;

display:flex;
justify-content:center;
align-items:center;

font-size:13px;
font-weight:bold;

}

/* PANEL CARRITO */

.carrito{

position:fixed;

top:160px;
right:20px;

width:280px;

background:white;

border-radius:20px;

padding:20px;

box-shadow:0 5px 20px rgba(0,0,0,0.2);

display:none;

z-index:999;

animation:aparecer 0.3s;
}

/* ANIMACIÓN */

@keyframes aparecer{

from{
opacity:0;
transform:translateY(-20px);
}

to{
opacity:1;
transform:translateY(0);
}

}

/* LISTA */

.lista-carrito{

max-height:220px;

overflow:auto;

font-size:14px;
}

/* BOTONES */

.btn-vaciar{
border-radius:10px;
}

.btn-comprar-todo{
border-radius:10px;
}

</style>

</head>

<body>

<!-- NAVBAR -->

<?php include("navbar.php"); ?>

<!-- TITULO -->

<div class="titulo">

<h1>
Productos Tecnológicos 🔥
</h1>

<p class="text-muted">
Los mejores componentes y accesorios
</p>

</div>

<!-- PRODUCTOS -->

<div class="container">

<div class="row">

<?php

include("conexion.php");

$sql = "SELECT * FROM productos";

$resultado = $conexion->query($sql);

while($fila = $resultado->fetch_assoc()){

?>

<div class="col-md-4 mb-4">

<div class="card-producto">

<img src="<?php echo $fila['imagen']; ?>">

<div class="card-body text-center">

<h4 class="fw-bold">
<?php echo $fila['nombre']; ?>
</h4>

<p class="text-muted">
<?php echo $fila['descripcion']; ?>
</p>

<h5 class="text-primary fw-bold">
RD$<?php echo number_format($fila['precio']); ?>
</h5>

<button
class="btn btn-primary btn-comprar"
onclick="agregarCarrito(
'<?php echo $fila['nombre']; ?>',
<?php echo $fila['precio']; ?>
)"
>

Comprar

</button>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<!-- BOTÓN CARRITO -->

<button
class="btn-carrito"
onclick="toggleCarrito()"
>

🛒

<span
class="contador-carrito"
id="contador"
>

0

</span>

</button>

<!-- PANEL CARRITO -->

<div class="carrito" id="carrito">

<h4>
🛒 Carrito
</h4>

<hr>

<div
class="lista-carrito"
id="listaCarrito"
>

</div>

<h5 class="mt-3">

Total:
RD$ <span id="total">0</span>

</h5>

<button
class="btn btn-danger w-100 btn-vaciar mt-3"
onclick="vaciarCarrito()"
>

Vaciar

</button>

<form
action="comprar.php"
method="POST"
onsubmit="prepararCompra()"
>

<input
type="hidden"
name="productos"
id="productosInput"
>

<input
type="hidden"
name="total"
id="totalInput"
>

<button
type="submit"
name="comprar"
class="btn btn-success w-100 btn-comprar-todo mt-2"
>

Comprar Todo

</button>

</form>

</div>

<script>

let carrito = [];

let total = 0;

function toggleCarrito(){

let carritoPanel =
document.getElementById("carrito");

if(carritoPanel.style.display === "block"){

carritoPanel.style.display = "none";

}else{

carritoPanel.style.display = "block";

}

}

function agregarCarrito(nombre, precio){

let productoExistente =
carrito.find(p => p.nombre === nombre);

if(productoExistente){

productoExistente.cantidad++;

}else{

carrito.push({

nombre:nombre,
precio:precio,
cantidad:1

});

}

actualizarCarrito();

}

function actualizarCarrito(){

let lista =
document.getElementById("listaCarrito");

let contador =
document.getElementById("contador");

lista.innerHTML = "";

total = 0;

let cantidadTotal = 0;

carrito.forEach(producto => {

total += producto.precio * producto.cantidad;

cantidadTotal += producto.cantidad;

lista.innerHTML += `

<div class="mb-3">

<strong>${producto.nombre}</strong><br>

Cantidad: ${producto.cantidad}<br>

RD$${(producto.precio * producto.cantidad).toLocaleString()}

</div>

`;

});

document.getElementById("total").innerText =
total.toLocaleString();

contador.innerText = cantidadTotal;

}

function vaciarCarrito(){

carrito = [];

actualizarCarrito();

}

function prepararCompra(){

let productosTexto = "";

carrito.forEach(producto => {

productosTexto +=
producto.nombre +

" x" +

producto.cantidad +

", ";

});

document.getElementById("productosInput").value =
productosTexto;

document.getElementById("totalInput").value =
total;

}

</script>

</body>
</html>