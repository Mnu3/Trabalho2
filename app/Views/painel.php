<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarMarket - Painel</title>

    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
</head>

<body>

    <header>
        <h1>CarMarket</h1>

        <nav>
            <a href="<?= base_url('/') ?>">Ver site</a>
            <a href="<?= base_url('sair') ?>">Sair</a>
        </nav>
    </header>

    <main>

        <h2>Painel Administrativo</h2>

        <a href="<?= base_url('cadastrar') ?>">
            <button>Cadastrar veículo</button>
        </a>

        <h2>Meus veículos cadastrados</h2>

        <?php foreach ($carros as $carro): ?>

            <div class="card-carro">

                <h3>
                    <?= esc($carro['marca']) ?>
                    <?= esc($carro['modelo']) ?>
                </h3>

                <p>Ano: <?= esc($carro['ano']) ?></p>

                <p>
                    Preço: R$
                    <?= number_format($carro['preco'], 2, ',', '.') ?>
                </p>

            </div>

            <a href="<?= site_url('painel/editar/' . $carro['id_carro']) ?>">
                <button type="button">Editar</button>
            </a>

            <form action="<?= site_url('painel/excluir/' . $carro['id_carro']) ?>" method="post">

                <?= csrf_field() ?>

                <button type="submit">Excluir</button>

            </form>

        <?php endforeach; ?>

    </main>

</body>
</html>
