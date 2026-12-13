<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarMarket - Painel Administrativo</title>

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

    <main class="painel">

        <div class="painel-topo">
            <div>
                <h2>Painel Administrativo</h2>
                <p>Gerencie os veiculos anunciados no CarMarket.</p>
            </div>

            <a href="<?= base_url('cadastrar') ?>" class="botao botao-principal">
                + Cadastrar veículo
            </a>
        </div>

        <section class="secao-painel">

            <h2>Meus veiculos cadastrados</h2>

            <div class="lista-painel">

                    <?php foreach ($carros as $carro): ?>

                        <div class="card-painel">

                            <img src="<?= base_url('imagens/2014-02-20-audi2.png') ?>"
                                 alt="Imagem ficticia do veiculo">
                            //aq eu deixei uma imagem padrao mso pq acho q fazer um sistema de upload de fotos e ia ser mto dificil no momemnto e no tempo para entregar o trabalho entt dps q entregar quero continuar esse proj ate fazer essa parte de upload
                            <div class="informacoes-carro">

                                <h3>
                                    <?= esc($carro['marca']) ?>
                                    <?= esc($carro['modelo']) ?>
                                </h3>

                                <p>Ano: <?= esc($carro['ano']) ?></p>

                                <p>
                                    Quilometragem:
                                    <?= esc($carro['quilometragem']) ?> km
                                </p>

                                <h3 class="preco-carro">
                                    R$ <?= number_format($carro['preco'], 2, ',', '.') ?>
                                </h3>

                            </div>

                            <div class="acoes-carro">

                                <a href="<?= site_url('painel/editar/' . $carro['id_carro']) ?>"
                                   class="botao botao-editar">
                                    Editar
                                </a>

                                <form action="<?= site_url('painel/excluir/' . $carro['id_carro']) ?>"
                                      method="post"
                                      onsubmit="return confirm('Deseja realmente excluir este veículo?')">

                                    <?= csrf_field() ?>

                                    <button type="submit" class="botao botao-excluir">
                                        Excluir
                                    </button>

                                </form>

                            </div>

                        </div>

                    <?php endforeach; ?>


            </div>

        </section>

    </main>

</body>
</html>
