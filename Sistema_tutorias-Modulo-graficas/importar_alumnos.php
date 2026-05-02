<?php
/**
 * importar_alumnos.php
 * Módulo de importación de alumnos desde Excel (.xlsx)
 * Sistema de Tutorías — ITSAT
 *
 * Dependencia: PhpSpreadsheet (instalar Composer)
 *   composer require phpoffice/phpspreadsheet
 */

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

// ─── Configuración de base de datos ─────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sistema_tutorias');

// ─── Constantes de la plantilla ─────────────────────────────────────────────
define('HOJA_DATOS',     'Importar_Alumnos');
define('FILA_INICIO',    6);      // Primera fila con datos reales
define('MAX_FILAS',      500);    // Límite de alumnos por importación
define('MAX_SIZE_MB',    5);      // Tamaño máximo del archivo en MB

// Columnas de la plantilla (índice numérico: A=1, B=2 …)
define('COL_MATRICULA',  1);
define('COL_NOMBRE',     2);
define('COL_CORREO',     3);
define('COL_CARRERA',    4);
define('COL_SEMESTRE',   5);
define('COL_SEDE',       6);
define('COL_OBS',        7);

// ─── Respuesta JSON helper ───────────────────────────────────────────────────
function jsonResponse(bool $ok, string $message, array $extra = []): void {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array_merge(['ok' => $ok, 'message' => $message], $extra));
    exit;
}

// ─── Solo acepta POST ────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Método no permitido.');
}

// ─── Validación del archivo subido ──────────────────────────────────────────
if (!isset($_FILES['archivo_excel']) || $_FILES['archivo_excel']['error'] !== UPLOAD_ERR_OK) {
    $codigos = [
        UPLOAD_ERR_INI_SIZE   => 'El archivo supera upload_max_filesize.',
        UPLOAD_ERR_FORM_SIZE  => 'El archivo supera MAX_FILE_SIZE del formulario.',
        UPLOAD_ERR_PARTIAL    => 'El archivo se subió parcialmente.',
        UPLOAD_ERR_NO_FILE    => 'No se seleccionó ningún archivo.',
    ];
    $err = $_FILES['archivo_excel']['error'] ?? UPLOAD_ERR_NO_FILE;
    jsonResponse(false, $codigos[$err] ?? 'Error al subir el archivo.');
}

$file = $_FILES['archivo_excel'];

// Extensión permitida
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if ($ext !== 'xlsx') {
    jsonResponse(false, 'Solo se aceptan archivos .xlsx. Use la plantilla proporcionada.');
}

// Tamaño máximo
if ($file['size'] > MAX_SIZE_MB * 1024 * 1024) {
    jsonResponse(false, 'El archivo supera el límite de ' . MAX_SIZE_MB . ' MB.');
}

// MIME real (no confiar solo en la extensión)
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime  = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);
$mimes_validos = [
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'application/zip',   // algunos SO reportan xlsx como zip
    'application/octet-stream',
];
if (!in_array($mime, $mimes_validos, true)) {
    jsonResponse(false, 'El archivo no es un Excel válido.');
}

// ─── Lectura con PhpSpreadsheet ──────────────────────────────────────────────
try {
    $spreadsheet = IOFactory::load($file['tmp_name']);
} catch (\Exception $e) {
    jsonResponse(false, 'No se pudo leer el archivo Excel: ' . $e->getMessage());
}

if (!$spreadsheet->sheetNameExists(HOJA_DATOS)) {
    jsonResponse(false, 'El archivo no contiene la hoja "' . HOJA_DATOS . '". Use la plantilla oficial.');
}

$hoja = $spreadsheet->getSheetByName(HOJA_DATOS);

// ─── Recorrer filas y validar ────────────────────────────────────────────────
$alumnos   = [];
$errores   = [];
$omitidos  = 0;   // filas completamente vacías

for ($fila = FILA_INICIO; $fila < FILA_INICIO + MAX_FILAS; $fila++) {

    $matricula = trim((string)($hoja->getCellByColumnAndRow(COL_MATRICULA, $fila)->getValue() ?? ''));
    $nombre    = trim((string)($hoja->getCellByColumnAndRow(COL_NOMBRE,    $fila)->getValue() ?? ''));
    $correo    = trim((string)($hoja->getCellByColumnAndRow(COL_CORREO,    $fila)->getValue() ?? ''));
    $carrera   = trim((string)($hoja->getCellByColumnAndRow(COL_CARRERA,   $fila)->getValue() ?? ''));
    $semestre  = trim((string)($hoja->getCellByColumnAndRow(COL_SEMESTRE,  $fila)->getValue() ?? ''));
    $sede      = trim((string)($hoja->getCellByColumnAndRow(COL_SEDE,      $fila)->getValue() ?? ''));
    $obs       = trim((string)($hoja->getCellByColumnAndRow(COL_OBS,       $fila)->getValue() ?? ''));

    // Fila completamente vacía → fin de datos
    if ($matricula === '' && $nombre === '' && $correo === '') {
        $omitidos++;
        if ($omitidos >= 3) break; // 3 filas vacías consecutivas = fin real
        continue;
    }
    $omitidos = 0;

    $errs_fila = [];

    // ── Validaciones campo a campo ──────────────────────────────────────────
    if ($matricula === '') {
        $errs_fila[] = 'Matrícula vacía.';
    } elseif (!preg_match('/^[A-Z0-9\-]{3,20}$/i', $matricula)) {
        $errs_fila[] = "Matrícula '$matricula' contiene caracteres no válidos.";
    }

    if ($nombre === '') {
        $errs_fila[] = 'Nombre completo vacío.';
    } elseif (mb_strlen($nombre) < 5) {
        $errs_fila[] = 'Nombre demasiado corto.';
    }

    if ($correo === '') {
        $errs_fila[] = 'Correo electrónico vacío.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errs_fila[] = "Correo '$correo' no es válido.";
    }

    if ($carrera === '') {
        $errs_fila[] = 'Carrera/Programa vacío.';
    }

    $semestre_int = filter_var($semestre, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 12]]);
    if ($semestre === '') {
        $errs_fila[] = 'Semestre vacío.';
    } elseif ($semestre_int === false) {
        $errs_fila[] = "Semestre '$semestre' debe ser un número entre 1 y 12.";
    }

    if ($sede === '') {
        $errs_fila[] = 'Sede vacía.';
    }

    if (!empty($errs_fila)) {
        $errores[] = ['fila' => $fila, 'errores' => $errs_fila];
        continue;
    }

    $alumnos[] = [
        'matricula' => strtoupper($matricula),
        'nombre'    => $nombre,
        'correo'    => strtolower($correo),
        'carrera'   => $carrera,
        'semestre'  => (int)$semestre_int,
        'sede'      => $sede,
        'obs'       => $obs,
    ];
}

// ─── Si hay errores de validación, retornar sin insertar ────────────────────
if (!empty($errores)) {
    jsonResponse(false, 'Se encontraron errores en el archivo. Corrígelos e intente de nuevo.', [
        'errores'     => $errores,
        'validos'     => count($alumnos),
        'con_errores' => count($errores),
    ]);
}

if (count($alumnos) === 0) {
    jsonResponse(false, 'El archivo no contiene datos. Verifique que los datos inicien en la fila 6.');
}

// ─── Conexión a MySQL ────────────────────────────────────────────────────────
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$mysqli->set_charset('utf8mb4');

if ($mysqli->connect_error) {
    jsonResponse(false, 'No se pudo conectar a la base de datos.');
}

// ─── Inserción en lote con transacción ──────────────────────────────────────
$insertados   = 0;
$duplicados   = 0;
$err_db       = [];

$mysqli->begin_transaction();

$stmt = $mysqli->prepare(
    "INSERT INTO alumnos (matricula, nombre_completo, correo, carrera, semestre, sede, observaciones, fecha_registro)
     VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
     ON DUPLICATE KEY UPDATE
       nombre_completo = VALUES(nombre_completo),
       correo          = VALUES(correo),
       carrera         = VALUES(carrera),
       semestre        = VALUES(semestre),
       sede            = VALUES(sede),
       observaciones   = VALUES(observaciones)"
);

if (!$stmt) {
    $mysqli->rollback();
    jsonResponse(false, 'Error preparando la consulta: ' . $mysqli->error);
}

foreach ($alumnos as $idx => $a) {
    $stmt->bind_param(
        'ssssisss',
        $a['matricula'],
        $a['nombre'],
        $a['correo'],
        $a['carrera'],
        $a['semestre'],
        $a['sede'],
        $a['obs']
    );

    if (!$stmt->execute()) {
        $err_db[] = "Fila " . ($idx + FILA_INICIO) . ": " . $stmt->error;
    } else {
        // affected_rows = 1 insert, 2 update, 0 sin cambios
        if ($stmt->affected_rows === 1) {
            $insertados++;
        } else {
            $duplicados++;
        }
    }
}

$stmt->close();

if (!empty($err_db)) {
    $mysqli->rollback();
    jsonResponse(false, 'Error al guardar registros.', ['errores_db' => $err_db]);
}

$mysqli->commit();
$mysqli->close();

jsonResponse(true, 'Importación completada correctamente.', [
    'insertados' => $insertados,
    'actualizados' => $duplicados,
    'total'      => count($alumnos),
]);