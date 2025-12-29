<?php
class CursoData
{
    public static $tablename = "curso";

    public $id;
    public $nom_curso;
    public $modalidad_curso;
    public $descripcion_curso;
    public $fechini_curso;
    public $fechfin_curso;
    public $hora_curso;
    public $lugar_curso;
    public $estado_curso;
    public $organizador_curso;
    public $certificacion_curso;
    public $duracion_curso;
    public $costo_curso;
    public $creditos_curso;
    public $foto_curso;
    public $tipo_curso;
    public $creado_por;
    public $fecha_creacion;
    public $fecha_modificacion;

    //  Mostrar todos los cursos con nombre de tipo
    public static function vercontenido()
    {
        $sql = "SELECT c.*, 
                   t.nom_tipocurso AS nombre_tipo
            FROM curso c
            LEFT JOIN tipo_curso t ON c.tipo_curso = t.id
            ORDER BY c.id DESC";

        $query = Executor::doit($sql);
        return Model::many($query[0], new CursoData());
    }

    public function tieneInscripciones()
    {
        // Obtener la conexión PDO desde tu clase Database
        $pdo = Database::getInstance()->getConnection();

        $sql = "SELECT COUNT(*) as count FROM inscripcion WHERE curso = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$this->id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['count'] > 0; // true si hay inscripciones
    }

    //  Registrar nuevo curso
    public function registro()
    {

        if (!$this->estado_curso) $this->estado_curso = 'vigente';
        if ($this->certificacion_curso === null) $this->certificacion_curso = 0;

        // Asegurar numeración
        if ($this->costo_curso !== null && $this->costo_curso !== '') {
            $this->costo_curso = floatval($this->costo_curso);
        }

        $campos = [
            'nom_curso' => $this->nom_curso,
            'modalidad_curso' => $this->modalidad_curso,
            'descripcion_curso' => $this->descripcion_curso,
            'fechini_curso' => $this->fechini_curso,
            'fechfin_curso' => $this->fechfin_curso,
            'hora_curso' => $this->hora_curso,
            'lugar_curso' => $this->lugar_curso,
            'estado_curso' => $this->estado_curso,
            'organizador_curso' => $this->organizador_curso,
            'certificacion_curso' => $this->certificacion_curso,
            'duracion_curso' => $this->duracion_curso,
            'costo_curso' => $this->costo_curso,
            'creditos_curso' => $this->creditos_curso,  // ← le faltaba
            'foto_curso' => $this->foto_curso,
            'tipo_curso' => $this->tipo_curso,
            'creado_por' => $this->creado_por,
            'fecha_creacion' => date('Y-m-d H:i:s')
        ];

        $campos = array_filter($campos, fn($v) => $v !== null && $v !== '');
        $columnas = implode(', ', array_keys($campos));
        $valores = implode(', ', array_map(fn($v) => is_numeric($v) ? $v : '"' . $v . '"', array_values($campos)));

        $sql = "INSERT INTO curso ($columnas) VALUES ($valores)";
        return Executor::doit($sql);
    }


    // Actualizar curso existente
    public function actualizar()
    {
        $campos = [
            'nom_curso' => $this->nom_curso,
            'modalidad_curso' => $this->modalidad_curso,
            'descripcion_curso' => $this->descripcion_curso,
            'fechini_curso' => $this->fechini_curso,
            'fechfin_curso' => $this->fechfin_curso,
            'hora_curso' => $this->hora_curso,
            'lugar_curso' => $this->lugar_curso,
            'estado_curso' => $this->estado_curso,
            'organizador_curso' => $this->organizador_curso,
            'certificacion_curso' => $this->certificacion_curso,
            'duracion_curso' => $this->duracion_curso,
            'costo_curso' => $this->costo_curso,
            'creditos_curso' => $this->creditos_curso,
            'foto_curso' => $this->foto_curso,
            'tipo_curso' => $this->tipo_curso,
            'fecha_modificacion' => date('Y-m-d H:i:s')
        ];

        $campos = array_filter($campos, fn($v) => $v !== null && $v !== '');
        $set = implode(', ', array_map(fn($k, $v) => is_numeric($v) ? "$k = $v" : "$k = \"$v\"", array_keys($campos), array_values($campos)));

        if (empty($this->id)) return false;

        $sql = "UPDATE " . self::$tablename . " SET $set WHERE id = " . intval($this->id);
        return Executor::doit($sql);
    }

    // Ver un curso por ID
    public static function verid($id)
    {
        $sql = "SELECT c.*, t.nom_tipocurso AS nombre_tipo
            FROM curso c
            LEFT JOIN tipo_curso t ON c.tipo_curso = t.id
            WHERE c.id = :id";

        $params = [':id' => $id];
        $query = Executor::doit($sql, $params);

        return Model::one($query[0], new CursoData());
    }


    // Eliminar curso
    public function eliminar()
    {
        if (empty($this->id)) return false;
        $sql = "DELETE FROM " . self::$tablename . " WHERE id = " . intval($this->id);
        return Executor::doit($sql);
    }

    public static function contarCursos($buscar = "")
    {
        $sql = "SELECT COUNT(*) AS total FROM curso";

        if ($buscar != "") {
            $sql .= " WHERE nom_curso LIKE \"%$buscar%\" ";
        }

        $query = Executor::doit($sql);
        $data = Model::one($query[0], new stdClass());

        return $data->total ?? 0;
    }

    public static function buscarConPaginacion($buscar, $inicio, $porPagina)
    {
        $sql = "SELECT c.*, 
                   t.nom_tipocurso AS nombre_tipo
            FROM curso c
            LEFT JOIN tipo_curso t ON c.tipo_curso = t.id";

        if ($buscar != "") {
            $sql .= " WHERE c.nom_curso LIKE \"%$buscar%\" ";
        }

        $sql .= " ORDER BY c.id DESC LIMIT $inicio, $porPagina";

        $query = Executor::doit($sql);
        return Model::many($query[0], new CursoData());
    }

    public static function actualizarEstadoAutomatico($curso)
    {
        $hoy = date("Y-m-d");

        // Si no tiene fecha de fin, no hacemos nada
        if (!$curso->fechfin_curso) return $curso;

        if ($curso->fechfin_curso < $hoy) {
            // Ya terminó → debe estar FINALIZADO
            $nuevoEstado = 'finalizado';
        } else {
            // Aún no ha terminado → debe estar VIGENTE
            $nuevoEstado = 'vigente';
        }

        // Si el estado es diferente, actualizar en BD
        if ($curso->estado_curso !== $nuevoEstado) {
            $sql = "UPDATE curso SET estado_curso = ? WHERE id = ?";
            Executor::doit($sql, [$nuevoEstado, $curso->id]);
            $curso->estado_curso = $nuevoEstado;
        }

        return $curso;
    }

    //PUBLIC
    public static function cursoDestacado()
    {
        // 1. Buscar curso vigente más próximo a finalizar, ordenado por fecha de creación (más reciente)
        $sql1 = "SELECT * FROM curso
             WHERE estado_curso = 'vigente'
             AND fechfin_curso >= CURDATE()
             ORDER BY fecha_creacion DESC, fechfin_curso ASC
             LIMIT 1";

        $query1 = Executor::doit($sql1);
        $cursoVigente = Model::one($query1[0], new CursoData());

        if ($cursoVigente) {
            return $cursoVigente;
        }

        // 2. Fallback → buscar el último curso finalizado (más reciente creado)
        $sql2 = "SELECT * FROM curso
             WHERE estado_curso = 'finalizado'
             ORDER BY fecha_creacion DESC, fechfin_curso DESC
             LIMIT 1";

        $query2 = Executor::doit($sql2);
        $cursoFinalizado = Model::one($query2[0], new CursoData());

        if ($cursoFinalizado) {
            return $cursoFinalizado;
        }

        // 3. Si no hay nada → retornar null
        return null;
    }


    public static function cursosDestacados($limite = 3)
    {
        $hoy = date("Y-m-d");

        // 1. Buscar cursos vigentes
        $sqlVigentes = "SELECT c.*, t.nom_tipocurso AS nombre_tipo
                    FROM curso c
                    LEFT JOIN tipo_curso t ON c.tipo_curso = t.id
                    WHERE c.estado_curso = 'vigente'
                    AND c.fechfin_curso >= ?
                    ORDER BY c.fechfin_curso ASC, c.fecha_creacion DESC
                    LIMIT $limite";

        $vigentes = Executor::doit($sqlVigentes, [$hoy]);
        $vigentes = Model::many($vigentes[0], new CursoData());

        // Si ya hay suficientes
        if (count($vigentes) >= $limite) {
            return $vigentes;
        }

        // 2. Buscar finalizados si faltan
        $faltan = $limite - count($vigentes);

        $sqlFinalizados = "SELECT c.*, t.nom_tipocurso AS nombre_tipo
                       FROM curso c
                       LEFT JOIN tipo_curso t ON c.tipo_curso = t.id
                       WHERE c.estado_curso = 'finalizado'
                       ORDER BY c.fechfin_curso DESC
                       LIMIT $faltan";

        $finalizados = Executor::doit($sqlFinalizados);
        $finalizados = Model::many($finalizados[0], new CursoData());

        // Resultado combinado
        $resultados = array_merge($vigentes, $finalizados);

        // 3. Devolver array vacío si no hay ninguno
        return $resultados ?: [];
    }



    public static function buscarPublico($buscar = "", $tipos = [], $estado = "")
    {
        $sql = "SELECT c.*, t.nom_tipocurso AS nombre_tipo 
            FROM curso c
            LEFT JOIN tipo_curso t ON c.tipo_curso = t.id
            WHERE 1 = 1";

        $params = [];

        if ($buscar !== "") {
            $sql .= " AND c.nom_curso LIKE ?";
            $params[] = "%$buscar%";
        }

        // FILTRAR POR VARIOS TIPOS
        if (!empty($tipos) && is_array($tipos)) {
            $placeholders = implode(",", array_fill(0, count($tipos), "?"));
            $sql .= " AND c.tipo_curso IN ($placeholders)";
            foreach ($tipos as $tp) {
                $params[] = $tp;
            }
        }

        if ($estado !== "") {
            $sql .= " AND c.estado_curso = ?";
            $params[] = $estado;
        }

        $sql .= " ORDER BY c.fechini_curso DESC";

        $query = Executor::doit($sql, $params);
        return Model::many($query[0], new CursoData());
    }

    /*REPORTE*/
    public static function reporteRecaudacion($modalidad = null, $estado = null, $tipo = null, $curso_id = null)
    {
        $sql = "SELECT 
            c.id,
            c.nom_curso,
            c.organizador_curso,
            c.hora_curso,
            c.estado_curso,
            t.nom_tipocurso AS tipo,
            c.modalidad_curso,
            c.fechini_curso,
            c.fechfin_curso,
            c.costo_curso,
            IFNULL(SUM(pc.monto_pago), 0) AS total_recaudacion
        FROM curso c
        LEFT JOIN tipo_curso t ON t.id = c.tipo_curso
        LEFT JOIN inscripcion i ON i.curso = c.id
        LEFT JOIN pago_cap pc ON pc.inscripcion = i.id 
              AND pc.estado_pago = 'confirmado'
        WHERE 1 ";

        if ($modalidad != "") {
            $sql .= " AND c.modalidad_curso = '$modalidad' ";
        }
        if ($estado != "") {
            $sql .= " AND c.estado_curso = '$estado' ";
        }
        if ($tipo != "") {
            $sql .= " AND c.tipo_curso = $tipo ";
        }
        if ($curso_id != "") {
            $sql .= " AND c.id = $curso_id ";
        }

        $sql .= " GROUP BY c.id ORDER BY c.id DESC";

        return Executor::doit($sql)[0];
    }
}
