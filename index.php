<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leo Caçambas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background: #dddddd;
            color: #000;
            padding: 0;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        /* CABEÇALHO */
        .header {
            background: #dddddd;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #382a5dff;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-left img {
            height: 60px;
        }

        .header-text {
            font-size: 1.8rem;
            font-weight: bold;
            color: #000; /* nome preto */
        }

        .header-phone {
            font-size: 1.4rem;
            font-weight: bold;
            color: #000; /* telefone preto */
        }

        /* BANNER SUPERIOR */
        .top-banner img {
            width: 100%;
            border-bottom: 3px solid #382a5dff;
        }

        /* CARROSSEL */
        .img-carousel {
            width: 100%;
            height: 420px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #d00000;
        }

        /* CARD DE INFORMAÇÕES */
        .card-info {
            background: #f5f5f5; /* fundo claro */
            padding: 25px;
            border-radius: 15px;
            border: 2px solid #382a5dff;
            box-shadow: 0 0 12px #382a5dff;
            color: #000; /* texto escuro */
        }

        h1 {
            font-weight: 700;
            color: #382a5dff;
        }

        /* BOTÕES */
        .btn-instagram {
            background: #dddddd;
            color: #382a5dff;
            font-weight: bold;
            border-radius: 10px;
            padding: 12px;
        }

        .btn-whatsapp {
            background: #dddddd;
            color: #382a5dff;
            border: 2px solid #dddddd;
            font-weight: bold;
            border-radius: 10px;
            padding: 12px;
        }

        .btn-instagram:hover,
        .btn-whatsapp:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>

<!-- CABEÇALHO PERSONALIZADO -->
<div class="header">
    <div class="header-left">
        <img src="img/bannner.jpg" alt="Logo Leo Caçambas">
        <div class="header-text">LEO CAÇAMBAS</div>
    </div>

    <div class="header-phone">📞 11 96544-5037</div>
</div>

<!-- BANNER SUPERIOR -->
<div class="top-banner"></div>

<!-- CONTEÚDO PRINCIPAL -->
<div class="container mt-4">
    <div class="row align-items-center g-4">

        <!-- CARROSSEL DE IMAGENS -->
        <div class="col-lg-6">
            <div id="carouselLeo" class="carousel slide" data-bs-ride="carousel">

                <div class="carousel-inner">

                    <div class="carousel-item active">
                        <img src="img/banner.jpg" class="img-carousel" alt="Banner">
                    </div>

                    <div class="carousel-item">
                        <img src="img/imagem1.jpg" class="img-carousel" alt="Caçamba 1">
                    </div>

                    <div class="carousel-item">
                        <img src="img/imagem2.jpg" class="img-carousel" alt="Caçamba 2">
                    </div>

                    <div class="carousel-item">
                        <img src="img/imagem3.jpg" class="img-carousel" alt="Caçamba 3">
                    </div>

                </div>

                <!-- Controles do Carrossel -->
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselLeo" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>

                <button class="carousel-control-next" type="button" data-bs-target="#carouselLeo" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>

            </div>
        </div>

        <!-- INFORMAÇÕES DO SERVIÇO -->
        <div class="col-lg-6">
            <div class="card-info">
                <h1>Locação de Caçambas</h1>

                <p style="font-size: 1.1rem;">
                    Atendimento rápido, prático e com preço justo.
                    <br><br>
                    <strong style="color:#382a5dff;">Atendemos exclusivamente:</strong><br>
                    Itaquaquecetuba, Divisa de Suzano, Divisa de Arujá e Pimentas.
                    <br><br>
                    <strong style="color:#382a5dff;">Ideal para:</strong><br>
                    • Construção civil<br>
                    • Reformas residenciais e comerciais<br>
                    • Limpeza de grandes e pequenos entulhos
                </p>

                <!-- BOTÕES -->
                <a class="btn-instagram w-100 mb-2" href="https://www.instagram.com/leocacambas" target="_blank">
                    Instagram @leocacambas
                </a>

                <a class="btn-whatsapp w-100" href="https://wa.me/5511965445037" target="_blank">
                    WhatsApp: 11 96544-5037
                </a>
            </div>
        </div>

    </div>
</div>

</body>
</html>

