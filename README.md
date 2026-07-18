# Reto Técnico – Sistema de Gestión Hospitalaria (Symfony 1.4)

Aplicación web desarrollada en **Symfony 1.4 + Doctrine 1** para la gestión de citas médicas de un hospital. El sistema administra pacientes, doctores, salas y citas, e incluye autenticación de usuarios y una vista adicional conectada a una API pública.

## Descripción general

El proyecto simula el módulo de agendamiento de un hospital: se registran **pacientes** y **doctores**, se asignan **salas** (cada una con sus máquinas/equipos) y se crean **citas** que relacionan paciente, doctor y sala en una fecha y hora determinadas. Adicionalmente, el módulo de **Máquinas** permite consultar en tiempo real un dataset público (datos.gov.co) y guardar en la base de datos local los registros que el usuario elija.

## Stack técnico

- **Framework:** Symfony 1.4
- **ORM:** Doctrine 1
- **Base de datos:** MySQL
- **Autenticación:** sfDoctrineGuardPlugin (sfGuard)
- **Frontend:** Bootstrap 5 + Bootstrap Icons
- **Tablas dinámicas:** jQuery DataTables (paginación y búsqueda)
- **Generación de PDF:** Twig 1.34 + Dompdf, gestionados vía Composer
- **Gestión de dependencias PHP:** Composer

## Estructura de módulos (CRUDs)

| Módulo | Entidad | Operaciones |
|---|---|---|
| `paciente` | `Paciente` | Crear, listar, ver, editar, eliminar |
| `doctor` | `Doctor` | Crear, listar (con filtro por especialidad), ver, editar, eliminar |
| `salas` | `Sala` | Crear, listar, ver, editar, eliminar |
| `cita` | `Cita` | Crear, listar, ver, editar, eliminar, **generar PDF** de la cita |
| `maquinas` | `Maquina` | Listar registros guardados, consultar API externa, guardar y eliminar |

### Modelo de datos y relaciones

El esquema (`config/doctrine/schema.yml`) define las siguientes relaciones:

- **Cita** pertenece a **Paciente**, **Doctor** y **Sala** (relaciones `one` desde `Cita`, `many` desde cada entidad relacionada).
- **Sala** y **Maquina** se relacionan a través de la tabla intermedia **SalaMaquina** (muchos a muchos).

Esto permite que una cita quede correctamente vinculada al paciente, al doctor y a la sala donde se atiende, y que una sala pueda tener asociadas varias máquinas/equipos.

## Autenticación (sfGuard)

- Se instaló y configuró **sfDoctrineGuardPlugin** para el manejo de usuarios.
- Rutas propias para `login` y `logout` (`default/login`, `default/logout`), además de las rutas nativas del plugin (`sf_guard_signin`, `sf_guard_signout`).
- Todos los módulos del sistema están protegidos (`security.yml` con `is_secure: on` por defecto); únicamente `login` y `logout` quedan públicas. La creación de usuarios no está expuesta como vista pública: el primer usuario administrador se crea ejecutando el script `createUser.php` desde consola (`php createUser.php`), que registra un `sfGuardUser` con permisos de acceso.
- El script `createUser.php` crea un usuario de prueba (`admin` / `admin`) únicamente para fines de evaluación local; en un entorno real esta contraseña debería cambiarse o generarse de forma segura.
- Se agregó una vista de **creación de usuarios** (`default/crearUsuario`) para registrar nuevos accesos desde la propia interfaz, sin depender de la consola de Symfony.

## Vista de consulta de API externa

El módulo **Máquinas** consume la API pública de datos abiertos del gobierno colombiano (`https://www.datos.gov.co/resource/y4qt-w6tk.json`):

- **Listado + búsqueda:** el usuario ingresa un término y la acción `index` construye una consulta SoQL (`$where`) contra la API, trayendo hasta 50 resultados.
- **Detalle de un ítem:** la acción `show` consulta un registro puntual por su `expediente`.
- Desde el listado de resultados de la API, el usuario puede **guardar** un registro como `Maquina` en la base de datos local (acción `guardar`), quedando disponible en el listado interno con su propio CRUD (ver / eliminar).

## DataTables (paginación y búsqueda)

La tabla de resultados de la API externa (`maquinas/index`) se inicializa con **jQuery DataTables**, configurada en español (etiquetas de "Filtrar", "Anterior/Siguiente", conteo de registros) y con la columna de acciones no ordenable.

## Puntos adicionales implementados

- **Twig:** usado para renderizar la plantilla del PDF de la cita (`cita/print`), integrado junto con Dompdf vía Composer.
- **Bootstrap 5:** usado en todo el layout (`layout.php`), navbar, formularios, tablas y botones.
- **Varios formularios en una sola vista:** en `maquinas/index` conviven en la misma pantalla el listado local, el buscador contra la API y el formulario de guardado rápido de cada resultado.
- **Filtros adicionales:** listado de doctores filtrable por especialidad (`doctor/index`).
- **Mejoras de UX:** confirmaciones antes de eliminar, mensajes flash de éxito/error, badges e iconos de Bootstrap Icons, generación de PDF descargable de la cita.
- **Organización del código:** separación estándar de Symfony por módulo (`actions` / `templates`), formularios Doctrine autogenerados y extendidos por clase (`Base*Form` → `*Form`), capa de filtros en `lib/filter`.

## Requisitos para ejecutar el proyecto

- PHP 5.6.40 (compatible con Symfony 1.4) con extensión `mysqli`/`pdo_mysql`.
- MySQL.
- Composer (para Twig y Dompdf).
- Symfony 1.4 (incluido en `symfony/` dentro del proyecto).

## Puesta en marcha

```bash
# 1. Instalar dependencias de Composer (Twig, Dompdf)
composer install

# 2. Configurar la conexión a base de datos
# Editar config/databases.yml con las credenciales locales

# 3. Crear la base de datos y las tablas
php symfony doctrine:build --all --no-confirmation
# o bien importar el script SQL incluido:
# mysql -u usuario -p nombre_bd < data/sql/schema.sql
# también puedes importar prueba.sql (incluye estructura y datos de ejemplo)

# 4. Cargar el plugin sfGuard y crear un usuario administrador
php symfony guard:create-user admin admin123
# o
php createUser.php
# 5. Limpiar caché y levantar el servidor
php symfony cc
php -S localhost:8000 -t web
```

Luego acceder a `http://localhost:8000/frontend_dev.php` (entorno de desarrollo) o configurar un vhost apuntando a `web/`.

## Estructura relevante del proyecto

```
apps/frontend/modules/
├── paciente/     # CRUD Paciente
├── doctor/       # CRUD Doctor (+ filtro por especialidad)
├── salas/        # CRUD Sala
├── cita/         # CRUD Cita (+ generación de PDF con Twig/Dompdf)
├── maquinas/     # CRUD Maquina + consulta a API pública + DataTables
└── default/      # Login, logout, creación de usuarios (sfGuard)

config/doctrine/schema.yml   # Modelo de datos y relaciones
data/sql/schema.sql          # Script SQL equivalente
lib/form/doctrine/           # Formularios Doctrine por entidad
plugins/sfDoctrineGuardPlugin/ # Plugin de autenticación
vendor/                      # Twig y Dompdf (Composer)
```

