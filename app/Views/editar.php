<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>CarMarket - Editar veículo</title>
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
</head>

<body>

    <header>
        <h1>CarMarket</h1>

        <nav>
            <a href="<?= site_url('painel') ?>">Voltar ao painel</a>
        </nav>
    </header>

    <main class="formulario-anuncio">

        <h2>Editar veículo</h2>

        <form action="<?= site_url('painel/atualizar/' . $carro['id_carro']) ?>" method="post">

            <?= csrf_field() ?>

            <label>Marca</label>
            <input type="text" name="marca" value="<?= esc($carro['marca']) ?>" required>

            <label>Modelo</label>
            <input type="text" name="modelo" value="<?= esc($carro['modelo']) ?>" required>

            <label>Ano</label>
            <input type="number" name="ano" value="<?= esc($carro['ano']) ?>" required>

            <label>Quilometragem</label>
            <input type="number" name="quilometragem" value="<?= esc($carro['quilometragem']) ?>" required>

            <label>Preço (R$)</label>
            <input type="number" name="preco" step="0.01" value="<?= esc($carro['preco']) ?>" required>

            <label>Descrição</label>
            <textarea name="descricao" rows="5"><?= esc($carro['descricao']) ?></textarea>

            <button type="submit">Salvar alterações</button>

        </form>

    </main>

</body>
</html>
