<?php

if (isset($_POST["usuario"]) && isset($_POST["password"])) {
    $usuario_var = $_POST["usuario"];
    $password_var = $_POST["password"];

    $sql = "SELECT id, usuario, password, tipo, estuempleado, token, estado, nivel FROM usuarios WHERE usuario = :usuario";
    $params = [':usuario' => $usuario_var];

    $result = Executor::doit($sql, $params);
    if ($result[0]->rowCount() > 0) {
        while ($row = $result[0]->fetch(PDO::FETCH_ASSOC)) {
            if (password_verify($password_var, $row['password'])) {
                $_SESSION['userid'] = $row['id'];
                header("Location: ./");
                exit;
            }
        }
    }
    header("Location: ./?error=1");
    exit;
} else {
    header("Location: ./");
    exit;
}
