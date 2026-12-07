<?php
function e($valor): string {
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

$produtos = (isset($produtos) && is_array($produtos)) ? $produtos : [];

$nomeDoProduto = trim((string) ($_GET['nomeDoProduto'] ?? ''));
$categoria     = trim((string) ($_GET['categoria'] ?? ''));

$categorias = ['Porções', 'Lanches', 'Bebidas', 'Sobremesas'];
foreach ($produtos as $p) {
    if (!empty($p->categoria) && !in_array($p->categoria, $categorias, true)) {
        $categorias[] = $p->categoria;
    }
}

$comandaIdLogada = (int) ($_SESSION['comanda_id'] ?? 0);
$ehAdmin         = class_exists('Autenticador') && Autenticador::checarAdmin();
$rotaAtual       = $_GET['rota'] ?? 'cardapio';

$editarId = ($ehAdmin && isset($_GET['editar'])) ? (int) $_GET['editar'] : 0;
$produtoEmEdicao = null;
if ($editarId > 0) {
    foreach ($produtos as $p) {
        if ((int) $p->id === $editarId) {
            $produtoEmEdicao = $p;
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
    <title>A Toca da Bruxa – Cardápio</title>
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
            <section class="bloco-secao" id="form-produto">
                <div class="secao-topo">
                    <h2><?= $produtoEmEdicao ? 'Editar Item: ' . e($produtoEmEdicao->nomeDoProduto) : 'Cadastrar Novo Item no Cardápio' ?></h2>
                    <?php if ($produtoEmEdicao): ?>
                        <a href="index.php?rota=<?= e($rotaAtual) ?>" class="btn-secundario">Cancelar Edição</a>
                    <?php else: ?>
                        <span class="texto-suave">Adicione pratos, porções ou bebidas</span>
                    <?php endif; ?>
                </div>

                <form class="form-card" method="POST" action="index.php?rota=<?= $produtoEmEdicao ? 'cardapio-atualizar' : 'cardapio-cadastrar' ?>" enctype="multipart/form-data">
                    <?php if ($produtoEmEdicao): ?>
                        <input type="hidden" name="id" value="<?= (int) $produtoEmEdicao->id ?>">
                    <?php endif; ?>

                    <div class="grid-interna">
                        <label>
                            Nome do produto
                            <input type="text" name="nomeDoProduto" required value="<?= e($produtoEmEdicao->nomeDoProduto ?? '') ?>" placeholder="Ex.: Poção de Mana">
                        </label>

                        <label>
                            Categoria
                            <input type="text" name="categoria" required value="<?= e($produtoEmEdicao->categoria ?? '') ?>" placeholder="Ex.: Bebidas">
                        </label>

                        <label>
                            Preço (R$)
                            <input type="text" name="preco" required value="<?= $produtoEmEdicao ? number_format((float) $produtoEmEdicao->preco, 2, ',', '') : '' ?>" placeholder="Ex.: 16,50">
                        </label>

                        <label>
                            <?= $produtoEmEdicao ? 'Trocar foto (opcional)' : 'Foto do item (JPG, PNG ou WEBP)' ?>
                            <input type="file" name="imagem" accept=".jpg,.jpeg,.png,.webp">
                        </label>
                    </div>

                    <label>
                        Descrição
                        <input type="text" name="descricao" required value="<?= e($produtoEmEdicao->descricao ?? '') ?>" placeholder="Ingredientes ou tamanho da porção">
                    </label>

                    <div class="acoes-linha">
                        <button type="submit" class="btn-dourado"><?= $produtoEmEdicao ? 'Salvar Alterações' : 'Salvar Produto' ?></button>
                        
                    </div>
                </form>
            </section>
        <?php endif; ?>

        <form class="toca-busca" method="GET" action="">
            <input type="hidden" name="rota" value="<?= e($rotaAtual) ?>">

            <label>
                Nome do item
                <input type="text" name="nomeDoProduto" value="<?= e($nomeDoProduto) ?>" placeholder="Ex.: Hambúrguer">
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

            <div class="toca-acoes">
                <button type="submit">Buscar</button>
                <a href="index.php?rota=cardapio">Limpar</a>
                <?php if ($ehAdmin): ?>
                    <?php if ($rotaAtual === 'cardapio-inativos'): ?>
                        <a href="index.php?rota=cardapio">Ver Ativos</a>
                    <?php else: ?>
                        <a href="index.php?rota=cardapio-inativos">Ver Inativos</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </form>

        <?php if (empty($produtos)): ?>
            <p class="toca-vazio">Nenhum item encontrado no cardápio.</p>
        <?php else: ?>
            <div class="toca-grid">
                <?php foreach ($produtos as $produto):
                    $img = !empty($produto->imagem) ? 'public/img/produtos/' . rawurlencode(basename($produto->imagem)) : '';
                ?>
                    <article class="toca-card">
                        <?php if ($img !== ''): ?>
                            <img src="<?= e($img) ?>" alt="<?= e($produto->nomeDoProduto) ?>">
                        <?php else: ?>
                            <div class="toca-sem-imagem">Sem imagem</div>
                        <?php endif; ?>

                        <span class="toca-status"><?= e($produto->categoria) ?></span>
                        <h2><?= e($produto->nomeDoProduto) ?></h2>
                        <p><strong class="total-dourado">R$ <?= number_format((float) $produto->preco, 2, ',', '.') ?></strong></p>
                        <p><?= e($produto->descricao) ?></p>

                        <?php if ($comandaIdLogada > 0 && $rotaAtual !== 'cardapio-inativos'): ?>
                            <form class="form-pedido" method="POST" action="index.php?rota=pedido-fazer" style="margin-top: 0.75rem;">
                                <input type="hidden" name="produto_id" value="<?= (int) $produto->id ?>">
                                <input type="number" name="quantidade" value="1" min="1" max="20" style="width: 65px;">
                                <input type="text" name="observacao" placeholder="Obs. (opcional)">
                                <button type="submit" class="btn-dourado">Pedir</button>
                            </form>
                        <?php endif; ?>

                        <?php if ($ehAdmin): ?>
                            <div class="acoes-linha" style="margin-top: 0.75rem;">
                                <a href="index.php?rota=<?= e($rotaAtual) ?>&editar=<?= (int) $produto->id ?>#form-produto" class="btn-pequeno">Editar</a>

                                <?php if ($rotaAtual === 'cardapio-inativos'): ?>
                                    <form method="POST" action="index.php?rota=cardapio-ativar">
                                        <input type="hidden" name="id" value="<?= (int) $produto->id ?>">
                                        <button type="submit" class="btn-dourado">Reativar</button>
                                    </form>
                                <?php else: ?>
                                    <form method="POST" action="index.php?rota=cardapio-inativar">
                                        <input type="hidden" name="id" value="<?= (int) $produto->id ?>">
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