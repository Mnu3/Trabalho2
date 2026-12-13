<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarMarket - Criar conta</title>

    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
</head>

<body>

    <header>
        <h1>CarMarket</h1>

        <nav>
            <a href="<?= site_url('/') ?>">Voltar ao site</a>
            <a href="<?= site_url('login') ?>">Entrar</a>
        </nav>
    </header>

    <main>

        <div class="formulario-anuncio">

            <h2>Criar conta de vendedor</h2>

            <?php if (session()->getFlashdata('erros')): ?>
                <div class="mensagem-erro">
                    <?php foreach (session()->getFlashdata('erros') as $erro): ?>
                        <p><?= esc($erro) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('cadastro-vendedor') ?>" method="post">

                <?= csrf_field() ?>

                <label>Nome</label>
                <input type="text" name="nome" value="<?= old('nome') ?>" required>

                <label>E-mail</label>
                <input type="email" name="email" value="<?= old('email') ?>" required>

                <label>Senha</label>
                <input type="password" name="senha" required>

                <label>Confirmar senha</label>
                <input type="password" name="confirmar_senha" required>

                <button type="submit">Criar conta</button>

            </form>

            <p>Ja possui uma conta? <a href="<?= site_url('login') ?>">Faça login</a>.</p>

        </div>

    </main>

</body>
</html>
