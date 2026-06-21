<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Formulário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-danger mb-4 border-bottom border-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="formulario.php">PW II</a>
            <div class="navbar-nav me-auto">
                <a class="nav-link" href="cadastrarUsuario.php">Cadastrar Novo Usuário</a>
                <a class="nav-link" href="tabelaArtBanda.php">Lista de Artistas </a>
                <a class="nav-link" href="tabelaUsuarios.php">Lista de Usuários</a>
                <a class="nav-link" href="editarPerfil.php">Editar meu perfil</a>
                <a class="nav-link" href="excluirPerfil.php">Excluir meu perfil</a>
                <a class="nav-link active" href="login.php">Sair</a>
            </div>

            <div class="d-flex align-items-center text-white">
                <span class="me-2">Olá, <strong><?php echo htmlspecialchars($_SESSION['nome']); ?></strong>!</span>
                <?php if (!empty($_SESSION['foto'])): ?>
                    <img src="<?php echo htmlspecialchars($_SESSION['foto']); ?>" alt="Foto de perfil"
                        class="rounded-circle border border-white" style="width: 40px; height: 40px; object-fit: cover;">
                <?php endif; ?>
            </div>

        </div>
    </nav>

    <div class="container mt-5">
        <form id="formulario1" method="post" action="tabelaArtBanda.php">
            <h1 class="mb-5 text-white">Artistas/Bandas</h1>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="flashcard">
                        <label for="nome">Nome</label>
                        <input name="nome" id="nome" type="text" class="form-control" placeholder="Ex: The Beatles">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="flashcard">
                        <label for="descricao">Descrição</label>
                        <input name="descricao" id="descricao" type="text" class="form-control"
                            placeholder="Ex: Banda de rock britânica">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="flashcard">
                        <label for="preco">Preço show</label>
                        <input name="preco" id="preco" type="text" class="form-control" placeholder="Ex: 30.50 R$">
                    </div>
                </div>
            </div>

            <div class="mt-4 text-end">
                <button type="submit" class="btn btn-primary px-4">Registrar</button>
            </div>

            <?php include 'alerta.php'; ?>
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