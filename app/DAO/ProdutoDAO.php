<?php
    require_once __DIR__ . '/../Models/Produto.php';
    require_once __DIR__ . '/../Config/Conexao.php';


    class ProdutoDAO {
        private PDO $pdo;
        public function __construct()
        {
            $this->pdo = Conexao::getConexao();
        }

        public function listarCardapio(string $nomeDoProduto = '', string $categoria = ''){
            $buscaSql = "SELECT * FROM produtos WHERE ativo = TRUE";
            $params = [];
            // melhorar helper para poder buscar e mapear produtos tbm
            if (!empty($nomeDoProduto)){
                $buscaSql .= " AND LOWER(nome) LIKE LOWER(:nomeDoProduto)";

                $params[":nomeDoProduto"] = "%$nomeDoProduto%";
            }
            if(!empty($categoria)){
                $buscaSql .= " AND LOWER(categoria) LIKE LOWER(:categoria)";
                $params[":categoria"] = "%$categoria%";
            }
            
            $buscaSql .= " ORDER BY nome ASC";
            $stmt = $this->pdo->prepare($buscaSql);
            $stmt->execute($params);
            
            $produtos =[];
            while($colunaTab = $stmt->fetch()) {
                $produtos[] = new Produto(
                id: $colunaTab['id'],
                nomeDoProduto: $colunaTab['nome'],
                categoria: $colunaTab['categoria'],
                descricao: $colunaTab['descricao'],
                preco: $colunaTab['preco'],
                imagem: $colunaTab['imagem'] ?? '',
                );
            }

            return $produtos;
        }
        
        public function listarInativos(string $nomeDoProduto = '', string $categoria = ''){
            $buscaSql = "SELECT * FROM produtos WHERE ativo = FALSE";
            $params = [];

            if (!empty($nomeDoProduto)){
                $buscaSql .= " AND LOWER(nome) LIKE LOWER(:nomeDoProduto)";

                $params[":nomeDoProduto"] = "%$nomeDoProduto%";
            }
            if(!empty($categoria)){
                $buscaSql .= " AND LOWER(categoria) LIKE LOWER(:categoria)";
                $params[":categoria"] = "%$categoria%";
            }
            
            $buscaSql .= " ORDER BY nome ASC";
            $stmt = $this->pdo->prepare($buscaSql);
            $stmt->execute($params);
            
            $produtos =[];
            while($colunaTab = $stmt->fetch()) {
                $produtos[] = new Produto(
                id: $colunaTab['id'],
                nomeDoProduto: $colunaTab['nome'],
                categoria: $colunaTab['categoria'],
                descricao: $colunaTab['descricao'],
                preco: $colunaTab['preco'],
                imagem: $colunaTab['imagem'] ?? '',
                );
            }

            return $produtos;
        }


        public function cadastrarProduto(Produto $produto): bool{
            $sql = 'INSERT INTO produtos 
            (nome, categoria, descricao, preco, imagem, ativo ) 
            VALUES (:nome, :categoria,:descricao, :preco ,:imagem, :ativo)';
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':nome' => $produto->nomeDoProduto,
                ':categoria' => $produto->categoria,
                ':descricao' => $produto->descricao,
                ':preco' => $produto->preco,
                ':imagem' => $produto->imagem,
                ':ativo' => $produto->ativo ? 'true' : 'false'
            ]);


        }

        public function atualizarProduto(Produto $produto): bool {
            $sql = 'UPDATE produtos
            SET nome = :nome, categoria = :categoria, descricao = :descricao, preco = :preco,imagem = :imagem
            WHERE id = :id';
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id' => $produto->id,
                ':nome' => $produto->nomeDoProduto,
                ':categoria' => $produto->categoria,
                ':descricao' => $produto->descricao,
                ':preco' => $produto->preco,
                ':imagem' => $produto->imagem
            ]);
        }

        public function buscarPorId(int $id) : ?Produto {
            $buscaSql = "SELECT * FROM produtos WHERE id = :id";
            $stmt = $this->pdo->prepare($buscaSql);
            $stmt->execute([':id' => $id]);

            $colunaTab = $stmt->fetch();

            if (!$colunaTab){
                return null;
            }
            return new Produto(
                id: $colunaTab['id'],
                nomeDoProduto: $colunaTab['nome'],
                categoria: $colunaTab['categoria'],
                descricao: $colunaTab['descricao'],
                imagem: $colunaTab['imagem'] ?? '',
                preco: $colunaTab['preco'],
                ativo: (bool) $colunaTab['ativo']
            );
            
        }

        public function inativarProduto(int $id) : bool{
            $sql = 'UPDATE produtos 
            SET ativo = FALSE
            WHERE id = :id';
            $stmt = $this->pdo->prepare($sql);
            
            
            return $stmt->execute([':id' => $id]);
   
        }
        
        public function ativarProduto(int $id) : bool{
            $sql = 'UPDATE produtos 
            SET ativo = TRUE
            WHERE id = :id';
            $stmt = $this->pdo->prepare($sql);
            
            
            return $stmt->execute([':id' => $id]);

            
        }


    }
    

