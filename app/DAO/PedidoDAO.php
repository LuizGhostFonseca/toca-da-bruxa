<?php
    require_once __DIR__ . '/../Models/Pedido.php';
    require_once __DIR__ . '/../Config/Conexao.php';

    class PedidoDAO {
        private PDO $pdo;
        public function __construct()
        {
            $this->pdo = Conexao::getConexao();
        }

        public function listarPorComanda(int $comandaId, string $status = 'pendente'): array{
            $buscaSql = "SELECT ped.id, ped.comanda_id, prd.nome, ped.produto_id, ped.quantidade, ped.preco_unitario, ped.observacao, ped.status, ped.data_pedido
            FROM pedidos AS ped 
            INNER JOIN produtos AS prd
            ON ped.produto_id = prd.id
            WHERE ped.comanda_id = :comandaId";
            
            $params[":comandaId"] = $comandaId;
        
            if (!empty($status)){
                $buscaSql .= " AND ped.status = :status";

                $params[":status"] = "$status";
            }
            $buscaSql .= " ORDER BY data_pedido ASC";

            $stmt = $this->pdo->prepare($buscaSql);
            $stmt->execute($params);
            $pedidos =[];
            while($colunaTab = $stmt->fetch()) {
                $pedidos[] = new Pedido(
                id: $colunaTab['id'],
                comandaId: $colunaTab['comanda_id'],
                nomeDoProduto: $colunaTab['nome'],
                produtoId: $colunaTab['produto_id'],
                quantidade: $colunaTab['quantidade'],
                preco: (float) $colunaTab['preco_unitario'],
                status: $colunaTab['status'],
                observacao: $colunaTab['observacao'],
                dataPedido: $colunaTab['data_pedido']
            );
            }

            return $pedidos;
        }

        public function fazerPedido(Pedido $pedido): bool{
            $produtoSql = 'SELECT preco FROM produtos WHERE id = :produto_id';
            $stmtProd = $this->pdo->prepare($produtoSql);
            $stmtProd->execute(['produto_id' =>$pedido->produtoId]);
            $precoAtualProd = $stmtProd->fetchColumn();

            if ($precoAtualProd === false){
                return false;
            }

            $sql = 'INSERT INTO pedidos (comanda_id, produto_id, quantidade, preco_unitario, observacao, status)
                VALUES (:comanda_id, :produto_id, :quantidade, :preco, :observacao, :status)';
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':comanda_id' => $pedido->comandaId,
                ':produto_id' => $pedido->produtoId,
                ':quantidade' => $pedido->quantidade,
                ':preco'      => $precoAtualProd,
                ':observacao' => $pedido->observacao,
                ':status'     => 'pendente'
            ]);

        }

        public function listarPendentes(): array {
            $sql = "SELECT mes.numero, com.nome_cliente, ped.id, ped.quantidade, prd.nome,  ped.status
            FROM pedidos AS ped 
            INNER JOIN produtos AS prd
            ON ped.produto_id = prd.id
            INNER JOIN comandas AS com
            ON ped.comanda_id = com.id
            INNER JOIN mesas AS mes
            ON com.mesa_id = mes.id
            WHERE ped.status = 'pendente'
            ORDER BY data_pedido ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll();
            
        }

        public function atualizarStatus(int $pedidoId, string $novoStatus): bool {
        $sql = "UPDATE pedidos SET status = :status WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':status' => $novoStatus,
            ':id'     => $pedidoId
        ]);
        }
    }