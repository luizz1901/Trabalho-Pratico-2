<?php

require 'conexao.php';

function artistaExiste(PDO $conexao, string $nome): bool
{
    $sql = "SELECT COUNT(*) FROM tbartbanda WHERE nome = :nome";
    $sentenca = $conexao->prepare($sql);
    $sentenca->bindValue(':nome', trim($nome));
    $sentenca->execute();
    return $sentenca->fetchColumn() > 0;
}

function nomeRepeteEdicao(PDO $conexao, string $nome, int $idAtual): bool
{
    $sql = "SELECT COUNT(*) FROM tbartbanda WHERE nome = :nome AND id <> :id";
    $sentenca = $conexao->prepare($sql);
    $sentenca->bindValue(':nome', trim($nome));
    $sentenca->bindValue(':id', $idAtual);
    $sentenca->execute();
    return $sentenca->fetchColumn() > 0;
}

function atualizar(PDO $conexao, string $nome, int $id, string $descricao, float $precoShow) {
$sql = "UPDATE tbartbanda set nome = :nome, descricao = :descricao, precoShow = :precoShow WHERE id = :id;";

$sentenca = $conexao->prepare($sql);
$sentenca->bindValue(':nome', trim($nome));
$sentenca->bindValue(':id', $id);
$sentenca->bindValue(':descricao', trim($descricao));
$sentenca->bindValue(':precoShow', $precoShow);

$sentenca->execute();

$conexao = null;
}

function buscarArtista(PDO $conexao, int $id): ?array {
    $sql = "SELECT * FROM tbartbanda WHERE id = :id";
    $sentenca = $conexao->prepare($sql);
    $sentenca->bindValue(':id', $id);
    $sentenca->execute();
    $resultado = $sentenca->fetch(PDO::FETCH_ASSOC);
    return $resultado ?: null;
}

function limparPreco(string $precoCru): float {
    $precoLimpo = str_replace(['R$', ' ', ','], ['', '', '.'], $precoCru); 
    return (float) $precoLimpo;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $novoNome = $_POST['nome'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $preco = limparPreco($_POST['preco'] ?? '0');

    if (nomeRepeteEdicao($conexao, $novoNome, $id)) {
        header("Location: editar.php?id={$id}&erro=nome_duplicado");
        exit;
    }

    atualizar($conexao, $novoNome, $id, $descricao, $preco);
    
    header("Location: tabelaArtBanda.php");
    exit;
}
$idForm = (int)($_GET['id'] ?? 0);
$artista = buscarArtista($conexao, $idForm);

if (!$artista) {
    header("Location: tabelaArtBanda.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Edição</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

    <div class="container mt-5">
        <form id="formulario1" method="post" action="editar.php">
            <h1 class="mb-5 text-white ">Formulário Edição</h1>

            <input type="hidden" name="id" value="<?= $idForm ?>">

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="flashcard">
                        <label for="nome">Novo nome</label>
                        <input name="nome" id="nome" type="text" class="form-control" placeholder="Ex: The Beatles" value="<?php echo $artista['nome'] ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="flashcard">
                        <label for="descricao">Nova descrição</label>
                        <input name="descricao" id="descricao" type="text" class="form-control"
                            placeholder="Ex: Banda de rock britânica" value="<?php echo $artista['descricao'] ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="flashcard">
                        <label for="preco">Novo preço show</label>
                        <input name="preco" id="preco" type="text" class="form-control" placeholder="Ex: 30.50 R$" value="<?php echo $artista['precoShow'] ?>">
                    </div>
                </div>
            </div>

            <div class="mt-4 text-end">
                <button type="submit" class="btn btn-primary px-4">Confirmar Edição</button>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"></script>
    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/localization/messages_pt_BR.min.js"></script>
    <script src="../js/formulario.js"></script>
</body>

</html>
<?php $conexao = null ?>