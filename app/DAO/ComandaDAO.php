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
            $buscaSql = "SELECT id, nome_cliente, senha_temporaria, mesa_id, status, data_abertura, data_fechamento FROM mesas ORDER BY numero ASC";
            $params= [];
            $stmt = $this->pdo->prepare($buscaSql);
            $stmt->execute();

            if (!empty($mesaId)){
                $buscaSql .= " AND LOWER(mesa_id) LIKE LOWER(:mesaId)";

                $params[":mesaId"] = "%$mesaId%";
            }
            
            $comandas =[];
            while($colunaTab = $stmt->fetch()) {
                $mesas[] = new Comanda(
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

        public function cadastrarComanda(Comanda $comanda): bool{
            $sql = 'INSERT INTO comandas 
            (nome_cliente, senha_temporaria, mesa_id, status, data_abertura, data_fechamento) 
            VALUES (:nome_cliente, :senha_temporaria, :mesa_id, :status, :data_abertura, :data_fechamento)';
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':nome_cliente' => $comanda->nomeDoCliente,
                ':senha_temporaria' => $comanda->senhaTemp,
                ':mesa_id' => $comanda->mesaId,
                ':status' => $comanda->status,
                ':data_abertura' => $comanda->dataAbertura,
                ':data_fechamento' => $comanda->dataFechamento,

            ]);


        }

        // EM TRABALHO
        public function atualizarNumeroMesa(Mesa $mesa): bool {
            $sql = 'UPDATE mesas 
            SET numero = :numero
            WHERE id = :id';
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id' => $mesa->id,
                ':numero' => $mesa->numeroDaMesa
            ]);
        }
    }