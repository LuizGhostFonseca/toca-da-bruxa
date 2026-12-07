<?php
function e($valor): string {
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

$pedidos = (isset($pedidos) && is_array($pedidos)) ? $pedidos : [];
$comandaId = (int) ($_GET['comanda_id'] ?? $_POST['comanda_id'] ?? 0);

$mensagemSucesso = (string) ($_SESSION['sucesso'] ?? '');
$mensagemErro    = (string) ($_SESSION['erro'] ?? '');
unset($_SESSION['sucesso'], $_SESSION['erro']);

$total = 0.0;
foreach ($pedidos as $p) {
    $precoUnit = (float) (is_array($p) ? ($p['preco_unitario'] ?? $p['preco'] ?? 0) : ($p->precoUnitario ?? $p->preco ?? 0));
    $qtdItem   = (int) (is_array($p) ? ($p['quantidade'] ?? 1) : ($p->quantidade ?? 1));
    $statusPed = (string) (is_array($p) ? ($p['status'] ?? 'pendente') : ($p->status ?? 'pendente'));
    if ($statusPed !== 'cancelado') {
        $total += $precoUnit * $qtdItem;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detalhes da Comanda #<?= $comandaId ?> – A Toca da Bruxa</title>
    <link rel="stylesheet" href="public/css/toca.css">
</head>
<body>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="toca-container">
        <?php if ($mensagemErro !== ''): ?>
            <div class="toast-aviso toast-erro" id="toast-msg">
                <span><?= e($mensagemErro) ?></span>
                <button type="button" class="toast-fechar" onclick="this.parentElement.remove()">×</button>
            </div>
        <?php elseif ($mensagemSucesso !== ''): ?>
            <div class="toast-aviso toast-sucesso" id="toast-msg">
                <span><?= e($mensagemSucesso) ?></span>
                <button type="button" class="toast-fechar" onclick="this.parentElement.remove()">×</button>
            </div>
        <?php endif; ?>

        <section class="bloco-secao">
            <div class="secao-topo">
                <div>
                    <h2>Pedidos da Comanda #<?= $comandaId ?></h2>
                    <span class="texto-suave">Consumo detalhado e status de entrega</span>
                </div>
                <div class="acoes-linha">
                    <strong class="total-dourado">Total: R$ <?= number_format($total, 2, ',', '.') ?></strong>
                    <a href="index.php?rota=mesas" class="btn-secundario">Voltar ao Painel</a>
                </div>
            </div>

            <?php if (empty($pedidos)): ?>
                <p class="texto-suave" style="margin-top: 1rem;">Nenhum pedido registrado nesta comanda.</p>
            <?php else: ?>
                <div class="lista-comandas">
                    <?php foreach ($pedidos as $ped):
                        $idPedido  = (int) (is_array($ped) ? ($ped['id'] ?? 0) : ($ped->id ?? 0));
                        $nomeProd  = (string) (is_array($ped) ? ($ped['nome'] ?? $ped['produto_nome'] ?? 'Item') : ($ped->nome ?? 'Item'));
                        $qtd       = (int) (is_array($ped) ? ($ped['quantidade'] ?? 1) : ($ped->quantidade ?? 1));
                        $precoUnit = (float) (is_array($ped) ? ($ped['preco_unitario'] ?? $ped['preco'] ?? 0) : ($ped->precoUnitario ?? $ped->preco ?? 0));
                        $statusPed = (string) (is_array($ped) ? ($ped['status'] ?? 'pendente') : ($ped->status ?? 'pendente'));
                        $subtotal  = $precoUnit * $qtd;
                    ?>
                        <div class="item-comanda">
                            <div>
                                <strong><?= $qtd ?>x <?= e($nomeProd) ?></strong>
                                <span>
                                    Unit.: R$ <?= number_format($precoUnit, 2, ',', '.') ?> •
                                    Subtotal: R$ <?= number_format($subtotal, 2, ',', '.') ?> •
                                    Status: <?= e($statusPed) ?>
                                </span>
                            </div>

                            <?php if ($statusPed === 'pendente' && $idPedido > 0): ?>
                                <div class="acoes-linha">
                                    <form method="POST" action="index.php?rota=pedidos-status">
                                        <input type="hidden" name="id" value="<?= $idPedido ?>">
                                        <input type="hidden" name="status" value="entregue">
                                        <button type="submit" class="btn-dourado">Marcar Entregue</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <script>
        const toast = document.getElementById('toast-msg');
        if (toast) {
            setTimeout(() => toast.remove(), 3500);
        }
    </script>
</body>
</html>