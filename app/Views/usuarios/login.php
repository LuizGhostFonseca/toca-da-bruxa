<?php
function e($valor): string {
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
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
    <title>Login da Equipe – A Toca da Bruxa</title>
    <link rel="stylesheet" href="public/css/toca.css">
</head>
<body>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main class="toca-container" style="max-width: 480px; margin-top: 2rem;">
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

        <section class="bloco-secao">
            <h2>Entrar no Sistema</h2>
            <p class="texto-suave">Use suas credenciais de administrador ou garçom.</p>

            <form class="form-card" method="POST" action="index.php?rota=autenticar">
                <label>
                    E-mail
                    <input type="email" name="email" required placeholder="Ex.: admin@tocadabruxa.com">
                </label>

                <label>
                    Senha
                    <input type="password" name="senha_hash" required placeholder="Sua senha">
                </label>

                <div class="acoes-linha">
                    <button type="submit" class="btn-roxo">Entrar</button>
                    <a href="index.php?rota=home" class="btn-secundario">Voltar</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>