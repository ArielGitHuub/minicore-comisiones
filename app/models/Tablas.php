<?php
/** Lectura simple de las 3 tablas, para mostrarlas en pantalla. */
class Tablas {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function vendedores(): array {
        return $this->db->query("SELECT id, nombre FROM vendedores ORDER BY id")->fetchAll();
    }

    public function ventas(): array {
        return $this->db->query("SELECT v.id, ve.nombre AS vendedor, v.fecha, v.monto
            FROM ventas v JOIN vendedores ve ON ve.id = v.vendedor_id ORDER BY v.fecha, v.id")->fetchAll();
    }

    public function reglas(): array {
        return $this->db->query("SELECT id, monto_desde, monto_hasta, porcentaje FROM reglas ORDER BY monto_desde")->fetchAll();
    }
}
