<?php
$seccion = $_GET['seccion'] ?? null;

$nombre = $_POST['nombre'] ?? null;
$correo = $_POST['correo'] ?? null;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mini Blog</title>
    <link rel="stylesheet" href="style/index.css">
    <link rel="stylesheet" href="style/form.css">
    <link rel="stylesheet" href="style/navbar.css">
</head>
<body>

<h1>Mini Blog</h1>

<?php include 'views/navbar.php'; ?>
<?php include 'views/get-result.php'; ?>
<?php include 'views/form.php'; ?>
<?php include 'views/post-result.php'; ?>
