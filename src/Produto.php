<?php

class Produto {
    private $conn;
    private $table_name = "produtos";

    public $id;
    public $codigo_sku;
    public $nome;
    public $preco_custo;
    public $preco_venda;
    public $quantidade_atual;
    public $estoque_minimo;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function criar() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET codigo_sku=:sku, nome=:nome, preco_custo=:custo, preco_venda=:venda, estoque_minimo=:minimo, quantidade_atual=0";

        $stmt = $this->conn->prepare($query);

        $this->codigo_sku = htmlspecialchars(strip_tags($this->codigo_sku));
        $this->nome = htmlspecialchars(strip_tags($this->nome));
        
        // Bind dos dados
        $stmt->bindParam(":sku", $this->codigo_sku);
        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":custo", $this->preco_custo);
        $stmt->bindParam(":venda", $this->preco_venda);
        $stmt->bindParam(":minimo", $this->estoque_minimo);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function lerTodos() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY nome ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function lerEstoqueCritico() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE quantidade_atual <= estoque_minimo ORDER BY quantidade_atual ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}