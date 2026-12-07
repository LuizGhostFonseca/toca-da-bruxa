<?php

require_once __DIR__ . '/../DAO/MesaDAO.php';
require_once __DIR__ . '/../DAO/ComandaDAO.php';
require_once __DIR__ . '/../DAO/PedidoDAO.php';
require_once __DIR__ . '/../DAO/ProdutoDAO.php';
require_once __DIR__ . '/../Models/Mesa.php';
require_once __DIR__ . '/../Config/Autenticador.php';

Autenticador::iniciarSessao();

class MesaController {
    private MesaDAO $mesaDAO;

    public function __construct() {
        $this->mesaDAO = new MesaDAO();
    }

    public function listarMesas(): void {
        Autenticador::exigirEquipe();
        $mesas = $this->mesaDAO->listarMesas();
        require __DIR__ . '/../Views/admin/admin.php';
    }

    public function abrirMesa(): void {
        Autenticador::exigirEquipe();

        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);

        if ($id > 0 && $this->mesaDAO->abrirMesa($id)) {
            $_SESSION['sucesso'] = 'Mesa aberta com sucesso.';
        } else {
            $_SESSION['erro'] = 'Falha ao abrir a mesa.';
        }

        header('Location: index.php?rota=admin');
        exit;
    }

    public function fecharMesa(): void {
        Autenticador::exigirEquipe();

        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);

        if ($id > 0 && $this->mesaDAO->fecharMesa($id)) {
            $_SESSION['sucesso'] = 'Mesa fechada com sucesso.';
        } else {
            $_SESSION['erro'] = 'Falha ao fechar a mesa.';
        }

        header('Location: index.php?rota=admin');
        exit;
    }


    public function home(): void {
        $mesasObj = $this->mesaDAO->listarMesas();
        $comandaDAO = new ComandaDAO();
        $pedidoDAO  = new PedidoDAO();
        $produtoDAO = new ProdutoDAO();

        $mesas = [];
        foreach ($mesasObj as $m) {
            $abertas = $comandaDAO->listarPorMesa($m->id, 'aberta');
            $mesas[] = [
                'id' => $m->id,
                'numero' => $m->numeroDaMesa,
                'status' => $m->status,
                'comandas_abertas' => count($abertas),
            ];
        }

        $mesaIdSelecionada = (int) ($_GET['mesa_id'] ?? $_SESSION['mesa_id'] ?? ($mesas[0]['id'] ?? 1));
        $mesaAtual = $mesas[0] ?? ['id' => 1, 'numero' => 1, 'status' => 'livre'];
        foreach ($mesas as $m) {
            if ($m['id'] === $mesaIdSelecionada) {
                $mesaAtual = $m;
                break;
            }
        }

        $comandas = [];
        foreach ($comandaDAO->listarPorMesa($mesaAtual['id'], 'aberta') as $c) {
            $comandas[] = [
                'id' => $c->id,
                'nome_cliente' => $c->nomeDoCliente,
                'status' => $c->status,
            ];
        }

        $comandaId = (int) ($_GET['comanda_id'] ?? $_SESSION['comanda_id'] ?? 0);
        $pedidos = [];
        if ($comandaId > 0) {
            foreach ($pedidoDAO->listarPorComanda($comandaId, '') as $p) {
                $pedidos[] = [
                    'nome' => $p->nomeDoProduto,
                    'quantidade' => $p->quantidade,
                    'preco_unitario' => $p->preco,
                ];
            }
        }

        $itensCardapio = [];
        foreach ($produtoDAO->listarCardapio() as $prod) {
            $itensCardapio[] = [
                'id' => $prod->id,
                'nome' => $prod->nomeDoProduto,
                'preco' => $prod->preco,
            ];
        }

        require __DIR__ . '/../Views/home/home.php';
    }
}
