<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>

<body>
    <?php
    $url = "http://" . $_SERVER['HTTP_HOST'] . "/PaginaWeb";
    ?>
    <nav class="navbar navbar-expand navbar-light gb-light">
        <div class="nav navbar-nav">
            <a class="nav-item nav-link " href="#">Administrador del sitio web</a>
            <a class="nav-item nav-link" href="<?php echo ($url . "/administrador/inicio.php") ?>">Inicio</a>
            <a class="nav-item nav-link "
                href="<?php echo ($url . "/administrador/seccion/productos.php"); ?>">Libros</a>
            <a class="nav-item nav-link " href="<?php echo ($url . "/administrador/seccion/cerrar.php"); ?>">Cerrar</a>
            <a class=" nav-item nav-link " href=" <?php echo ($url); ?>">Ver sitio web</a>
        </div>
    </nav>
    <div class="container">
        <div class="row">