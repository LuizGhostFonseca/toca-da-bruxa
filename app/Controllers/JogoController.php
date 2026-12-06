<?php

    require_once __DIR__ . '/../DAO/JogoDAO.php';
    require_once __DIR__ . '/../Models/Jogo.php';
    require_once __DIR__ . '/../Config/Autenticador.php';
    require_once __DIR__ . '/../Config/Helper.php';
    Autenticador::iniciarSessao();

    class JogoController {
        private JogoDAO $jogoDAO;
        public function __construct(){
            $this->jogoDAO = new JogoDAO();        
        }
        public function listar(): void {
            
            $nomeDoJogo = trim($_GET['nomeDoJogo'] ?? '');
            $categoria = trim($_GET['categoria'] ?? '');
            $qtdJogadores = trim($_GET['qtdJogadores'] ?? '');
            $duracaoJogo = trim($_GET['duracaoJogo'] ?? '');
            $status = trim($_GET['status'] ?? '');

            
            $jogos = $this->jogoDAO->listarJogos($nomeDoJogo, $categoria, $qtdJogadores, $duracaoJogo, $status);

            require __DIR__ . '/../Views/jogos/index.php';
            
        }

        public function listarInativo(): void {
            Autenticador::exigirAdmin();
            $nomeDoJogo = trim($_GET['nomeDoJogo'] ?? '');
            $categoria = trim($_GET['categoria'] ?? '');
            $qtdJogadores = trim($_GET['qtdJogadores'] ?? '');
            $duracaoJogo = trim($_GET['duracaoJogo'] ?? '');
            $status = trim($_GET['status'] ?? '');

            
            $jogos = $this->jogoDAO->listarInativos($nomeDoJogo, $categoria, $qtdJogadores, $duracaoJogo, $status);

            require __DIR__ . '/../Views/jogos/index.php';
            
        }



        public function cadastrar(): void {
            Autenticador::exigirAdmin();

            $nomeDoJogo = trim($_POST['nomeDoJogo'] ?? '');
            $categoria = trim($_POST['categoria'] ?? '');
            $descricao = trim($_POST['descricao'] ?? '');
            $qtdJogadores = trim($_POST['qtdJogadores'] ?? '');
            $duracaoJogo = trim($_POST['duracaoJogo'] ?? '');
            $status = trim($_POST['status'] ?? 'disponivel');

            if(empty($nomeDoJogo) || empty($categoria) || empty($qtdJogadores) || empty($duracaoJogo)){
                $_SESSION['erro'] = 'Preencha todos os campos obrigatórios.';
                header('Location: index.php?rota=jogos-cadastrar');
                exit;
            }
            
            try {
                $nomeImagem = Helper::salvarImagem($_FILES['imagem'] ?? [], 'jogo_');
                $jogo = new Jogo(
                    nomeDoJogo: $nomeDoJogo, 
                    categoria: $categoria , 
                    descricao: $descricao, 
                    qtdJogadores: $qtdJogadores, 
                    duracaoJogo: $duracaoJogo, 
                    imagem: $nomeImagem, 
                    status: $status);
                if($this->jogoDAO->cadastrarJogo($jogo)){
                    $_SESSION['sucesso'] = 'Jogo cadastrado com sucesso!';
                } else {
                    $_SESSION['erro'] = 'Erro ao cadastrar o jogo no banco.';
                }

            } catch(Exception $e) {
                $_SESSION['erro'] = $e->getMessage();
            }

            header('Location: index.php?rota=jogos');
            exit;
            
        }

        public function atualizar() : void {
            Autenticador::exigirAdmin();
            $id = (int) ($_POST['id'] ?? 0);
            $jogoAtual = $this->jogoDAO->buscarPorId($id);
            
            if (!$jogoAtual) {
                $_SESSION['erro'] = 'Jogo não encontrado.';
                header('Location: index.php?rota=jogos');
                exit;
            }

            $nomeDoJogo   = !empty(trim($_POST['nomeDoJogo'] ?? ''))   ? trim($_POST['nomeDoJogo'])   : $jogoAtual->nomeDoJogo;
            $categoria    = !empty(trim($_POST['categoria'] ?? ''))    ? trim($_POST['categoria'])    : $jogoAtual->categoria;
            $descricao    = !empty(trim($_POST['descricao'] ?? ''))    ? trim($_POST['descricao'])    : $jogoAtual->descricao;
            $qtdJogadores = !empty(trim($_POST['qtdJogadores'] ?? '')) ? trim($_POST['qtdJogadores']) : $jogoAtual->qtdJogadores;
            $duracaoJogo  = !empty(trim($_POST['duracaoJogo'] ?? ''))  ? trim($_POST['duracaoJogo'])  : $jogoAtual->duracaoJogo;
            $status       = !empty(trim($_POST['status'] ?? ''))       ? trim($_POST['status'])       : $jogoAtual->status;
            
            try {
                $novaImagem = Helper::salvarImagem($_FILES['imagem'] ?? [], 'jogo_');
                $imagemFinal = $novaImagem !== '' ? $novaImagem : $jogoAtual->imagem;
                $jogo = new Jogo(
                    id: $id,
                    nomeDoJogo: $nomeDoJogo, 
                    categoria: $categoria , 
                    descricao: $descricao, 
                    qtdJogadores: $qtdJogadores, 
                    duracaoJogo: $duracaoJogo, 
                    imagem: $imagemFinal, 
                    status: $status
                    );

                if($this->jogoDAO->atualizarJogo($jogo)){
                    $_SESSION['sucesso'] = 'Jogo atualizado com sucesso!';
                } else {
                    $_SESSION['erro'] = 'Erro ao atualizar o jogo no banco.';
                }

            } catch(Exception $e) {
                $_SESSION['erro'] = $e->getMessage();
            }

            header('Location: index.php?rota=jogos');
            exit;
            
        }

        public function inativar() : void {
            Autenticador::exigirAdmin();

            $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
            
            if ($id > 0 && $this->jogoDAO->inativarJogo($id)){
                $_SESSION['sucesso'] = 'Jogo desativado com sucesso!';
            } else {
                $_SESSION['erro'] = 'Erro ao desativar o jogo no banco.';
            }

            header('Location: index.php?rota=jogos');
            exit;
        }

        public function ativar() : void {
            Autenticador::exigirAdmin();

            $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
            
            if ($id > 0 && $this->jogoDAO->ativarJogo($id)){
                $_SESSION['sucesso'] = 'Jogo ativado com sucesso!';
            } else {
                $_SESSION['erro'] = 'Erro ao ativar o jogo no banco.';
            }

            header('Location: index.php?rota=jogos');
            exit;
        }

        public function editar(): void {
            Autenticador::exigirAdmin();

            $id = (int) ($_GET['id'] ?? 0);
            $jogo = $this->jogoDAO->buscarPorId($id);

            if (!$jogo) {
                $_SESSION['erro'] = 'Jogo não encontrado.';
                header('Location: index.php?rota=jogos');
                exit;
            }

            require __DIR__ . '/../Views/jogos/editar.php';
        }
    }