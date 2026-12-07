<?php
function e($valor): string {
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

$pedidosPendentes = is_array($pedidosPendentes ?? null) ? $pedidosPendentes : [];

$mensagemSucesso = (string) ($_SESSION['sucesso'] ?? '');
$mensagemErro    = (string) ($_SESSION['erro'] ?? '');
unset($_SESSION['sucesso'], $_SESSION['erro']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pedidos Pendentes – A Toca da Bruxa</title>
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
                <h2>Pedidos Pendentes na Cozinha</h2>
                <span class="texto-suave"><?= count($pedidosPendentes) ?> pedido(s) aguardando</span>
            </div>

            <?php if (empty($pedidosPendentes)): ?>
                <p class="texto-suave">Nenhum pedido pendente no momento.</p>
            <?php else: ?>
                <div class="lista-comandas">
                    <?php foreach ($pedidosPendentes as $ped):
                        $idPedido    = (int) ($ped['id'] ?? 0);
                        $numMesa     = (int) ($ped['numero'] ?? 0);
                        $nomeCliente = (string) ($ped['nome_cliente'] ?? '');
                        $qtd         = (int) ($ped['quantidade'] ?? 1);
                        $nomeProduto = (string) ($ped['nome'] ?? '');
                        $statusPed   = (string) ($ped['status'] ?? 'pendente');
                    ?>
                        <div class="item-comanda">
                            <div>
                                <strong>
                                    Mesa <?= str_pad((string) $numMesa, 2, '0', STR_PAD_LEFT) ?> — <?= e($nomeCliente) ?>
                                </strong>
                                <span>
                                    <?= $qtd ?>x <?= e($nomeProduto) ?> • Status: <?= e($statusPed) ?>
                                </span>
                            </div>

                            <div class="acoes-linha">
                                <form method="POST" action="index.php?rota=pedidos-status">
                                    <input type="hidden" name="id" value="<?= $idPedido ?>">
                                    <input type="hidden" name="status" value="entregue">
                                    <button type="submit" class="btn-dourado">Marcar Entregue</button>
                                </form>

                                <form method="POST" action="index.php?rota=pedidos-status">
                                    <input type="hidden" name="id" value="<?= $idPedido ?>">
                                    <input type="hidden" name="status" value="cancelado">
                                    <button type="submit" class="btn-secundario">Cancelar</button>
                                </form>
                            </div>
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