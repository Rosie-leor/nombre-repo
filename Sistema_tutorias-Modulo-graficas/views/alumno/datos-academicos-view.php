<?php
/**
 * ===========================================================
 * @file datos-academicos.php
 * -----------------------------------------------------------
 * Vista encargada de mostrar los datos academicos del alumno
 * dentro del sistema de SISTEMA_TUTORIAS. La informacion se presenta
 * en un formulario solo de lectura donde el alumno puede
 * visualizar su informacion institucional como nombre,
 * matricula, carrera, semestre y sede.
 *
 * @var array $alumno Contiene la informacion academica del alumno
 * ===========================================================
 */
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos del Alumno</title>
   
    <!-- Estilos personalizados para la vista de datos academicos -->
    <link rel="stylesheet" href="/SISTEMA_TUTORIAS/public/assets/css/datosa-alumno.css">
</head>
<body>

    <!-- Contenedor principal de los datos academicos -->
    <div class="contenedor-academico">
        <h4 class="titulo-seccion">Datos del Alumno</h4>

        <!-- Formulario solo para mostrar datos (no editable) -->
        <form action="index.php?m=alumno&a=actualizar_datos" method="post" id="formDatos">

            <table class="tabla-datos">
                <!-- Nombre completo -->
                <tr>
                    <td>Nombre completo</td>
                    <td>
                        <input type="text" value="<?= $alumno['nombre'] . ' ' . $alumno['apellidos'] ?>" disabled>
                    </td>
                </tr>

                <!-- Matricula -->
                <tr>
                    <td>Matrícula</td>
                    <td>
                        <input type="text" value="<?= $alumno['matricula'] ?>" disabled>
                    </td>
                </tr>

                <!-- Carrera -->
                <tr>
                    <td>Carrera</td>
                    <td>
                        <input type="text" value="<?= $alumno['carrera'] ?>" disabled>
                    </td>
                </tr>

                <!-- Semestre -->
                <tr>
                    <td>Semestre</td>
                    <td>
                        <input type="text" value="<?= $alumno['semestre'] ?>" disabled>
                    </td>
                </tr>

               <!-- Sede -->
               <tr>
                     <td>Sede</td>
                     <td>
                         <input type="text" value="<?= $alumno['sede'] ?>" disabled>
                     </td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>