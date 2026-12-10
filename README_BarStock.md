# BarStock

**Aplicación web de gestión de inventario para hostelería**, desarrollada con Laravel y PHP para centralizar productos, distribuidores, recuentos, existencias e informes.

> Proyecto personal de portfolio orientado a demostrar análisis de requisitos, desarrollo backend con Laravel, modelado relacional, control de acceso, reglas de negocio, pruebas y documentación técnica.

---

## Índice

- [Descripción](#descripción)
- [Problema que resuelve](#problema-que-resuelve)
- [Funcionalidades](#funcionalidades)
- [Tecnologías](#tecnologías)
- [Roles y permisos](#roles-y-permisos)
- [Reglas de negocio](#reglas-de-negocio)
- [Arquitectura y datos](#arquitectura-y-datos)
- [Requisitos](#requisitos)
- [Instalación](#instalación)
- [Ejecución](#ejecución)
- [Pruebas](#pruebas)
- [Seguridad](#seguridad)
- [Capturas](#capturas)
- [Estado del proyecto](#estado-del-proyecto)
- [Autor](#autor)

## Descripción

BarStock es una aplicación web diseñada para gestionar los inventarios periódicos de un establecimiento de hostelería. Permite mantener un catálogo de productos organizado por distribuidores y categorías, registrar recuentos, consultar inventarios anteriores, comparar existencias y generar informes.

El proyecto se ha desarrollado con Laravel 12, PHP 8.2 y MySQL, utilizando Blade para las vistas y herramientas habituales del ecosistema PHP y JavaScript.

## Problema que resuelve

Los recuentos de inventario gestionados mediante hojas de cálculo pueden resultar difíciles de mantener cuando crece el número de productos y se necesita consultar información de distintos periodos.

BarStock centraliza ese proceso en una aplicación web:

- Mantiene un catálogo único de productos.
- Organiza los productos por distribuidor y categoría.
- Permite realizar recuentos que pueden completarse en varias sesiones.
- Conserva los inventarios cerrados como histórico.
- Facilita la detección de existencias bajas.
- Permite comparar dos recuentos y exportar informes.

## Funcionalidades

### Catálogos

- Gestión de productos.
- Gestión de distribuidores.
- Gestión de categorías.
- Asociación de cada producto con un distribuidor y una categoría.
- Unidades de medida: kg, g, L, ml y unidades.
- Configuración de stock mínimo.
- Control de productos duplicados dentro de un mismo distribuidor.

### Inventarios

- Creación y edición de inventarios.
- Estados de inventario abierto y cerrado.
- Registro de cantidades y observaciones por producto.
- Recuentos organizados por distribuidor.
- Histórico de inventarios.
- Comparativas entre inventarios.
- Plantillas reutilizables para agilizar nuevos recuentos.

### Existencias y alertas

- Cálculo de existencias a partir del último inventario cerrado que contiene cada producto.
- Alertas de productos sin existencias o por debajo del stock mínimo.
- Indicadores visuales para distinguir niveles de stock.
- Separación entre cantidades confirmadas y cantidades editadas en un inventario abierto.

### Informes

- Exportación de inventarios a Excel y PDF.
- Exportación de comparativas a Excel y PDF.
- Exportación de alertas a Excel y PDF.
- Aplicación de permisos a las descargas.

### Usuarios e interfaz

- Autenticación de usuarios.
- Roles de administrador y empleado.
- Permisos individuales por sección.
- Dashboard con estadísticas.
- Navegación compartida.
- Paginación de los listados principales.

## Tecnologías

| Tecnología | Uso |
|---|---|
| PHP 8.2 | Lenguaje backend |
| Laravel 12 | Framework de aplicación |
| MySQL | Base de datos principal |
| Blade | Plantillas de interfaz |
| JavaScript | Interactividad frontend |
| CSS | Presentación y estilos |
| Composer | Dependencias PHP |
| Node.js / npm | Dependencias y compilación frontend |
| PHPUnit | Pruebas automatizadas |
| Git / GitHub | Control de versiones y alojamiento del código |

Las dependencias concretas del proyecto se encuentran declaradas en `composer.json` y `package.json`.

## Roles y permisos

BarStock dispone de dos roles principales:

- **Administrador:** puede acceder a la gestión de usuarios y administrar roles y permisos.
- **Empleado:** puede utilizar las secciones para las que tenga permisos, sin acceso a la administración de usuarios.

La autorización se comprueba en el servidor. La interfaz puede ocultar opciones no permitidas, pero la seguridad no depende únicamente de esa presentación: las rutas y acciones también están protegidas.

## Reglas de negocio

- Cada producto pertenece a un distribuidor.
- El nombre de un producto debe ser único dentro de su distribuidor.
- Las categorías son independientes de los distribuidores.
- Las cantidades no pueden ser negativas.
- Los productos medidos en unidades utilizan cantidades enteras.
- Las unidades de medida admiten decimales cuando corresponde.
- Un inventario abierto no se considera un recuento cerrado.
- Las alertas de existencias se basan en el último inventario cerrado que contiene el producto.
- Las comparativas muestran variaciones entre recuentos; no representan necesariamente el consumo real.
- No deben interpretarse como equivalentes cantidades expresadas en unidades de medida diferentes.

## Arquitectura y datos

La aplicación sigue la estructura MVC habitual de Laravel:

- **Modelos:** representan las entidades y relaciones de la aplicación.
- **Controladores:** reciben las peticiones, validan datos y coordinan las operaciones.
- **Vistas Blade:** presentan formularios, listados, paneles e informes.
- **Servicios:** agrupan lógica reutilizable, como el cálculo y preparación de datos de existencias e informes.
- **Migraciones:** versionan la estructura de la base de datos.

Entre las entidades principales se encuentran:

| Entidad | Responsabilidad |
|---|---|
| `users` | Usuarios, roles y permisos |
| `distribuidores` | Distribuidores de productos |
| `categorias` | Clasificación de productos |
| `productos` | Catálogo y unidades de medida |
| `inventarios` | Cabecera y estado de cada recuento |
| `detalles_inventario` | Cantidades registradas por producto e inventario |
| Plantillas de inventario | Selecciones reutilizables de productos |

Las relaciones y restricciones se definen mediante modelos y migraciones de Laravel. La base de datos utiliza claves foráneas y restricciones de unicidad para proteger la integridad de la información.

## Requisitos

Para ejecutar el proyecto en local se necesita:

- PHP 8.2 o compatible con las restricciones de `composer.json`.
- Composer.
- MySQL.
- Node.js y npm.
- Extensiones PHP requeridas por Laravel y por las dependencias del proyecto.

En Windows se puede utilizar XAMPP para disponer de PHP y MySQL en local.

## Instalación

Los siguientes pasos describen una instalación local estándar. Comprueba los requisitos y la configuración de tu entorno antes de ejecutar migraciones.

### 1. Clonar el repositorio

```bash
git clone https://github.com/alvaro12dev/BarStock.git
cd BarStock
```

### 2. Instalar dependencias PHP

```bash
composer install
```

### 3. Crear el archivo de entorno

En Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

En Linux o macOS:

```bash
cp .env.example .env
```

### 4. Configurar la conexión MySQL

Crea una base de datos local para el proyecto y configura en `.env` los valores correspondientes a tu entorno:

```dotenv
APP_NAME=BarStock
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=barstock
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

Los valores anteriores son ejemplos de configuración local. Utiliza tus propias credenciales y no las publiques.

### 5. Generar la clave de aplicación

```bash
php artisan key:generate
```

### 6. Ejecutar las migraciones

Asegúrate de que la conexión apunta a una base de datos vacía creada para esta instalación y ejecuta:

```bash
php artisan migrate
```

No ejecutes comandos que eliminen o reconstruyan bases de datos que contengan información que quieras conservar.

### 7. Instalar dependencias frontend

```bash
npm install
```

### 8. Compilar recursos

```bash
npm run build
```

### 9. Iniciar el servidor local

```bash
php artisan serve
```

Abre la dirección indicada por Laravel, normalmente:

```text
http://127.0.0.1:8000
```

> **Cuenta de administrador:** configura el acceso administrativo mediante un procedimiento seguro y específico del entorno. No se incluyen credenciales predeterminadas en este repositorio.

## Pruebas

La suite automatizada del proyecto se ha ejecutado utilizando SQLite temporal. El último resultado registrado durante el desarrollo fue:

- **70 pruebas superadas**
- **441 aserciones**

Para ejecutar las pruebas habituales:

```bash
php artisan test
```

El proyecto también dispone de un perfil separado para preparar pruebas de integración con MySQL:

- `phpunit.mysql.xml`
- `tests/bootstrap.mysql.php`

Ese perfil está diseñado para utilizar una base aislada llamada `barstock_test` y verificar el nombre efectivo de la base antes de aplicar migraciones.

**Importante:** la validación de integración con MySQL está pendiente de ejecución y confirmación. Los resultados de SQLite no deben interpretarse como una certificación de compatibilidad completa con MySQL.

## Seguridad

Se han incorporado medidas como:

- Autenticación de usuarios.
- Autorización por roles y permisos.
- Denegación por defecto cuando un empleado no tiene permisos definidos.
- Validación de datos en el servidor.
- Restricciones de integridad en la base de datos.
- Protección de rutas y acciones según permisos.
- Uso de transacciones en operaciones de plantillas que requieren guardar varios cambios de forma conjunta.

### Protección de credenciales

- No subas el archivo `.env`.
- No publiques contraseñas, tokens ni claves privadas.
- No utilices datos reales de establecimientos en capturas o demostraciones públicas.
- Mantén las credenciales de pruebas separadas de las de desarrollo o producción.

## Capturas

Añade aquí capturas reales de la aplicación cuando estén preparadas. Se recomienda incluir:

1. Login.
2. Dashboard.
3. Listado de productos.
4. Gestión de distribuidores y categorías.
5. Creación y recuento de inventarios.
6. Histórico y comparativas.
7. Alertas de existencias.
8. Exportaciones e informes.
9. Gestión de usuarios y permisos.

No se incluyen imágenes ficticias. Antes de publicar capturas, oculta nombres, correos, cantidades y cualquier dato privado o real del establecimiento.

## Estado del proyecto

BarStock cuenta con los módulos funcionales principales descritos en este documento. El trabajo de cierre de la versión 1.0 se centra en:

- Completar y documentar las pruebas de integración con MySQL.
- Revisar los aspectos finales de seguridad y rendimiento.
- Comprobar la interfaz en escritorio, tablet y móvil.
- Incorporar capturas reales y completar la documentación de instalación.

Las funcionalidades futuras se valorarán según necesidades reales, manteniendo el alcance de BarStock como aplicación de gestión de inventario.

## Autor

**Álvaro Ferrer Llopis**

- GitHub: [@alvaro12dev](https://github.com/alvaro12dev)
- Repositorio: [BarStock](https://github.com/alvaro12dev/BarStock)

---

*BarStock es un proyecto personal de portfolio desarrollado con fines formativos y demostrativos.*
