# Mini-core MVC: comisiones de ventas por rango de fechas

Proyecto de **Ingeniería Web (UDLA)**. Es un mini-core hecho con el patrón **MVC** en **PHP nativo y SQLite (PDO)**. Muestra cómo estructurar y programar una solución MVC desde cero y cómo **filtrar ventas por un rango de fechas y calcular la comisión de cada vendedor**.

## Enlaces

| | |
| --- | --- |
| **Video explicativo** | _pendiente: pegar el enlace de YouTube o Loom_ |
| **Repositorio (código)** | <https://github.com/ArielGitHuub/minicore-comisiones> |
| **Proyecto desplegado** | _pendiente: pegar la URL del sitio publicado_ |

## Qué hace

1. El usuario elige una **fecha de inicio** y una **fecha final**.
2. El sistema toma las **ventas** de ese rango.
3. A cada venta le aplica la **regla** que le corresponde según su monto.
4. Suma las comisiones de cada **vendedor** y muestra los totales.

Ejemplo con los datos de prueba, del 2 al 26 de junio de 2026:

| Vendedor | Ventas | Total vendido | Comisión |
| --- | ---: | ---: | ---: |
| Carla Vera | 3 | $4,150.00 | $350.50 |
| Ana Morales | 2 | $2,950.00 | $263.50 |
| Luis Andrade | 3 | $2,500.00 | $149.00 |
| Perico Pérez | 2 | $1,550.00 | $94.50 |
| Mateo Salazar | 1 | $1,000.00 | $70.00 |
| **Total** | **11** | **$12,150.00** | **$927.50** |

## Las 3 tablas

```text
vendedores (id, nombre)
ventas     (id, vendedor_id → vendedores.id, fecha, monto)
reglas     (id, monto_desde, monto_hasta, porcentaje)
```

Reglas de ejemplo (el límite inferior se incluye y el superior no):

| Monto de la venta | Porcentaje |
| --- | ---: |
| $0 a menos de $500 | 3% |
| $500 a menos de $1,000 | 5% |
| $1,000 a menos de $2,000 | 7% |
| $2,000 o más | 10% |

## Cómo se calcula

```text
comisión de una venta   = monto × porcentaje de la regla cuyo tramo contiene ese monto / 100
comisión del vendedor   = suma de las comisiones de sus ventas dentro del rango
```

Ejemplo: una venta de $1,200 cae en el tramo del 7%, así que su comisión es 1,200 × 7 / 100 = **$84.00**.

La unión de tablas está en `Comision::detalle()`:

```sql
SELECT v.fecha, ve.nombre, v.monto, r.porcentaje, ROUND(v.monto * r.porcentaje / 100, 2) AS comision
FROM ventas v
JOIN vendedores ve ON ve.id = v.vendedor_id
JOIN reglas r ON v.monto >= r.monto_desde AND (r.monto_hasta IS NULL OR v.monto < r.monto_hasta)
WHERE v.fecha BETWEEN :inicio AND :fin
```

## Estructura MVC

```text
minicore_comisiones/
├── index.php                              # Front controller: prepara la base y llama al controlador
├── config/database.php                    # Conexión PDO, creación de las 3 tablas y datos de prueba
├── app/
│   ├── controllers/ComisionController.php # Recibe el rango, lo valida en el servidor y pide los cálculos
│   ├── models/Comision.php                # Filtra por fechas y calcula las comisiones (consultas SQL)
│   ├── models/Tablas.php                  # Lee las 3 tablas para mostrarlas
│   └── views/comisiones.php               # Formulario, resumen y detalle (solo HTML)
├── assets/css/app.css                     # Estilos
└── Dockerfile                             # Imagen para publicar el sitio
```

- **Modelo:** habla con la base de datos y hace los cálculos.
- **Vista:** muestra los resultados; no tiene lógica de negocio.
- **Controlador:** recibe las fechas, valida que sean correctas y conecta el modelo con la vista.

**Validación:** el servidor comprueba que las dos fechas existan y que la inicial no sea posterior a la final. Las consultas usan sentencias preparadas y la salida se escapa con `htmlspecialchars`.

## Cómo ejecutarlo

Requisitos: **PHP 8.1 o superior** con la extensión `pdo_sqlite` (viene activada por defecto).

```bash
git clone <enlace-del-repositorio>
cd minicore_comisiones
php -S localhost:8000
```

Abre <http://localhost:8000>. La base `data.sqlite` se crea sola con los datos de prueba.

## Despliegue

El repositorio incluye un `Dockerfile` (`php:8.3-apache`). En [Render](https://render.com): *New → Web Service → conectar el repositorio → Runtime: Docker → Instance type: Free*.

## Documentación del MVC y de las tecnologías

- Manual de PHP: <https://www.php.net/manual/es/>
- PDO (acceso a datos en PHP): <https://www.php.net/manual/es/book.pdo.php>
- SQLite: <https://www.sqlite.org/docs.html>
- Patrón MVC (MDN): <https://developer.mozilla.org/es/docs/Glossary/MVC>
- Imagen oficial de PHP en Docker: <https://hub.docker.com/_/php>

Videos que sirvieron para aprender el MVC investigado:

- _pendiente: pegar los enlaces de los videos_

## Contacto

- _pendiente: correo institucional (alumno.apellido@udla.edu.ec)_
- _pendiente: correo personal_

**Autor:** Ariel Tejada · Ingeniería de Software · Universidad de Las Américas
