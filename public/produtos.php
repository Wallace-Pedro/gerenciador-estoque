<?php

require_once '../config/database.php';
require_once '../src/Produto.php';

$database = new Database();
$db = $database->getConnection();
$produto = new Produto($db);

$mensagem = "";
$tipoMensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (
        !empty($_POST['codigo_sku']) && 
        !empty($_POST['nome']) && 
        isset($_POST['preco_custo']) && 
        isset($_POST['preco_venda'])
    ) {
        $produto->codigo_sku = $_POST['codigo_sku'];
        $produto->nome = $_POST['nome'];
        $produto->preco_custo = floatval($_POST['preco_custo']);
        $produto->preco_venda = floatval($_POST['preco_venda']);
        $produto->estoque_minimo = !empty($_POST['estoque_minimo']) ? intval($_POST['estoque_minimo']) : 5;

        if ($produto->criar()) {
            $mensagem = "Produto cadastrado com sucesso.";
            $tipoMensagem = "success";
        } else {
            $mensagem = "Erro ao cadastrar produto. Verifique se o SKU já existe.";
            $tipoMensagem = "danger";
        }
    } else {
        $mensagem = "Por favor, preencha todos os campos obrigatórios.";
        $tipoMensagem = "warning";
    }
}

$stmt = $produto->lerTodos();
$totalProdutos = $stmt->rowCount();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de Estoque - Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">EstoquePro</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="produtos.php">Produtos</a></li>
                    <li class="nav-item"><a class="nav-link" href="movimentar.php">Movimentar Estoque</a></li>
                    <li class="nav-item"><a class="nav-link" href="historico.php">Histórico/Relatórios</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        
        <?php if (!empty($mensagem)): ?>
            <div class="alert alert-<?php echo $tipoMensagem; ?> alert-dismissible fade show" role="alert">
                <?php echo $mensagem; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-sm p-3">
                    <div class="card-body">
                        <h5 class="card-title mb-4 fw-bold">Novo Produto</h5>
                        <form action="produtos.php" method="POST">
                            <div class="mb-3">
                                <label for="codigo_sku" class="form-label">Código SKU *</label>
                                <input type="text" class="form-label form-control" id="codigo_sku" name="codigo_sku" required>
                            </div>
                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome do Produto *</label>
                                <input type="text" class="form-label form-control" id="nome" name="nome" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="preco_custo" class="form-label">Preço Custo (R$) *</label>
                                    <input type="number" step="0.01" class="form-label form-control" id="preco_custo" name="preco_custo" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="preco_venda" class="form-label">Preço Venda (R$) *</label>
                                    <input type="number" step="0.01" class="form-label form-control" id="preco_venda" name="preco_venda" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="estoque_minimo" class="form-label">Estoque Mínimo Alvo</label>
                                <input type="number" class="form-label form-control" id="estoque_minimo" name="estoque_minimo" value="5">
                                <div class="form-text">Define o limite para o alerta no dashboard.</div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Cadastrar Produto</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom-0">
                        <h5 class="m-0 fw-bold">Lista de Inventário Geral</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">SKU</th>
                                        <th>Nome</th>
                                        <th>Preço Venda</th>
                                        <th>Qtd. Atual</th>
                                        <th class="pe-4">Nível</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($totalProdutos > 0): ?>
                                        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): 
                                            $critico = $row['quantidade_atual'] <= $row['estoque_minimo'];
                                            $badgeClasse = $critico ? 'bg-danger' : 'bg-success';
                                            $badgeTexto = $critico ? 'Baixo' : 'Regular';
                                        ?>
                                            <tr>
                                                <td class="ps-4 fw-mono"><?php echo $row['codigo_sku']; ?></td>
                                                <td><strong><?php echo $row['nome']; ?></strong></td>
                                                <td>R$ <?php echo number_format($row['preco_venda'], 2, ',', '.'); ?></td>
                                                <td class="fw-bold"><?php echo $row['quantidade_atual']; ?> un</td>
                                                <td class="pe-4">
                                                    <span class="badge <?php echo $badgeClasse; ?>">
                                                        <?php echo $badgeTexto; ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">
                                                Nenhum produto cadastrado no sistema.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>