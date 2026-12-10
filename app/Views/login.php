<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarMarket - Login</title>
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
</head>

<body>

    <header>
        <h1>CarMarket</h1>

        <nav>
            <a href="<?= base_url('/') ?>">Inicio</a>
        </nav>
    </header>

    <main class="formulario-anuncio">

        <h2>Entrar</h2>
        <p>Faça login para acessar o painel administrativo</p>

        <?php if (session()->getFlashdata('erro')): ?>
            <p style="color: red;">
                <?= session()->getFlashdata('erro') ?>
            </p>
        <?php endif; ?>

        <form action="<?= base_url('autenticar') ?>" method="post">

            <?= csrf_field() ?>

            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required>

            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required>

            <button type="submit">Entrar</button>

        </form>

    </main>

</body>
</html>
