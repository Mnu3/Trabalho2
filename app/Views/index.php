<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarMarket - Encontre seu carro</title>

    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
</head>

<body>

    <header>
        <h1>CarMarket</h1>

        <nav>
            <a href="<?= site_url('cadastrar') ?>">Anunciar veículo</a>
            <a href="<?= site_url('login') ?>">Entrar</a>
            <a href="<?= site_url('cadastro-vendedor') ?>">Criar conta</a>
        </nav>
    </header>

    <main>

        <section class="pesquisa">
            <h2>Encontre seu próximo carro</h2>

            <form>
                <input type="text" placeholder="Digite a marca ou modelo">

                <button type="submit">Buscar</button>
            </form>
        </section>

        <section class="anuncios">
            <h2>Os melhores para você</h2>

           <div class="lista-carros">

                <?php foreach ($carros as $carro): ?>

                    <div class="card-carro">
                        <img src="<?= base_url('imagens/2014-02-20-audi2.png') ?>"
                        alt="Imagem ficiticia dos carros">
                            <h3>
                                <?= esc($carro['marca']) ?>
                                <?= esc($carro['modelo']) ?>
                            </h3>

                                <p>
                                    <?= esc($carro['ano']) ?> |
                                    <?= esc($carro['quilometragem']) ?> km
                                </p>

                            <h3>
                                R$ <?= number_format($carro['preco'], 2, ',', '.') ?>
                            </h3>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>
    </main>
</body>
</html>
