<?php
/** Controlador: recibe el rango de fechas, lo valida en el servidor y pide los cálculos al modelo. */
class ComisionController {
    private const INICIO_POR_DEFECTO = '2026-06-02';
    private const FIN_POR_DEFECTO = '2026-06-26';

    private $comision;
    private $tablas;

    public function __construct(PDO $db) {
        $this->comision = new Comision($db);
        $this->tablas = new Tablas($db);
    }

    private function fechaValida(string $f): bool {
        return preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $f, $m) && checkdate((int)$m[2], (int)$m[3], (int)$m[1]);
    }

    public function index(): void {
        $inicio = trim($_GET['inicio'] ?? self::INICIO_POR_DEFECTO);
        $fin = trim($_GET['fin'] ?? self::FIN_POR_DEFECTO);

        // Validación en el servidor (no se confía en el campo de fecha del navegador)
        $error = null;
        if (!$this->fechaValida($inicio) || !$this->fechaValida($fin)) {
            $error = 'Escribe dos fechas válidas.';
        } elseif ($inicio > $fin) {
            $error = 'La fecha de inicio no puede ser posterior a la fecha final.';
        }

        $detalle = $resumen = [];
        if (!$error) {
            $detalle = $this->comision->detalle($inicio, $fin);
            $resumen = $this->comision->resumenPorVendedor($inicio, $fin);
        }

        $totalVendido = array_sum(array_column($resumen, 'total_vendido'));
        $totalComision = array_sum(array_column($resumen, 'comision'));

        $vendedores = $this->tablas->vendedores();
        $ventas = $this->tablas->ventas();
        $reglas = $this->tablas->reglas();

        require __DIR__ . '/../views/comisiones.php';
    }
}
