<?php
require 'conexao.php';

$nome = $_POST['nome'] ?? '';
$id = $_POST['id'] ?? '';

function usuarioExiste(PDO $conexaoUsuario, string $nome, string $id) {
    if (!empty($id)) {
        $sql = "SELECT COUNT(*) FROM tbusuarios WHERE nome = :nome AND id <> :id";
        $sentenca = $conexaoUsuario->prepare($sql);
        $sentenca->bindValue(':id', (int)$id);
    } else {
        $sql = "SELECT COUNT(*) FROM tbusuarios WHERE nome = :nome";
        $sentenca = $conexaoUsuario->prepare($sql);
    }
    
    $sentenca->bindValue(':nome', trim($nome));
    $sentenca->execute();
    return $sentenca->fetchColumn() > 0;
}

echo usuarioExiste($conexaoUsuario, $nome, $id) ? "false" : "true";
?>