<?php

require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = verificarDadosFormulario();

    session_start();

    if ($dados['valido']) {
        $arquivoFoto = $_FILES['foto'];
        $nomeOriginal = $arquivoFoto['name'];
        $extensaoArquivo = pathinfo($nomeOriginal, PATHINFO_EXTENSION);
        $novoNomeArquivo = uniqid() . '.' . $extensaoArquivo;
        $tempArquivo = $arquivoFoto['tmp_name'];
        $caminhoArquivo = "../arquivos/" . $novoNomeArquivo;
        move_uploaded_file($tempArquivo, $caminhoArquivo);
        $cadastroSucesso = processarCadastro($conexaoUsuario, $dados['nome'], $dados['senha'], $caminhoArquivo);

        if ($cadastroSucesso) {
            $_SESSION['sucesso'] = "Cadastro realizado com sucesso!";
            header("Location: login.php");
            exit;
        } else {
            $_SESSION['erro'] = "Erro ao cadastrar usuário!";
            header("Location: cadastrarUsuario.php");
            exit;
        }
    } else {
        $_SESSION['erro'] = "Porfavor, preencha todos os campos";
        header("Location: cadastrarUsuario.php");
        exit;
    }
}

function processarCadastro(PDO $conexaoUsuario, string $nome, string $senha, string $caminhoArquivo): bool
{
    $sql = "INSERT INTO tbusuarios (nome, senha, foto) VALUES (:nome, :senha, :foto)";
    $stmt = $conexaoUsuario->prepare($sql);
    $stmt->bindValue(':nome', $nome);
    $stmt->bindValue(':senha', $senha);
    $stmt->bindValue(':foto', $caminhoArquivo);
    return $stmt->execute();
}

function verificarDadosFormulario(): array
{
    $nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
    $senha = isset($_POST['senha']) ? trim($_POST['senha']) : '';
    $tamanhoArquivo = (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0)
        ? $_FILES['foto']['size']
        : 9999999;


    return [
        'valido' => !empty($nome) && !empty($senha) && $tamanhoArquivo < 2097152,
        'nome' => $nome,
        'senha' => $senha,
    ];
}
?>