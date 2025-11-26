<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = htmlspecialchars(trim($_POST['usuario']));
    $pass = htmlspecialchars(trim($_POST['senha']));

    if ($user === 'admin' && $pass === '123') {
        $_SESSION['logado'] = true; // Define que o usuário está logado na sessão do servidor (Ele entrou no server)
        header('Location: index.php');
        exit;
      
    }
    else {
        header('Location: formLogin.php');
        exit;
    }
}