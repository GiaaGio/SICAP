<?php
class DashboardData
{

    // Cursos TOTAL
    public static function totalCursosVigentes()
    {
        $sql = "SELECT COUNT(*) AS total
            FROM curso
            WHERE estado_curso = 'vigente'";

        $query = Executor::doit($sql);
        return intval($query[0]->fetch(PDO::FETCH_ASSOC)['total']);
    }

    // Cursos AUMENTO
    public static function cursosCreadosHoy()
    {
        $sql = "SELECT COUNT(*) AS total
            FROM curso
            WHERE DATE(fecha_creacion) = CURDATE()";

        $query = Executor::doit($sql);
        return intval($query[0]->fetch(PDO::FETCH_ASSOC)['total']);
    }

    public static function cursosCreadosAyer()
    {
        $sql = "SELECT COUNT(*) AS total
            FROM curso
            WHERE DATE(fecha_creacion) = DATE_SUB(CURDATE(), INTERVAL 1 DAY)";

        $query = Executor::doit($sql);
        return intval($query[0]->fetch(PDO::FETCH_ASSOC)['total']);
    }

    public static function incrementoCursos($hoy, $ayer)
    {
        $dif = $hoy - $ayer;

        if ($dif <= 0) return "";

        if ($dif > 5) $dif = 5;

        return "<span class='incremento'>+$dif</span>";
    }

    // Inscripciones TOTAL
    public static function totalInscripcionesHoy()
    {
        $sql = "SELECT COUNT(*) AS total
            FROM inscripcion
            WHERE fecha_ins >= CURDATE()
              AND fecha_ins < DATE_ADD(CURDATE(), INTERVAL 1 DAY)";

        $req = Executor::doit($sql);
        $row = $req[0]->fetch(PDO::FETCH_OBJ);

        return intval($row->total ?? 0);
    }


    // Inscripciones AUMENTO
    public static function totalInscripcionesAyer()
    {
        $sql = "SELECT COUNT(*) AS total
            FROM inscripcion
            WHERE fecha_ins >= DATE_SUB(CURDATE(), INTERVAL 1 DAY)
              AND fecha_ins < CURDATE()";

        $req = Executor::doit($sql);
        $row = $req[0]->fetch(PDO::FETCH_OBJ);

        return intval($row->total ?? 0);
    }


    public static function totalInscripciones()
    {
        $sql = "SELECT COUNT(*) AS total FROM inscripcion";
        $req = Executor::doit($sql);
        // FIX: Use FETCH_ASSOC consistently
        return intval($req[0]->fetch(PDO::FETCH_ASSOC)['total'] ?? 0);
    }

    public static function incrementoInscripciones($hoy, $ayer)
    {
        $dif = $hoy - $ayer;

        if ($dif <= 0) return "";

        if ($dif > 5) $dif = 5;

        return "<span class='incremento'>+$dif</span>";
    }

    // Usuarios TOTAL
    public static function totalUsuarios()
    {
        $sql = "SELECT COUNT(*) AS total FROM usuarios";
        $query = Executor::doit($sql);
        return intval($query[0]->fetch(PDO::FETCH_ASSOC)['total']);
    }

    // Recaudado TOTAL
    public static function totalRecaudacion()
    {
        // Obtener el año y mes actual
        $mesActual = date('m'); // Obtiene el mes actual en formato '01' a '12'
        $anioActual = date('Y'); // Obtiene el año actual en formato '2025'

        // Consulta SQL para obtener la recaudación del mes actual
        $sql = "SELECT SUM(monto_pago) AS total
            FROM pago_cap
            WHERE estado_pago = 'confirmado'
            AND MONTH(fecha_pago) = :mes
            AND YEAR(fecha_pago) = :anio";

        // Preparar y ejecutar la consulta con parámetros
        $query = Executor::doit($sql, array(
            ':mes' => $mesActual,
            ':anio' => $anioActual
        ));

        // Obtener el total recaudado
        $totalRecaudacion = floatval($query[0]->fetch(PDO::FETCH_ASSOC)['total']);

        // Obtener el nombre del mes en español
        $nombreMes = date('M', strtotime("$anioActual-$mesActual-01")); // 'M' devuelve el nombre abreviado del mes (por ej: 'Jan', 'Feb', 'Mar')

        // Convertir el nombre del mes en formato español si es necesario
        $meses = [
            'Jan' => 'Ene',
            'Feb' => 'Feb',
            'Mar' => 'Mar',
            'Apr' => 'Abr',
            'May' => 'May',
            'Jun' => 'Jun',
            'Jul' => 'Jul',
            'Aug' => 'Ago',
            'Sep' => 'Sep',
            'Oct' => 'Oct',
            'Nov' => 'Nov',
            'Dec' => 'Dic'
        ];
        $mesActualNombre = isset($meses[$nombreMes]) ? $meses[$nombreMes] : $nombreMes;

        // Crear el formato del mes en un <span> con la clase 'incremento'
        $mesSpan = "<span class='mes'>- $mesActualNombre</span>";

        // Retornar el total y el mes con el formato del <span>
        return [
            'total' => $totalRecaudacion,
            'mes' => $mesSpan
        ];
    }


    //Cursos reciente (3)
    public static function cursosRecientes()
    {
        $sql = "
        SELECT 
            c.id,
            c.nom_curso,
            c.modalidad_curso,
            c.foto_curso,
            c.fecha_creacion,
            (
                SELECT COUNT(*) 
                FROM inscripcion i 
                WHERE i.curso = c.id
            ) AS total_inscripciones
        FROM curso c
        WHERE c.estado_curso = 'vigente'
        ORDER BY c.fecha_creacion DESC
        LIMIT 3
    ";

        $query = Executor::doit($sql);
        return $query[0]->fetchAll(PDO::FETCH_ASSOC);
    }

    //Chart de recaudación
    public static function recaudacionPorMes($anio)
    {
        $sql = "SELECT 
                MONTH(fecha_pago) AS mes,
                SUM(monto_pago) AS total
            FROM pago_cap
            WHERE estado_pago = 'confirmado'
              AND YEAR(fecha_pago) = $anio
            GROUP BY MONTH(fecha_pago)
            ORDER BY mes ASC";

        $query = Executor::doit($sql);
        return $query[0]->fetchAll(PDO::FETCH_ASSOC);
    }
}
