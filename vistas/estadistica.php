<?php
require_once("../clases/Estadistica.php");
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $entrada = explode(",", $_POST["numeros"]);
    // Mantener como float para promedio/media, pero moda se maneja como string internamente
    $nums = array_map('floatval', $entrada);
    $resultado = [
        "Promedio" => Estadistica::promedio($nums),
        "Media" => Estadistica::media($nums),
        "Moda" => Estadistica::moda($entrada) // aquí pasamos el array original de strings
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estadística</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Promedio, Media y Moda</h2>
    <form method="post">
        <input type="text" name="numeros" placeholder="Ej: 1,2,3,4,5">
        <button type="submit">Calcular</button>
    </form>
    <?php if($resultado) {
        foreach($resultado as $k=>$v) {
            echo "<p>$k: $v</p>";
        }
    } ?>
    <img src="../css/lucario.png" alt="Lucario" class="signature">
</body>
</html>
