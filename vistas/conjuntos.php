<?php
require_once("../clases/Conjuntos.php");
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $A = array_map('intval', explode(",", $_POST["conjuntoA"]));
    $B = array_map('intval', explode(",", $_POST["conjuntoB"]));
    $resultado = [
        "Unión" => implode(", ", Conjuntos::union($A, $B)),
        "Intersección" => implode(", ", Conjuntos::interseccion($A, $B)),
        "A - B" => implode(", ", Conjuntos::diferencia($A, $B)),
        "B - A" => implode(", ", Conjuntos::diferencia($B, $A))
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Conjuntos</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Operaciones con Conjuntos</h2>
    <form method="post">
        <input type="text" name="conjuntoA" placeholder="Ej: 1,2,3">
        <input type="text" name="conjuntoB" placeholder="Ej: 3,4,5">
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
