<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * ============================================================================
 * CONTROLADOR: PasajeController (Distribución y Mapa de 32 Asientos)
 * ============================================================================
 * Controla la matriz del bus estandarizado de Transportes AMÉRICA:
 * - 1 Solo piso.
 * - Formato Regular 2+2 (4 filas longitudinales x 8 columnas).
 * - Total exacto de 32 Asientos numerados secuencialmente.
 */
class PasajeController extends Controller
{
    /**
     * Retorna la matriz de distribución de asientos en formato JSON para el frontend.
     */
    public function load_asientos(Request $request)
    {
        $nombrePiso = "Primer piso (Regular 2+2)";

        // [GUÍA MAPA DE ASIENTOS]: 4 filas x 8 asientos = 32 Asientos en total
        $filas = [
            "fila_1" => [
                ["numero" => "1", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "5", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "9", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "13", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "17", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "21", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "25", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "29", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
            ],
            "fila_2" => [
                ["numero" => "2", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "6", "estado" => "ocupado", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "10", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "14", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "18", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "22", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "26", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "30", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
            ],
            "fila_3" => [
                ["numero" => "3", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "7", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "11", "estado" => "ocupado", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "15", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "19", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "23", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "27", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "31", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
            ],
            "fila_4" => [
                ["numero" => "4", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "8", "estado" => "reservado", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "12", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "16", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "20", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "24", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "28", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
                ["numero" => "32", "estado" => "disponible", "precio" => 50.00, "tipo" => "Regular 2+2"],
            ],
        ];

        return response()->json([
            "status" => true,
            "html" => "",
            "filas" => $filas,
            "total_asientos" => 32,
            "piso" => 1
        ]);
    }
}
