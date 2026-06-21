<?php
require 'conexao.php';

session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
} 

function processarCadastro(PDO $conexao, string $nome, string $descricao, string $preco): bool 
{
    $sql = "INSERT INTO tbartbanda (nome, descricao, precoShow) VALUES (:nome, :descricao, :preco)";
    $stmt = $conexao->prepare($sql);
    $stmt->bindValue(':nome', $nome);
    $stmt->bindValue(':descricao', $descricao);
    $stmt->bindValue(':preco', $preco);
    return $stmt->execute();
}

function verificarDadosFormulario(): array 
{
    $nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
    $descricao = isset($_POST['descricao']) ? trim($_POST['descricao']) : '';
    $preco = isset($_POST['preco']) ? trim($_POST['preco']) : '';

    return [
        'valido' => !empty($nome),
        'nome' => $nome,
        'descricao' => $descricao,
        'preco' => $preco
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = verificarDadosFormulario();
    
    if ($dados['valido']) {
        $cadastroSucesso = processarCadastro($conexao, $dados['nome'], $dados['descricao'], $dados['preco']);
    }
}

// conta o total de artistas que apareceram de acordo com a pesquisa feita pelo usuário
function contarTotalArtistas(PDO $conexao, string $pesquisa): int 
{
    $sql = "SELECT COUNT(*) FROM tbartbanda WHERE nome LIKE :pesquisa";
    $stmt = $conexao->prepare($sql);
    $stmt->bindValue(':pesquisa', '%' . $pesquisa . '%');
    $stmt->execute();
    return (int) $stmt->fetchColumn();
}

// de acordo com o limite de registros por página definido pelo usuário, calcula quantas páginas serão divididas
function calcularTotalPaginas(int $totalRegistros, int $limite): int 
{
    $paginas = (int) ($totalRegistros / $limite);
    if (($totalRegistros % $limite) > 0) {
        $paginas++; 
    }
    return $paginas;
}

// listagem para a tabela
function listarArtistas(PDO $conexao, string $pesquisa, int $limite, int $offset): array 
{
    $sql = "SELECT * FROM tbartbanda WHERE nome LIKE :pesquisa LIMIT :limite OFFSET :offset";  // offset é pra pular uma certa quantidade de registros baseado no limite de registros que serão exibidos, selecionado pelo usuário na caixinha de seleção em cima da tabela
    $stmt = $conexao->prepare($sql);
    $stmt->bindValue(':pesquisa', '%' . $pesquisa . '%'); // o porcentagem mostra que o texto em pesquisa pode estar em qualquer lugar da string
    $stmt->bindValue(':limite', $limite, PDO::PARAM_INT); // PARAM_INT: é uma trava de segurança para avisar ao banco de dados que o valor é necessariamente inteiro
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT); // param_int faz a mesma coisa aqui
    $stmt->execute();
    return $stmt->fetchAll();
}

// criação das variáveis que serão usadas
$pesquisa = $_GET['pesquisa'] ?? '';
$limite = (int) ($_GET['limite'] ?? 10);
$paginaAtual = (int) ($_GET['pagina'] ?? 1);

if ($paginaAtual < 1) {
    $paginaAtual = 1;
}

$offset = ($paginaAtual - 1) * $limite; // calcula a quantidade de registros que serão pulados
$totalRegistros = contarTotalArtistas($conexao, $pesquisa);
$totalPaginas = calcularTotalPaginas($totalRegistros, $limite);

$artistas = listarArtistas($conexao, $pesquisa, $limite, $offset);
$conexao = null; // encerra a conexão com o banco
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>Tabela</title>
    <meta charset="utf-8" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/tabela.css">
</head>
<body class="bg-black text-white">

    <nav class="navbar navbar-expand-lg navbar-dark bg-danger mb-4 border-bottom border-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="tabelaArtBanda.php">PW II</a>
            <div class="navbar-nav">
                <a class="nav-link active" href="tabelaArtBanda.php">Lista de Artistas</a>
                <a class="nav-link" href="formulario.php">Cadastrar Novo Artista</a>
                <a class="nav-link" href="tabelaUsuarios.php">Lista de Usuários</a>
                <a class="nav-link" href="cadastrarUsuario.php">Cadastrar Novo Usuário</a>
                <a class="nav-link" href="editarPerfil.php">Editar meu perfil</a>
                <a class="nav-link" href="excluirPerfil.php">Excluir meu perfil</a>
                <a class="nav-link active" href="login.php">Sair</a>
            </div>

            <div class="d-flex align-items-center text-white">
                <span class="me-2">Olá, <strong><?php echo htmlspecialchars($_SESSION['nome']); ?></strong>!</span>
                <?php if (!empty($_SESSION['foto'])): ?>
                    <img src="<?php echo htmlspecialchars($_SESSION['foto']); ?>" 
                         alt="Foto de perfil" 
                         class="rounded-circle border border-white" 
                         style="width: 40px; height: 40px; object-fit: cover;">
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="mb-4">Lista de Artistas</h2>

        <form method="GET" action="tabelaArtBanda.php" class="d-flex justify-content-between align-items-center mb-3">
            <input type="hidden" name="pagina" value="1">
            <div>
                <span>Exibir</span>
                <select name="limite" class="form-select form-select-sm d-inline-block bg-dark text-white border-secondary" style="width: auto;" onchange="this.form.submit()">
                    <option value="5" <?php if($limite == 5) echo 'selected'; ?>>5</option>
                    <option value="10" <?php if($limite == 10) echo 'selected'; ?>>10</option>
                    <option value="25" <?php if($limite == 25) echo 'selected'; ?>>25</option>
                </select>
                <span>resultados</span>
            </div>
            <div>
                <span>Pesquisar:</span>
                <input type="text" name="pesquisa" class="form-control form-control-sm d-inline-block bg-dark text-white border-secondary" style="width: 200px;" value="<?php echo htmlspecialchars($pesquisa); ?>">
            </div>
        </form>
        
        <div class="card bg-dark text-white border-danger p-4 shadow">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr class="border-danger">
                        <th>Nome</th>
                        <th>Código</th>
                        <th>Descrição</th>
                        <th>Preço Show</th>
                        <th colspan="2"></th>
                    </tr>
                </thead>
                <tbody class="text-secondary">
                    <?php if (count($artistas) == 0): ?>
                        <tr><td colspan='6' class='text-center py-3'>Nenhum registro encontrado.</td></tr>
                    <?php else: ?>
                        <?php foreach ($artistas as $artista): ?>
                            <tr> 
                                <td class="text-white"><?php echo htmlspecialchars($artista['nome']); ?></td> 
                                <td><?php echo $artista['id']; ?></td> 
                                <td><?php echo htmlspecialchars($artista['descricao']); ?></td> 
                                <td><?php echo htmlspecialchars($artista['precoShow']); ?></td> 
                                <td class='text-end'><a href='editar.php?id=<?php echo $artista['id']; ?>' class='btn btn-outline-warning btn-sm'>Editar</a></td>
                                <td class='text-start'><button type='button' class='btn btn-outline-danger btn-sm btn-excluir' data-id='<?php echo $artista['id']; ?>'>Excluir</button></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-end mt-3">
            <ul class="pagination pagination-sm m-0">
                <li class="page-item <?php if($paginaAtual <= 1) echo 'disabled'; ?>">
                    <a class="page-link bg-dark text-white border-secondary" href="tabelaArtBanda.php?limite=<?php echo $limite; ?>&pesquisa=<?php echo $pesquisa; ?>&pagina=<?php echo $paginaAtual - 1; ?>">Anterior</a>
                </li>
                <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                    <li class="page-item <?php if($paginaAtual == $i) echo 'active'; ?>">
                        <a class="page-link bg-dark <?php echo $paginaAtual == $i ? 'bg-danger border-danger' : 'border-secondary text-white'; ?>" href="tabelaArtBanda.php?limite=<?php echo $limite; ?>&pesquisa=<?php echo $pesquisa; ?>&pagina=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?php if($paginaAtual >= $totalPaginas) echo 'disabled'; ?>">
                    <a class="page-link bg-dark text-white border-secondary" href="tabelaArtBanda.php?limite=<?php echo $limite; ?>&pesquisa=<?php echo $pesquisa; ?>&pagina=<?php echo $paginaAtual + 1; ?>">Próximo</a>
                </li>
            </ul>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../js/confirmarExclusao.js"></script>
</body>
</html>