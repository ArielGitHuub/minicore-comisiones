<?php
/**
 * Conexión a SQLite (PDO), creación de las 3 tablas y datos de ejemplo.
 * El archivo data.sqlite se crea solo la primera vez que se abre el sitio.
 */
class Database {
    private $pdo;

    public function connect(): PDO {
        if ($this->pdo === null) {
            $this->pdo = new PDO('sqlite:' . __DIR__ . '/../data.sqlite');
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->crearTablas();
            $this->sembrarDatos();
        }
        return $this->pdo;
    }

    private function crearTablas(): void {
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS vendedores (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nombre TEXT NOT NULL
        )");

        // Cada venta pertenece a un vendedor (relación 1 a muchos)
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS ventas (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            vendedor_id INTEGER NOT NULL REFERENCES vendedores(id),
            fecha TEXT NOT NULL,            -- formato AAAA-MM-DD
            monto REAL NOT NULL
        )");

        // Cada regla define un tramo de monto y su porcentaje: desde (incluido) hasta (excluido)
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS reglas (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            monto_desde REAL NOT NULL,
            monto_hasta REAL,               -- NULL = sin límite superior
            porcentaje REAL NOT NULL
        )");
    }

    private function sembrarDatos(): void {
        if ($this->pdo->query("SELECT COUNT(*) FROM vendedores")->fetchColumn() > 0) {
            return;
        }

        foreach (['Perico Pérez', 'Ana Morales', 'Luis Andrade', 'Carla Vera', 'Mateo Salazar'] as $nombre) {
            $this->pdo->prepare("INSERT INTO vendedores (nombre) VALUES (?)")->execute([$nombre]);
        }

        $reglas = [[0, 500, 3], [500, 1000, 5], [1000, 2000, 7], [2000, null, 10]];
        $insRegla = $this->pdo->prepare("INSERT INTO reglas (monto_desde, monto_hasta, porcentaje) VALUES (?, ?, ?)");
        foreach ($reglas as $r) {
            $insRegla->execute($r);
        }

        // [vendedor_id, fecha, monto]
        $ventas = [
            [1, '2026-06-05', 350], [1, '2026-06-18', 1200], [1, '2026-07-02', 800],
            [2, '2026-06-03', 2500], [2, '2026-06-10', 450], [2, '2026-06-27', 900],
            [3, '2026-05-28', 600], [3, '2026-06-02', 700], [3, '2026-06-12', 1500], [3, '2026-06-20', 300],
            [4, '2026-06-08', 1800], [4, '2026-06-15', 2200], [4, '2026-06-25', 150],
            [5, '2026-06-01', 500], [5, '2026-06-26', 1000], [5, '2026-07-05', 2100],
        ];
        $insVenta = $this->pdo->prepare("INSERT INTO ventas (vendedor_id, fecha, monto) VALUES (?, ?, ?)");
        foreach ($ventas as $v) {
            $insVenta->execute($v);
        }
    }
}
