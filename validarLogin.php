<?php
require 'conexao.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = verificarDadosLogin();

    session_start();

    if ($dados['valido']) {

        $usuario = buscarUsuarioPorNome($conexaoUsuario, $dados['nome']);
        if ($usuario && $dados['senha'] === $usuario['senha']) {
            $_SESSION['id'] = $usuario['id'];
            $_SESSION['nome'] = $usuario['nome'];
            $_SESSION['foto'] = $usuario['foto'];
            $_SESSION['sucesso'] = "Login realizado com sucesso!";
            header("Location: formulario.php");
            exit;
        } else {
            $_SESSION['erro'] = "Nome de usuário ou senha incorretos!";
            header("Location: login.php");
            exit;
        }
    } else {
        $_SESSION['erro'] = "Porfavor, preencha todos os campos";
        header("Location: login.php");
        exit;
    }
}


function verificarDadosLogin(): array
{
    $nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
    $senha = isset($_POST['senha']) ? trim($_POST['senha']) : '';

    return [
        'valido' => !empty($nome) && !empty($senha),
        'nome' => $nome,
        'senha' => $senha,
    ];
}

function buscarUsuarioPorNome(PDO $conexaoUsuario, string $nome)
{
    $sql = "SELECT id, nome, senha, foto FROM tbusuarios WHERE nome = :nome";
    $stmt = $conexaoUsuario->prepare($sql);
    $stmt->bindValue(':nome', $nome);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>