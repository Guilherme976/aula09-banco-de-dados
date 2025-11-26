<?php
session_start();

if (!$_SESSION['logado']) {
    header('Location: formLogin.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Itens</title>

</head>
<body>
    <h1>Cadastro de Itens</h1>
    
    <form action="cadastro.php" method="POST" onsubmit="return validar()">
        <input type="text" name="nomeItem" placeholder="Nome do item"><br>
        <input type="text" name="descricao" placeholder="Descrição"><br>
        <input type="submit" value="Cadastrar">
    </form><br>
    
    <a href="index.php">Início</a><br>
    <a href="listar.php">Listar Itens</a><br>
    <script src="js/validacao.js"></script>
</body>
</html>