<?php
    require_once __DIR__ . '/../Models/Jogo.php';
    require_once __DIR__ . '/../Config/Conexao.php';


    class JogoDAO {
        private PDO $pdo;
        public function __construct()
        {
            $this->pdo = Conexao::getConexao();
        }

        public function listarJogos(string $nomeDoJogo = '', string $categoria = '', 
        string $qtdJogadores = '', string $duracaoJogo = '', string $status = 'disponivel'){
            $buscaSql = "SELECT * FROM jogos WHERE ativo = TRUE";
            $params = [];
            if (!empty($nomeDoJogo)){
                $buscaSql .= " AND LOWER(nome) LIKE LOWER(:nomeDoJogo)";

                $params[":nomeDoJogo"] = "%$nomeDoJogo%";
            }
            if(!empty($categoria)){
                $buscaSql .= " AND LOWER(categoria) LIKE LOWER(:categoria)";
                $params[":categoria"] = "%$categoria%";
            }
            if(!empty($qtdJogadores)){
                $buscaSql .= " AND LOWER(jogadores) LIKE LOWER(:qtdJogadores)";
                $params[":qtdJogadores"] = "%$qtdJogadores%";
            }
            if(!empty($duracaoJogo)){
                $buscaSql .= " AND LOWER(duracao) LIKE LOWER(:duracaoJogo)";
                $params[":duracaoJogo"] = "%$duracaoJogo%";
            }
            if(!empty($status)){
                $buscaSql .= " AND LOWER(status) LIKE LOWER(:status)";
                $params[":status"] = "%$status%";
            }
            $buscaSql .= " ORDER BY nome ASC";
            $stmt = $this->pdo->prepare($buscaSql);
            $stmt->execute($params);
            
            $jogos =[];
            while($colunaTab = $stmt->fetch()) {
                $jogos[] = new Jogo(
                id: $colunaTab['id'],
                nomeDoJogo: $colunaTab['nome'],
                categoria: $colunaTab['categoria'],
                descricao: $colunaTab['descricao'],
                qtdJogadores: $colunaTab['jogadores'],
                duracaoJogo: $colunaTab['duracao'],
                imagem: $colunaTab['imagem'],
                status: $colunaTab['status']
                );
            }

            return $jogos;
        }

        public function cadastrarJogo(Jogo $jogo): bool{
            $sql = 'INSERT INTO jogos 
            (nome, categoria, descricao, jogadores, duracao, imagem, status, ativo ) 
            VALUES (:nome, :categoria,:descricao, :jogadores, :duracao, :imagem, :status, :ativo)';
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':nome' => $jogo->nomeDoJogo,
                ':categoria' => $jogo->categoria,
                ':descricao' => $jogo->descricao,
                ':jogadores' => $jogo->qtdJogadores,
                ':duracao' => $jogo->duracaoJogo,
                ':imagem' => $jogo->imagem,
                ':status' => !empty($jogo->status) ? $jogo->status : 'disponivel',
                ':ativo' => $jogo->ativo ? 'true' : 'false'
            ]);


        }

        public function atualizarJogo(Jogo $jogo): bool {
            $sql = 'UPDATE jogos 
            SET nome = :nome, categoria = :categoria, descricao = :descricao, 
            jogadores = :jogadores, duracao = :duracao, imagem = :imagem, status = :status
            WHERE id = :id';
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id' => $jogo->id,
                ':nome' => $jogo->nomeDoJogo,
                ':categoria' => $jogo->categoria,
                ':descricao' => $jogo->descricao,
                ':jogadores' => $jogo->qtdJogadores,
                ':duracao' => $jogo->duracaoJogo,
                ':imagem' => $jogo->imagem,
                ':status' => !empty($jogo->status) ? $jogo->status : 'disponivel',
            ]);
        }

        public function buscarPorId(int $id) : ?Jogo {
            $buscaSql = "SELECT * FROM jogos WHERE id = :id";
            $stmt = $this->pdo->prepare($buscaSql);
            $stmt->execute([':id' => $id]);

            $colunaTab = $stmt->fetch();

            if (!$colunaTab){
                return null;
            }
            return new Jogo(
                id: $colunaTab['id'],
                nomeDoJogo: $colunaTab['nome'],
                categoria: $colunaTab['categoria'],
                descricao: $colunaTab['descricao'],
                qtdJogadores: $colunaTab['jogadores'],
                duracaoJogo: $colunaTab['duracao'],
                imagem: $colunaTab['imagem'],
                status: $colunaTab['status'],
                ativo: (bool) $colunaTab['ativo']
            );
            
        }

        public function inativarJogo(int $id) : bool{
            $sql = 'UPDATE jogos 
            SET ativo = FALSE
            WHERE id = :id';
            $stmt = $this->pdo->prepare($sql);
            
            
            return $stmt->execute([':id' => $id]);

            
        }


    }
    

