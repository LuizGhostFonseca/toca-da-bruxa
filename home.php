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
$comandaLogada = is_array($comandaLogada ?? null) ? $comandaLogada : null;
$pedidos = is_array($pedidos ?? null) ? $pedidos : [];

$itensCardapio = is_array($itensCardapio ?? null) ? $itensCardapio : [
    ['id' => 1, 'nome' => 'Caldeirão de Batatas Rústicas', 'preco' => 32.90],
    ['id' => 2, 'nome' => 'Hambúrguer do Feiticeiro', 'preco' => 38.50],
    ['id' => 3, 'nome' => 'Poção de Mana (Soda Italiana)', 'preco' => 16.00],
    ['id' => 4, 'nome' => 'Poção de Vida (Frutas Vermelhas)', 'preco' => 16.00],
    ['id' => 5, 'nome' => 'Brownie da Floresta Negra', 'preco' => 22.00],
];

$mensagem = (string) ($mensagem ?? '');
$labelMesaAtual = 'Mesa ' . str_pad((string) ($mesaAtual['numero'] ?? $mesaAtual['id']), 2, '0', STR_PAD_LEFT);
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
                <a href="?rota=jogos">Catálogo de Jogos</a>
                <a href="?rota=admin_jogos">Admin</a>
            </nav>
        </div>
    </header>

    <main class="toca-container">
        <?php if ($mensagem !== ''): ?>
            <p class="msg-aviso"><?= e($mensagem) ?></p>
        <?php endif; ?>

        <section class="bloco-secao">
            <div class="secao-topo">
                <h2>Mesas</h2>
                <span class="pill-destaque"><?= e($labelMesaAtual) ?> selecionada</span>
            </div>

            <div class="grid-mesas">
                <?php foreach ($mesas as $mesa):
                    $ativa = ((int) $mesa['id'] === (int) $mesaAtual['id']);
                    $tituloMesa = 'Mesa ' . str_pad((string) ($mesa['numero'] ?? $mesa['id']), 2, '0', STR_PAD_LEFT);
                ?>
                    <a href="?rota=home&mesa=<?= (int) $mesa['id'] ?>" class="card-mesa<?= $ativa ? ' ativa' : '' ?>">
                        <strong><?= e($tituloMesa) ?></strong>
                        <span>Status: <?= e($mesa['status'] ?? 'livre') ?></span>
                        <small><?= (int) ($mesa['comandas_abertas'] ?? 0) ?> comanda(s) aberta(s)</small>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="grid-interna">
            <div class="bloco-secao">
                <h2><?= e($labelMesaAtual) ?></h2>
                <p class="texto-suave">Abra uma comanda ou escolha uma comanda para logar.</p>

                <form class="form-card" method="POST" action="?rota=comanda_abrir">
                    <h3>Abrir Nova Comanda</h3>
                    <input type="hidden" name="mesa_id" value="<?= (int) $mesaAtual['id'] ?>">

                    <label>
                        Nome do cliente
                        <input type="text" name="nome_cliente" required placeholder="Ex.: Eduarda">
                    </label>

                    <label>
                        PIN / Senha rápida (opcional)
                        <input type="text" name="senha_temporaria" placeholder="Ex.: 1234">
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
                                $selecionada = ($comandaLogada && (int) $comandaLogada['id'] === (int) $comanda['id']);
                                $nomeCliente = $comanda['nome_cliente'] ?? $comanda['cliente'] ?? '';
                            ?>
                                <div class="item-comanda<?= $selecionada ? ' selecionada' : '' ?>">
                                    <div>
                                        <strong>Comanda #<?= (int) $comanda['id'] ?> — <?= e($nomeCliente) ?></strong>
                                        <span><?= e($comanda['status'] ?? 'aberta') ?></span>
                                    </div>
                                    <a href="?rota=home&mesa=<?= (int) $mesaAtual['id'] ?>&comanda=<?= (int) $comanda['id'] ?>" class="btn-pequeno">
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

                <form class="form-card" method="POST" action="?rota=comanda_login">
                    <h3>Logar na Comanda</h3>
                    <input type="hidden" name="mesa_id" value="<?= (int) $mesaAtual['id'] ?>">

                    <label>
                        Número da comanda
                        <input type="number" name="comanda_id" value="<?= e($_GET['comanda'] ?? ($comandaLogada['id'] ?? '')) ?>" required placeholder="Ex.: 1">
                    </label>

                    <label>
                        Nome do cliente
                        <input type="text" name="nome_cliente" required placeholder="Nome na comanda">
                    </label>

                    <label>
                        PIN / Senha rápida (se houver)
                        <input type="text" name="senha_temporaria" placeholder="Opcional">
                    </label>

                    <div class="acoes-linha">
                        <button type="submit" class="btn-roxo">Entrar na Comanda</button>
                        <a href="?rota=comanda_sair&mesa=<?= (int) $mesaAtual['id'] ?>" class="btn-secundario">Sair</a>
                    </div>
                </form>

                <?php
                    $total = 0.0;
                    foreach ($pedidos as $p) {
                        $precoUnit = (float) ($p['preco_unitario'] ?? $p['preco'] ?? 0);
                        $qtdItem = (int) ($p['quantidade'] ?? $p['qtd'] ?? 1);
                        $total += $precoUnit * $qtdItem;
                    }
                    $nomeComandaLogada = $comandaLogada['nome_cliente'] ?? $comandaLogada['cliente'] ?? '';
                ?>

                <div class="pedidos-box<?= !$comandaLogada ? ' bloqueado' : '' ?>">
                    <div class="pedidos-cabecalho">
                        <div>
                            <?php if ($comandaLogada): ?>
                                <h3>Comanda #<?= (int) $comandaLogada['id'] ?> — <?= e($nomeComandaLogada) ?></h3>
                                <span class="texto-suave">Logado • Pedidos individuais</span>
                            <?php else: ?>
                                <h3>Nenhuma comanda logada</h3>
                                <span class="texto-suave">Faça login na comanda para enviar pedidos</span>
                            <?php endif; ?>
                        </div>
                        <strong class="total-dourado">R$ <?= number_format($total, 2, ',', '.') ?></strong>
                    </div>

                    <form class="form-pedido" method="POST" action="?rota=pedido_criar">
                        <input type="hidden" name="mesa_id" value="<?= (int) $mesaAtual['id'] ?>">
                        <input type="hidden" name="comanda_id" value="<?= (int) ($comandaLogada['id'] ?? 0) ?>">

                        <label>
                            Item do cardápio
                            <select name="produto_id" <?= !$comandaLogada ? 'disabled' : '' ?>>
                                <?php foreach ($itensCardapio as $item): ?>
                                    <option value="<?= (int) $item['id'] ?>">
                                        <?= e($item['nome']) ?> – R$ <?= number_format((float) $item['preco'], 2, ',', '.') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </label>

                        <label>
                            Qtd
                            <input type="number" name="quantidade" min="1" max="20" value="1" <?= !$comandaLogada ? 'disabled' : '' ?>>
                        </label>

                        <button type="submit" class="btn-dourado" <?= !$comandaLogada ? 'disabled' : '' ?>>Pedir</button>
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
