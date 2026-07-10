<?php

require_once '../config/database.php';
require_once '../src/Produto.php';
require_once '../src/Movimentacao.php';

$database = new Database();
$db = $database->getConnection();

$produto = new Produto($db);
$movimentacao = new Movimentacao($db);

$mensagem = "";
$tipoMensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (
        !empty($_POST['produto_id']) && 
        !empty($_POST['tipo']) && 
        !empty($_POST['quantidade'])
    ) {
        // Vincula os valores vindos do formulário às propriedades da classe
        $movimentacao->produto_id = intval($_POST['produto_id']);
        $movimentacao->tipo = $_POST['tipo'];
        $movimentacao->quantidade = intval($_POST['quantidade']);
        $movimentacao->motivo = !empty($_POST['motivo']) ? $_POST['motivo'] : "Movimentação padrão";

        if ($movimentacao->registrar()) {
            $mensagem = "Movimentação registrada e estoque atualizado com sucesso.";
            $tipoMensagem = "success";
        } else {
            $mensagem = "Falha ao registrar movimentação. Operação cancelada por segurança.";
            $tipoMensagem = "danger";
        }
    } else {
        $mensagem = "Por favor, preencha todos os campos obrigatórios.";
        $tipoMensagem = "warning";
    }
}

$stmtProdutos = $produto->lerTodos();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de Estoque - Movimentação</title>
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
                    <li class="nav-item"><a class="nav-link active" href="movimentar.php">Movimentar Estoque</a></li>
                    <li class="nav-item"><a class="nav-link" href="historico.php">Histórico/Relatórios</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <?php if (!empty($mensagem)): ?>
                    <div class="alert alert-<?php echo $tipoMensagem; ?> alert-dismissible fade show" role="alert">
                        <?php echo $mensagem; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="card border-0 shadow-sm p-4">
                    <div class="card-body">
                        <h4 class="card-title mb-3 fw-bold">Registrar Entrada / Saída</h4>
                        <p class="text-muted small mb-4">Selecione o produto e a operação correspondente para atualizar os níveis de inventário.</p>
                        
                        <form action="movimentar.php" method="POST">
                            
                            <div class="mb-3">
                                <label for="produto_id" class="form-label">Selecione o Produto *</label>
                                <select class="form-select" id="produto_id" name="produto_id" required>
                                    <option value="" disabled selected>Escolha um item...</option>
                                    <?php while ($row = $stmtProdutos->fetch(PDO::FETCH_ASSOC)): ?>
                                        <option value="<?php echo $row['id']; ?>">
                                            <?php echo $row['nome']; ?> (SKU: <?php echo $row['codigo_sku']; ?> - Estoque Atual: <?php echo $row['quantidade_atual']; ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="tipo" class="form-label">Tipo de Operação *</label>
                                    <select class="form-select" id="tipo" name="tipo" required>
                                        <option value="ENTRADA">Entrada (Reposição)</option>
                                        <option value="SAIDA">Saída (Venda / Baixa)</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="quantidade" class="form-label">Quantidade *</label>
                                    <input type="number" min="1" class="form-control" id="quantidade" name="quantidade" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="motivo" class="form-label">Motivo / Justificativa</label>
                                <input type="text" class="form-control" id="motivo" name="motivo" placeholder="Ex: NF 1024, Ajuste de balanço, Venda direta">
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Processar Movimentação</button>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>