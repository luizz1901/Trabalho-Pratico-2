<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

require 'conexao.php';

$idUsuarioLogado = (int) $_SESSION['id'];

function exclusao(PDO $conexaoUsuario, int $id) {
    $sql = "DELETE FROM tbusuarios WHERE id = :id;";

    $sentenca = $conexaoUsuario->prepare($sql);
    $sentenca->bindValue(':id', $id, PDO::PARAM_INT); 

    $sentenca->execute();
}

if ($idUsuarioLogado > 0) {

    exclusao($conexaoUsuario, $idUsuarioLogado);
    session_destroy();
    
    header("Location: login.php?sucesso=excluido");
    exit;
}

$conexaoUsuario = null;
exit;
?>