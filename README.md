<h1 align="center">Mini-core MVC: comisiones de ventas por rango de fechas</h1>

<p align="center">
  Filtra las ventas por un rango de fechas y calcula la comisión de cada vendedor.<br>
  Hecho con el patrón <b>MVC</b> en <b>PHP nativo</b> y <b>SQLite</b> (PDO).
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/SQLite-PDO-07405E?style=for-the-badge&logo=sqlite&logoColor=white" alt="SQLite">
  <img src="https://img.shields.io/badge/Arquitectura-MVC-1e3a5f?style=for-the-badge" alt="MVC">
  <img src="https://img.shields.io/badge/Docker-Render-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker">
</p>

<p align="center">
  <a href="https://minicore-comisiones-a31m.onrender.com/"><b>▶ Ver el proyecto en línea</b></a>
</p>

![Pantalla principal del mini-core](docs/captura.png)

---

## Contenido

1. [Enlaces](#1-enlaces)
2. [De qué trata](#2-de-qué-trata)
3. [Las 3 tablas](#3-las-3-tablas)
4. [Cómo se calcula la comisión](#4-cómo-se-calcula-la-comisión)
5. [Cómo está organizado el MVC](#5-cómo-está-organizado-el-mvc)
6. [Validaciones y seguridad](#6-validaciones-y-seguridad)
7. [Cómo ejecutarlo](#7-cómo-ejecutarlo)
8. [Despliegue](#8-despliegue)
9. [Documentación y recursos](#9-documentación-y-recursos)
10. [Contacto](#10-contacto)

---

## 1. Enlaces

| | |
| --- | --- |
| **Video explicativo** | _pendiente: se agrega al terminar la grabación_ |
| **Repositorio** | <https://github.com/ArielGitHuub/minicore-comisiones> |
| **Proyecto desplegado** | <https://minicore-comisiones-a31m.onrender.com/> |

---

## 2. De qué trata

Ejercicio de **Ingeniería Web (UDLA)**: una solución MVC con tres tablas relacionadas, cuya función principal (el *mini-core*) es **filtrar las ventas por un rango de fechas y calcular la comisión de cada vendedor**.

Flujo de uso:

```text
Usuario elige fechas ──► Controlador las valida ──► Modelo consulta y calcula ──► Vista muestra el resultado
```

1. El usuario elige una **fecha de inicio** y una **fecha final**.
2. El sistema toma las **ventas** de ese rango.
3. A cada venta le aplica la **regla** que corresponde a su monto.
4. Suma las comisiones de cada **vendedor** y muestra los totales.

Los datos de ejemplo están cargados en la base (no hay login ni CRUD, porque el ejercicio se centra en el cálculo).

---

## 3. Las 3 tablas

```text
vendedores ──< ventas          reglas
 id            id               id
 nombre        vendedor_id      monto_desde
               fecha            monto_hasta
               monto            porcentaje
```

- **vendedores:** quiénes venden.
- **ventas:** cada venta pertenece a un vendedor (relación de uno a muchos).
- **reglas:** tramos de monto y el porcentaje de comisión de cada uno. El límite inferior se **incluye** y el superior **no**.

Reglas de ejemplo:

| Monto de la venta | Porcentaje |
| --- | ---: |
| $0 a menos de $500 | 3% |
| $500 a menos de $1,000 | 5% |
| $1,000 a menos de $2,000 | 7% |
| $2,000 o más | 10% |

---

## 4. Cómo se calcula la comisión

```text
comisión de una venta = monto × porcentaje de la regla que contiene ese monto / 100
comisión del vendedor = suma de las comisiones de sus ventas dentro del rango
```

La unión de las tablas está en `Comision::detalle()` ([app/models/Comision.php](app/models/Comision.php)):

```sql
SELECT v.fecha, ve.nombre, v.monto, r.porcentaje,
       ROUND(v.monto * r.porcentaje / 100, 2) AS comision
FROM ventas v
JOIN vendedores ve ON ve.id = v.vendedor_id
JOIN reglas r ON v.monto >= r.monto_desde AND (r.monto_hasta IS NULL OR v.monto < r.monto_hasta)
WHERE v.fecha BETWEEN :inicio AND :fin
```

Y `Comision::resumenPorVendedor()` suma esas comisiones por vendedor, incluyendo a quienes no vendieron en el rango (con $0).

### Ejemplo: del 2 al 26 de junio de 2026

| Vendedor | Ventas | Total vendido | Comisión |
| --- | ---: | ---: | ---: |
| Carla Vera | 3 | $4,150.00 | $350.50 |
| Ana Morales | 2 | $2,950.00 | $263.50 |
| Luis Andrade | 3 | $2,500.00 | $149.00 |
| Perico Pérez | 2 | $1,550.00 | $94.50 |
| Mateo Salazar | 1 | $1,000.00 | $70.00 |
| **Total** | **11** | **$12,150.00** | **$927.50** |

Detalle de Perico Pérez: una venta de $350 cae en el tramo del 3% (**$10.50**) y una de $1,200 en el del 7% (**$84.00**). Total: **$94.50**.

---

## 5. Cómo está organizado el MVC

```text
minicore_comisiones/
├── index.php                              # Front controller
├── config/database.php                    # Conexión PDO, creación de tablas y datos de ejemplo
├── app/
│   ├── controllers/ComisionController.php # Controlador
│   ├── models/Comision.php                # Modelo: filtro por fechas y cálculo
│   ├── models/Tablas.php                  # Modelo: lectura de las 3 tablas
│   └── views/comisiones.php               # Vista
├── assets/css/app.css                     # Estilos
├── docs/captura.png                       # Captura de la pantalla
└── Dockerfile                             # Imagen para publicar el sitio
```

| Capa | Archivo | Responsabilidad |
| --- | --- | --- |
| **Front controller** | `index.php` | Recibe toda petición, prepara la base y llama al controlador. |
| **Controlador** | `ComisionController.php` | Lee las fechas, las valida en el servidor y pide los datos al modelo. |
| **Modelo** | `Comision.php`, `Tablas.php` | Hablan con la base de datos y hacen el cálculo. |
| **Vista** | `comisiones.php` | Solo muestra los resultados; no tiene lógica de negocio. |

---

## 6. Validaciones y seguridad

- **Validación en el servidor:** las dos fechas deben existir (se comprueba con `checkdate`) y la inicial no puede ser posterior a la final.
- **Sentencias preparadas (PDO)** en todas las consultas con datos del usuario.
- **Escape de salida** con `htmlspecialchars` en la vista.

---

## 7. Cómo ejecutarlo

Requisitos: **PHP 8.1 o superior** con la extensión `pdo_sqlite` (viene activada por defecto).

```bash
git clone https://github.com/ArielGitHuub/minicore-comisiones.git
cd minicore-comisiones
php -S localhost:8000
```

Abre <http://localhost:8000>. La base `data.sqlite` se crea sola con los datos de ejemplo.

---

## 8. Despliegue

El repositorio incluye un `Dockerfile` (`php:8.3-apache`). Está publicado en [Render](https://render.com) con el plan gratuito:

*New → Web Service → conectar el repositorio → Runtime: Docker → Instance type: Free*.

> En el plan gratuito el servicio se duerme tras unos minutos sin visitas; la primera carga puede tardar. Los datos se regeneran solos al reiniciar.

---

## 9. Documentación y recursos

**Documentación oficial**

- Manual de PHP: <https://www.php.net/manual/es/>
- PDO (acceso a datos en PHP): <https://www.php.net/manual/es/book.pdo.php>
- SQLite: <https://www.sqlite.org/docs.html>
- Patrón MVC (MDN): <https://developer.mozilla.org/es/docs/Glossary/MVC>
- Imagen oficial de PHP en Docker: <https://hub.docker.com/_/php>

**Videos que sirvieron para aprender el MVC**

- _pendiente: pegar los enlaces de los videos_

---

## 10. Contacto

- ariel.tejada@udla.edu.ec

**Autor:** Ariel Tejada · Ingeniería de Software · Universidad de Las Américas
