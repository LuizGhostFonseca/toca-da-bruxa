<?php
    require_once __DIR__ . '/../Models/Comanda.php';
    require_once __DIR__ . '/../Config/Conexao.php';

    class ComandaDAO {
        private PDO $pdo;
        public function __construct()
        {
            $this->pdo = Conexao::getConexao();
        }

        public function listarPorMesa(int $mesaId, string $status = 'aberta'): array{
            $buscaSql = "SELECT id, nome_cliente, senha_temporaria, mesa_id, status, data_abertura, data_fechamento 
            FROM comandas  
            WHERE mesa_id = :mesaId";
            
            $params[":mesaId"] = $mesaId;
        
            if (!empty($status)){
                $buscaSql .= " AND status = :status";

                $params[":status"] = $status;
            }
            $buscaSql .= " ORDER BY data_abertura ASC";

            $stmt = $this->pdo->prepare($buscaSql);
            $stmt->execute($params);
            $comandas =[];
            while($colunaTab = $stmt->fetch()) {
                $comandas[] = new Comanda(
                id: $colunaTab['id'],
                nomeDoCliente: $colunaTab['nome_cliente'],
                senhaTemp: $colunaTab['senha_temporaria'],
                mesaId: $colunaTab['mesa_id'],
                status: $colunaTab['status'],
                dataAbertura: $colunaTab['data_abertura'],
                dataFechamento: $colunaTab['data_fechamento']
                );
            }

            return $comandas;
        }

        public function abrirComanda(Comanda $comanda): bool {
            $sql = 'INSERT INTO comandas (nome_cliente, senha_temporaria, mesa_id, status) 
                    VALUES (:nome_cliente, :senha_temporaria, :mesa_id, :status)';
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':nome_cliente'  => $comanda->nomeDoCliente,
                ':senha_temporaria' => $comanda->senhaTemp,
                ':mesa_id'       => $comanda->mesaId,
                ':status'        => 'aberta'
            ]);
        }

        public function fecharComanda(int $comandaId): bool {
       

            $sqlComandas = "UPDATE comandas 
                            SET status = 'fechada', data_fechamento = CURRENT_TIMESTAMP 
                            WHERE id = :comandaId AND status = 'aberta'";
            $stmtComandas = $this->pdo->prepare($sqlComandas);
                

            return $stmtComandas->execute([':comandaId' => $comandaId]);
            
        }
   
    }