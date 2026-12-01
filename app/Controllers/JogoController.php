<?php
require_once __DIR__ . '/../DAO/JogoDAO.php';

class JogoController {
    public function index(): void {
        $nomeDoJogo = trim($_GET['nomeDoJogo'] ?? '');
        $categoria = trim($_GET['categoria'] ?? '');
        $qtdJogadores = trim($_GET['qtdJogadores'] ?? '');
        $duracaoJogo = trim($_GET['duracaoJogo'] ?? '');
        $status = trim($_GET['status'] ?? '');

        $dao = new JogoDAO();
        $jogos = $dao->listarJogos($nomeDoJogo, $categoria, $qtdJogadores, $duracaoJogo, $status);

        require __DIR__ . '/../Views/jogos/index.php';
    }
}