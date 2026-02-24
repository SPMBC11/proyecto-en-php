<?php
// Procesa los datos enviados por el formulario y los muestra en pantalla.
$datos = [
    'REQUEST_METHOD' => $_SERVER['REQUEST_METHOD'] ?? '',
    'POST' => $_POST ?? [],
    'GET' => $_GET ?? [],
    'FILES' => $_FILES ?? [],
];
?>
<!DOCTYPE html>
<html lang="es-CO">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=.8, maximum-scale=1.5">
<title>Procesador de formulario</title>
<link rel="stylesheet" href="../css/base.css">
<style>
body { margin: 40px 60px; }
pre { background: #f5f5f5; padding: 16px; border: 1px solid #ccc; overflow: auto; }
.code-title { font-weight: bold; margin-top: 20px; }
</style>
</head>
<body>
<header>
    <img id="banner-ppal" src="https://skinait.com/ejemplos/taller_html5/banner1.png" alt="Banner">
    <img id="logo-ppal" src="https://skinait.com/ejemplos/taller_html5/logo.png" alt="Logo">
</header>

<nav>
<a href="index.html" target="_top">
<div id="boton1" class="bot_navegacion">
    <img class="icon" src="../img/home.svg" alt="Inicio">
    <p class="menutxt">Inicio</p>
</div>
</a>
<a href="experiencia.html" target="_top">
<div id="boton2" class="bot_navegacion">
    <img class="icon" src="../img/engranaje.svg" alt="Experiencia">
    <p class="menutxt">Experiencia</p>
</div>
</a>
<a href="contactenos.html" target="_top">
<div id="boton3" class="bot_navegacion">
    <img class="icon" src="../img/email.svg" alt="Contáctenos">
    <p class="menutxt">Contáctenos</p>
</div>
</a>
<a href="http://es.wikipedia.org/wiki/Ingenier%C3%ADa_ambiental" target="AUX">
<div id="boton4" class="bot_navegacion">
    <img class="icon" src="../img/carro.svg" alt="Ingeniería Ambiental">
    <p class="menutxt">Ing. Ambiental</p>
</div>
</a>
</nav>

<main id="contenedor">
<article id="contenido">
<h1>Resultado del envío</h1>
<p>Si subiste un archivo, revisa el bloque FILES para ver si llegó correctamente.</p>
<?php foreach ($datos as $titulo => $contenido): ?>
    <div class="code-title"><?php echo htmlspecialchars($titulo); ?></div>
    <pre><?php echo htmlspecialchars(print_r($contenido, true)); ?></pre>
<?php endforeach; ?>
</article>
</main>
</body>
</html>
