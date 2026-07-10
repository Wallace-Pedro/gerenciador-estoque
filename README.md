# EstoquePro - Sistema de Gerenciamento de Estoque

Um sistema de gerenciamento de estoque desenvolvido em PHP nativo utilizando Programação Orientada a Objetos (POO). O projeto simula um cenário real de controle de inventário para pequenos negócios, focando em regras de negócio rígidas, integridade de dados e relatórios de auditoria.

## Diferenciais Técnicos do Projeto

Para afastar este projeto de um CRUD genérico, foram implementadas práticas arquiteturais voltadas para o ambiente corporativo:

* **Arquitetura em POO Nativo:** Desenvolvimento modular sem o uso de frameworks, demonstrando domínio nos fundamentos de Orientação a Objetos, encapsulamento e separação de responsabilidades.

* **Garantia de Integridade com Transações SQL:** O registro de movimentações (entradas/saídas) utiliza transações do PDO (`beginTransaction`, `commit` e `rollBack`). Isso garante que a atualização do saldo do produto e a gravação do histórico ocorram de forma atômica, prevenindo corrupção de dados em caso de falhas operacionais.

* **Segurança contra Vulnerabilidades (XSS e SQL Injection):** Uso rigoroso de *Prepared Statements* em todas as consultas SQL via PDO, aliado à sanitização de entradas com funções nativas de tratamento de strings.

* **Camada de Alerta de Estoque Crítico:** Algoritmo dedicado a monitorar as quantidades atuais em relação ao estoque mínimo estipulado, destacando em tempo real os itens que demandam reposição urgente.

## Tecnologias Utilizadas

* **Back-end:** PHP (Versão 8.x recomendada)
* **Banco de Dados:** MySQL / MariaDB (Persistência com PDO)
* **Front-end:** Bootstrap 5 (Interface responsiva) e CSS3

## Estrutura do Diretório
```text
gerenciador-estoque/
├── config/
│   └── database.php       # Classe de conexão PDO com o banco de dados
├── src/
│   ├── Produto.php        # Regras de negócio e persistência da entidade Produto
│   └── Movimentacao.php   # Lógica de movimentações tratada sob transações SQL
├── public/
│   ├── css/               # Estilizações customizadas
│   ├── index.php          # Painel de indicadores e alertas críticos
│   ├── produtos.php       # Controle e cadastro de inventário
│   ├── movimentar.php     # Interface de lançamentos de entrada e saída
│   └── historico.php      # Relatório detalhado para auditoria do estoque
├── database.sql           # Script de estrutura do banco de dados
└── README.md              # Documentação do projeto