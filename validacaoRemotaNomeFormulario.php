<?php

require 'conexao.php';

$nome = $_GET['nome'] ?? '';

function artistaExiste(PDO $conexao, string $nome): bool // verifica se já existe um artista com o nome que veio do formulário
{
    $sql = "SELECT COUNT(*) FROM tbartbanda WHERE nome = :nome";
    $sentenca = $conexao->prepare($sql);
    $sentenca->bindValue(':nome', trim($nome));
    $sentenca->execute();
    return $sentenca->fetchColumn() > 0;
}

echo artistaExiste($conexao, $nome) ? "false" : "true";

exit;

?>