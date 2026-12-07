<?php
function e($valor): string {
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

$jogos = is_array($jogos ?? null) ? $jogos : [];

$nomeDoJogo   = trim((string) ($_GET['nomeDoJogo'] ?? ''));
$categoria    = trim((string) ($_GET['categoria'] ?? ''));
$qtdJogadores = trim((string) ($_GET['qtdJogadores'] ?? ''));
$duracaoJogo  = trim((string) ($_GET['duracaoJogo'] ?? ''));
$status       = trim((string) ($_GET['status'] ?? ''));

$categorias = ['Estratégia', 'Cooperativo', 'Party Game'];
foreach ($jogos as $j) {
    if (!empty($j->categoria) && !in_array($j->categoria, $categorias, true)) {
        $categorias[] = $j->categoria;
    }
}

$ehAdmin   = class_exists('Autenticador') && Autenticador::checarAdmin();
$rotaAtual = $_GET['rota'] ?? 'jogos';

$editarId = ($ehAdmin && isset($_GET['editar'])) ? (int) $_GET['editar'] : 0;
$jogoEmEdicao = null;
if ($editarId > 0) {
    foreach ($jogos as $j) {
        if ((int) $j->id === $editarId) {
            $jogoEmEdicao = $j;
            break;
        }
    }
}

$mensagemSucesso = (string) ($_SESSION['sucesso'] ?? '');
$mensagemErro    = (string) ($_SESSION['erro'] ?? '');
unset($_SESSION['sucesso'], $_SESSION['erro']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>A Toca da Bruxa – Jogos</title>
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

        <?php if ($ehAdmin): ?>
            <section class="bloco-secao" id="form-jogo">
                <div class="secao-topo">
                    <h2><?= $jogoEmEdicao ? 'Editar Jogo: ' . e($jogoEmEdicao->nomeDoJogo) : 'Cadastrar Novo Jogo' ?></h2>
                    <?php if ($jogoEmEdicao): ?>
                        <a href="index.php?rota=<?= e($rotaAtual) ?>" class="btn-secundario">Cancelar Edição</a>
                    <?php else: ?>
                        <span class="texto-suave">Adicione um título ao acervo da taverna</span>
                    <?php endif; ?>
                </div>

                <form class="form-card" method="POST" action="index.php?rota=<?= $jogoEmEdicao ? 'jogos-atualizar' : 'jogos-cadastrar' ?>" enctype="multipart/form-data">
                    <?php if ($jogoEmEdicao): ?>
                        <input type="hidden" name="id" value="<?= (int) $jogoEmEdicao->id ?>">
                    <?php endif; ?>

                    <div class="grid-interna">
                        <label>
                            Nome do jogo
                            <input type="text" name="nomeDoJogo" required value="<?= e($jogoEmEdicao->nomeDoJogo ?? '') ?>" placeholder="Ex.: Dixit">
                        </label>

                        <label>
                            Categoria
                            <input type="text" name="categoria" required value="<?= e($jogoEmEdicao->categoria ?? '') ?>" placeholder="Ex.: Party Game">
                        </label>

                        <label>
                            Jogadores
                            <input type="text" name="qtdJogadores" required value="<?= e($jogoEmEdicao->qtdJogadores ?? '') ?>" placeholder="Ex.: 3 a 6">
                        </label>

                        <label>
                            Duração média
                            <input type="text" name="duracaoJogo" required value="<?= e($jogoEmEdicao->duracaoJogo ?? '') ?>" placeholder="Ex.: 30 min">
                        </label>

                        <label>
                            Status
                            <?php $statusAtual = $jogoEmEdicao->status ?? 'disponivel'; ?>
                            <select name="status">
                                <option value="disponivel" <?= $statusAtual === 'disponivel' ? 'selected' : '' ?>>Disponível</option>
                                <option value="alugado" <?= $statusAtual === 'alugado' ? 'selected' : '' ?>>Alugado</option>
                            </select>
                        </label>

                        <label>
                            <?= $jogoEmEdicao ? 'Trocar imagem (opcional)' : 'Imagem de capa (JPG, PNG ou WEBP)' ?>
                            <input type="file" name="imagem" accept=".jpg,.jpeg,.png,.webp">
                        </label>
                    </div>

                    <label>
                        Descrição
                        <input type="text" name="descricao" required value="<?= e($jogoEmEdicao->descricao ?? '') ?>" placeholder="Resumo rápido das regras ou tema">
                    </label>

                    <div class="acoes-linha">
                        <button type="submit" class="btn-dourado"><?= $jogoEmEdicao ? 'Salvar Alterações' : 'Salvar Jogo' ?></button>
                    </div>
                </form>
            </section>
        <?php endif; ?>

        <form class="toca-busca" method="GET" action="">
            <input type="hidden" name="rota" value="<?= e($rotaAtual) ?>">

            <label>
                Nome do jogo
                <input type="text" name="nomeDoJogo" value="<?= e($nomeDoJogo) ?>" placeholder="Ex.: Catan">
            </label>

            <label>
                Categoria
                <select name="categoria">
                    <option value="">Todas</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?= e($cat) ?>" <?= $categoria === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                Jogadores
                <input type="text" name="qtdJogadores" value="<?= e($qtdJogadores) ?>" placeholder="Ex.: 3 a 4">
            </label>

            <label>
                Duração
                <input type="text" name="duracaoJogo" value="<?= e($duracaoJogo) ?>" placeholder="Ex.: 60 min">
            </label>

            <label>
                Status
                <select name="status">
                    <option value="">Todos</option>
                    <option value="disponivel" <?= $status === 'disponivel' ? 'selected' : '' ?>>Disponível</option>
                    <option value="alugado" <?= $status === 'alugado' ? 'selected' : '' ?>>Alugado</option>
                </select>
            </label>

            <div class="toca-acoes">
                <button type="submit">Buscar</button>
                <a href="index.php?rota=jogos">Limpar</a>
                <?php if ($ehAdmin): ?>
                    <?php if ($rotaAtual === 'jogos-inativos'): ?>
                        <a href="index.php?rota=jogos">Ver Ativos</a>
                    <?php else: ?>
                        <a href="index.php?rota=jogos-inativos">Ver Inativos</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </form>

        <?php if (empty($jogos)): ?>
            <p class="toca-vazio">Nenhum jogo encontrado.</p>
        <?php else: ?>
            <div class="toca-grid">
                <?php foreach ($jogos as $jogo):
                    $img = !empty($jogo->imagem) ? 'public/img/jogos/' . rawurlencode(basename($jogo->imagem)) : '';
                ?>
                    <article class="toca-card">
                        <?php if ($img !== ''): ?>
                            <img src="<?= e($img) ?>" alt="<?= e($jogo->nomeDoJogo) ?>">
                        <?php else: ?>
                            <div class="toca-sem-imagem">Sem imagem</div>
                        <?php endif; ?>

                        <span class="toca-status"><?= e($jogo->status) ?></span>
                        <h2><?= e($jogo->nomeDoJogo) ?></h2>
                        <p><strong>Categoria:</strong> <?= e($jogo->categoria) ?></p>
                        <p><strong>Jogadores:</strong> <?= e($jogo->qtdJogadores) ?></p>
                        <p><strong>Duração:</strong> <?= e($jogo->duracaoJogo) ?></p>
                        <p><?= e($jogo->descricao) ?></p>

                        <?php if ($ehAdmin): ?>
                            <div class="acoes-linha" style="margin-top: 0.75rem;">
                                <a href="index.php?rota=<?= e($rotaAtual) ?>&editar=<?= (int) $jogo->id ?>#form-jogo" class="btn-pequeno">Editar</a>
                                
                                <?php if ($rotaAtual === 'jogos-inativos'): ?>
                                    <form method="POST" action="index.php?rota=jogos-ativar">
                                        <input type="hidden" name="id" value="<?= (int) $jogo->id ?>">
                                        <button type="submit" class="btn-dourado">Reativar</button>
                                    </form>
                                <?php else: ?>
                                    <form method="POST" action="index.php?rota=jogos-inativar">
                                        <input type="hidden" name="id" value="<?= (int) $jogo->id ?>">
                                        <button type="submit" class="btn-secundario">Inativar</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <script>
        const toast = document.getElementById('toast-msg');
        if (toast) {
            setTimeout(() => toast.remove(), 3500);
        }
    </script>
</body>
</html>