<?php
    require_once __DIR__ . '/../Models/Mesa.php';
    require_once __DIR__ . '/../Config/Conexao.php';


    class MesaDAO {
        private PDO $pdo;
        public function __construct()
        {
            $this->pdo = Conexao::getConexao();
        }

        public function listarMesas(): array{
            $buscaSql = "SELECT id, numero, pin_atual, status FROM mesas ORDER BY numero ASC";
            
            $stmt = $this->pdo->prepare($buscaSql);
            $stmt->execute();
            
            $mesas =[];
            while($colunaTab = $stmt->fetch()) {
                $mesas[] = new Mesa(
                id: $colunaTab['id'],
                numeroDaMesa: $colunaTab['numero'],
                pinAtual: $colunaTab['pin_atual'],
                status: $colunaTab['status']
                );
            }

            return $mesas;
        }

        //Não podem cadastrar mesas por enquanto, aqui pro futuro
        public function cadastrarMesa(Mesa $mesa): bool{
            $sql = 'INSERT INTO mesas 
            (numero, pin_atual, status) 
            VALUES (:numero, :pin_atual, :status)';
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':numero' => $mesa->numeroDaMesa,
                ':pin_atual' => $mesa->pinAtual,
                ':status' => $mesa->status
            ]);


        }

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

        public function buscarPorId(int $id) : ?Mesa {
            $buscaSql = "SELECT * FROM mesas WHERE id = :id";
            $stmt = $this->pdo->prepare($buscaSql);
            $stmt->execute([':id' => $id]);

            $colunaTab = $stmt->fetch();

            if (!$colunaTab){
                return null;
            }
            return new Mesa(
                id: $colunaTab['id'],
                numeroDaMesa: $colunaTab['numero'],
                pinAtual: $colunaTab['pin_atual'],
                status: $colunaTab['status']
            );
            
        }

        // passar para o helper
        public function gerarPin() : string {
            $tamanhoPin = 6;
            $numeroMax = ((10 ** $tamanhoPin) - 1);
            $numeroAleatorio = random_int(0, $numeroMax);

            return str_pad((string)$numeroAleatorio, $tamanhoPin, '0', STR_PAD_LEFT);

            
        }
        

        public function abrirMesa(int $mesaId) : bool {
            $sql = 'UPDATE mesas
            SET status = :status, pin_atual = :pin_atual
            WHERE id = :id';
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id' => $mesaId,
                ':status' => 'ocupada',
                ':pin_atual' => $this->gerarPin()
            ]);
            
        }

      public function fecharMesa(int $mesaId): bool {
        try {
            $this->pdo->beginTransaction();

            $sqlComandas = "UPDATE comandas 
                            SET status = 'fechada', data_fechamento = CURRENT_TIMESTAMP 
                            WHERE mesa_id = :mesa_id AND status = 'aberta'";
            $stmtComandas = $this->pdo->prepare($sqlComandas);
            $stmtComandas->execute([':mesa_id' => $mesaId]);

            $sqlMesa = "UPDATE mesas 
                        SET status = 'livre', pin_atual = NULL 
                        WHERE id = :id";
            $stmtMesa = $this->pdo->prepare($sqlMesa);
            $stmtMesa->execute([':id' => $mesaId]);

            return $this->pdo->commit();
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function buscarPorNumero(int $numero) : ?Mesa {
          $buscaSql = "SELECT * FROM mesas WHERE numero = :numero";
            $stmt = $this->pdo->prepare($buscaSql);
            $stmt->execute([':numero' => $numero]);

            $colunaTab = $stmt->fetch();

            if (!$colunaTab){
                return null;
            }
            return new Mesa(
                id: $colunaTab['id'],
                numeroDaMesa: $colunaTab['numero'],
                pinAtual: $colunaTab['pin_atual'],
                status: $colunaTab['status']
            );
        
    }


    }
    

