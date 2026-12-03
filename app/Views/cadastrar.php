<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarMarket - Anunciar carro</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<header>
    <h1>CarMarket</h1>
    <nav>
        <a href="<?= base_url('/') ?>">Início</a>
        <a href="<?= base_url('veiculos/cadastrar') ?>">Anunciar carro</a>
    </nav>
</header>

<main class="formulario-anuncio">

    <h2>Cadastre seu carro</h2>
    <p>Preencha os dados abaixo para anunciar seu carro.</p>

    <form action="<?= base_url('veiculos/salvar') ?>" method="post">

        <?= csrf_field() ?>

        <label for="marca">Marca</label>
        <input type="text" id="marca" name="marca" required>

        <label for="modelo">Modelo</label>
        <input type="text" id="modelo" name="modelo" required>

        <label for="ano">Ano</label>
        <input type="number" id="ano" name="ano" required>

        <label for="quilometragem">Quilometragem</label>
        <input type="number" id="quilometragem" name="quilometragem" equired>

        <label for="preco">Preço (R$)</label>
        <input type="number" id="preco" name="preco" step="0.01" required>

        <label for="descricao">Descrição</label>
        <textarea id="descricao" name="descricao" rows="5" required></textarea>

        <button type="submit">Publicar anúncio</button>

    </form>

</main>

</body>
</html>
