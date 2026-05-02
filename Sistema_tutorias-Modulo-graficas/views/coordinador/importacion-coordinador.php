<style>
    /* ── Reset & base ─────────────────────────────────────── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: #f0f4f9;
      color: #1e2a3a;
      min-height: 100vh;
    }

    /* ── Tarjeta principal ───────────────────────────────── */
    .card {
      background: #fff;
      border-radius: 14px;
      box-shadow: 0 4px 24px rgba(27,58,107,.10);
      width: 100%;
      max-width: 680px;
      overflow: hidden;
      margin: 0 auto;
    }

    /* ── Encabezado ──────────────────────────────────────── */
    .card-header {
      background: linear-gradient(135deg, #1b3a6b 0%, #2a5298 100%);
      padding: 28px 32px 24px;
      color: #fff;
    }
    .card-header h1 {
      font-size: 1.35rem;
      font-weight: 700;
      letter-spacing: .3px;
      margin-bottom: 4px;
    }
    .card-header p {
      font-size: .875rem;
      opacity: .82;
    }

    /* ── Cuerpo ──────────────────────────────────────────── */
    .card-body { padding: 32px; }

    /* ── Descarga plantilla ──────────────────────────────── */
    .download-box {
      display: flex;
      align-items: center;
      gap: 16px;
      background: #ebf0fa;
      border: 1.5px dashed #7a9fd4;
      border-radius: 10px;
      padding: 16px 20px;
      margin-bottom: 28px;
    }
    .download-box .icon-dl {
      font-size: 2rem;
      flex-shrink: 0;
    }
    .download-box .info { flex: 1; }
    .download-box .info strong { display: block; font-size: .95rem; color: #1b3a6b; }
    .download-box .info span   { font-size: .8rem; color: #4a6285; }
    .btn-download {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: #1b3a6b;
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 9px 16px;
      font-size: .85rem;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      white-space: nowrap;
      transition: background .2s;
    }
    .btn-download:hover { background: #2a5298; }

    /* ── Zona de carga ───────────────────────────────────── */
    label.drop-zone {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 10px;
      border: 2px dashed #b0c4de;
      border-radius: 12px;
      padding: 36px 24px;
      cursor: pointer;
      transition: border-color .2s, background .2s;
      text-align: center;
      background: #fafcff;
      margin-bottom: 24px;
    }
    label.drop-zone:hover,
    label.drop-zone.drag-over {
      border-color: #2a5298;
      background: #eef3fb;
    }
    label.drop-zone .dz-icon  { font-size: 2.4rem; }
    label.drop-zone .dz-title { font-size: 1rem; font-weight: 600; color: #1b3a6b; }
    label.drop-zone .dz-sub   { font-size: .8rem; color: #6b7c93; }
    label.drop-zone .dz-file  {
      font-size: .85rem;
      color: #1b3a6b;
      font-weight: 600;
      background: #dce8f8;
      padding: 4px 14px;
      border-radius: 20px;
      display: none;
    }
    #fileInput { display: none; }

    /* ── Botón importar ──────────────────────────────────── */
    .btn-import {
      width: 100%;
      background: linear-gradient(135deg, #1b3a6b, #2a5298);
      color: #fff;
      border: none;
      border-radius: 10px;
      padding: 13px;
      font-size: 1rem;
      font-weight: 700;
      cursor: pointer;
      letter-spacing: .4px;
      transition: opacity .2s;
    }
    .btn-import:disabled { opacity: .5; cursor: not-allowed; }
    .btn-import:not(:disabled):hover { opacity: .88; }

    /* ── Barra de progreso ───────────────────────────────── */
    .progress-wrap {
      display: none;
      margin-top: 20px;
    }
    .progress-bar-bg {
      background: #dce8f8;
      border-radius: 99px;
      height: 10px;
      overflow: hidden;
    }
    .progress-bar-fill {
      height: 100%;
      width: 0%;
      background: linear-gradient(90deg, #1b3a6b, #4a90d9);
      border-radius: 99px;
      transition: width .4s;
    }
    .progress-label {
      font-size: .8rem;
      color: #4a6285;
      margin-top: 6px;
      text-align: center;
    }

    /* ── Alertas de resultado ────────────────────────────── */
    .alert {
      display: none;
      border-radius: 10px;
      padding: 16px 20px;
      margin-top: 20px;
      font-size: .9rem;
    }
    .alert-success {
      background: #e6f9f0;
      border: 1.5px solid #52c68a;
      color: #1a6640;
    }
    .alert-error {
      background: #fff0f0;
      border: 1.5px solid #f08080;
      color: #8b1a1a;
    }
    .alert .alert-title {
      font-weight: 700;
      font-size: 1rem;
      margin-bottom: 8px;
      display: flex;
      align-items: center;
      gap: 6px;
    }
    .stats {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      margin-top: 12px;
    }
    .stat-pill {
      background: rgba(255,255,255,.65);
      border-radius: 8px;
      padding: 6px 14px;
      font-size: .85rem;
      font-weight: 600;
    }

    /* ── Tabla de errores ────────────────────────────────── */
    .error-list {
      margin-top: 14px;
      max-height: 220px;
      overflow-y: auto;
    }
    .error-list table {
      width: 100%;
      border-collapse: collapse;
      font-size: .8rem;
    }
    .error-list th {
      background: #f5e6e6;
      padding: 6px 10px;
      text-align: left;
      position: sticky;
      top: 0;
    }
    .error-list td {
      padding: 5px 10px;
      border-bottom: 1px solid #f5dcdc;
      vertical-align: top;
    }
    .error-list tr:nth-child(even) td { background: #fff8f8; }
  </style>

<div class="card">

  <!-- Encabezado -->
  <div class="card-header">
    <h1>📥 Importar Alumnos</h1>
    <p>Carga masiva de alumnos mediante archivo Excel con formato predefinido</p>
  </div>

  <!-- Cuerpo -->
  <div class="card-body">

    <!-- Descarga de plantilla -->
    <!-- <div class="download-box">
      <span class="icon-dl">📄</span>
      <div class="info">
        <strong>¿Primera vez? Descarga la plantilla oficial</strong>
        <span>Formato .xlsx con instrucciones y catálogos incluidos</span>
      </div>
      <a href="plantilla_alumnos.xlsx" download class="btn-download">
        ⬇ Descargar
      </a>
    </div> -->

    <!-- Zona drag & drop -->
    <label class="drop-zone" id="dropZone" for="fileInput">
      <span class="dz-icon">📂</span>
      <span class="dz-title">Arrastra tu archivo aquí o haz clic para buscarlo</span>
      <span class="dz-sub">Solo archivos .xlsx • Máximo 5 MB</span>
      <span class="dz-file" id="dz-filename"></span>
    </label>
    <input type="file" id="fileInput" accept=".xlsx" />

    <!-- Botón importar -->
    <button class="btn-import" id="btnImportar" disabled onclick="importarAlumnos()">
      <a class=" " ></a>
      Importar Alumnos
    </button>

    <!-- Barra de progreso -->
    <div class="progress-wrap" id="progressWrap">
      <div class="progress-bar-bg">
        <div class="progress-bar-fill" id="progressFill"></div>
      </div>
      <div class="progress-label" id="progressLabel">Procesando archivo…</div>
    </div>

    <!-- Resultado: éxito -->
    <div class="alert alert-success" id="alertSuccess">
      <div class="alert-title">✅ Importación exitosa</div>
      <div id="alertSuccessMsg"></div>
      <div class="stats" id="statsBox"></div>
    </div>

    <!-- Resultado: error -->
    <div class="alert alert-error" id="alertError">
      <div class="alert-title">⚠️ <span id="alertErrorTitle">Error en la importación</span></div>
      <div id="alertErrorMsg"></div>
      <div class="error-list" id="errorList"></div>
    </div>

  </div><!-- /card-body -->
</div><!-- /card -->

<script>
  const fileInput  = document.getElementById('fileInput');
  const dropZone   = document.getElementById('dropZone');
  const btnImportar = document.getElementById('btnImportar');
  const dzFilename = document.getElementById('dz-filename');

  // ── Selección de archivo ──────────────────────────────────
  fileInput.addEventListener('change', () => handleFile(fileInput.files[0]));

  function handleFile(file) {
    if (!file) return;
    if (!file.name.endsWith('.xlsx')) {
      mostrarError('Archivo no válido', 'Solo se aceptan archivos .xlsx. Use la plantilla descargable.');
      btnImportar.disabled = true;
      return;
    }
    if (file.size > 5 * 1024 * 1024) {
      mostrarError('Archivo muy grande', 'El archivo supera el límite de 5 MB.');
      btnImportar.disabled = true;
      return;
    }
    dzFilename.textContent = '📎 ' + file.name;
    dzFilename.style.display = 'inline-block';
    btnImportar.disabled = false;
    ocultarAlertas();
  }

  // ── Drag & Drop ───────────────────────────────────────────
  dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('drag-over'); });
  dropZone.addEventListener('dragleave', ()  => dropZone.classList.remove('drag-over'));
  dropZone.addEventListener('drop', e => {
    e.preventDefault();
    dropZone.classList.remove('drag-over');
    const file = e.dataTransfer.files[0];
    if (file) { fileInput.files = e.dataTransfer.files; handleFile(file); }
  });

  // ── Importar ──────────────────────────────────────────────
  function importarAlumnos() {
    const file = fileInput.files[0];
    if (!file) return;

    ocultarAlertas();
    btnImportar.disabled = true;
    mostrarProgreso(true);

    const formData = new FormData();
    formData.append('archivo_excel', file);

    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'importar_alumnos.php');

    xhr.upload.addEventListener('progress', e => {
      if (e.lengthComputable) {
        const pct = Math.round((e.loaded / e.total) * 60); // hasta 60 % en upload
        setProgreso(pct, 'Subiendo archivo…');
      }
    });

    xhr.addEventListener('load', () => {
      setProgreso(100, 'Procesamiento completado.');
      setTimeout(() => mostrarProgreso(false), 600);

      try {
        const res = JSON.parse(xhr.responseText);
        if (res.ok) {
          mostrarExito(res);
        } else {
          mostrarError(res.message, null, res.errores || []);
        }
      } catch (e) {
        mostrarError('Error inesperado', 'No se pudo procesar la respuesta del servidor.');
      }
      btnImportar.disabled = false;
    });

    xhr.addEventListener('error', () => {
      mostrarProgreso(false);
      mostrarError('Error de red', 'No se pudo conectar con el servidor. Inténtalo de nuevo.');
      btnImportar.disabled = false;
    });

    xhr.send(formData);
    animarProgreso();
  }

  // ── Animación de carga ────────────────────────────────────
  let _progressInterval;
  function animarProgreso() {
    let val = 0;
    _progressInterval = setInterval(() => {
      val = Math.min(val + 2, 58);
      setProgreso(val, 'Procesando archivo…');
    }, 200);
  }
  function setProgreso(pct, label) {
    clearInterval(_progressInterval);
    document.getElementById('progressFill').style.width  = pct + '%';
    document.getElementById('progressLabel').textContent = label;
  }

  // ── UI helpers ────────────────────────────────────────────
  function mostrarProgreso(show) {
    document.getElementById('progressWrap').style.display = show ? 'block' : 'none';
    if (!show) { document.getElementById('progressFill').style.width = '0%'; }
  }

  function ocultarAlertas() {
    document.getElementById('alertSuccess').style.display = 'none';
    document.getElementById('alertError').style.display   = 'none';
  }

  function mostrarExito(res) {
    const el = document.getElementById('alertSuccess');
    document.getElementById('alertSuccessMsg').textContent =
      `Se procesaron ${res.total} alumno(s) correctamente.`;
    document.getElementById('statsBox').innerHTML = `
      <span class="stat-pill">✅ Nuevos: ${res.insertados}</span>
      <span class="stat-pill">🔄 Actualizados: ${res.actualizados}</span>
      <span class="stat-pill">📋 Total: ${res.total}</span>
    `;
    el.style.display = 'block';
    el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }

  function mostrarError(titulo, msg, errores = []) {
    const el = document.getElementById('alertError');
    document.getElementById('alertErrorTitle').textContent = titulo;
    document.getElementById('alertErrorMsg').textContent   = msg || '';

    const listBox = document.getElementById('errorList');
    if (errores.length > 0) {
      let rows = errores.map(e =>
        `<tr><td><strong>Fila ${e.fila}</strong></td><td>${e.errores.join('<br>')}</td></tr>`
      ).join('');
      listBox.innerHTML = `
        <table>
          <thead><tr><th>Fila</th><th>Detalle del error</th></tr></thead>
          <tbody>${rows}</tbody>
        </table>`;
    } else {
      listBox.innerHTML = '';
    }

    el.style.display = 'block';
    el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }
</script>

</body>