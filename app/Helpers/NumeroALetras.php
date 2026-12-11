<?php

namespace App\Helpers;

class NumeroALetras
{
    private static $unidades = ['', 'UN', 'DOS', 'TRES', 'CUATRO', 'CINCO', 'SEIS', 'SIETE', 'OCHO', 'NUEVE'];
    private static $especiales = [
        10 => 'DIEZ', 11 => 'ONCE', 12 => 'DOCE', 13 => 'TRECE', 14 => 'CATORCE', 15 => 'QUINCE',
        16 => 'DIECISEIS', 17 => 'DIECISIETE', 18 => 'DIECIOCHO', 19 => 'DIECINUEVE',
        20 => 'VEINTE', 21 => 'VEINTIUNO', 22 => 'VEINTIDOS', 23 => 'VEINTITRES', 24 => 'VEINTICUATRO',
        25 => 'VEINTICINCO', 26 => 'VEINTISEIS', 27 => 'VEINTISIETE', 28 => 'VEINTIOCHO', 29 => 'VEINTINUEVE'
    ];
    private static $decenas = ['', 'DIEZ', 'VEINTE', 'TREINTA', 'CUARENTA', 'CINCUENTA', 'SESENTA', 'SETENTA', 'OCHENTA', 'NOVENTA'];
    private static $centenas = ['', 'CIENTO', 'DOSCIENTOS', 'TRESCIENTOS', 'CUATROCIENTOS', 'QUINIENTOS', 'SEISCIENTOS', 'SETECIENTOS', 'OCHOCIENTOS', 'NOVECIENTOS'];

    private static function convertirCentenas($n)
    {
        $txt = '';
        if ($n == 100) {
            return 'CIEN';
        }
        if ($n > 99) {
            $c = (int)($n / 100);
            $n = $n % 100;
            $txt .= self::$centenas[$c] . ' ';
        }
        if (isset(self::$especiales[$n])) {
            return trim($txt . self::$especiales[$n]);
        }
        if ($n > 29) {
            $d = (int)($n / 10);
            $u = $n % 10;
            $txt .= self::$decenas[$d];
            if ($u > 0) {
                $txt .= ' Y ' . self::$unidades[$u];
            }
            return trim($txt);
        }
        if ($n > 0) {
            return trim($txt . self::$unidades[$n]);
        }
        return trim($txt);
    }

    public static function convertir($number)
    {
        $parts = explode('.', number_format((float)$number, 2, '.', ''));
        $ent = (int)$parts[0];
        $cent = $parts[1];

        if ($ent == 0) {
            $txt = 'CERO';
        } elseif ($ent == 100) {
            $txt = 'CIEN';
        } else {
            $txt = '';
            if ($ent >= 1000) {
                $m = (int)($ent / 1000);
                $ent = $ent % 1000;
                $txt .= ($m == 1 ? 'MIL ' : self::convertirCentenas($m) . ' MIL ');
            }
            if ($ent > 0) {
                $txt .= self::convertirCentenas($ent);
            }
        }

        return trim($txt) . ' CON ' . $cent . '/100 SOLES';
    }
}

