<?php

class EstudianteData
{
    public static $tablename = "estudiante";

    public $id;
    public $ubdistrito;
    public $dni_est;
    public $ap_est;
    public $am_est;
    public $nom_est;
    public $sex_est;
    public $cel_est;
    public $ubigeodir_est;
    public $ubigeonac_est;
    public $dir_est;
    public $mailp_est;
    public $maili_est;
    public $fecnac_est;
    public $foto_est;
    public $estado;

    public static function vercontenido()
    {
        $sql = "SELECT * FROM " . self::$tablename . " ORDER BY id DESC";
        $query = Executor::doit($sql);

        return Model::many($query[0], new EstudianteData());
    }

    public static function verid($id)
    {
        $sql = "SELECT * FROM " . self::$tablename . " WHERE id = ?";
        $query = Executor::doit($sql, [$id]);

        return Model::one($query[0], new EstudianteData());
    }
    
    public static function buscarPorDniPartial($dni)
    {
        // NOTA: Seleccionamos solo las columnas que necesitamos para el JSON
        $sql = "SELECT id, dni_est, nom_est, ap_est, am_est, cel_est, maili_est
                FROM " . self::$tablename . " 
                WHERE dni_est LIKE ? AND estado = 1
                LIMIT 10";
        
        // NOTA: Usamos $dni . "%" para buscar coincidencias que COMIENCEN con $dni
        $query = Executor::doit($sql, [$dni . "%"]);

        return Model::many($query[0], new EstudianteData());
    }
}
