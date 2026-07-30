<?php
/**
 * $titulo debe estar definido antes de incluir este archivo.
 * $rutaAssets debe apuntar a la carpeta assets/ (ej: '../assets/' o 'assets/').
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo ?? 'Hotel Golden') ?></title>
    <link rel="stylesheet" href="<?= e($rutaAssets ?? '') ?>css/estilos.css">
    <link rel="stylesheet" href="<?= e($rutaAssets ?? '') ?>css/admin.css">
</head>
<body>
