<?php
class AsistenciaCapData
{
    public static $tablename = "asistencia_cap";

    public $id;
    public $asistencia;          // 0 o 1
    public $certificacion;       // 0 o 1
    public $certificado_archivo; // nombre del archivo del certificado

    /* ============================================================
        MOSTRAR TODAS LAS ASISTENCIAS
    ============================================================ */
    public static function vercontenido()
    {
        $sql = "SELECT * FROM " . self::$tablename . " ORDER BY id DESC";
        $query = Executor::doit($sql);
        return Model::many($query[0], new AsistenciaCapData());
    }

    public static function verPorInscripcion($inscripcion_id)
    {
        $sql = "SELECT sesion_num, asistencia 
            FROM asistencia_sesion 
            WHERE inscripcion_id = :id
            ORDER BY sesion_num";
        $params = [':id' => $inscripcion_id];
        $query = Executor::doit($sql, $params);
        $res = [];
        while ($row = $query[0]->fetch(PDO::FETCH_ASSOC)) {
            $res[$row['sesion_num']] = $row['asistencia'];
        }
        return $res;
    }


    /* ============================================================
        REGISTRAR NUEVA ASISTENCIA
    ============================================================ */
    public function registro()
    {
        $campos = [
            'asistencia'        => $this->asistencia,
            'certificacion'     => $this->certificacion,
            'certificado_archivo' => $this->certificado_archivo
        ];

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
        ACTUALIZAR ASISTENCIA
    ============================================================ */
    public function actualizar()
    {
        if (empty($this->id)) return false;

        $campos = [
            'asistencia'        => $this->asistencia,
            'certificacion'     => $this->certificacion,
            'certificado_archivo' => $this->certificado_archivo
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
        VER ASISTENCIA POR ID
    ============================================================ */
    public static function verid($id)
    {
        $sql = "SELECT * FROM " . self::$tablename . " WHERE id = :id";
        $params = [':id' => $id];
        $query = Executor::doit($sql, $params);
        return Model::one($query[0], new AsistenciaCapData());
    }

}
