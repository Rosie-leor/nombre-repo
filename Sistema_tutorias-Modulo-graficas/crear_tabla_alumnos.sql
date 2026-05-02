-- ============================================================
--  Sistema de Tutorías — Tabla de alumnos
-- ============================================================

CREATE TABLE IF NOT EXISTS `alumnos` (
  `id`               INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `matricula`        VARCHAR(20)      NOT NULL,
  `nombre_completo`  VARCHAR(150)     NOT NULL,
  `correo`           VARCHAR(120)     NOT NULL,
  `carrera`          VARCHAR(100)     NOT NULL,
  `semestre`         TINYINT UNSIGNED NOT NULL COMMENT '1-12',
  `sede`             VARCHAR(80)      NOT NULL,
  `observaciones`    TEXT             DEFAULT NULL,
  `fecha_registro`   DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `activo`           TINYINT(1)       NOT NULL DEFAULT 1,

  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_matricula` (`matricula`),
  UNIQUE KEY `uk_correo`    (`correo`),
  KEY `idx_sede`            (`sede`),
  KEY `idx_carrera`         (`carrera`),
  KEY `idx_semestre`        (`semestre`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Alumnos importados desde Excel — Sistema de Tutorías';