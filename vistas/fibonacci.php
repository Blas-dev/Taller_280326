<?php
require_once("../clases/Fibonacci.php");
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = intval($_POST["numero"]);
    $op = $_POST["operacion"];
    if ($op == "fibonacci") {
        $resultado = implode(", ", Fibonacci::serie($numero));
    } else {
        $resultado = Fibonacci::factorial($numero);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Fibonacci / Factorial</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Fibonacci / Factorial</h2>
    <form method="post">
        <input type="number" name="numero" placeholder="Ingrese un número">
        <select name="operacion">
            <option value="fibonacci">Fibonacci</option>
            <option value="factorial">Factorial</option>
        </select>
        <button type="submit">Calcular</button>
    </form>
    <?php if($resultado) echo "<p>Resultado: $resultado</p>"; ?>
    <img src="../css/lucario.png" alt="Lucario" class="signature">
</body>
</html>
