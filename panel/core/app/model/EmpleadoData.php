<?php

class EmpleadoData
{
    public static $tablename = "empleado";

    public $id;
    public $dni_emp;
    public $apnom_emp;   // nombre completo en un solo campo
    public $cel_emp;
    public $dir_emp;
    public $maili_emp;
    public $foto_emp;
    public $estado;

    public static function vercontenido()
    {
        $sql = "SELECT id, dni_emp, apnom_emp, cel_emp, dir_emp, maili_emp, foto_emp, estado
                FROM " . self::$tablename . "
                ORDER BY id DESC";

        $query = Executor::doit($sql);
        return Model::many($query[0], new EmpleadoData());
    }

    public static function buscarPorDniPartial($dni)
    {
        $sql = "SELECT id, dni_emp, apnom_emp, cel_emp, dir_emp, maili_emp, foto_emp, estado
                FROM " . self::$tablename . "
                WHERE dni_emp LIKE ? AND estado = 1
                LIMIT 10";

        // NOTA: Usamos $dni . "%" para buscar coincidencias que COMIENCEN con $dni
        $query = Executor::doit($sql, ["%$dni%"]);

        return Model::many($query[0], new EmpleadoData());
    }

    public function dividirNombre()
    {
        $partes = explode(" ", trim($this->apnom_emp));

        $data = [
            "ap_paterno" => "",
            "ap_materno" => "",
            "nombres" => ""
        ];

        if (count($partes) >= 3) {
            $data['ap_paterno'] = $partes[0];
            $data['ap_materno'] = $partes[1];
            $data['nombres'] = implode(" ", array_slice($partes, 2));
        } else {
            // Si no cumple el formato esperado, se devuelve todo como nombres
            $data['nombres'] = $this->apnom_emp;
        }

        return $data;
    }
}
