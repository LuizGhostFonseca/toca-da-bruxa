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
    <header class="toca-header">
        <h1>A Toca da Bruxa</h1>
        <p>Catálogo de Jogos</p>
    </header>

    <main class="toca-container">
        <form class="toca-busca" method="GET" action="">
            <input type="hidden" name="rota" value="jogos">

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
                <a href="?rota=jogos">Limpar</a>
            </div>
        </form>

        <?php if (empty($jogos)): ?>
            <p class="toca-vazio">Nenhum jogo encontrado.</p>
        <?php else: ?>
            <div class="toca-grid">
                <?php foreach ($jogos as $jogo):
                    $img = !empty($jogo->imagem) ? 'public/img/' . rawurlencode(basename($jogo->imagem)) : '';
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
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
