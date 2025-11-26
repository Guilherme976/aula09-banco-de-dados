<?php
// Conecta ou cria se não exitir.
$db = new PDO('sqlite:aula5.sqlite');

$db->exec("
  CREATE TABLE IF NOT EXISTS itens (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    descricao TEXT NOT NULL
  )
");

echo "Banco de dados criado com sucesso!";