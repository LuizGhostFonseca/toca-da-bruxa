<?php 
    
require_once __DIR__ . '/../DAO/PedidoDAO.php';
require_once __DIR__ . '/../Models/Pedido.php';
require_once __DIR__ . '/../Config/Autenticador.php';

Autenticador::iniciarSessao();

class PedidoController {
    private PedidoDAO $pedidoDAO;

    public function __construct() {
        $this->pedidoDAO = new PedidoDAO();
    }

    public function fazerPedido(): void {
        $comandaId = (int) ($_SESSION['comanda_id'] ?? $_POST['comanda_id'] ?? 0);

        if ($comandaId <= 0) {
            $_SESSION['erro'] = 'Nenhuma comanda ligada a esse pedido.';
            header('Location: index.php?rota=mesas');
            exit;   
        }
        
        $produto_id = (int) ($_POST['produto_id'] ?? 0);
        $quantidade = (int) ($_POST['quantidade'] ?? 0);
        $observacao = trim($_POST['observacao'] ?? '');

        if ($produto_id > 0 && $quantidade > 0) {
            $pedido = new Pedido(
                comandaId: $comandaId,
                produtoId: $produto_id,
                quantidade: $quantidade,
                observacao: $observacao
            );   
            
            if ($this->pedidoDAO->fazerPedido($pedido)) {
                $_SESSION['sucesso'] = 'Pedido enviado para a cozinha!';
            } else {
                $_SESSION['erro'] = 'Não foi possível registrar o pedido.';
            }
        } else {
            $_SESSION['erro'] = 'Selecione um produto e uma quantidade válida.';
        }

        header('Location: index.php?rota=cardapio');
        exit;
    }

    public function listarPorComanda(): void {
        $comandaId = (int) ($_SESSION['comanda_id'] ?? $_GET['comanda_id'] ?? 0);

        if ($comandaId <= 0) {
            $_SESSION['erro'] = 'Comanda não identificada.';
            header('Location: index.php?rota=mesas');
            exit;
        }

        $pedidos = $this->pedidoDAO->listarPorComanda($comandaId, '');

        require __DIR__ . '/../Views/comandas/detalhes.php';
    }

    public function listarPendentes(): void {
        Autenticador::exigirEquipe();

        $pedidosPendentes = $this->pedidoDAO->listarPendentes();
        require __DIR__ . '/../Views/admin/pedidos.php';
    }

    public function atualizarStatus(): void {
        Autenticador::exigirEquipe();

        $pedidoId = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
        $novoStatus = trim($_POST['status'] ?? 'entregue');
        $statusPossiveis = ['pendente', 'em_preparo', 'entregue', 'cancelado'];

        if ($pedidoId > 0 && in_array($novoStatus, $statusPossiveis, true)) {
            if ($this->pedidoDAO->atualizarStatus($pedidoId, $novoStatus)) {
                $_SESSION['sucesso'] = 'Status do pedido atualizado.';
            } else {
                $_SESSION['erro'] = 'Erro ao atualizar status do pedido.';
            }
        } else {
            $_SESSION['erro'] = 'Dados inválidos para atualizar o pedido.';
        }

        header('Location: index.php?rota=pedidos-pendentes');
        exit;
    }
}