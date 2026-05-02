# Sistema_tutorias

Sistema web de tutorías desarrollado con arquitectura MVC para la gestión de alumnos, tutores, coordinadores, maestros y usuarios.

## Descripción

Este proyecto implementa un sistema de tutorías escolar donde se pueden registrar alumnos, generar canalizaciones, visualizar estadísticas y trabajar con permisos de usuario. Cuenta con un controlador frontal (`index.php`) que gestiona la carga dinámica de módulos y acciones mediante parámetros `m` y `a`.

## Tecnologías

- PHP
- MySQL / MariaDB
- HTML, CSS, JavaScript
- Chart.js (para gráficas)
- DOMPDF (para generación de PDF)
- Composer (para dependencias de desarrollo)

## Requisitos

- Servidor local con PHP y MySQL
- Composer instalado
- Base de datos configurada en `config/conexiondb.php`

## Instalación

1. Clona el repositorio en tu servidor local.
2. Instala dependencias de Composer (opcional):
   ```bash
   composer install
   ```
3. Ajusta los datos de conexión en `config/conexiondb.php`.
4. Importa la base de datos de la aplicación en MySQL.
5. Accede al proyecto mediante `http://localhost/<carpeta>`.

## Estructura principal

- `index.php`: Punto de entrada y front controller.
- `config/conexiondb.php`: Configuración de la conexión a la base de datos.
- `controllers/`: Controladores del sistema.
- `models/`: Modelos que gestionan la lógica de datos.
- `views/`: Vistas para cada módulo y usuario.
- `public/assets/`: Recursos públicos (CSS, JS, imágenes).
- `export_excel.php`, `export_pdf.php`: Generación de exportaciones.
- `vendor/`: Dependencias instaladas por Composer.

## Arquitectura MVC

El sistema usa un patrón MVC básico:

- `controllers/*-controller.php` recibe solicitudes y decide qué vista o resultado retornar.
- `models/*-model.php` ejecuta consultas SQL y devuelve datos al controlador.
- `views/` muestra la interfaz y envía parámetros a los controladores.

## Acciones disponibles

El frontend utiliza la siguiente convención para invocar acciones:

```text
index.php?m=<modulo>&a=<accion>
```

Ejemplos:

- `index.php?m=usuarios&a=index`
- `index.php?m=maestro&a=mis_alumnos`
- `index.php?m=graficas&a=obtenerDatosFiltrados`

### Módulos principales

- `usuarios`: Gestión de login, usuarios y permisos.
- `alumno`: Funciones relacionadas con alumnos.
- `coordinador`: Gestión desde el rol de coordinador.
- `maestro`: Funciones de maestros.
- `tutor`: Funciones de tutorías.
- `formulario`: Formularios de canalización.
- `graficas`: Obtención y renderizado de datos estadísticos.

## Funcionalidades del proyecto

- Registro y manejo de usuarios.
- Gestión de alumnos y su información académica.
- Gestión de sedes, carreras y semestres.
- Canalizaciones de alumnos a través de tutores.
- Exportar datos a Excel y PDF.
- Gráficas de estadísticas de canalizaciones.
- Filtros dinámicos por semestre, carrera, sede y grupo.

## Nuevas mejoras implementadas

- Se agregó un botón `Restablecer` en la vista de filtrado de coordinador (`views/coordinador/ejemp.php`).
- Al pulsar `Restablecer`, el formulario vuelve a su estado inicial y se recargan las gráficas.
- Las gráficas ahora son responsivas y se ajustan al tamaño del contenedor, evitando estiramientos al cambiar el tamaño de la ventana.
- El archivo `public/assets/js/grafica.js` gestiona correctamente la destrucción y recreación de instancias de Chart.js, además de manejar el evento `resize`.

## Uso del módulo de gráficas

La vista de gráficas carga datos iniciales y permite filtrar por:
- `semestre`
- `carrera`
- `sede`
- `grupo`

El botón `Buscar` aplica los filtros actuales y actualiza las gráficas.
El botón `Restablecer` limpia los filtros y muestra los datos por defecto.

## Configuración de base de datos

Asegúrate de que la base de datos contenga las tablas básicas que usa el proyecto:
- `alumno`
- `usuarios`
- `tutor`
- `coordinador`
- `maestro`
- `sedes`
- `carreras`
- `semestres`
- `canalizaciones`
- `periodo`

El modelo SQL no está incluido en este README, pero las referencias de columnas aparecen en los modelos y controladores del proyecto.

## Buenas prácticas

- Mantén los controladores enfocados en la lógica de flujo, delegando las consultas SQL a los modelos.
- Procura usar consultas preparadas para evitar inyección SQL.
- Si agregas nuevas vistas, sigue la estructura de `views/<modulo>/`.
- Documenta los nuevos métodos en controladores y modelos.

## Mejoras futuras sugeridas

- Implementar un sistema de autenticación y roles más robusto.
- Añadir validaciones de entrada en el frontend y el backend.
- Crear migraciones y scripts SQL para la base de datos.
- Mejorar los estilos y la experiencia de usuario en el panel.
- Añadir pruebas unitarias y de integración.

