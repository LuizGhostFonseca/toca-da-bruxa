<?php

    require_once __DIR__ . '/../Models/Usuario.php';
    require_once __DIR__ . '/../Config/Conexao.php';

    class UsuarioDAO {
        private PDO $pdo;

         public function __construct()
        {
            $this->pdo = Conexao::getConexao();
        }

        public function buscarPorEmail(string $email): ?Usuario {

            $buscaSql = "SELECT * FROM usuarios WHERE email = :email";
            $stmt = $this->pdo->prepare($buscaSql);
            $stmt->execute([':email' => $email]);

            $colunaTab = $stmt->fetch();

            if (!$colunaTab){
                return null;
            }
            return new Usuario(
                id: $colunaTab['id'],
                nomeDoUsuario: $colunaTab['nome'],
                email: $colunaTab['email'],
                senha_hash: $colunaTab['senha_hash'],
                cargo: $colunaTab['cargo']
            );

        }

         public function cadastrarUsuario(Usuario $usuario): bool{
            $sql = 'INSERT INTO usuarios 
            (nome, email, senha_hash, cargo) 
            VALUES (:nome, :email,:senha_hash, :cargo)';
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':nome' => $usuario->nomeDoUsuario,
                ':email' => $usuario->email,
                ':senha_hash' => $usuario->senha_hash,
                ':cargo' => $usuario->cargo
            ]);


        }

        public function listarUsuarios(): array{
            $buscaSql = "SELECT id, nome, email, cargo FROM usuarios ORDER BY nome ASC";
            
            $stmt = $this->pdo->prepare($buscaSql);
            $stmt->execute();
            
            $usuarios =[];
            while($colunaTab = $stmt->fetch()) {
                $usuarios[] = new Usuario(
                id: $colunaTab['id'],
                nomeDoUsuario: $colunaTab['nome'],
                email: $colunaTab['email'],
                cargo: $colunaTab['cargo']
                );
            }

            return $usuarios;
        }

    }