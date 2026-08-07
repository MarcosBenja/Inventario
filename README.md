# Sistema de Control de Inventario

## Nombre del proyecto
Sistema Web de Control de Inventario para Pequeña Empresa

## Estudiante
Marcos Benjamin Morazan Rivas 

## Descripción general del sistema
Aplicación web desarrollada para administrar el inventario de una pequeña empresa. Permite gestionar categorías, productos y usuarios, así como registrar los movimientos de entrada y salida de existencias, manteniendo la información de stock actualizada en tiempo real. El sistema cuenta con dos roles de acceso: **Administrador** (control total del sistema) y **Operador** (consulta de información y registro de movimientos).

### Funcionalidades principales
- Inicio y cierre de sesión con contraseñas cifradas (`password_hash` / `password_verify`).
- Panel principal con indicadores en tiempo real: total de categorías, productos, productos activos/inactivos, agotados, existencia baja, entradas y salidas.
- Gestión de categorías (registrar, consultar, modificar, eliminar, cambiar estado, buscar).
- Gestión de productos (registrar, consultar, modificar, eliminar, buscar, filtrar por categoría/estado).
- Registro de entradas y salidas de inventario con actualización automática del stock.
- Validación de existencia disponible antes de registrar una salida.
- Historial de movimientos con filtros de búsqueda.
- Gestión de usuarios con roles Administrador y Operador.
- Control de acceso mediante sesiones en todas las páginas internas.

## Tecnologías utilizadas
- PHP
- MySQL
- HTML5
- Bootstrap
- XAMPP (Apache + MySQL)

## Instrucciones de instalación
1. Instalar [XAMPP](https://www.apachefriends.org/) e iniciar los servicios de **Apache** y **MySQL**.
2. Clonar este repositorio dentro de la carpeta `htdocs` de XAMPP:
   ```
   git clone [URL_DE_TU_REPOSITORIO]
   ```
3. Renombrar/mover la carpeta del proyecto a `htdocs/inventario` (o el nombre que corresponda).

## Pasos para importar la base de datos
1. Abrir `http://localhost/phpmyadmin` en el navegador.
2. Crear una nueva base de datos llamada `inventario_db`.
3. Seleccionar la base de datos creada y hacer clic en la pestaña **Importar**.
4. Elegir el archivo `inventario.sql` incluido en este repositorio y presionar **Continuar**.
5. Verificar en el archivo de configuración de conexión (`config/conexion.php`) que los datos coincidan con tu entorno local (host, usuario, contraseña, nombre de la base de datos). Por defecto, en una instalación estándar de XAMPP, el usuario es `root` sin contraseña.

## Ejecución del sistema
Con Apache y MySQL activos, abrir en el navegador:
```
http://localhost/inventario
```

## Credenciales de acceso

**Administrador**
- Usuario: `admin`
- Contraseña: `admin123`

**Operador**
- Usuario: `Operador`
- Contraseña: `opr123`
