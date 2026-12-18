<?php
include("conexao.php");
include("funcoes_img.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$resultado = mysqli_query($conexao, "SELECT * FROM noticias WHERE id = $id");
$noticia = mysqli_fetch_assoc($resultado);

if (!$noticia) {
    header("Location: index.php");
    exit();
}

$src_img = obter_imagem($noticia['imagem']);
?>
<!doctype html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($noticia['titulo']); ?> - AstroNews</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="css/estilo.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-dark navbar-espacial py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="index.php">
                <i class="bi bi-planet texto-ciano me-1"></i> Astro<span class="texto-ciano">News</span>
            </a>
            <a href="index.php" class="btn btn-outline-info btn-sm rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Voltar
            </a>
        </div>
    </nav>

    <main class="container my-5 flex-grow-1">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <article class="caixa-escura p-4 p-md-5 rounded-4">
                    <span class="badge badge-categoria rounded-pill px-3 py-2 mb-3">
                        <?php echo htmlspecialchars($noticia['categoria']); ?>
                    </span>
                    <h1 class="fw-bold text-white mb-3"><?php echo htmlspecialchars($noticia['titulo']); ?></h1>
                    <p class="text-white-50 small mb-4">
                        <i class="bi bi-calendar3 me-1"></i> Publicado em <?php echo date('d/m/Y', strtotime($noticia['data_publicacao'])); ?>
                    </p>

                    <?php if ($src_img != "") { ?>
                        <img src="<?php echo $src_img; ?>" class="img-fluid rounded-4 mb-4 w-100" style="max-height: 420px; object-fit: cover;" alt="Imagem">
                    <?php } ?>

                    <p class="lead texto-ciano mb-4"><?php echo htmlspecialchars($noticia['resumo']); ?></p>
                    
                    <div class="fs-5 lh-lg texto-suave">
                        <?php echo nl2br(htmlspecialchars($noticia['conteudo'])); ?>
                    </div>
                </article>
            </div>
        </div>
    </main>

    <footer class="container-fluid footer-espacial py-4 mt-auto">
        <p class="text-center mb-0 text-white-50 small">© 2026 AstroNews. Todos os direitos reservados.</p>
    </footer>
</body>

</html>
