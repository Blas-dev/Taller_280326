<?php
class Fibonacci {
    public static function serie($n) {
        $serie = [];
        $a = 0; $b = 1;
        for ($i = 0; $i < $n; $i++) {
            $serie[] = $a;
            $temp = $a + $b;
            $a = $b;
            $b = $temp;
        }
        return $serie;
    }

    public static function factorial($n) {
        return ($n <= 1) ? 1 : $n * self::factorial($n - 1);
    }
}
