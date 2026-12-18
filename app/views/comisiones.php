<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function d($v): string { return '$' . number_format((float)$v, 2); }
?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comisiones por rango de fechas</title>
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body>
<header class="top">
    <div class="wrap">
        <h1>Comisiones de ventas</h1>
        <p>Mini-core MVC en PHP y SQLite: filtra las ventas por rango de fechas y calcula la comisión de cada vendedor.</p>
    </div>
</header>

<main class="wrap">
    <section class="card">
        <h2>1. Elige el rango de fechas</h2>
        <form method="GET" action="index.php" class="filtro">
            <label>Fecha de inicio <input type="date" name="inicio" value="<?= e($inicio) ?>"></label>
            <label>Fecha final <input type="date" name="fin" value="<?= e($fin) ?>"></label>
            <button type="submit">Calcular comisiones</button>
        </form>
        <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
    </section>

    <?php if (!$error): ?>
    <section class="kpis">
        <div class="kpi"><span>Ventas en el rango</span><b><?= count($detalle) ?></b></div>
        <div class="kpi"><span>Total vendido</span><b><?= d($totalVendido) ?></b></div>
        <div class="kpi destacado"><span>Total de comisiones</span><b><?= d($totalComision) ?></b></div>
    </section>

    <section class="card">
        <h2>2. Comisión por vendedor</h2>
        <p class="nota">Del <?= e($inicio) ?> al <?= e($fin) ?>. La comisión del vendedor es la suma de las comisiones de sus ventas.</p>
        <div class="tabla"><table>
            <thead><tr><th>Vendedor</th><th class="num">Ventas</th><th class="num">Total vendido</th><th class="num">Comisión</th></tr></thead>
            <tbody>
            <?php foreach ($resumen as $r): ?>
                <tr><td><?= e($r['vendedor']) ?></td><td class="num"><?= (int)$r['ventas'] ?></td>
                    <td class="num"><?= d($r['total_vendido']) ?></td><td class="num"><b><?= d($r['comision']) ?></b></td></tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot><tr><td>Total</td><td class="num"><?= count($detalle) ?></td><td class="num"><?= d($totalVendido) ?></td><td class="num"><?= d($totalComision) ?></td></tr></tfoot>
        </table></div>
    </section>

    <section class="card">
        <h2>3. Detalle de cada venta</h2>
        <p class="nota">Se muestra el porcentaje de la regla que le tocó a cada monto.</p>
        <div class="tabla"><table>
            <thead><tr><th>Fecha</th><th>Vendedor</th><th class="num">Monto</th><th class="num">% aplicado</th><th class="num">Comisión</th></tr></thead>
            <tbody>
            <?php foreach ($detalle as $x): ?>
                <tr><td><?= e($x['fecha']) ?></td><td><?= e($x['vendedor']) ?></td><td class="num"><?= d($x['monto']) ?></td>
                    <td class="num"><?= e($x['porcentaje']) ?>%</td><td class="num"><?= d($x['comision']) ?></td></tr>
            <?php endforeach; ?>
            <?php if (!$detalle): ?><tr><td colspan="5">No hay ventas en este rango.</td></tr><?php endif; ?>
            </tbody>
        </table></div>
    </section>
    <?php endif; ?>

    <section class="card">
        <h2>Las 3 tablas de la base de datos</h2>
        <div class="tres">
            <div>
                <h3>vendedores</h3>
                <div class="tabla"><table>
                    <thead><tr><th>id</th><th>nombre</th></tr></thead>
                    <tbody><?php foreach ($vendedores as $v): ?><tr><td><?= (int)$v['id'] ?></td><td><?= e($v['nombre']) ?></td></tr><?php endforeach; ?></tbody>
                </table></div>
            </div>
            <div>
                <h3>reglas</h3>
                <div class="tabla"><table>
                    <thead><tr><th>desde</th><th>hasta</th><th>%</th></tr></thead>
                    <tbody><?php foreach ($reglas as $r): ?>
                        <tr><td><?= d($r['monto_desde']) ?></td><td><?= $r['monto_hasta'] === null ? 'sin límite' : d($r['monto_hasta']) ?></td><td><?= e($r['porcentaje']) ?>%</td></tr>
                    <?php endforeach; ?></tbody>
                </table></div>
                <p class="nota">Desde se incluye; hasta no.</p>
            </div>
        </div>
        <h3>ventas</h3>
        <div class="tabla"><table>
            <thead><tr><th>id</th><th>vendedor</th><th>fecha</th><th class="num">monto</th></tr></thead>
            <tbody><?php foreach ($ventas as $v): ?>
                <tr><td><?= (int)$v['id'] ?></td><td><?= e($v['vendedor']) ?></td><td><?= e($v['fecha']) ?></td><td class="num"><?= d($v['monto']) ?></td></tr>
            <?php endforeach; ?></tbody>
        </table></div>
    </section>
</main>

<footer class="pie">Ingeniería Web · UDLA · Mini-core MVC</footer>
</body>
</html>
