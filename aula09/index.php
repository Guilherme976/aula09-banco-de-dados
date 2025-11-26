<?php
session_start();

if (!$_SESSION['logado']) { // Verifica se o usuário foi logado na sessão do servidor
    header('Location: formLogin.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <h2>Bem-Vindo</h2>

    <a href="formCadastro.php">Cadastrar Itens</a><br>
    <a href="listar.php">Listar Itens</a><br>
    <a href="logout.php">Sair</a>
</body>
</html>