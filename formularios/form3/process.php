<?php
// $_POST[] es un array asociativo que trae los datos enviados por POST del formulario
$nombre = $_POST["txtNombre"] ?? "";
$tipoEstudio = $_POST["txtTipoEstudio"] ?? "";

$deportes = [];
if(isset($_POST["txtBaloncesto"]))
    $deportes[] = "Baloncesto"; // agregar el elemento al final del array
if(isset($_POST["txtFutbol"]))
    $deportes[] = "Futbol";
if(isset($_POST["txtTenis"]))
    $deportes[] = "Tenis";
if(isset($_POST["txtVoleibol"]))
    $deportes[] = "Voleibol";

$msgDeportes = implode(",",$deportes);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <div class="campo2">
            <label>Nombre: <?php echo $nombre; ?></label>
        </div>
        <div class="campo2">
            <label>Tipo Estudio: <?php echo $tipoEstudio; ?></label>
        </div>
        <div class="campo2">
            <label>Deportes practicados: <?php echo $msgDeportes; ?></label>
        </div>
        <div class="campo2">
            <label>OBser: <?php echo $msgDeportes; ?></label>
        </div>
    </main>
</body>
</html>