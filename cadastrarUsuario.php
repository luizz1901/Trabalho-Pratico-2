<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastrar Usuário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-danger mb-4 border-bottom border-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="cadastrarUsuario.php">PW II</a>
            <div class="navbar-nav">
                <a class="nav-link" href="login.php">Fazer Login</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <form id="formulario1" method="post" action="salvarDadosUsuario.php" enctype="multipart/form-data">
            <h1 class="mb-5 text-white">Cadastrar Usuário</h1>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="flashcard">
                        <label for="nome">Nome</label>
                        <input name="nome" id="nome" type="text" class="form-control" placeholder="Ex: Bruno(a)">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="flashcard">
                        <label for="senha">Senha</label>
                        <input name="senha" id="senha" type="password" class="form-control">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="flashcard">
                        <label for="foto">Foto</label>
                        <input name="foto" id="foto" type="file" class="form-control">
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
        <script src="../js/cadastroUsuario.js"></script>
</body>

</html>