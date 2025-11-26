<?php
session_start(); // Inicia uma sessão no servidor
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Página de login</h1>

    <form action="login.php" method="POST">
        <input type="text" name="usuario" placeholder="Usuário"><br>
        <input type="password" name="senha" placeholder="Senha"><br>
        <input type="submit" value="Entrar">
    </form>

</body>
</html>