<?php
class TipoData
{
    public static $tablename = "tipo_curso";

    public $id;
    public $nom_tipocurso;

    // Ver todos los tipos de curso
    public static function vercontenido()
    {
        $sql = "SELECT id, nom_tipocurso FROM " . self::$tablename;
        $query = Executor::doit($sql);
        return Model::many($query[0], new TipoData());
    }

    // Ver un tipo de curso por ID
    public static function verId($id)
    {
        $sql = "SELECT * FROM " . self::$tablename . " WHERE id = $id";
        $query = Executor::doit($sql);
        return Model::one($query[0], new TipoData());
    }
}
