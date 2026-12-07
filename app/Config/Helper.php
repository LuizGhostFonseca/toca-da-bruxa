<?php
    require_once __DIR__ . '/../Models/Jogo.php';

    class Helper {
        public static function prepararBuscaJogos(string $buscaSql, string $nomeDoJogo = '', string $categoria = '', 
            string $qtdJogadores = '', string $duracaoJogo = '', string $status = ''): array {

    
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

            return [
                'busca_sql' => $buscaSql,
                'params' => $params,
            ];

        }

        public static function listaJogos(PDOStatement $stmt) : array{
            $jogos = [];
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

        public static function salvarImagem(array $imagemArq, string $imagemTipo): string {

            if(!isset($imagemArq['error']) || $imagemArq['error'] === UPLOAD_ERR_NO_FILE){
                return '';
            }

            if ($imagemArq['error'] !== UPLOAD_ERR_OK) {
                throw new Exception('Erro no upload da imagem.');
            }

            $extensao = strtolower(pathinfo($imagemArq['name'], PATHINFO_EXTENSION));

            if(!in_array($extensao, ['jpg', 'jpeg', 'png', 'webp'])){
                throw new InvalidArgumentException('Formato de imagem inválido. Use JPG, JPEG, PNG ou WEBP.');
            }

            $nomeArquivo = uniqid($imagemTipo) . '.' . $extensao;
            $subpasta    = ($imagemTipo === 'jogo_') ? 'jogos/' : 'produtos/';
        
            $destino = __DIR__ . '/../../public/img/' 
            . $subpasta
            . $nomeArquivo;



            if (!move_uploaded_file($imagemArq['tmp_name'], $destino)) {
                throw new Exception('Não foi possível salvar a imagem.');
            }

            return $nomeArquivo;
        }
        
       

        
    }