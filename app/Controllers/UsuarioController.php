<?php
    
    require_once __DIR__ . '/../DAO/UsuarioDAO.php';
    require_once __DIR__ . '/../Models/Usuario.php';
    require_once __DIR__ . '/../Config/Autenticador.php';

    Autenticador::iniciarSessao();

    class UsuarioController{
        private UsuarioDAO $usuarioDAO;
        public function __construct()
        {
            $this->usuarioDAO = new UsuarioDAO();
        }
        public function exibirLogin() : void {

            if(Autenticador::estaLogado()){
                header("Location: index.php?rota=home");
                exit;
            };
            require __DIR__ . '/../Views/usuarios/login.php';
            
        }

        public function autenticar() : void {
            $email = trim($_POST['email'] ?? '');
            $senha = trim($_POST['senha_hash'] ?? '');
            $usuario = $this->usuarioDAO->buscarPorEmail($email);

          
            if($usuario && password_verify($senha, $usuario->senha_hash)){
                $_SESSION['usuario_id'] = $usuario->id;
                $_SESSION['usuario_cargo'] = $usuario->cargo;
                $_SESSION['sucesso'] = 'Usuário foi autenticado perfeitamente.';
                header("Location: index.php?rota=mesas");
                exit;
            } else {
                $_SESSION['erro'] = 'E-mail ou senha inválidos';
                header("Location: index.php?rota=login");
                exit;
            }
            
        }

        public function logout() : void {
            Autenticador::iniciarSessao();
            $_SESSION = [];
            session_destroy();
            header("Location: index.php?rota=mesas");
            exit;
        }

        public function cadastrar() : void {
            Autenticador::exigirAdmin();
            $email = trim($_POST['email'] ?? '');
            $senha = trim($_POST['senha_hash'] ?? '');
            $cargo = trim($_POST['cargo'] ?? '');
            $nome = trim($_POST['nomeDoUsuario'] ?? '');

            if(!empty($senha) && !empty($email) && !empty($nome)){

                if($cargo == 'admin'){
                    $cargo = 'admin';
                } else {
                    $cargo = 'garcom';
                }

                $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

                $usuario = new Usuario(
                    email: $email,
                    senha_hash: $senhaHash,
                    cargo: $cargo,
                    nomeDoUsuario: $nome
                );

               try {
                    if ($this->usuarioDAO->cadastrarUsuario($usuario)) {
                        $_SESSION['sucesso'] = 'Usuário cadastrado com sucesso';
                    } else {
                        $_SESSION['erro'] = 'Erro ao cadastrar usuário.';
                    }
                } catch (PDOException $e) {
                    $_SESSION['erro'] = 'Este e-mail já está cadastrado.';
                }

            } else {
                $_SESSION['erro'] = 'Preencha email e senha';
                
            }
            
            header("Location: index.php?rota=mesas");
                exit;

            
        }
    }