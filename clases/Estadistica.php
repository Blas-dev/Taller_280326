<?php
class Estadistica {
    public static function promedio($nums) {
        return count($nums) > 0 ? array_sum($nums) / count($nums) : 0;
    }

    public static function media($nums) {
        sort($nums);
        $count = count($nums);
        if ($count == 0) return 0;
        $mid = floor($count / 2);
        return ($count % 2) ? $nums[$mid] : ($nums[$mid-1] + $nums[$mid]) / 2;
    }

    public static function moda($nums) {
        if (empty($nums)) return "Sin datos";
        // Convertir todos los valores a string para que array_count_values los acepte
        $nums = array_map('strval', $nums);
        $freq = array_count_values($nums);
        if (empty($freq)) return "Sin datos";
        $max = max($freq);
        $modas = array_keys($freq, $max);
        return implode(", ", $modas);
    }
}
