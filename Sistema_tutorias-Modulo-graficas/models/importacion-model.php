<?php

/**
 * Se incluye el archivo de conexion a la base de datos
 */
include_once 'config/conexiondb.php';

/**
 * Class importacion-model
 * -----------------------------------------------------
 *
 */

class importacion_model
{

    /**
     * Conexion a la base de datos
     *
     * @var PDO
     */
    private $db;

    /**
     * Constructor
     *
     * Inicializa la conexion a la base de datos.
     */
    public function __construct()
    {
        $this->db = (new conectar())->conexion;
    }

    public function registrarTutor($datos)
    {
        try {

            if ($this->usuarioExiste($datos['usuario'])) {
                return ['status' => false, 'msg' => 'El usuario ' . $datos['usuario'] . ' ya existe.'];
            }
            // Buscar el ID del coordinador
            $sqlCoord = "SELECT c.id_coordinador FROM usuarios u 
                        JOIN coordinador_tutorias c ON u.id = c.id_usuario 
                        WHERE u.usuario = ? AND u.tipo = 'coordinador' LIMIT 1";
            $stmtCoord = $this->db->prepare($sqlCoord);
            $stmtCoord->execute([$datos['coord_identificador']]);
            $idCoord = $stmtCoord->fetchColumn();

            if (!$idCoord) {
                return ['status' => false, 'msg' => 'Error: No se encontró el coordinador.'];
            }

            // Iniciar Transacción
            $this->db->beginTransaction();

            // Insertar en usuarios
            $sqlUser = "INSERT INTO usuarios (usuario, password, tipo, nombre, apellidos, correo, primera_vez) 
                        VALUES (?, ?, 'tutor', ?, ?, ?, 1)";
            $stmtUser = $this->db->prepare($sqlUser);

            // Hashing de la contraseña directamente aquí
            $passHash = password_hash($datos['password'], PASSWORD_BCRYPT);
            $stmtUser->execute([
                $datos['usuario'],
                $passHash,
                $datos['nombre'],
                $datos['apellidos'],
                $datos['correo']
            ]);

            $idUsuario = $this->db->lastInsertId();

            // Insertar en tutor
            $sqlTutor = "INSERT INTO tutor (id_usuario, id_coordinador) VALUES (?, ?)";
            $this->db->prepare($sqlTutor)->execute([$idUsuario, $idCoord]);

            // Confirmar transacción
            $this->db->commit();
            return ['status' => true, 'msg' => 'Tutor registrado correctamente.'];
        } catch (PDOException $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return ['status' => false, 'msg' => 'Error de BD: ' . $e->getMessage()];
        }
    }


    public function registrarMaestro($datos)
    {
        try {

            if ($this->usuarioExiste($datos['usuario'])) {
                return ['status' => false, 'msg' => 'El usuario ' . $datos['usuario'] . ' ya existe.'];
            }

            $idTutor = null;

            // Buscar el ID del tutor solo si se envió uno
            if (!empty($datos['tutor_identificador'])) {
                $sqlTutor = "SELECT t.id_tutor FROM usuarios u 
                            JOIN tutor t ON u.id = t.id_usuario 
                            WHERE u.usuario = ? AND u.tipo = 'tutor' LIMIT 1";
                $stmtTutor = $this->db->prepare($sqlTutor);
                $stmtTutor->execute([$datos['tutor_identificador']]);
                $idTutor = $stmtTutor->fetchColumn();

                // Si enviaron un tutor pero no existe, detenemos el proceso
                if (!$idTutor) {
                    return ['status' => false, 'msg' => 'Error: El tutor indicado no existe.'];
                }
            }

            $this->db->beginTransaction();

            $sqlUser = "INSERT INTO usuarios (usuario, password, tipo, nombre, apellidos, correo, primera_vez) 
                        VALUES (?, ?, 'maestro', ?, ?, ?, 1)";
            $stmtUser = $this->db->prepare($sqlUser);
            $passHash = password_hash($datos['password'], PASSWORD_BCRYPT);

            $stmtUser->execute([
                $datos['usuario'],
                $passHash,
                $datos['nombre'],
                $datos['apellidos'],
                $datos['correo']
            ]);

            $idUsuario = $this->db->lastInsertId();

            $sqlMaestro = "INSERT INTO maestro (id_usuario, id_tutor) VALUES (?, ?)";
            $this->db->prepare($sqlMaestro)->execute([$idUsuario, $idTutor]);

            $this->db->commit();
            return ['status' => true, 'msg' => 'Maestro registrado correctamente.'];
        } catch (PDOException $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return ['status' => false, 'msg' => 'Error de BD: ' . $e->getMessage()];
        }
    }


    public function registrarAlumno($datos)
    {
        try {
            if ($this->usuarioExiste($datos['usuario'])) {
                return ['status' => false, 'msg' => 'El usuario ' . $datos['usuario'] . ' ya existe.'];
            }

            //Traducción de identificadores a IDs
            // Tutor
            $stmtT = $this->db->prepare("SELECT t.id_tutor FROM usuarios u JOIN tutor t ON u.id = t.id_usuario WHERE u.usuario = ? AND u.tipo = 'tutor'");
            $stmtT->execute([$datos['tutor_usuario']]);
            $idTutor = $stmtT->fetchColumn();

            // Carrera
            $stmtC = $this->db->prepare("SELECT id_carrera FROM carreras WHERE nombre = ?");
            $stmtC->execute([$datos['carrera_nombre']]);
            $idCarrera = $stmtC->fetchColumn();

            // Semestre
            $stmtS = $this->db->prepare("SELECT id_semestre FROM semestres WHERE numero = ?");
            $stmtS->execute([$datos['semestre_num']]);
            $idSemestre = $stmtS->fetchColumn();

            // Sede
            $stmtSd = $this->db->prepare("SELECT id_sede FROM sedes WHERE nombre = ?");
            $stmtSd->execute([$datos['sede_nombre']]);
            $idSede = $stmtSd->fetchColumn();


            if (!$idTutor || !$idCarrera || !$idSemestre || !$idSede) {
                return ['status' => false, 'msg' => 'Error: Datos de referencia no encontrados. Verifica el tutor, carrera, semestre o sede.'];
            }


            $this->db->beginTransaction();

            $sqlUser = "INSERT INTO usuarios (usuario, password, tipo, nombre, apellidos, correo, primera_vez) 
                        VALUES (?, ?, 'alumno', ?, ?, ?, 1)";
            $passHash = password_hash($datos['password'], PASSWORD_BCRYPT);

            $this->db->prepare($sqlUser)->execute([
                $datos['usuario'],
                $passHash,
                $datos['nombre'],
                $datos['apellidos'],
                $datos['correo']
            ]);

            $idUsuario = $this->db->lastInsertId();

            $sqlAlumno = "INSERT INTO alumno (id_usuario, id_tutor, matricula, id_carrera, id_semestre, id_sede) 
                        VALUES (?, ?, ?, ?, ?, ?)";
            $this->db->prepare($sqlAlumno)->execute([
                $idUsuario,
                $idTutor,
                $datos['matricula'],
                $idCarrera,
                $idSemestre,
                $idSede
            ]);

            $this->db->commit();
            return ['status' => true, 'msg' => 'Alumno registrado correctamente.'];
        } catch (PDOException $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return ['status' => false, 'msg' => 'Error de BD: ' . $e->getMessage()];
        }
    }

    public function asignarMateriaMaestro($usuarioMaestro, $claveMateria)
    {
        try {
            $stmtM = $this->db->prepare("SELECT m.id_maestro FROM usuarios u JOIN maestro m ON u.id = m.id_usuario WHERE u.usuario = ? AND u.tipo = 'maestro'");
            $stmtM->execute([$usuarioMaestro]);
            $idMaestro = $stmtM->fetchColumn();

            $stmtMat = $this->db->prepare("SELECT id_materia FROM materia WHERE clave_materia = ?");
            $stmtMat->execute([$claveMateria]);
            $idMateria = $stmtMat->fetchColumn();

            if ($idMaestro && $idMateria) {
                $sql = "INSERT IGNORE INTO maestro_materia (id_maestro, id_materia) VALUES (?, ?)";
                $this->db->prepare($sql)->execute([$idMaestro, $idMateria]);
                return ['status' => true, 'msg' => 'Materia asignada al maestro.'];
            }

            return ['status' => false, 'msg' => 'Error: Maestro o clave de materia no existe.'];
        } catch (PDOException $e) {
            return ['status' => false, 'msg' => 'Error de BD: ' . $e->getMessage()];
        }
    }


    public function inscribirAlumnoMateria($matricula, $claveMateria)
    {
        try {
            $stmtA = $this->db->prepare("SELECT id_alumno FROM alumno WHERE matricula = ?");
            $stmtA->execute([$matricula]);
            $idAlumno = $stmtA->fetchColumn();

            $stmtMat = $this->db->prepare("SELECT id_materia FROM materia WHERE clave_materia = ?");
            $stmtMat->execute([$claveMateria]);
            $idMateria = $stmtMat->fetchColumn();

            if ($idAlumno && $idMateria) {
                $sql = "INSERT IGNORE INTO alumno_materia (id_alumno, id_materia) VALUES (?, ?)";
                $this->db->prepare($sql)->execute([$idAlumno, $idMateria]);
                return ['status' => true, 'msg' => 'Alumno inscrito en la materia.'];
            }

            return ['status' => false, 'msg' => 'Error: Matrícula o clave de materia no existe.'];
        } catch (PDOException $e) {
            return ['status' => false, 'msg' => 'Error de BD: ' . $e->getMessage()];
        }
    }

    /**
     * Verifica si un usuario ya existe por su nombre de usuario
     */
    private function usuarioExiste($usuario)
    {
        $stmt = $this->db->prepare("SELECT id FROM usuarios WHERE usuario = ? LIMIT 1");
        $stmt->execute([$usuario]);
        return $stmt->fetch() !== false;
    }
}
