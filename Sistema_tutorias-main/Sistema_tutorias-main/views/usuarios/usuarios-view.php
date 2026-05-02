<?php
/**
 * ===========================================================
 * @file usuarios-view.php
 * -----------------------------------------------------------
 * Vista utilizada para la gestion de usuarios del sistema.
 *
 * Permite al coordinador:
 * - Registrar nuevos usuarios
 * - Visualizar la lista de usuarios registrados
 * - Editar informacion de usuarios existentes
 * - Eliminar usuarios del sistema
 *
 * @var array $usuarios Lista de usuarios registrados
 * ===========================================================
 */
?>

<?php
/**
 * HOJA DE ESTILOS
 * Se enlaza el archivo CSS encargado de los estilos
 * para la seccion de gestion de usuarios.
 */
?>

<!-- Se enlaza la hoja de estilos para la seccion de usuarios -->
<link rel="stylesheet" href="/SISTEMA_TUTORIAS/public/assets/css/usuarios.css">

<?php
/**
 * CONTENEDOR PRINCIPAL
 * Agrupa todos los componentes relacionados con
 * la gestion de usuarios del sistema.
 */
?>

<!-- Contenedor principal de la gestion de usuarios -->
<div class="contenedor-personal">
    <h2>Gestión de Usuarios</h2>

    <?php
    /**
     * FORMULARIO DE REGISTRO
     * Permite agregar nuevos usuarios al sistema
     * mediante el envio de datos al controlador.
     */
    ?>

    <!--FORMULARIO PARA AGREGAR USUARIOS-->
    <div class="tarjeta-formulario">
        <h3>Agregar nuevo usuario</h3>
        <form action="index.php?m=coordinador&a=agregarUsuario" method="POST">
            
            <?php
            /**
             * CAMPO USUARIO
             * Permite ingresar el nombre de usuario
             * para la nueva cuenta del sistema.
             */
            ?>

            <!-- Campo para ingresar el nombre de usuario -->
            <div class="form-group">
                <label>Usuario:</label>
                <input type="text" name="usuario" required placeholder="Nombre de usuario">
            </div>

            <?php
            /**
             * CAMPO CONTRASENA
             * Permite definir la contrasena inicial
             * del nuevo usuario.
             */
            ?>

            <!-- Campo para ingresar la contraseña -->
            <div class="form-group">
                <label>Contraseña:</label>
                <input type="password" name="password" required placeholder="Contraseña">
            </div>

            <?php
            /**
             * SELECCION DE TIPO DE USUARIO
             * Define el rol que tendra el usuario
             * dentro del sistema.
             */
            ?>

            <!-- Selector para elegir el tipo de usuario -->
            <div class="form-group">
                <label>Tipo de usuario:</label>
                <select name="tipo" required>
                    <option value="">-- Selecciona una opción --</option>
                    <option value="alumno">Alumno</option>
                    <option value="tutor">Tutor</option>
                    <option value="maestro">Maestro</option>
                    <option value="coordinador">Coordinador</option>
                </select>
            </div>

            <?php
            /**
             * BOTON DE ENVIO
             * Envia el formulario para registrar
             * el nuevo usuario en el sistema.
             */
            ?>

            <!-- Boton para enviar el formulario -->
            <button type="submit" class="btn-formulario">Agregar</button>
        </form>
    </div>

    <?php
    /**
     * LISTA DE USUARIOS
     * Muestra todos los usuarios registrados
     * en forma de tabla con sus acciones.
     */
    ?>

    <!--LISTA DE USUARIOS REGISTRADOS-->
    <div class="archivos-subidos">
        <h3>Usuarios registrados</h3>
        <table class="tabla-archivos">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Tipo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>

                <?php
                /**
                 * VALIDACION DE REGISTROS
                 * Verifica si existen usuarios en la lista
                 * antes de recorrerlos.
                 */
                ?>

                <!-- Verifica si existen usuarios para mostrar -->
                <?php if (!empty($usuarios)): ?>

                    <?php
                    /**
                     * RECORRIDO DE USUARIOS
                     * Se itera sobre cada usuario registrado
                     * para mostrar su informacion en la tabla.
                     */
                    ?>

                    <?php foreach ($usuarios as $u): ?>
                        <tr>
                            <td><?= htmlspecialchars($u['id']) ?></td>
                            <td><?= htmlspecialchars($u['usuario']) ?></td>
                            <td><?= htmlspecialchars($u['tipo']) ?></td>
                            <td class="acciones-tarjeta">

                                <?php
                                /**
                                 * ACCIONES DISPONIBLES
                                 * Permiten editar o eliminar
                                 * el usuario seleccionado.
                                 */
                                ?>

                                <!-- Botones para editar o eliminar el usuario -->
                                <a href="index.php?m=coordinador&a=editarUsuario&id=<?= $u['id'] ?>" class="btn-formulario">Editar</a>
                                <a href="index.php?m=coordinador&a=eliminarUsuario&id=<?= $u['id'] ?>" 
                                   class="btn-eliminar" 
                                   onclick="return confirm('¿Eliminar este usuario?')">
                                    Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <?php
                    /**
                     * MENSAJE SIN REGISTROS
                     * Se muestra cuando no existen usuarios
                     * registrados en el sistema.
                     */
                    ?>

                    <!-- Mensaje cuando no hay usuarios registrados -->
                    <tr><td colspan="4" class="text-center">No hay usuarios registrados</td></tr>

                <?php endif; ?>

            </tbody>
        </table>
    </div>
</div>