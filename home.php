<?php
function e($valor): string {
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

$mesas = is_array($mesas ?? null) ? $mesas : [
    ['id' => 1, 'numero' => 1, 'status' => 'livre', 'comandas_abertas' => 0],
    ['id' => 2, 'numero' => 2, 'status' => 'ocupada', 'comandas_abertas' => 2],
    ['id' => 3, 'numero' => 3, 'status' => 'livre', 'comandas_abertas' => 0],
    ['id' => 4, 'numero' => 4, 'status' => 'ocupada', 'comandas_abertas' => 1],
    ['id' => 5, 'numero' => 5, 'status' => 'livre', 'comandas_abertas' => 0],
];

$mesaAtual = is_array($mesaAtual ?? null) ? $mesaAtual : $mesas[0];
$comandas = is_array($comandas ?? null) ? $comandas : [];
$pedidos = is_array($pedidos ?? null) ? $pedidos : [];

$itensCardapio = is_array($itensCardapio ?? null) ? $itensCardapio : [
    ['id' => 1, 'nome' => 'Caldeirão de Batatas Rústicas', 'preco' => 32.90],
    ['id' => 2, 'nome' => 'Hambúrguer do Feiticeiro', 'preco' => 38.50],
    ['id' => 3, 'nome' => 'Poção de Mana (Soda Italiana)', 'preco' => 16.00],
    ['id' => 4, 'nome' => 'Poção de Vida (Frutas Vermelhas)', 'preco' => 16.00],
    ['id' => 5, 'nome' => 'Brownie da Floresta Negra', 'preco' => 22.00],
];

$comandaIdLogada = (int) ($_SESSION['comanda_id'] ?? 0);
$clienteLogadoNome = (string) ($_SESSION['cliente_nome'] ?? '');
$comandaSelecionadaId = (int) ($_GET['comanda_id'] ?? $comandaIdLogada);

$mensagemSucesso = (string) ($mensagemSucesso ?? $_SESSION['sucesso'] ?? '');
$mensagemErro = (string) ($mensagemErro ?? $_SESSION['erro'] ?? '');
unset($_SESSION['sucesso'], $_SESSION['erro']);

$numeroMesaAtual = (int) ($mesaAtual['numero'] ?? $mesaAtual['id'] ?? 1);
$labelMesaAtual = 'Mesa ' . str_pad((string) $numeroMesaAtual, 2, '0', STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>A Toca da Bruxa – Home & Mesas</title>
    <link rel="stylesheet" href="public/css/toca.css">
</head>
<body>
    <header class="toca-header">
        <div class="toca-header-inner">
            <div>
                <h1>A Toca da Bruxa</h1>
                <p>Mesas, Comandas e Pedidos</p>
            </div>
            <nav class="toca-nav">
                <a href="index.php?rota=jogos">Catálogo de Jogos</a>
                <a href="index.php?rota=cardapio">Cardápio</a>
                <a href="index.php?rota=mesas">Admin / Mesas</a>
            </nav>
        </div>
    </header>

    <main class="toca-container">
        <?php if ($mensagemErro !== ''): ?>
            <p class="msg-aviso"><?= e($mensagemErro) ?></p>
        <?php elseif ($mensagemSucesso !== ''): ?>
            <p class="msg-aviso"><?= e($mensagemSucesso) ?></p>
        <?php endif; ?>

        <section class="bloco-secao">
            <div class="secao-topo">
                <h2>Mesas</h2>
                <span class="pill-destaque"><?= e($labelMesaAtual) ?> selecionada</span>
            </div>

            <div class="grid-mesas">
                <?php foreach ($mesas as $mesa):
                    $ativa = ((int) $mesa['id'] === (int) $mesaAtual['id']);
                    $numMesa = (int) ($mesa['numero'] ?? $mesa['id']);
                    $tituloMesa = 'Mesa ' . str_pad((string) $numMesa, 2, '0', STR_PAD_LEFT);
                ?>
                    <a href="index.php?rota=home&mesa_id=<?= (int) $mesa['id'] ?>" class="card-mesa<?= $ativa ? ' ativa' : '' ?>">
                        <strong><?= e($tituloMesa) ?></strong>
                        <span>Status: <?= e($mesa['status'] ?? 'livre') ?></span>
                        <small><?= (int) ($mesa['comandas_abertas'] ?? 0) ?> comanda(s)</small>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="grid-interna">
            <div class="bloco-secao">
                <h2><?= e($labelMesaAtual) ?></h2>
                <p class="texto-suave">Abra uma comanda ou escolha uma comanda aberta para logar.</p>

                <form class="form-card" method="POST" action="index.php?rota=comanda-abrir">
                    <h3>Abrir Nova Comanda</h3>
                    <input type="hidden" name="mesa_id" value="<?= (int) $mesaAtual['id'] ?>">

                    <label>
                        Nome do cliente
                        <input type="text" name="nomeDoCliente" required placeholder="Ex.: Eduarda">
                    </label>

                    <label>
                        Senha temporária da comanda
                        <input type="password" name="senhaTemp" required placeholder="Ex.: 1234">
                    </label>

                    <button type="submit" class="btn-roxo">Abrir Comanda</button>
                </form>

                <div class="lista-comandas-box">
                    <h3>Comandas da Mesa</h3>

                    <?php if (empty($comandas)): ?>
                        <p class="texto-suave">Nenhuma comanda aberta nesta mesa.</p>
                    <?php else: ?>
                        <div class="lista-comandas">
                            <?php foreach ($comandas as $comanda):
                                $cId = (int) ($comanda['id'] ?? 0);
                                $nomeCli = (string) ($comanda['nome_cliente'] ?? $comanda['nomeDoCliente'] ?? '');
                                $selecionada = ($comandaSelecionadaId === $cId || $comandaIdLogada === $cId);
                            ?>
                                <div class="item-comanda<?= $selecionada ? ' selecionada' : '' ?>">
                                    <div>
                                        <strong>Comanda #<?= $cId ?> — <?= e($nomeCli) ?></strong>
                                        <span><?= e($comanda['status'] ?? 'aberta') ?></span>
                                    </div>
                                    <a href="index.php?rota=home&mesa_id=<?= (int) $mesaAtual['id'] ?>&comanda_id=<?= $cId ?>" class="btn-pequeno">
                                        Selecionar
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="bloco-secao">
                <h2>Comanda & Pedidos Individuais</h2>

                <form class="form-card" method="POST" action="index.php?rota=comanda-acessar">
                    <h3>Logar na Comanda</h3>

                    <label>
                        Número da mesa
                        <input type="number" name="mesa_numero" value="<?= $numeroMesaAtual ?>" required min="1">
                    </label>

                    <label>
                        PIN da mesa
                        <input type="text" name="mesa_pin" required placeholder="Ex.: 4829">
                    </label>

                    <label>
                        Nome do cliente
                        <input type="text" name="nome_cliente" required placeholder="Nome na comanda">
                    </label>

                    <label>
                        Senha da comanda
                        <input type="password" name="senha_comanda" required placeholder="Senha da comanda">
                    </label>

                    <div class="acoes-linha">
                        <button type="submit" class="btn-roxo">Entrar na Comanda</button>
                        <a href="index.php?rota=comanda-sair" class="btn-secundario">Sair</a>
                    </div>
                </form>

                <?php
                    $total = 0.0;
                    foreach ($pedidos as $p) {
                        $precoUnit = (float) ($p['preco_unitario'] ?? $p['preco'] ?? 0);
                        $qtdItem = (int) ($p['quantidade'] ?? $p['qtd'] ?? 1);
                        $total += $precoUnit * $qtdItem;
                    }
                    $estaLogadoNaComanda = ($comandaIdLogada > 0);
                ?>

                <div class="pedidos-box<?= !$estaLogadoNaComanda ? ' bloqueado' : '' ?>">
                    <div class="pedidos-cabecalho">
                        <div>
                            <?php if ($estaLogadoNaComanda): ?>
                                <h3>Comanda #<?= $comandaIdLogada ?><?= $clienteLogadoNome !== '' ? ' — ' . e($clienteLogadoNome) : '' ?></h3>
                                <span class="texto-suave">Logado • Pedidos individuais</span>
                            <?php else: ?>
                                <h3>Nenhuma comanda logada</h3>
                                <span class="texto-suave">Faça login na comanda para enviar pedidos</span>
                            <?php endif; ?>
                        </div>
                        <strong class="total-dourado">R$ <?= number_format($total, 2, ',', '.') ?></strong>
                    </div>

                    <form class="form-pedido" method="POST" action="index.php?rota=pedido-fazer">
                        <input type="hidden" name="comanda_id" value="<?= $comandaIdLogada ?>">

                        <label>
                            Item do cardápio
                            <select name="produto_id" <?= !$estaLogadoNaComanda ? 'disabled' : '' ?>>
                                <?php foreach ($itensCardapio as $item): ?>
                                    <option value="<?= (int) $item['id'] ?>">
                                        <?= e($item['nome']) ?> – R$ <?= number_format((float) $item['preco'], 2, ',', '.') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </label>

                        <label>
                            Qtd
                            <input type="number" name="quantidade" min="1" max="20" value="1" <?= !$estaLogadoNaComanda ? 'disabled' : '' ?>>
                        </label>

                        <button type="submit" class="btn-dourado" <?= !$estaLogadoNaComanda ? 'disabled' : '' ?>>Pedir</button>
                    </form>

                    <?php if (empty($pedidos)): ?>
                        <p class="texto-suave">Nenhum pedido registrado nesta comanda.</p>
                    <?php else: ?>
                        <ul class="lista-pedidos">
                            <?php foreach ($pedidos as $p):
                                $precoUnit = (float) ($p['preco_unitario'] ?? $p['preco'] ?? 0);
                                $qtdItem = (int) ($p['quantidade'] ?? $p['qtd'] ?? 1);
                                $subtotal = $precoUnit * $qtdItem;
                                $nomeItem = $p['nome'] ?? $p['produto_nome'] ?? 'Item';
                            ?>
                                <li>
                                    <span><strong><?= $qtdItem ?>x</strong> <?= e($nomeItem) ?></span>
                                    <span>R$ <?= number_format($subtotal, 2, ',', '.') ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
