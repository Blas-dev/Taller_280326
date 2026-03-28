<?php
class Calculadora {
    public static function operar($a, $b, $op) {
        switch($op) {
            case "suma": return $a + $b;
            case "resta": return $a - $b;
            case "multiplicacion": return $a * $b;
            case "division": return $b != 0 ? $a / $b : "Error: división por cero";
            default: return "Operación inválida";
        }
    }
}
