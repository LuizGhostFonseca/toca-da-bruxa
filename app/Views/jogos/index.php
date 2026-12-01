<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Jogos - Toca da Bruxa</title>
</head>
<body>
    <h1>Catálogo de Jogos</h1>

    <form method="GET" action="index.php">
        <input type="hidden" name="rota" value="jogos">

        <input type="text" name="nomeDoJogo" placeholder="Buscar por nome..." value="<?= htmlspecialchars($_GET['nomeDoJogo'] ?? '') ?>">

        <select name="categoria">
            <option value="">Todas as categorias</option>
            <option value="Estratégia" <?= ($_GET['categoria'] ?? '') === 'Estratégia' ? 'selected' : '' ?>>Estratégia</option>
            <option value="Party Game" <?= ($_GET['categoria'] ?? '') === 'Party Game' ? 'selected' : '' ?>>Party Game</option>
            <option value="Cooperativo" <?= ($_GET['categoria'] ?? '') === 'Cooperativo' ? 'selected' : '' ?>>Cooperativo</option>
            <option value="Terror" <?= ($_GET['categoria'] ?? '') === 'Terror' ? 'selected' : '' ?>>Terror</option>
        </select>

        <input type="text" name="qtdJogadores" placeholder="Qtd. jogadores (ex: 4)" value="<?= htmlspecialchars($_GET['qtdJogadores'] ?? '') ?>">

        <input type="text" name="duracaoJogo" placeholder="Duração (ex: 60 min)" value="<?= htmlspecialchars($_GET['duracaoJogo'] ?? '') ?>">

        <select name="status">
            <option value="">Todos os status</option>
            <option value="disponivel" <?= ($_GET['status'] ?? '') === 'disponivel' ? 'selected' : '' ?>>Disponível</option>
            <option value="alugado" <?= ($_GET['status'] ?? '') === 'alugado' ? 'selected' : '' ?>>Em uso</option>
        </select>

        <button type="submit">Filtrar</button>
        <a href="index.php?rota=jogos">Limpar</a>
    </form>

    <hr>

    <?php if (empty($jogos)): ?>
        <p>Nenhum jogo encontrado com esses filtros.</p>
    <?php else: ?>
        <?php foreach ($jogos as $jogo): ?>
            <div>
                <h3><?= htmlspecialchars($jogo->nomeDoJogo) ?> (<?= htmlspecialchars($jogo->categoria) ?>)</h3>
                <p><?= htmlspecialchars($jogo->descricao ?? '') ?></p>
                <p>
                    <strong>Jogadores:</strong> <?= htmlspecialchars($jogo->qtdJogadores) ?> |
                    <strong>Duração:</strong> <?= htmlspecialchars($jogo->duracaoJogo) ?>
                </p>
                <strong>Status: <?= $jogo->status === 'disponivel' ? 'Disponível' : 'Em uso' ?></strong>
            </div>
            <hr>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>