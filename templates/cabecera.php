<?php
define('BASE_URL', '/app/public/');

session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location:../index.php');
}
?>
<!doctype html>
<html lang="en">

<head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS v5.2.1 -->
    <!-- <link href="public/css/bootstrap.min.css" rel="stylesheet" /> -->
    <!-- o -->
    <link href="<?= BASE_URL ?>css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>


    <nav class="navbar navbar-expand navbar-light bg-light">
        <div class="nav navbar-nav">
            <a class="nav-item nav-link active" href="index.php" aria-current="page">Inicio <span
                    class="visually-hidden">Inicio</span></a>
            <a class="nav-item nav-link" href="vista_alumnos.php">Alumnos</a>
            <a class="nav-item nav-link" href="vista_cursos.php">Cursos</a>
            <a class="nav-item nav-link" href="cerrar.php">Cerrar sesión</a>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-12">


            </div>
        </div>
    </div>