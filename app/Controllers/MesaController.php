<?php

require_once __DIR__ . '/../DAO/MesaDAO.php';
require_once __DIR__ . '/../Models/Mesa.php';
require_once __DIR__ . '/../Config/Autenticador.php';

Autenticador::iniciarSessao();

class MesaController {
    private MesaDAO $mesaDAO;

    public function __construct() {
        $this->mesaDAO = new MesaDAO();
    }

    public function listarMesas(): void {
        $mesas = $this->mesaDAO->listarMesas();
        require __DIR__ . '/../Views/admin/mesas.php';
    }

    public function abrirMesa(): void {
        Autenticador::exigirEquipe();

        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);

        if ($id > 0 && $this->mesaDAO->abrirMesa($id)) {
            $_SESSION['sucesso'] = 'Mesa aberta com sucesso.';
        } else {
            $_SESSION['erro'] = 'Falha ao abrir a mesa.';
        }

        header('Location: index.php?rota=mesas');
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

        header('Location: index.php?rota=mesas');
        exit;
    }
}