<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Zyntex</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* FONDO GENERAL */
body{
    background: linear-gradient(to bottom, #f5f7fa, #e4e8ec);
    font-family: Arial, sans-serif;
}

/* NAVBAR */
.navbar{
    padding: 15px;
}

/* HERO */
.hero{
    background:
    linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
    url('img/banner.jpg');

    background-size: cover;
    background-position: center;

    height: 90vh;

    display: flex;
    justify-content: center;
    align-items: center;

    text-align: center;
    color: white;
}

/* TARJETAS */
.card{
    border: none;
    border-radius: 15px;
    transition: 0.3s;
}

.card:hover{
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}

/* SECCIÓN CON FONDO */
.seccion-img{
    background:
    linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
    url('img/fondo2.jpg');

    background-size: cover;
    background-position: center;

    color: white;

    padding: 80px 20px;

    text-align: center;
}

/* TITULOS */
h2{
    font-weight: bold;
}

/* FOOTER */
footer{
    margin-top: 80px;
}

/* BOTONES */
.btn{
    border-radius: 10px;
}

/* ICONOS */
.icono{
    font-size: 45px;
    margin-bottom: 15px;
}

</style>

</head>

<body>

<!-- NAVBAR -->
<?php include("navbar.php"); ?>

<!-- HERO -->
<section class="hero">

<div class="container">

    <h1 class="display-3 fw-bold">
        Tecnología que conecta
    </h1>

    <p class="lead mt-3">
        Bienvenido a Zyntex, tu tienda tecnológica de confianza
    </p>

    <a href="productos.php"
       class="btn btn-primary btn-lg mt-3">

       Ver Productos

    </a>

</div>

</section>

<!-- ESLOGAN -->
<div class="container text-center mt-5">

    <h2>
        “Innovación que impulsa tu futuro”
    </h2>

    <p class="text-muted mt-3">
        Tecnología moderna para estudiantes, gamers y profesionales.
    </p>

</div>

<!-- QUIÉNES SOMOS -->
<div class="container mt-5">

    <div class="card shadow p-5">

        <h2 class="text-center mb-4">
            ¿Quiénes Somos?
        </h2>

        <p class="text-center text-muted">

            Zyntex es una empresa tecnológica dedicada a la venta de
            laptops, accesorios gaming y productos innovadores de alta
            calidad.

            Nuestro propósito es brindar equipos modernos, accesibles y
            eficientes para mejorar la experiencia tecnológica de cada cliente.

        </p>

    </div>

</div>

<!-- MISIÓN Y VISIÓN -->
<div class="container mt-5">

    <div class="row">

        <!-- MISIÓN -->
        <div class="col-md-6">

            <div class="card shadow p-4 text-center">

                <div class="icono">🎯</div>

                <h3>Misión</h3>

                <p class="text-muted mt-3">

                    Ofrecer productos tecnológicos modernos y de calidad,
                    brindando confianza, innovación y satisfacción a
                    nuestros clientes.

                </p>

            </div>

        </div>

        <!-- VISIÓN -->
        <div class="col-md-6">

            <div class="card shadow p-4 text-center">

                <div class="icono">👁️</div>

                <h3>Visión</h3>

                <p class="text-muted mt-3">

                    Ser una de las principales tiendas tecnológicas del país,
                    reconocida por su innovación, calidad y excelente servicio.

                </p>

            </div>

        </div>

    </div>

</div>

<!-- VALORES -->
<div class="container mt-5">

    <h2 class="text-center mb-4">
        Nuestros Valores
    </h2>

    <div class="row text-center">

        <div class="col-md-3">

            <div class="card shadow p-4">

                <div class="icono">💡</div>

                <h5>Innovación</h5>

                <p class="text-muted">
                    Siempre actualizados con la mejor tecnología.
                </p>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow p-4">

                <div class="icono">🤝</div>

                <h5>Compromiso</h5>

                <p class="text-muted">
                    Dedicados a brindar la mejor atención.
                </p>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow p-4">

                <div class="icono">🏆</div>

                <h5>Calidad</h5>

                <p class="text-muted">
                    Productos garantizados y confiables.
                </p>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow p-4">

                <div class="icono">🔒</div>

                <h5>Confianza</h5>

                <p class="text-muted">
                    Transparencia y seguridad para nuestros clientes.
                </p>

            </div>

        </div>

    </div>

</div>

<!-- PRODUCTOS Y SERVICIOS -->
<div class="container mt-5">

    <h2 class="text-center mb-4">
        Productos y Servicios
    </h2>

    <div class="row text-center">

        <div class="col-md-4">

            <div class="card shadow p-4">

                <div class="icono">💻</div>

                <h5>Laptops Gaming</h5>

                <p class="text-muted">
                    Equipos potentes y modernos.
                </p>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow p-4">

                <div class="icono">🎧</div>

                <h5>Accesorios Gaming</h5>

                <p class="text-muted">
                    Audífonos, teclados y mouse RGB.
                </p>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow p-4">

                <div class="icono">🛠️</div>

                <h5>Soporte Técnico</h5>

                <p class="text-muted">
                    Atención y asesoría personalizada.
                </p>

            </div>

        </div>

    </div>

</div>

<!-- POR QUÉ ELEGIRNOS -->
<div class="seccion-img mt-5">

    <h2>¿Por qué elegirnos?</h2>

    <p class="mt-3">

        En Zyntex ofrecemos tecnología moderna,
        excelente atención y precios competitivos
        para brindarte la mejor experiencia.

    </p>

</div>

<!-- INFORMACIÓN -->
<div class="container mt-5">

    <div class="card shadow p-5 text-center">

        <h2 class="mb-4">
            Información de Contacto
        </h2>

        <p>
            <strong>📍 Ubicación:</strong>
            Santiago, República Dominicana
        </p>

        <p>
            <strong>📞 Teléfono:</strong>
            809-000-0000
        </p>

        <p>
            <strong>📧 Correo:</strong>
            contacto@zyntex.com
        </p>

        <p>
            <strong>🕒 Horario:</strong>
            Lunes a Sábado | 9:00 AM - 6:00 PM
        </p>

    </div>

</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center p-4">

    © 2026 Zyntex | Todos los derechos reservados

</footer>

</body>
</html>