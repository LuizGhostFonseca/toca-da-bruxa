<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/app/Config/Autenticador.php';
require_once __DIR__ . '/app/Controllers/JogoController.php';
require_once __DIR__ . '/app/Controllers/ProdutoController.php';
require_once __DIR__ . '/app/Controllers/UsuarioController.php';
require_once __DIR__ . '/app/Controllers/MesaController.php';
require_once __DIR__ . '/app/Controllers/ComandaController.php';
require_once __DIR__ . '/app/Controllers/PedidoController.php';

Autenticador::iniciarSessao();

$rota = $_POST['rota'] ?? $_GET['rota'] ?? 'home';

switch ($rota) {

    case 'home':
        (new MesaController())->home();
        break;


    case 'mesas':
    case 'admin':
        (new MesaController())->listarMesas();
        break;
    case 'mesa-abrir':
    case 'mesas-abrir':
        (new MesaController())->abrirMesa();
        break;
    case 'mesa-fechar':
    case 'mesas-fechar':
        (new MesaController())->fecharMesa();
        break;
    case 'comandas-listar':
        (new ComandaController())->listarComanda();
        break;
    case 'comanda-abrir':
    case 'comandas-abrir':
        (new ComandaController())->abrirComanda();
        break;
    case 'comanda-fechar':
    case 'comandas-fechar':
        (new ComandaController())->fecharComanda();
        break;
    case 'comanda-acessar':
    case 'comandas-acessar':
        (new ComandaController())->acessarComanda();
        break;
    case 'comanda-sair':
    case 'comandas-sair':
        (new ComandaController())->sairComanda();
        break;


    case 'jogos':
        (new JogoController())->listar();
        break;
    case 'jogos-inativos':
        (new JogoController())->listarInativo();
        break;
    case 'jogos-cadastrar':
        (new JogoController())->cadastrar();
        break;
    case 'jogos-editar':
        (new JogoController())->editar();
        break;
    case 'jogos-atualizar':
        (new JogoController())->atualizar();
        break;
    case 'jogos-inativar':
        (new JogoController())->inativar();
        break;
    case 'jogos-ativar':
        (new JogoController())->ativar();
        break;


    case 'cardapio':
        (new ProdutoController())->listar();
        break;
    case 'cardapio-inativos':
        (new ProdutoController())->listarInativo();
        break;
    case 'cardapio-cadastrar':
        (new ProdutoController())->cadastrar();
        break;
    case 'cardapio-editar':
        (new ProdutoController())->editar();
        break;
    case 'cardapio-atualizar':
        (new ProdutoController())->atualizar();
        break;
    case 'cardapio-inativar':
        (new ProdutoController())->inativar();
        break;
    case 'cardapio-ativar':
        (new ProdutoController())->ativar();
        break;


    case 'pedido-fazer':
    case 'pedidos-fazer':
        (new PedidoController())->fazerPedido();
        break;
    case 'comanda-detalhes':
    case 'pedidos-comanda':
        (new PedidoController())->listarPorComanda();
        break;
    case 'pedidos-pendentes':
        (new PedidoController())->listarPendentes();
        break;
    case 'pedidos-status':
        (new PedidoController())->atualizarStatus();
        break;


    case 'login':
        (new UsuarioController())->exibirLogin();
        break;
    case 'autenticar':
        (new UsuarioController())->autenticar();
        break;
    case 'logout':
        (new UsuarioController())->logout();
        break;
    case 'usuarios-cadastrar':
        (new UsuarioController())->cadastrar();
        break;

    default:
        http_response_code(404);
        echo "Página não encontrada.";
        break;
}