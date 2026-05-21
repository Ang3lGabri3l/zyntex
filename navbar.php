<?php

if(session_status() == PHP_SESSION_NONE){
session_start();
}

?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand fw-bold" href="index.php">
Zyntex
</a>

<div class="d-flex align-items-center">

<a href="index.php" class="btn btn-outline-light me-2">
Inicio
</a>

<a href="productos.php" class="btn btn-outline-light me-2">
Productos
</a>

<a href="contacto.php" class="btn btn-outline-light me-3">
Contacto
</a>

<?php if(isset($_SESSION['usuario'])){ ?>

<div class="d-flex align-items-center">

<span class="text-white fw-bold me-3">

👤 <?php echo $_SESSION['usuario']; ?>

</span>

<a href="logout.php" class="btn btn-danger">
Cerrar sesión
</a>

</div>

<?php } else { ?>

<a href="login.php" class="btn btn-primary">
Login
</a>

<?php } ?>

</div>

</div>

</nav>