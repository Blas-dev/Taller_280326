<?php
require_once("../clases/Acronym.php");
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $frase = $_POST["frase"];
    $resultado = Acronym::generar($frase);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acrónimos</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Generador de Acrónimos</h2>
    <form method="post">
        <input type="text" name="frase" placeholder="Ingrese una frase">
        <button type="submit">Generar</button>
    </form>
    <?php if($resultado) echo "<p>Acrónimo: $resultado</p>"; ?>
    <img src="../css/lucario.png" alt="Lucario" class="signature">
</body>
</html>
