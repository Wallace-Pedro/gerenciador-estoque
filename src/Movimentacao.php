<?php

class Movimentacao {
    private $conn;
    private $table_name = "movimentacoes";

    public $id;
    public $produto_id;
    public $tipo; //ENTRADA ou SAIDA
    public $quantidade;
    public $motivo;
    public $data_movimentacao;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function registrar() {
        $this->conn->beginTransaction();

        try {
            $query = "INSERT INTO " . $this->table_name . " 
                      SET produto_id=:produto_id, tipo=:tipo, quantidade=:quantidade, motivo=:motivo";
            
            $stmt = $this->conn->prepare($query);

            $this->tipo = htmlspecialchars(strip_tags($this->tipo));
            $this->motivo = htmlspecialchars(strip_tags($this->motivo));

            $stmt->bindParam(":produto_id", $this->produto_id);
            $stmt->bindParam(":tipo", $this->tipo);
            $stmt->bindParam(":quantidade", $this->quantidade);
            $stmt->bindParam(":motivo", $this->motivo);

            $stmt->execute();

            if ($this->tipo === 'ENTRADA') {
                $query_produto = "UPDATE produtos SET quantidade_atual = quantidade_atual + :quantidade WHERE id = :produto_id";
            } else {
                $query_produto = "UPDATE produtos SET quantidade_atual = quantidade_atual - :quantidade WHERE id = :produto_id";
            }

            $stmt_produto = $this->conn->prepare($query_produto);
            $stmt_produto->bindParam(":quantidade", $this->quantidade);
            $stmt_produto->bindParam(":produto_id", $this->produto_id);
            
            $stmt_produto->execute();

            $this->conn->commit();
            return true;

        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function lerTodas() {
        $query = "SELECT m.*, p.nome as produto_nome, p.codigo_sku 
                  FROM " . $this->table_name . " m
                  JOIN produtos p ON m.produto_id = p.id
                  ORDER BY m.data_movimentacao DESC";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}