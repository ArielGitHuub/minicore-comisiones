<?php
/**
 * Modelo del mini-core: filtra las ventas por rango de fechas y calcula la comisión de cada una.
 *
 *   comisión de una venta = monto × porcentaje de la regla cuyo tramo contiene ese monto / 100
 *   comisión de un vendedor = suma de las comisiones de sus ventas dentro del rango
 */
class Comision {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /** Ventas del rango con la regla aplicada y su comisión (una fila por venta). */
    public function detalle(string $inicio, string $fin): array {
        $stmt = $this->db->prepare("SELECT v.id, ve.nombre AS vendedor, v.fecha, v.monto, r.porcentaje,
                ROUND(v.monto * r.porcentaje / 100, 2) AS comision
            FROM ventas v
            JOIN vendedores ve ON ve.id = v.vendedor_id
            JOIN reglas r ON v.monto >= r.monto_desde AND (r.monto_hasta IS NULL OR v.monto < r.monto_hasta)
            WHERE v.fecha BETWEEN :inicio AND :fin
            ORDER BY v.fecha, ve.nombre");
        $stmt->execute([':inicio' => $inicio, ':fin' => $fin]);
        return $stmt->fetchAll();
    }

    /** Totales por vendedor (incluye a quienes no vendieron en el rango, con 0). */
    public function resumenPorVendedor(string $inicio, string $fin): array {
        $stmt = $this->db->prepare("SELECT ve.id, ve.nombre AS vendedor,
                COUNT(x.id) AS ventas, COALESCE(SUM(x.monto), 0) AS total_vendido, COALESCE(SUM(x.comision), 0) AS comision
            FROM vendedores ve
            LEFT JOIN (
                SELECT v.id, v.vendedor_id, v.monto, ROUND(v.monto * r.porcentaje / 100, 2) AS comision
                FROM ventas v
                JOIN reglas r ON v.monto >= r.monto_desde AND (r.monto_hasta IS NULL OR v.monto < r.monto_hasta)
                WHERE v.fecha BETWEEN :inicio AND :fin
            ) x ON x.vendedor_id = ve.id
            GROUP BY ve.id
            ORDER BY comision DESC, ve.nombre");
        $stmt->execute([':inicio' => $inicio, ':fin' => $fin]);
        return $stmt->fetchAll();
    }
}
