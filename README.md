# Sistema de Gestión de Entregas - Hielos del Maipo

## Descripción

En este proyecto desarrollé una API RESTful como parte de la Evaluación Sumativa Unidad 3 de Desarrollo Backend.

La solución permite gestionar solicitudes de pedido y programaciones de entrega para el caso Hielos del Maipo. Además, incorporé un sistema de historial de modificaciones que registra automáticamente las reprogramaciones realizadas sobre las entregas.

El objetivo fue evolucionar la API desarrollada en unidades anteriores, reutilizando la base de datos, el framework Laravel y la arquitectura existente.

---

## Tecnologías utilizadas

Durante el desarrollo utilicé las siguientes tecnologías:

- PHP 8.3
- Laravel 13
- MySQL
- XAMPP
- Composer
- Visual Studio Code
- Thunder Client
- Git
- GitHub

---

## Requisitos

Para ejecutar el proyecto se requiere:

- PHP 8.3 o superior
- Composer
- MySQL
- XAMPP
- Navegador web
- Visual Studio Code (opcional)

---

## Instalación

### 1. Clonar el repositorio

```bash
git clone URL_DEL_REPOSITORIO
```

### 2. Ingresar al proyecto

```bash
cd hielos-del-maipo-api
```

### 3. Instalar dependencias

```bash
composer install
```

### 4. Configurar variables de entorno

Crear o configurar el archivo `.env` con los datos de conexión a MySQL.

### 5. Ejecutar migraciones

```bash
php artisan migrate
```

### 6. Iniciar servidor

```bash
php artisan serve
```

---

## Base de datos

La base de datos utilizada es:

```text
hielos_del_maipo
```

Las entidades principales implementadas son:

### SolicitudPedido

Permite registrar solicitudes de clientes.

Campos principales:

- cliente
- cantidad
- fecha_requerida
- estado
- observaciones

### ProgramacionEntrega

Permite gestionar las entregas asociadas a una solicitud.

Campos principales:

- solicitud_pedido_id
- fecha_entrega
- franja_horaria
- estado
- observacion

### HistorialProgramacion

Permite registrar los cambios realizados a una programación de entrega.

Campos principales:

- programacion_entrega_id
- fecha_anterior
- fecha_nueva
- franja_anterior
- franja_nueva
- motivo
- fecha_modificacion

---

## Funcionalidades implementadas

Durante esta evaluación implementé:

- CRUD completo para SolicitudPedido.
- CRUD completo para ProgramacionEntrega.
- Persistencia de datos mediante MySQL.
- Relaciones entre entidades utilizando Eloquent ORM.
- Validaciones de datos en solicitudes HTTP.
- Registro automático de historial de reprogramaciones.
- Transacciones mediante DB::transaction().
- Paginación de resultados.
- Respuestas JSON para comunicación RESTful.
- Manejo de errores y validación de registros inexistentes.

---

## Endpoints principales

### Solicitudes de Pedido

```http
GET /api/solicitudes-pedidos
POST /api/solicitudes-pedidos
GET /api/solicitudes-pedidos/{id}
PUT /api/solicitudes-pedidos/{id}
DELETE /api/solicitudes-pedidos/{id}
```

### Programaciones de Entrega

```http
GET /api/programaciones-entrega
POST /api/programaciones-entrega
GET /api/programaciones-entrega/{id}
PUT /api/programaciones-entrega/{id}
DELETE /api/programaciones-entrega/{id}
```

---

## Evidencias desarrolladas

Durante el desarrollo generé evidencia de:

- Creación de modelos.
- Creación de migraciones.
- Relaciones Eloquent.
- Ejecución de migraciones.
- Creación de registros.
- Consulta de registros.
- Actualización de registros.
- Eliminación de registros.
- Pruebas de errores.
- Historial automático de reprogramaciones.
- Optimización mediante paginación.

---

## Problemas encontrados y soluciones

### Problema 1

Inicialmente Laravel no lograba conectarse a MySQL.

### Solución

Inicié correctamente el servicio MySQL desde XAMPP y validé la configuración del archivo `.env`.

### Problema 2

Se produjo un error 404 al intentar actualizar una programación.

### Solución

Verifiqué los identificadores existentes y corregí la URL utilizando el ID correcto retornado por la API.

### Problema 3

Las migraciones generaban errores debido a una estructura incompleta.

### Solución

Reestructuré las clases de migración utilizando el formato correcto de Laravel y ejecuté nuevamente las migraciones.

---

## Mejoras futuras

Entre las mejoras que podrían incorporarse en versiones posteriores se encuentran:

- Implementar Swagger/OpenAPI completo.
- Incorporar autenticación con Laravel Sanctum.
- Agregar filtros por fecha y estado.
- Implementar reportes de entregas.
- Incorporar dashboard administrativo.
- Implementar notificaciones automáticas para cambios de programación.

---

## Autor

Desarrollado por:

**Hernán Lepilaf**

Evaluación Sumativa Unidad 3  
Asignatura: Desarrollo Backend  
Instituto San Sebastián

Año 2026