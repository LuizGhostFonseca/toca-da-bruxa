<?php

require_once __DIR__ . '/../DAO/ComandaDAO.php';
require_once __DIR__ . '/../DAO/MesaDAO.php';
require_once __DIR__ . '/../Models/Comanda.php';
require_once __DIR__ . '/../Config/Autenticador.php';

Autenticador::iniciarSessao();

class ComandaController {
    private ComandaDAO $comandaDAO;
    private MesaDAO $mesaDAO;

    public function __construct() {
        $this->comandaDAO = new ComandaDAO();
        $this->mesaDAO = new MesaDAO();
    }

    public function listarComanda(): void {
        Autenticador::exigirEquipe();

        $mesaId = (int) ($_GET['mesa_id'] ?? $_POST['mesa_id'] ?? 0);
        $comandas = $this->comandaDAO->listarPorMesa($mesaId);
        $mesas = $this->mesaDAO->listarMesas();
        require __DIR__ . '/../Views/admin/admin.php';
    }

    public function abrirComanda(): void {

        $mesaId        = (int) ($_POST['mesa_id'] ?? 0);
        $nomeDoCliente = trim($_POST['nomeDoCliente'] ?? '');
        $senhaTemp     = trim($_POST['senhaTemp'] ?? '');
        $origem = ($_POST['origem'] ?? '') === 'admin' ? 'admin' : 'home';

        $destino = $origem === 'admin'
            ? 'index.php?rota=comandas-listar&mesa_id=' . $mesaId
            : 'index.php?rota=home&mesa_id=' . $mesaId;

        if ($mesaId <= 0 || empty($nomeDoCliente) || empty($senhaTemp)) {
            $_SESSION['erro'] = 'Informe a mesa, o nome do cliente e a senha da comanda.';
            header('Location: index.php?rota=admin');
            exit;
        }

        
        $mesa = $this->mesaDAO->buscarPorId($mesaId);

        if(!$mesa || $mesa->status !== 'ocupada'){
            $_SESSION['erro'] = 'Erro ao abrir a comanda. É necessario uma mesa estar em uso para abrir uma comanda.';
            header('Location: '. $destino);
            exit;
        }

        $senhaHash = password_hash($senhaTemp, PASSWORD_DEFAULT);

        $comanda = new Comanda(
            nomeDoCliente: $nomeDoCliente,
            senhaTemp: $senhaHash,
            mesaId: $mesaId
        );

        if ($this->comandaDAO->abrirComanda($comanda)) {
            $_SESSION['sucesso'] = 'Comanda aberta com sucesso!';
            
        } else {
            $_SESSION['erro'] = 'Erro ao abrir a comanda.';
        }

        header('Location: '. $destino);
        exit;
    }

    public function fecharComanda(): void {
        Autenticador::exigirEquipe();

        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);

        if ($id > 0 && $this->comandaDAO->fecharComanda($id)) {
            $_SESSION['sucesso'] = 'Comanda fechada com sucesso.';
        } else {
            $_SESSION['erro'] = 'Falha ao fechar a comanda.';
        }

        header('Location: index.php?rota=admin');
        exit;
    }

    public function acessarComanda(): void {
        $numeroMesa   = (int) ($_POST['mesa_numero'] ?? 0);
        $pinMesa      = trim($_POST['mesa_pin'] ?? '');
        $nomeCliente  = trim($_POST['nome_cliente'] ?? '');
        $senhaComanda = trim($_POST['senha_comanda'] ?? '');

        if ($numeroMesa <= 0 || empty($pinMesa) || empty($nomeCliente) || empty($senhaComanda)) {
            $_SESSION['erro'] = 'Preencha o número da mesa, PIN, seu nome e a senha da comanda.';
            header('Location: index.php?rota=home');
            exit;
        }

        $mesa = $this->mesaDAO->buscarPorNumero($numeroMesa);

        if (!empty($mesa) && $mesa->status === 'ocupada' && hash_equals((string) $mesa->pinAtual, $pinMesa)) {
            $comandasAbertas = $this->comandaDAO->listarPorMesa($mesa->id, 'aberta');

            foreach ($comandasAbertas as $comanda) {
                if (mb_strtolower($comanda->nomeDoCliente) === mb_strtolower($nomeCliente)
                    && password_verify($senhaComanda, $comanda->senhaTemp)) {

                    $_SESSION['comanda_id']   = $comanda->id;
                    $_SESSION['mesa_id']      = $mesa->id;
                    $_SESSION['cliente_nome'] = $comanda->nomeDoCliente;
                    $_SESSION['sucesso']      = 'Acesso liberado! Bem-vindo, ' . $comanda->nomeDoCliente . '.';

                    header('Location: index.php?rota=home');
                    exit;
                }
            }

            $_SESSION['erro'] = 'Comanda não encontrada ou senha da comanda incorreta.';
        } else {
            $_SESSION['erro'] = 'Mesa inválida, livre ou PIN incorreto.';
        }

        header('Location: index.php?rota=admin');
        exit;
    }

    public function sairComanda(): void {
        unset($_SESSION['comanda_id'], $_SESSION['mesa_id'], $_SESSION['cliente_nome']);
        $_SESSION['sucesso'] = 'Você saiu da comanda.';
        header('Location: index.php?rota=home');
        exit;
    }
}