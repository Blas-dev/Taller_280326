<?php
require_once("../clases/Binario.php");
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = intval($_POST["numero"]);
    $resultado = Binario::convertir($numero);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Binario</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Conversión a Binario</h2>
    <form method="post">
        <input type="number" name="numero" placeholder="Ingrese un número">
        <button type="submit">Convertir</button>
    </form>
    <?php if($resultado) echo "<p>Binario: $resultado</p>"; ?>
    <img src="../css/lucario.png" alt="Lucario" class="signature">
</body>
</html>
