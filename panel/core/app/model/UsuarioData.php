<?php
class UsuarioData
{
    public static $tablename = "usuarios";

    public $id;
    public $usuario;
    public $password;
    public $tipo;          // por defecto 1
    public $estuempleado;  // id del empleado
    public $token;
    public $estado;
    public $nivel;         // 1 = Administrador, 2 = Colaborador
    public $emp_nombre;

    public $empleado_foto;


    public static function vercontenido($q = "", $page = 1, $per_page = 10)
    {
        $offset = ($page - 1) * $per_page;

        // Sanitizamos la búsqueda
        $q = addslashes(trim($q));

        // Filtro opcional
        $where = "";
        if ($q !== "") {
            $where = "WHERE u.usuario LIKE '%$q%' 
                  OR e.apnom_emp LIKE '%$q%'";
        }

        // --- Obtener total ---
        $sqlCount = "SELECT COUNT(*) AS total
                 FROM usuarios u
                 LEFT JOIN empleado e ON u.estuempleado = e.id
                 $where";

        $countResult = Executor::doit($sqlCount);
        $total = $countResult[0]->fetch(PDO::FETCH_ASSOC)['total'];

        // --- Obtener registros paginados ---
        $sql = "SELECT u.*,
                   e.apnom_emp AS emp_nombre,
                   e.foto_emp AS empleado_foto
            FROM usuarios u
            LEFT JOIN empleado e ON u.estuempleado = e.id
            $where
            ORDER BY u.id DESC
            LIMIT $offset, $per_page";

        $query = Executor::doit($sql);
        $usuarios = Model::many($query[0], new UsuarioData());

        return [
            "data" => $usuarios,
            "total" => $total,
            "page" => $page,
            "per_page" => $per_page
        ];
    }



    // Registrar un nuevo usuario
    public function registro()
    {
        // tipo siempre será 1 por defecto
        $this->tipo = 1;

        $campos = [
            'usuario' => $this->usuario,
            'password' => password_hash($this->password, PASSWORD_DEFAULT),
            'tipo' => $this->tipo,
            'estuempleado' => $this->estuempleado,
            'token' => $this->token,
            'estado' => $this->estado,
            'nivel' => $this->nivel
        ];

        $campos = array_filter($campos, fn($v) => $v !== null && $v !== '');
        $columnas = implode(', ', array_keys($campos));
        $valores = implode(', ', array_map(fn($v) => is_numeric($v) ? $v : '"' . addslashes($v) . '"', array_values($campos)));

        $sql = "INSERT INTO " . self::$tablename . " ($columnas) VALUES ($valores)";
        return Executor::doit($sql);
    }

    // Actualizar usuario existente
    public function actualizar()
    {

        // Solo actualizar estos campos:
        // usuario, password (si viene), estado, nivel

        $campos = [
            'usuario' => $this->usuario,
            'estado'  => $this->estado,
            'nivel'   => $this->nivel
        ];

        // Si se envía una nueva contraseña, se actualiza
        if (!empty($this->password)) {
            $campos['password'] = password_hash($this->password, PASSWORD_DEFAULT);
        }

        // Filtrar valores vacíos
        $campos = array_filter($campos, fn($v) => $v !== null && $v !== '');

        // Construir SET del SQL
        $set = implode(', ', array_map(
            fn($k, $v) => is_numeric($v)
                ? "$k = $v"
                : "$k = \"" . addslashes($v) . "\"",
            array_keys($campos),
            array_values($campos)
        ));

        if (empty($this->id)) return false;

        $sql = "UPDATE " . self::$tablename . " SET $set WHERE id = " . intval($this->id);
        return Executor::doit($sql);
    }


    // Ver un usuario por ID (también con datos del empleado)
    public static function verid($id)
    {
        $sql = "SELECT u.*,
                       e.apnom_emp AS emp_nombre,
                       e.foto_emp AS empleado_foto
                FROM " . self::$tablename . " u
                LEFT JOIN empleado e ON u.estuempleado = e.id
                WHERE u.id = :id";
        $params = [':id' => $id];
        $query = Executor::doit($sql, $params);
        return Model::one($query[0], new UsuarioData());
    }

    // Eliminar usuario
    public function eliminar()
    {
        if (empty($this->id)) return false;
        $sql = "DELETE FROM " . self::$tablename . " WHERE id = " . intval($this->id);
        return Executor::doit($sql);
    }
    public static function ultimosUsuarios($limit = 3)
    {
        $sql = "SELECT 
                u.id,
                u.usuario,
                u.nivel,
                e.apnom_emp AS emp_nombre,
                e.foto_emp AS empleado_foto
            FROM usuarios u
            LEFT JOIN empleado e ON u.estuempleado = e.id
            ORDER BY u.id DESC
            LIMIT {$limit}";

        $query = Executor::doit($sql);
        return $query[0]->fetchAll(PDO::FETCH_ASSOC);
    }
}
