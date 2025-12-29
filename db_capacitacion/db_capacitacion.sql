CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(200) DEFAULT NULL,
  `password` text DEFAULT NULL,
  `tipo` int(11) DEFAULT NULL,
  `estuempleado` int(11) DEFAULT NULL, 
  `token` text DEFAULT NULL,
  `estado` int(11) DEFAULT NULL,
  `nivel` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

CREATE TABLE `tipo_curso` (
  `id` int(11) NOT NULL,
  `nom_tipocurso` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

CREATE TABLE `curso` (
  `id` int(11) NOT NULL,
  `nom_curso` varchar(60) NOT NULL,
  `modalidad_curso` enum('presencial','virtual') NOT NULL,
  `descripcion_curso` text DEFAULT NULL,
  `fechini_curso` date DEFAULT NULL,
  `fechfin_curso` date DEFAULT NULL,
  `hora_curso` varchar(50) DEFAULT NULL,
  `lugar_curso` varchar(100) DEFAULT NULL,
  `estado_curso` enum('vigente','finalizado') DEFAULT 'vigente',
  `organizador_curso` varchar(100) DEFAULT NULL,
  `certificacion_curso` tinyint(1) DEFAULT 0,
  `duracion_curso` varchar(50) DEFAULT NULL,
  `costo_curso` decimal(5,2) DEFAULT NULL,
  `creditos_curso` char(3) DEFAULT NULL,
  `foto_curso` varchar(255) DEFAULT NULL,
  `tipo_curso` int(11) DEFAULT NULL,
  `creado_por` int(11) DEFAULT NULL,
  `fecha_creacion` datetime DEFAULT NULL,
  `fecha_modificacion` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

CREATE TABLE `inscripcion` (
  `id` int(11) NOT NULL,
  `noms_ins` varchar(50) DEFAULT NULL,
  `apaterno_ins` varchar(50) DEFAULT NULL,
  `amaterno_ins` varchar(50) DEFAULT NULL,
  `dni_ins` char(8) DEFAULT NULL,
  `telefono_ins` char(9) DEFAULT NULL,
  `correo_ins` varchar(50) DEFAULT NULL,
  `institucion_ins` varchar(100) DEFAULT NULL,
  `lugar_ins` varchar(100) DEFAULT NULL,
  `asistencia_cap` int(11) DEFAULT NULL,
  `curso` int(11) DEFAULT NULL,
  `tipo` int(11) DEFAULT NULL,
  `fecha_ins` DATETIME DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

CREATE TABLE `asistencia_cap` (
  `id` int(11) NOT NULL,
  `asistencia` tinyint(1) DEFAULT NULL,
  `certificacion` tinyint(1) DEFAULT NULL,
  `certificado_archivo` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;


CREATE TABLE `pago_cap` (
  `id` int(11) NOT NULL,
  `monto_pago` decimal(5,2) DEFAULT NULL,
  `fecha_pago` date DEFAULT NULL,
  `estado_pago` enum('porconfirmar','confirmado') DEFAULT NULL,
  `inscripcion` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;


CREATE TABLE `auditoria_cap` (
  `id` int(11) NOT NULL,
  `tabla_afectada` varchar(50) DEFAULT NULL,
  `id_registro_afectado` int(11) DEFAULT NULL,
  `accion` enum('insert','update','delete') DEFAULT NULL,
  `fecha_accion` datetime DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `tipo` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;


INSERT INTO `tipo_curso` (`id`, `nom_tipocurso`) VALUES
(1, 'Taller'),
(2, 'Seminario'),
(3, 'Curso'),
(4, 'Conversatorio'),
(5, 'Conferencia'),
(6, 'Webinar'),
(7, 'Charla'),
(8, 'Congreso'),
(9, 'Curso de Actualización'),
(10, 'Foro'),
(11, 'Curso Virtual');

CREATE TABLE `empleado` (
  `id` int(11) NOT NULL,
  `prog_estudios` int(11) DEFAULT NULL,
  `dni_emp` char(8) DEFAULT NULL,
  `apnom_emp` varchar(60) DEFAULT NULL, /*----*/
  `sex_emp` char(1) DEFAULT NULL,
  `cel_emp` char(9) DEFAULT NULL,
  `ubigeodir_emp` char(6) DEFAULT NULL,
  `ubigeonac_emp` char(6) DEFAULT NULL,
  `dir_emp` varchar(40) DEFAULT NULL,
  `mailp_emp` varchar(40) DEFAULT NULL,
  `maili_emp` varchar(40) DEFAULT NULL,
  `fecnac_emp` date DEFAULT NULL,
  `cargo_emp` char(1) DEFAULT NULL,
  `cond_emp` char(1) DEFAULT NULL,
  `id_progest` char(3) DEFAULT NULL,
  `fecinc_emp` date DEFAULT NULL,
  `foto_emp` varchar(40) DEFAULT NULL, /*----*/
  `estado` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;