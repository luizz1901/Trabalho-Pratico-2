<?php

require '../conexaoBanco/conexao.php';

function exclusao(PDO $conexao, int $id) {
    $sql = "DELETE FROM tbartbanda WHERE id = :id;";

    $sentenca = $conexao->prepare($sql);
    $sentenca->bindValue(':id', $id, PDO::PARAM_INT); 

    $sentenca->execute();
}

$idForm = (int)($_GET['id'] ?? 0);

if ($idForm > 0) {
    exclusao($conexao, $idForm);
    echo "Sucesso!";
}

$conexao = null;
exit;
?>