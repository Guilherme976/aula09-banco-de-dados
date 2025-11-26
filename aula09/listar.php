<?php
session_start();

if (!$_SESSION['logado']) {
    header('Location: formLogin.php');
}

$dados = json_decode(file_get_contents('data.json'),true);
$db = new PDO('sqlite:aula5.sqlite');

$result = $db->query("SELECT * FROM itens");
$result = $result->fetchAll();


if (!$result) {
    echo "Erro ao executar a consulta: " . $db->lastErrorMsg();
    exit;
}

if (count($result) === 0) {
   echo "Nenhum item cadastrado.";
}

?>
<h1>Listagens de Itens Cadastrados</h1>
   <table border="1">
      <tr>
           <th>ID</th>
           <th>Nome</th>
           <th>Descrição</th>
      </tr>
       <?php

       foreach ($result as $row) {
           echo "<tr>";
           echo "<td>" . $row['id'] . "</td>";
           echo "<td>" . $row['nome'] . "</td>";
           echo "<td>" . $row['descricao'] . "</td>";
       }  
       ?>
      </table>

