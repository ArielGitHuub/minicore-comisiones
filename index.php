<?php
/**
 * Front controller: toda petición entra por aquí, se prepara la base de datos
 * y se entrega el control al controlador.
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/models/Comision.php';
require_once __DIR__ . '/app/models/Tablas.php';
require_once __DIR__ . '/app/controllers/ComisionController.php';

$db = (new Database())->connect();
(new ComisionController($db))->index();
