<?php
session_start();

$db = new PDO('sqlite:aula5.sqlite');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nameItem = htmlspecialchars(trim($_POST['nomeItem']));
    $descricao = htmlspecialchars(trim($_POST['descricao']));

    if (isset($nameItem) && isset($descricao) && !empty($nameItem) && !empty($descricao)) {

         // Cadastrar usuário

         $sttmt = $db->prepare("INSERT INTO itens (nome, descricao) VALUES (:nome, :descricao)");
         $sttmt->bindParam(':nome', $nameItem);
         $sttmt->bindParam(':descricao', $descricao);
 
         try{
             $sttmt->execute();
             header("Location:listar.php");
         } catch(Exception $e) {
             exit("Erro: ". $e->getMessage());
         }
    }
}
