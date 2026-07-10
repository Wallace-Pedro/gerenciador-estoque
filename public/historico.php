<?php

require_once '../config/database.php';
require_once '../src/Movimentacao.php';

$database = new Database();
$db = $database->getConnection();
$movimentacao = new Movimentacao($db);

$stmt = $movimentacao->lerTodas();
$totalMovimentacoes = $stmt->rowCount();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de Estoque - Histórico</title>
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
                    <li class="nav-item"><a class="nav-link" href="produtos.php">Produtos</a></li>
                    <li class="nav-item"><a class="nav-link" href="movimentar.php">Movimentar Estoque</a></li>
                    <li class="nav-item"><a class="nav-link active" href="historico.php">Histórico/Relatórios</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row mb-4">
            <div class="col">
                <h2>Histórico de Movimentações</h2>
                <p class="text-muted">Trilha de auditoria completa contendo todas as entradas e saídas processadas.</p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom-0">
                        <h5 class="m-0 fw-bold">Registros de Auditoria</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Data/Hora</th>
                                        <th>SKU</th>
                                        <th>Produto</th>
                                        <th>Operação</th>
                                        <th>Quantidade</th>
                                        <th class="pe-4">Motivo / Justificativa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($totalMovimentacoes > 0): ?>
                                        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): 
                                            $isEntrada = $row['tipo'] === 'ENTRADA';
                                            $badgeClasse = $isEntrada ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle';
                                            $textoTipo = $isEntrada ? 'ENTRADA' : 'SAÍDA';
                                            
                                            //Formata a data vinda do banco de dados para o padrão brasileiro
                                            $dataFormatada = date('d/m/Y H:i', strtotime($row['data_movimentacao']));
                                        ?>
                                            <tr>
                                                <td class="ps-4 text-muted small"><?php echo $dataFormatada; ?></td>
                                                <td class="fw-mono small"><?php echo $row['codigo_sku']; ?></td>
                                                <td><strong><?php echo $row['produto_nome']; ?></strong></td>
                                                <td>
                                                    <span class="badge <?php echo $badgeClasse; ?> px-2.5 py-1.5 fw-bold">
                                                        <?php echo $textoTipo; ?>
                                                    </span>
                                                </td>
                                                <td class="fw-bold"><?php echo $row['quantidade']; ?> un</td>
                                                <td class="pe-4 text-muted italic small"><?php echo htmlspecialchars($row['motivo']); ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">
                                                Nenhuma movimentação registrada até o momento.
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