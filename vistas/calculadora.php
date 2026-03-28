<?php
require_once("../clases/Calculadora.php");
$resultado = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a = floatval($_POST["num1"]);
    $b = floatval($_POST["num2"]);
    $op = $_POST["operacion"];
    $resultado = Calculadora::operar($a, $b, $op);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Calculadora</h2>
    <form method="post">
        <input type="number" step="any" name="num1" placeholder="Número 1" required>
        <input type="number" step="any" name="num2" placeholder="Número 2" required>
        <select name="operacion">
            <option value="suma">Suma</option>
            <option value="resta">Resta</option>
            <option value="multiplicacion">Multiplicación</option>
            <option value="division">División</option>
        </select>
        <button type="submit">Calcular</button>
    </form>
    <?php if($resultado !== null) echo "<p>Resultado: $resultado</p>"; ?>
    <img src="../css/lucario.png" alt="Lucario" class="signature">
</body>
</html>
