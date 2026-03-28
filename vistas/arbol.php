<?php
require_once("../clases/Arbol.php");
$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valores = array_map('intval', explode(",", $_POST["valores"]));
    $arbol = new Arbol();
    foreach ($valores as $v) {
        $arbol->insertar($v);
    }
    $resultado = [
        "Preorden" => implode(", ", $arbol->preorden($arbol->raiz)),
        "Inorden" => implode(", ", $arbol->inorden($arbol->raiz)),
        "Postorden" => implode(", ", $arbol->postorden($arbol->raiz))
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Árbol Binario</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h2>Árbol Binario</h2>
    <form method="post">
        <input type="text" name="valores" placeholder="Ej: 5,3,7,2,4">
        <button type="submit">Construir</button>
    </form>
    <?php if($resultado) {
        foreach($resultado as $k=>$v) {
            echo "<p>$k: $v</p>";
        }
    } ?>
    <img src="../css/lucario.png" alt="Lucario" class="signature">
</body>
</html>
