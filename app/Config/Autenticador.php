<?php
    class Autenticador {
        public static function iniciarSessao(): void {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
        }
        
        public static function estaLogado(): bool {
            self::iniciarSessao();
            return isset($_SESSION['usuario_id']);
        }

        public static function checarAdmin() : bool {
            self::iniciarSessao();
            return self::estaLogado() && ($_SESSION['usuario_cargo'] ?? '') === 'admin';   
        }

        public static function exigirAdmin(string $redirecionarPara = 'index.php') : void {
            if (!self::checarAdmin()){
                $_SESSION['erro'] = 'Acesso restrito a administradores.';
                header("Location: $redirecionarPara");
                exit;
            }
        }

        public static function exigirEquipe(string $redirecionarPara = 'index.php') : void {
            if (!self::estaLogado()){
                $_SESSION['erro'] = 'Faça login para acessar essa área.';
                header("Location: $redirecionarPara");
                exit;
            }
            
        }

        
    }