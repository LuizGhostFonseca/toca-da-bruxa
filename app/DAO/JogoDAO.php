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
                $params[":qtdjogadores"] = "%$qtdJogadores%";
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
    }
    

?>