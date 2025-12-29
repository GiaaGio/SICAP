<?php
class PagoCapData
{
    public static $tablename = "pago_cap";

    public $id;
    public $monto_pago;
    public $fecha_pago;
    public $estado_pago;   // 'porconfirmar' o 'confirmado'
    public $inscripcion;   // FK a tabla inscripcion

    /* ============================================================
        MOSTRAR TODOS LOS PAGOS (con información del inscrito)
    ============================================================ */
    public static function vercontenido()
    {
        $sql = "SELECT p.*, i.noms_ins AS nombre_inscrito
                FROM pago_cap p
                LEFT JOIN inscripcion i ON p.inscripcion = i.id
                ORDER BY p.id DESC";

        $query = Executor::doit($sql);
        return Model::many($query[0], new PagoCapData());
    }

    /* ============================================================
        REGISTRAR NUEVO PAGO
    ============================================================ */
    public function registro()
    {
        if (empty($this->fecha_pago)) {
            $this->fecha_pago = date("Y-m-d");
        }

        $campos = [
            'monto_pago'   => $this->monto_pago,
            'fecha_pago'   => $this->fecha_pago,
            'estado_pago'  => $this->estado_pago,
            'inscripcion'  => $this->inscripcion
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
        ACTUALIZAR PAGO
    ============================================================ */
    public function actualizar()
    {
        if (empty($this->id)) return false;

        $campos = [
            'monto_pago'   => $this->monto_pago,
            'fecha_pago'   => $this->fecha_pago,
            'estado_pago'  => $this->estado_pago,
            'inscripcion'  => $this->inscripcion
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
        VER PAGO POR ID
    ============================================================ */
    public static function verid($id)
    {
        $sql = "SELECT p.*, i.noms_ins AS nombre_inscrito
                FROM pago_cap p
                LEFT JOIN inscripcion i ON p.inscripcion = i.id
                WHERE p.id = :id";

        $params = [':id' => $id];
        $query = Executor::doit($sql, $params);

        return Model::one($query[0], new PagoCapData());
    }

    public static function veridPorInscripcion($inscripcion)
    {
        $sql = "SELECT * FROM " . self::$tablename . " WHERE inscripcion = :id LIMIT 1";
        $params = [':id' => $inscripcion];
        $query = Executor::doit($sql, $params);
        return Model::one($query[0], new PagoCapData());
    }
}
