<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../config/database.php';
require_once '../src/Produto.php';

$database = new Database();
$db = $database->getConnection();
$produto = new Produto($db);

$stmtCritico = $produto->lerEstoqueCritico();
$totalCriticos = $stmtCritico->rowCount();

$stmtTodos = $produto->lerTodos();
$totalProdutos = $stmtTodos->rowCount();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de Estoque - Dashboard</title>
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
                    <li class="nav-item"><a class="nav-link active" href="index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="produtos.php">Produtos</a></li>
                    <li class="nav-item"><a class="nav-link" href="movimentar.php">Movimentar Estoque</a></li>
                    <li class="nav-item"><a class="nav-link" href="historico.php">Histórico/Relatórios</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row mb-4">
            <div class="col">
                <h2>Visão Geral do Estoque</h2>
                <p class="text-muted">Acompanhe os indicadores de inventário em tempo real.</p>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-md-6 mb-3">
                <div class="card card-dashboard border-0 shadow-sm bg-white p-3">
                    <div class="card-body">
                        <h6 class="text-muted text-uppercase fw-bold small">Total de Itens Cadastrados</h6>
                        <h2 class="display-5 fw-bold m-0"><?php echo $totalProdutos; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card card-dashboard border-0 shadow-sm bg-white p-3">
                    <div class="card-body">
                        <h6 class="text-muted text-uppercase fw-bold small">Produtos com Estoque Crítico</h6>
                        <h2 class="display-5 fw-bold text-danger m-0"><?php echo $totalCriticos; ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom-0">
                        <h5 class="m-0 text-danger fw-bold">Alertas de Reposição Urgente</h5>
                        <small class="text-muted">Produtos abaixo ou no limite do estoque mínimo definido.</small>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">SKU</th>
                                        <th>Produto</th>
                                        <th>Qtd. Atual</th>
                                        <th>Qtd. Mínima</th>
                                        <th class="pe-4">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($totalCriticos > 0): ?>
                                        <?php while ($row = $stmtCritico->fetch(PDO::FETCH_ASSOC)): ?>
                                            <tr>
                                                <td class="ps-4 fw-mono"><?php echo $row['codigo_sku']; ?></td>
                                                <td><strong><?php echo $row['nome']; ?></strong></td>
                                                <td class="text-danger fw-bold"><?php echo $row['quantidade_atual']; ?> un</td>
                                                <td><?php echo $row['estoque_minimo']; ?> un</td>
                                                <td class="pe-4">
                                                    <span class="badge bg-danger">REPOR ESTOQUE</span>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">
                                                Nenhum produto apresenta estoque crítico no momento.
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