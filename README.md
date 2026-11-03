# API Hielos del Maipo
 
## Descripción
 
En este proyecto desarrollé una API REST para gestionar solicitudes de pedidos de Hielos del Maipo.
 
La API permite crear, consultar, actualizar y eliminar solicitudes. La información se almacena en una base de datos MySQL.
 
## Tecnologías utilizadas
 
Para desarrollar el proyecto utilicé:
 
- PHP
- Laravel
- MySQL
- XAMPP
- Composer
- Visual Studio Code
- Thunder Client
- Git
 
## Instalación
 
Para ejecutar el proyecto se deben seguir estos pasos:
 
1. Clonar el repositorio:
 
```bash
git clone URL_DEL_REPOSITORIO
```
 
2. Entrar a la carpeta del proyecto:
 
```bash
cd hielos-del-maipo-api
```
 
3. Instalar las dependencias:
 
```bash
composer install
```
 
4. Copiar el archivo de configuración:
 
```powershell
Copy-Item .env.example .env
```
 
5. Generar la clave de Laravel:
 
```bash
php artisan key:generate
```
 
6. Crear en MySQL una base de datos llamada:
 
```text
hielos_del_maipo
```
 
7. Configurar la conexión con la base de datos en el archivo `.env`.
 
8. Ejecutar las migraciones:
 
```bash
php artisan migrate
```
 
9. Iniciar el servidor:
 
```bash
php artisan serve
```
 
## Endpoints
 
La URL base que utilicé para probar la API fue:
 
```text
http://127.0.0.1:8000/api
```
 
Los endpoints implementados son:
 
- `GET /solicitud-pedidos`: consultar todas las solicitudes.
- `GET /solicitud-pedidos/{id}`: consultar una solicitud específica.
- `POST /solicitud-pedidos`: crear una nueva solicitud.
- `PUT /solicitud-pedidos/{id}`: actualizar una solicitud.
- `DELETE /solicitud-pedidos/{id}`: eliminar una solicitud.
 
## Funcionalidades
 
En este proyecto implementé:
 
- CRUD completo de solicitudes.
- Validación de los datos recibidos.
- Respuestas en formato JSON.
- Persistencia de datos en MySQL.
- Paginación de cinco registros.
- Manejo de códigos de estado HTTP.
 
## Seguridad
 
Para proteger las credenciales, utilicé el archivo `.env`, el cual está excluido del repositorio mediante `.gitignore`.
 
También dejé disponible el archivo `.env.example` para mostrar la configuración necesaria sin exponer contraseñas ni información sensible.
 
## Dificultades encontradas
 
Durante el desarrollo tuve algunas dificultades con:
 
- La configuración inicial de Laravel y MySQL.
- La conexión con la base de datos.
- Los errores de validación.
- La implementación de la paginación.
- La protección de las credenciales.
 
Estas dificultades fueron solucionadas mediante pruebas, revisión de la configuración y corrección del código.
 
## Aspectos pendientes
 
Antes de implementar esta solución en un entorno real, considero necesario confirmar con Hielos del Maipo:
 
- Los datos reales que se deben registrar de los clientes.
- Los tipos y cantidades de productos.
- Los estados permitidos para los pedidos.
- Los usuarios y permisos del sistema.
- El proceso real de entrega de los pedidos.

## Uso de Inteligencia Artificial
 
Durante el desarrollo de este proyecto utilicé Microsoft Copilot como herramienta de apoyo para estudiar, comprender conceptos, organizar el trabajo, revisar instrucciones y detectar posibles errores.
 
También lo utilicé como orientación para elaborar la documentación. Sin embargo, revisé, ejecuté y comprobé personalmente el código, las configuraciones, las pruebas y los resultados obtenidos.
 
## Autor
 
**Hernán Lepilaf Yáñez**
 
Evaluación Sumativa Unidad 1 
Desarrollo Backend