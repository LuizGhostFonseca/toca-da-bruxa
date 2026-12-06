<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

$rota = $_GET['rota'] ?? 'jogos';

switch ($rota) {
    case 'jogos':
        require_once __DIR__ . '/app/Controllers/JogoController.php';
        (new JogoController())->listar();
        break;

    // Futuras rotas entrarão aqui (ex: cardapio, login, mesas, comandas)

    default:
        http_response_code(404);
        echo "Página não encontrada.";
        break;
}