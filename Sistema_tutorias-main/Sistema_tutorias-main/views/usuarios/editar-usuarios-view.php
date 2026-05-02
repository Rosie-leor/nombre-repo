<?php
/**
 * ===========================================================
 * @file editar-usuarios-view.php
 * -----------------------------------------------------------
 * Vista utilizada para editar la informacion de un usuario
 * dentro del sistema de SISTEMA_TUTORIAS.
 *
 * Esta vista obtiene el identificador del usuario desde
 * la URL, consulta la informacion en el modelo y muestra
 * un formulario que permite actualizar los datos del usuario.
 *
 * Campos editables:
 * - Nombre de usuario
 * - Contrasena (opcional)
 * - Tipo de usuario
 *
 * @var array $usuario Informacion del usuario obtenido
 * desde el modelo de usuarios
 * ===========================================================
 */
?>

<?php
/**
 * HOJA DE ESTILOS
 * Se enlaza el archivo CSS utilizado para la seccion
 * de gestion de usuarios.
 */
?>

<!-- Se enlaza la hoja de estilos para la seccion de usuarios -->
<link rel="stylesheet" href="/SISTEMA_TUTORIAS/public/assets/css/usuarios.css">

<?php
/**
 * VALIDACION DEL IDENTIFICADOR
 * Se verifica que el parametro ID haya sido enviado
 * mediante la URL para identificar al usuario.
 */

// Verifica que se haya enviado el ID del usuario por la URL
if (!isset($_GET['id'])) {
    echo "<p>Error: ID de usuario no especificado.</p>";
    exit;
}

/**
 * CARGA DEL MODELO
 * Se incluye el modelo encargado de gestionar
 * las operaciones relacionadas con los usuarios.
 */

// Se carga el modelo de usuarios
include_once 'models/usuarios-model.php';
$model = new usuarios_model();

/**
 * OBTENCION DE DATOS
 * Se consultan los datos del usuario utilizando
 * el identificador recibido desde la URL.
 */

// Se obtienen los datos del usuario usando su ID
$usuario = $model->getById($_GET['id']);

/**
 * VALIDACION DE EXISTENCIA
 * Si el usuario no existe en la base de datos
 * se muestra un mensaje de error y se detiene
 * la ejecucion de la vista.
 */

// Si no se encuentra el usuario, se muestra un error
if (!$usuario) {
    echo "<p>Error: Usuario no encontrado.</p>";
    exit;
}
?>

<?php
/**
 * CONTENEDOR PRINCIPAL
 * Contiene el formulario utilizado para editar
 * la informacion del usuario seleccionado.
 */
?>

<div class="container">
    <h2>Editar Usuario</h2>

    <?php
    /**
     * FORMULARIO DE EDICION
     * Permite modificar los datos del usuario
     * y enviarlos al controlador para su actualizacion.
     */
    ?>

    <!-- Formulario para editar los datos del usuario -->
    <form action="index.php?controller=coordinador&action=actualizarUsuario" method="POST" class="edit-form">
        
        <?php
        /**
         * IDENTIFICADOR DEL USUARIO
         * Campo oculto que envia el ID del usuario
         * para poder actualizar el registro correcto.
         */
        ?>

        <!-- Campo oculto para enviar el ID del usuario -->
        <input type="hidden" name="id" value="<?= htmlspecialchars($usuario['id']) ?>">

        <?php
        /**
         * CAMPO USUARIO
         * Permite modificar el nombre de usuario
         * asociado a la cuenta.
         */
        ?>

        <!-- Campo para editar el nombre de usuario -->
        <div class="form-group">
            <label for="usuario">Usuario:</label>
            <input type="text" id="usuario" name="usuario" value="<?= htmlspecialchars($usuario['usuario']) ?>" required placeholder="Nombre de usuario">
        </div>

        <?php
        /**
         * CAMPO CONTRASENA
         * Permite definir una nueva contrasena.
         * Este campo es opcional.
         */
        ?>

        <!-- Campo opcional para cambiar la contraseña -->
        <div class="form-group">
            <label for="password">Nueva contraseña (opcional):</label>
            <input type="password" id="password" name="password" placeholder="Dejar en blanco si no se cambia">
        </div>

        <?php
        /**
         * TIPO DE USUARIO
         * Selector para cambiar el rol o tipo
         * de usuario dentro del sistema.
         */
        ?>

        <!-- Selector para cambiar el tipo de usuario -->
        <div class="form-group">
            <label for="tipo">Tipo de usuario:</label>
            <select name="tipo" id="tipo" required>
                <option value="alumno" <?= $usuario['tipo'] == 'alumno' ? 'selected' : '' ?>>Alumno</option>
                <option value="tutor" <?= $usuario['tipo'] == 'tutor' ? 'selected' : '' ?>>Tutor</option>
                <option value="maestro" <?= $usuario['tipo'] == 'maestro' ? 'selected' : '' ?>>Maestro</option>
                <option value="coordinador" <?= $usuario['tipo'] == 'coordinador' ? 'selected' : '' ?>>Coordinador</option>
            </select>
        </div>

        <?php
        /**
         * BOTONES DE ACCION
         * Permiten guardar los cambios realizados
         * o cancelar la operacion.
         */
        ?>

        <!-- Botones para guardar o cancelar -->
        <div class="btn-container">
            <button type="submit" class="btn-guardar">Guardar cambios</button>
            <a href="index.php?m=coordinador&a=usuarios" class="btn-cancelar">Cancelar</a>
        </div>

    </form>
</div>