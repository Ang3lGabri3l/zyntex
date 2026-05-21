<?php

$conexion = new mysqli(
"localhost",
"root",
"",
"zyntex"
);

if($conexion->connect_error){

die("Error de conexión");

}

?>