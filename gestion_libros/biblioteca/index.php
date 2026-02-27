<?php
session_start();

require_once "models/Libro.php";
require_once "models/Usuario.php";
require_once "models/Biblioteca.php";



if (!isset($_SESSION['libros'])) {
    $_SESSION['libros'] = [
        ['id'=>1,'titulo'=>"Cien años de soledad",'autor'=>"Gabriel García Márquez",'categoria'=>"Novela",'disponible'=>true],
        ['id'=>2,'titulo'=>"El Principito",'autor'=>"Antoine de Saint-Exupéry",'categoria'=>"Infantil",'disponible'=>true],
        ['id'=>3,'titulo'=>"1984",'autor'=>"George Orwell",'categoria'=>"Distopía",'disponible'=>true]
    ];
}


if (isset($_GET['prestar'])) {
    foreach ($_SESSION['libros'] as $key => $libro) {
        if ($libro['id'] == $_GET['prestar']) {
            $_SESSION['libros'][$key]['disponible'] = false;
        }
    }
}


if (isset($_GET['devolver'])) {
    foreach ($_SESSION['libros'] as $key => $libro) {
        if ($libro['id'] == $_GET['devolver']) {
            $_SESSION['libros'][$key]['disponible'] = true;
        }
    }
}


$librosMostrar = $_SESSION['libros'];

if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
    $buscar = strtolower($_GET['buscar']);
    $librosMostrar = array_filter($_SESSION['libros'], function($libro) use ($buscar) {
        return strpos(strtolower($libro['titulo']), $buscar) !== false;
    });
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gestión Biblioteca</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        a {
            text-decoration: none;
            padding: 5px 10px;
            background-color: lightblue;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<h1>Sistema de Gestión de Biblioteca</h1>

<form method="GET">
    <input type="text" name="buscar" placeholder="Buscar por título">
    <button type="submit">Buscar</button>
    <a href="index.php">Mostrar Todos</a>
</form>

<br>

<table>
    <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Autor</th>
        <th>Categoría</th>
        <th>Estado</th>
        <th>Acción</th>
    </tr>

    <?php foreach ($librosMostrar as $libro): ?>
        <tr>
            <td><?= $libro['id']; ?></td>
            <td><?= $libro['titulo']; ?></td>
            <td><?= $libro['autor']; ?></td>
            <td><?= $libro['categoria']; ?></td>
            <td><?= $libro['disponible'] ? "Disponible" : "Prestado"; ?></td>
            <td>
                <?php if ($libro['disponible']): ?>
                    <a href="?prestar=<?= $libro['id']; ?>">Prestar</a>
                <?php else: ?>
                    <a href="?devolver=<?= $libro['id']; ?>">Devolver</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

</body>
</html>