<?php

require 'conexao.php';

$nome = $_GET['nome'] ?? '';
$id = (int)($_GET['id'] ?? 0);

function nomeRepeteEdicao(PDO $conexao, string $nome, int $idAtual): bool
{
    $sql = "SELECT COUNT(*) FROM tbartbanda WHERE nome = :nome AND id <> :id";
    $sentenca = $conexao->prepare($sql);
    $sentenca->bindValue(':nome', trim($nome));
    $sentenca->bindValue(':id', $idAtual);
    $sentenca->execute();
    return $sentenca->fetchColumn() > 0;
}

echo nomeRepeteEdicao($conexao, $nome, $id) ? "false" : "true";
exit;
?>