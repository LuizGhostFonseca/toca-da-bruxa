<?php
$rotaAtual = $_POST['rota'] ?? $_GET['rota'] ?? 'home';
$estaLogado = class_exists('Autenticador') && Autenticador::estaLogado();

$subtitulos = [
    'home'              => 'Mesas, Comandas e Pedidos',
    'jogos'             => 'Catálogo de Jogos',
    'cardapio'          => 'Cardápio da Taverna',
    'cardapio-inativos' => 'Cardápio • Itens Inativos',
    'mesas'             => 'Painel Admin • Mesas e Comandas',
    'admin'             => 'Painel Admin • Mesas e Comandas',
    'comandas-listar'   => 'Painel Admin • Mesas e Comandas',
    'pedidos-pendentes' => 'Painel Admin • Fila de Pedidos',
    'login'             => 'Acesso Restrito • Equipe',
];
$subtitulo = $subtitulos[$rotaAtual] ?? 'Taverna & Jogos de Tabuleiro';
?>
<header class="toca-header">
    <div class="toca-header-inner">
        <div>
            <h1>A Toca da Bruxa</h1>
            <p><?= htmlspecialchars($subtitulo, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <nav class="toca-nav">
            <a href="index.php?rota=home" class="<?= $rotaAtual === 'home' ? 'ativo' : '' ?>">Início / Mesas</a>
            <a href="index.php?rota=jogos" class="<?= str_starts_with($rotaAtual, 'jogos') ? 'ativo' : '' ?>">Catálogo de Jogos</a>
            <a href="index.php?rota=cardapio" class="<?= str_starts_with($rotaAtual, 'cardapio') ? 'ativo' : '' ?>">Cardápio</a>

            <?php if ($estaLogado): ?>
                <a href="index.php?rota=mesas" class="<?= in_array($rotaAtual, ['mesas', 'admin', 'comandas-listar'], true) ? 'ativo' : '' ?>">Painel Admin</a>
                <a href="index.php?rota=pedidos-pendentes" class="<?= $rotaAtual === 'pedidos-pendentes' ? 'ativo' : '' ?>">Pedidos</a>
                <a href="index.php?rota=logout">Sair</a>
            <?php else: ?>
                <a href="index.php?rota=login" class="<?= $rotaAtual === 'login' ? 'ativo' : '' ?>">Área da Equipe</a>
            <?php endif; ?>
        </nav>
    </div>
</header>