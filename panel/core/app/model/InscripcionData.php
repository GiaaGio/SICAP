<?php
class InscripcionData
{
    public static $tablename = "inscripcion";

    public $id;
    public $noms_ins;
    public $apaterno_ins;
    public $amaterno_ins;
    public $dni_ins;
    public $telefono_ins;
    public $correo_ins;
    public $institucion_ins;
    public $lugar_ins;
    public $asistencia_cap;
    public $curso;
    public $tipo;
    public $fecha_ins;


    public static function buscarPorCursoYDni($curso, $dni)
    {
        $sql = "SELECT * FROM inscripcion 
            WHERE curso = $curso AND dni_ins = '$dni' LIMIT 1";

        $query = Executor::doit($sql);
        return Model::one($query[0], new InscripcionData());
    }

    public function tienePagos()
    {
        $sql = "SELECT COUNT(*) AS total FROM pago_cap WHERE inscripcion = $this->id";
        $query = Executor::doit($sql);
        $data = $query[0]->fetch(PDO::FETCH_ASSOC);
        return $data['total'] > 0;
    }

    public static function verPorCurso($idCurso)
    {
        $sql = "SELECT 
        i.*,
        c.id AS id_curso,
        c.nom_curso AS nombre_curso,
        c.modalidad_curso,
        c.duracion_curso,
        c.organizador_curso,
        c.creditos_curso,
        c.fechini_curso,
        c.fechfin_curso,
        t.nom_tipocurso AS nombre_tipocurso,
        p.id AS pago_id,
        p.monto_pago,
        p.fecha_pago,
        p.estado_pago,
        a.id AS asistencia_id,
        a.asistencia,
        a.certificacion,
        a.certificado_archivo
            FROM inscripcion i
            LEFT JOIN curso c ON i.curso = c.id
            LEFT JOIN tipo_curso t ON i.tipo = t.id
            LEFT JOIN pago_cap p ON p.inscripcion = i.id
            LEFT JOIN asistencia_cap a ON a.id = i.asistencia_cap
            WHERE i.curso = ?
            ORDER BY i.id DESC;
        ";

        $query = Executor::doit($sql, [$idCurso]);
        return Model::many($query[0], new InscripcionData());
    }



    public static function buscarPorParticipante($idCurso, $texto)
    {
        $sql = "SELECT 
                i.*,
                c.nom_curso AS nombre_curso,

                -- pago_cap
                p.id AS pago_id,
                p.monto_pago,
                p.fecha_pago,
                p.estado_pago,

                -- asistencia_cap
                a.id AS asistencia_id,
                a.asistencia,
                a.certificacion,
                a.certificado_archivo

            FROM inscripcion i
            LEFT JOIN curso c ON i.curso = c.id
            LEFT JOIN pago_cap p ON p.inscripcion = i.id
            LEFT JOIN asistencia_cap a ON a.id = i.asistencia_cap

            WHERE i.curso = ?
            AND (
                i.noms_ins LIKE ? OR
                i.apaterno_ins LIKE ? OR
                i.amaterno_ins LIKE ? OR
                i.dni_ins LIKE ?
            )
            ORDER BY i.id DESC";

        $like = "%$texto%";
        $params = [$idCurso, $like, $like, $like, $like];

        $query = Executor::doit($sql, $params);
        return Model::many($query[0], new InscripcionData());
    }



    /* ============================================================
        MOSTRAR TODAS LAS INSCRIPCIONES (con nombre de curso)
    ============================================================ */
    public static function vercontenido()
    {
        $sql = "SELECT i.*, 
                       c.nom_curso AS nombre_curso
                FROM inscripcion i
                LEFT JOIN curso c ON i.curso = c.id
                ORDER BY i.id DESC";

        $query = Executor::doit($sql);
        return Model::many($query[0], new InscripcionData());
    }

    /* ============================================================
        REGISTRAR NUEVA INSCRIPCIÓN
    ============================================================ */
    public function registro()
    {
        // Registrar fecha automática
        $this->fecha_ins = date("Y-m-d H:i:s");

        $campos = [
            'noms_ins'        => $this->noms_ins,
            'apaterno_ins'    => $this->apaterno_ins,
            'amaterno_ins'    => $this->amaterno_ins,
            'dni_ins'         => $this->dni_ins,
            'telefono_ins'    => $this->telefono_ins,
            'correo_ins'      => $this->correo_ins,
            'institucion_ins' => $this->institucion_ins,
            'lugar_ins'       => $this->lugar_ins,
            'asistencia_cap'  => $this->asistencia_cap,
            'curso'           => $this->curso,
            'tipo'            => $this->tipo,
            'fecha_ins'       => $this->fecha_ins, // <-- AÑADIDO
        ];

        // No filtrar campos con "0" (solo null o vacío)
        $campos = array_filter($campos, fn($v) => $v !== null && $v !== '');

        $columnas = implode(', ', array_keys($campos));

        $valores = implode(', ', array_map(
            fn($v) => is_numeric($v) ? $v : '"' . $v . '"',
            array_values($campos)
        ));

        $sql = "INSERT INTO " . self::$tablename . " ($columnas) VALUES ($valores)";
        return Executor::doit($sql);
    }


    /* ============================================================
        ACTUALIZAR INSCRIPCIÓN
    ============================================================ */
    public function actualizar()
    {
        if (empty($this->id)) return false;

        $campos = [
            'noms_ins'        => $this->noms_ins,
            'apaterno_ins'    => $this->apaterno_ins,
            'amaterno_ins'    => $this->amaterno_ins,
            'dni_ins'         => $this->dni_ins,
            'telefono_ins'    => $this->telefono_ins,
            'correo_ins'      => $this->correo_ins,
            'institucion_ins' => $this->institucion_ins,
            'lugar_ins'       => $this->lugar_ins,
            'asistencia_cap'  => $this->asistencia_cap,
            'curso'           => $this->curso,
            'tipo'            => $this->tipo
        ];

        $campos = array_filter($campos, fn($v) => $v !== null && $v !== '');
        $set = implode(', ', array_map(
            fn($k, $v) => is_numeric($v) ? "$k = $v" : "$k = \"$v\"",
            array_keys($campos),
            array_values($campos)
        ));

        $sql = "UPDATE " . self::$tablename . " SET $set WHERE id = " . intval($this->id);
        return Executor::doit($sql);
    }

    /* ============================================================
        VER INSCRIPCIÓN POR ID
    ============================================================ */
    public static function verid($id)
    {
        $sql = "SELECT i.*, c.nom_curso AS nombre_curso
                FROM inscripcion i
                LEFT JOIN curso c ON i.curso = c.id
                WHERE i.id = :id";

        $params = [':id' => $id];
        $query = Executor::doit($sql, $params);

        return Model::one($query[0], new InscripcionData());
    }

    /* ============================================================
        ELIMINAR INSCRIPCIÓN
    ============================================================ */
    public function eliminar()
    {
        if (empty($this->id)) return false;

        $sql = "DELETE FROM " . self::$tablename . " WHERE id = " . intval($this->id);
        return Executor::doit($sql);
    }

    /* ============================================================
        CONTAR INSCRIPCIONES (opcionalmente buscar)
    ============================================================ */
    public static function contarInscripciones($buscar = "")
    {
        $sql = "SELECT COUNT(*) AS total FROM inscripcion";

        if ($buscar != "") {
            $sql .= " WHERE noms_ins LIKE \"%$buscar%\" 
                      OR dni_ins LIKE \"%$buscar%\" ";
        }

        $query = Executor::doit($sql);
        $data = Model::one($query[0], new stdClass());
        return $data->total ?? 0;
    }

    /* ============================================================
        LISTAR CON PAGINACIÓN Y BÚSQUEDA
    ============================================================ */
    public static function buscarConPaginacion($buscar, $inicio, $porPagina)
    {
        $sql = "SELECT i.*, 
                       c.nom_curso AS nombre_curso
                FROM inscripcion i
                LEFT JOIN curso c ON i.curso = c.id";

        if ($buscar != "") {
            $sql .= " WHERE i.noms_ins LIKE \"%$buscar%\" 
                      OR i.dni_ins LIKE \"%$buscar%\" ";
        }

        $sql .= " ORDER BY i.id DESC LIMIT $inicio, $porPagina";

        $query = Executor::doit($sql);
        return Model::many($query[0], new InscripcionData());
    }

    /*REPORTE*/

    public static function reporteInscritos($curso_id)
    {
        $sql = "SELECT 
                i.id,
                i.curso,                       -- ✔ AGREGADO
                i.noms_ins,
                i.apaterno_ins,
                i.amaterno_ins,
                i.dni_ins,
                i.telefono_ins,
                i.correo_ins,
                i.institucion_ins,
                i.lugar_ins,
                ac.asistencia,
                pc.estado_pago
            FROM inscripcion i
            LEFT JOIN asistencia_cap ac ON ac.id = i.asistencia_cap
            LEFT JOIN pago_cap pc ON pc.inscripcion = i.id
            WHERE i.curso = $curso_id
            ORDER BY i.apaterno_ins ASC";

        return Executor::doit($sql)[0];
    }
}
