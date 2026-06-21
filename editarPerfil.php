<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

require 'conexao.php';

$idUsuarioLogado = (int) $_SESSION['id'];

function nomeRepeteEdicao(PDO $conexaoUsuario, string $nome, int $idAtual): bool
{
    $sql = "SELECT COUNT(*) FROM tbusuarios WHERE nome = :nome AND id <> :id";
    $sentenca = $conexaoUsuario->prepare($sql);
    $sentenca->bindValue(':nome', trim($nome));
    $sentenca->bindValue(':id', $idAtual);
    $sentenca->execute();
    return $sentenca->fetchColumn() > 0;
}

function atualizarPerfil(PDO $conexaoUsuario, int $id, string $nome, string $senha, string $caminhoFoto)
{
    $sql = "UPDATE tbusuarios SET nome = :nome, senha = :senha, foto = :foto WHERE id = :id";
    $sentenca = $conexaoUsuario->prepare($sql);
    $sentenca->bindValue(':nome', trim($nome));
    $sentenca->bindValue(':senha', $senha);
    $sentenca->bindValue(':foto', $caminhoFoto);
    $sentenca->bindValue(':id', $id);
    $sentenca->execute();
}

function buscarUsuarioLogado(PDO $conexaoUsuario, int $id): ?array
{
    $sql = "SELECT * FROM tbusuarios WHERE id = :id";
    $sentenca = $conexaoUsuario->prepare($sql);
    $sentenca->bindValue(':id', $id);
    $sentenca->execute();
    $resultado = $sentenca->fetch(PDO::FETCH_ASSOC);
    return $resultado ?: null;
}

$usuario = buscarUsuarioLogado($conexaoUsuario, $idUsuarioLogado);

if (!$usuario) {
    header("Location: login.php");
    exit;
}

$urlOrigem = $_SERVER['HTTP_REFERER'] ?? 'formulario.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novoNome = $_POST['nome'] ?? '';
    $novaSenha = $_POST['senha'] ?? '';
    $urlRedirecionamento = $_POST['url_origem'] ?? 'formulario.php';
    $caminhoFotoFinal = $usuario['foto'];

    if (nomeRepeteEdicao($conexaoUsuario, $novoNome, $idUsuarioLogado)) {
        header("Location: editarPerfil.php?erro=nome_duplicado");
        exit;
    }

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $arquivoFoto = $_FILES['foto'];
        $nomeOriginal = $arquivoFoto['name'];
        $extensaoArquivo = pathinfo($nomeOriginal, PATHINFO_EXTENSION);
        $novoNomeArquivo = uniqid() . '.' . $extensaoArquivo;
        $tempArquivo = $arquivoFoto['tmp_name'];
        $caminhoArquivo = "../arquivos/" . $novoNomeArquivo;

        if (move_uploaded_file($tempArquivo, $caminhoArquivo)) {
            $caminhoFotoFinal = $caminhoArquivo;
        }
    }

    atualizarPerfil($conexaoUsuario, $idUsuarioLogado, $novoNome, $novaSenha, $caminhoFotoFinal);

    $_SESSION['nome'] = $novoNome;
    $_SESSION['foto'] = $caminhoFotoFinal;

    header("Location: " . $urlRedirecionamento);
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Meu Perfil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body class="bg-black text-white">

    <nav class="navbar navbar-expand-lg navbar-dark bg-danger mb-4 border-bottom border-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="tabelaArtBanda.php">PW II</a>
            <div class="navbar-nav me-auto">
                <a class="nav-link" href="tabelaArtBanda.php">Lista de Artistas</a>
                <a class="nav-link" href="cadastrarUsuario.php">Cadastrar Novo Usuário</a>
            </div>

            <div class="d-flex align-items-center text-white">
                <span class="me-2">Olá, <strong><?php echo htmlspecialchars($_SESSION['nome']); ?></strong>!</span>
                <?php if (!empty($_SESSION['foto'])): ?>
                    <img src="<?php echo htmlspecialchars($_SESSION['foto']); ?>" alt="Foto de perfil"
                        class="rounded-circle border border-white" style="width: 40px; height: 40px; object-fit: cover;">
                <?php endif; ?>
                <a class="btn btn-sm btn-outline-light ms-3" href="login.php">Sair</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <form id="formulario1" method="post" action="editarPerfil.php" enctype="multipart/form-data">
            <h1 class="mb-5 text-white">Editar Meu Perfil</h1>

            <input type="hidden" name="url_origem" value="<?php echo htmlspecialchars($urlOrigem); ?>">
            <input type="hidden" name="id" value="<?php echo $idUsuarioLogado; ?>">

            <?php if (isset($_GET['erro']) && $_GET['erro'] === 'nome_duplicado'): ?>
                <div class="alert alert-danger">Este nome de usuário já está sendo utilizado por outra pessoa!</div>
            <?php endif; ?>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="flashcard">
                        <label for="nome">Meu Nome de Usuário</label>
                        <input name="nome" id="nome" type="text" class="form-control"
                            value="<?php echo htmlspecialchars($usuario['nome']); ?>">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="flashcard">
                        <label for="senha">Minha Senha</label>
                        <input name="senha" id="senha" type="password" class="form-control"
                            value="<?php echo htmlspecialchars($usuario['senha']); ?>">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="flashcard">
                        <label for="foto">Alterar Foto de Perfil</label>
                        <input name="foto" id="foto" type="file" class="form-control mb-2">

                        <div class="d-flex align-items-center gap-2 mt-2">
                            <small class="text-secondary">Foto Atual:</small>
                            <?php if (!empty($usuario['foto'])): ?>
                                <img src="<?php echo htmlspecialchars($usuario['foto']); ?>" alt="Perfil"
                                    class="rounded-circle border border-secondary"
                                    style="width: 35px; height: 35px; object-fit: cover;">
                            <?php else: ?>
                                <small class="text-muted">Nenhuma foto salva</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 text-end">
                <button type="submit" class="btn btn-primary px-4">Salvar Alterações</button>
            </div>
        </form>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/localization/messages_pt_BR.min.js"></script>
    <script src="../js/cadastroUsuario.js"></script>
</body>
</html>
<?php $conexaoUsuario = null; ?>