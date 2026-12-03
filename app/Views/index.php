<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarMarket - Encontre seu carro</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>

    <header>
        <h1>CarMarket</h1>

        <nav>
            <a href="#">Início</a>
            <a href="#">Anunciar veículo</a>
            <a href="#">Entrar</a>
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

                <div class="card-carro">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSBEH8XFww7IN7ZV9Ltmr37sbGqjzdXI7bXPUtAKXbCD92A6Sc4iqkG6oc&s=10"
                         alt="Foto do veículo">

                    <h3>Volkswagen Polo 1.6</h3>
                    <p>2006 | 150.000 km</p>
                    <h3>R$ 25.000,00</h3>
                </div>

            </div>
        </section>

    </main>

</body>
</html>
