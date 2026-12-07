<?php
function e($valor): string {
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

$mesas    = (isset($mesas) && is_array($mesas)) ? $mesas : [];
$comandas = (isset($comandas) && is_array($comandas)) ? $comandas : [];
$mesaSelecionadaId = (int) ($_GET['mesa_id'] ?? $_POST['mesa_id'] ?? 0);

$mensagemSucesso = (string) ($_SESSION['sucesso'] ?? '');
$mensagemErro = (string) ($_SESSION['erro'] ?? '');
unset($_SESSION['sucesso'], $_SESSION['erro']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin – Mesas e Comandas | A Toca da Bruxa</title>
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

        <script>
            const toast = document.getElementById('toast-msg');
            if (toast) {
                setTimeout(() => toast.remove(), 3500);
            }
        </script>

        <!-- Controle das Mesas -->
        <section class="bloco-secao">
            <div class="secao-topo">
                <h2>Controle de Mesas</h2>
                <span class="texto-suave">Abra ou feche mesas e gerencie as comandas abertas</span>
            </div>

            <?php if (empty($mesas)): ?>
                <p class="texto-suave">Nenhuma mesa cadastrada.</p>
            <?php else: ?>
                <div class="grid-mesas">
                    <?php foreach ($mesas as $mesa):
                        $idMesa = (int) ($mesa->id ?? 0);
                        $numMesa = (int) ($mesa->numeroDaMesa ?? $idMesa);
                        $statusMesa = (string) ($mesa->status ?? 'livre');
                        $pinMesa = (string) ($mesa->pinAtual ?? '');
                        $ativa = ($mesaSelecionadaId === $idMesa);
                        $tituloMesa = 'Mesa ' . str_pad((string) $numMesa, 2, '0', STR_PAD_LEFT);
                    ?>
                        <div class="card-mesa<?= $ativa ? ' ativa' : '' ?>">
                            <strong><?= e($tituloMesa) ?></strong>
                            <span>Status: <?= e($statusMesa) ?></span>
                            <small>PIN atual: <?= $pinMesa !== '' ? e($pinMesa) : '—' ?></small>

                            <div class="acoes-linha" style="margin-top: 0.65rem;">
                                <a href="index.php?rota=comandas-listar&mesa_id=<?= $idMesa ?>" class="btn-pequeno">
                                    Comandas
                                </a>

                                <?php if ($statusMesa === 'livre'): ?>
                                    <form method="POST" action="index.php?rota=mesa-abrir">
                                        <input type="hidden" name="id" value="<?= $idMesa ?>">
                                        <button type="submit" class="btn-dourado" style="padding: 0.4rem 0.7rem; font-size: 0.82rem;">
                                            Abrir
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <form method="POST" action="index.php?rota=mesa-fechar">
                                        <input type="hidden" name="id" value="<?= $idMesa ?>">
                                        <button type="submit" class="btn-secundario" style="padding: 0.35rem 0.65rem; font-size: 0.82rem;">
                                            Fechar
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- Abrir Nova Comanda & Comandas da Mesa -->
        <section class="grid-interna">
            <div class="bloco-secao">
                <h2>Abrir Nova Comanda</h2>
                <p class="texto-suave">Cadastre uma comanda vinculada a uma mesa ocupada.</p>

                <form class="form-card" method="POST" action="index.php?rota=comanda-abrir">
                    <input type="hidden" name="origem" value="admin">
                    <label>
                        Mesa
                        <select name="mesa_id" required>
                            <option value="">Selecione a mesa...</option>
                            <?php foreach ($mesas as $mesa):
                                $idMesa = (int) ($mesa->id ?? 0);
                                $numMesa = (int) ($mesa->numeroDaMesa ?? $idMesa);
                                $statusMesa = (string) ($mesa->status ?? 'livre');
                            ?>
                                <option value="<?= $idMesa ?>" <?= $mesaSelecionadaId === $idMesa ? 'selected' : '' ?>>
                                    Mesa <?= str_pad((string) $numMesa, 2, '0', STR_PAD_LEFT) ?> (<?= e($statusMesa) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </label>

                    <label>
                        Nome do cliente
                        <input type="text" name="nomeDoCliente" required placeholder="Ex.: Eduarda">
                    </label>

                    <label>
                        Senha temporária da comanda
                        <input type="text" name="senhaTemp" required placeholder="Ex.: 1234">
                    </label>

                    <button type="submit" class="btn-roxo">Abrir Comanda</button>
                </form>
            </div>

            <div class="bloco-secao">
                <h2>Comandas da Mesa</h2>

                <?php if ($mesaSelecionadaId <= 0): ?>
                    <p class="texto-suave">Clique em <strong>Comandas</strong> em uma mesa acima para visualizar ou fechar comandas.</p>
                <?php elseif (empty($comandas)): ?>
                    <p class="texto-suave">Nenhuma comanda encontrada para esta mesa.</p>
                <?php else: ?>
                    <div class="lista-comandas">
                        <?php foreach ($comandas as $comanda):
                            $cId = (int) ($comanda->id ?? 0);
                            $nomeCli = (string) ($comanda->nomeDoCliente ?? '');
                            $statusComanda = (string) ($comanda->status ?? 'aberta');
                        ?>
                            <div class="item-comanda">
                                <div>
                                    <strong>Comanda #<?= $cId ?> — <?= e($nomeCli) ?></strong>
                                    <span>Status: <?= e($statusComanda) ?></span>
                                </div>

                                <div class="acoes-linha">
                                    <a href="index.php?rota=comanda-detalhes&comanda_id=<?= $cId ?>" class="btn-secundario" style="padding: 0.35rem 0.65rem; font-size: 0.82rem;">
                                        Pedidos
                                    </a>

                                    <?php if ($statusComanda === 'aberta'): ?>
                                        <form method="POST" action="index.php?rota=comanda-fechar">
                                            <input type="hidden" name="id" value="<?= $cId ?>">
                                            <button type="submit" class="btn-pequeno">Fechar Comanda</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>
</body>
</html>
