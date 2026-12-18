<?php
include("conexao.php");
include("funcoes_img.php");

$categoria = isset($_GET['cat']) ? trim($_GET['cat']) : "";

if ($categoria == "") {
    $resultado = mysqli_query($conexao, "SELECT * FROM noticias ORDER BY id DESC");
} else {
    $categoria = mysqli_real_escape_string($conexao, $categoria);
    $resultado = mysqli_query($conexao, "SELECT * FROM noticias WHERE categoria = '$categoria' ORDER BY id DESC");
}

?>
<!doctype html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AstroNews - Portal de Astronomia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="css/estilo.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-espacial sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="index.php">
                <i class="bi bi-planet texto-ciano me-1"></i> Astro<span class="texto-ciano">News</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="menuPrincipal">
                <ul class="navbar-nav align-items-lg-center gap-2 mt-2 mt-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Notícias</a></li>
                    <li class="nav-item"><a href="login.php" class="btn btn-outline-info btn-sm rounded-pill px-3"><i class="bi bi-shield-lock me-1"></i>Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        <div class="hero-espacial p-4 p-md-5 rounded-4 mb-5 text-center text-md-start">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge badge-categoria px-3 py-2 rounded-pill mb-3">
                        <i class="bi bi-stars me-1"></i> Exploração & Ciência Espacial
                    </span>
                    <h1 class="display-5 fw-bold text-white mb-3">
                        Descobre os mistérios do <span class="texto-ciano">Universo</span>
                    </h1>
                    <p class="lead texto-suave mb-0">
                        Portal dedicado às últimas notícias e descobertas sobre astronomia, exoplanetas e exploração espacial.
                    </p>
                </div>
                <div class="col-lg-4 text-center">
                    <img src="uploads/terra.jpg"
                         alt="Terra vista do espaço"
                         class="img-fluid rounded-4 border border-info border-opacity-25 shadow"
                         style="max-height: 240px; object-fit: cover;">
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h4 class="fw-bold mb-0"><i class="bi bi-newspaper texto-ciano me-2"></i>Últimas Notícias</h4>
            
            <div class="d-flex flex-wrap gap-2">
                <a href="index.php" class="btn btn-sm <?php echo ($categoria == '') ? 'btn-ciano' : 'btn-outline-secondary text-white'; ?> rounded-pill px-3">Todas</a>
                <a href="index.php?cat=<?php echo urlencode('Exploração Espacial'); ?>" class="btn btn-sm <?php echo ($categoria == 'Exploração Espacial') ? 'btn-ciano' : 'btn-outline-secondary text-white'; ?> rounded-pill px-3">Exploração Espacial</a>
                <a href="index.php?cat=<?php echo urlencode('Exoplanetas'); ?>" class="btn btn-sm <?php echo ($categoria == 'Exoplanetas') ? 'btn-ciano' : 'btn-outline-secondary text-white'; ?> rounded-pill px-3">Exoplanetas</a>
                <a href="index.php?cat=<?php echo urlencode('Tecnologia'); ?>" class="btn btn-sm <?php echo ($categoria == 'Tecnologia') ? 'btn-ciano' : 'btn-outline-secondary text-white'; ?> rounded-pill px-3">Tecnologia</a>
                <a href="index.php?cat=<?php echo urlencode('Astronomia'); ?>" class="btn btn-sm <?php echo ($categoria == 'Astronomia') ? 'btn-ciano' : 'btn-outline-secondary text-white'; ?> rounded-pill px-3">Astronomia</a>
            </div>
        </div>

        <div class="row g-4">
            <?php while ($noticia = mysqli_fetch_assoc($resultado)) { 
                $src_img = obter_imagem($noticia['imagem']);
            ?>
                <div class="col-md-6">
                    <div class="card card-noticia text-white h-100 rounded-4 overflow-hidden">
                        <?php if ($src_img != "") { ?>
                            <img src="<?php echo $src_img; ?>" class="card-img-top" style="height: 230px; object-fit: cover;" alt="<?php echo htmlspecialchars($noticia['titulo']); ?>">
                        <?php } else { ?>
                            <div class="capa-placeholder">
                                <i class="bi bi-globe-americas texto-ciano" style="font-size: 3.5rem; opacity: 0.7;"></i>
                            </div>
                        <?php } ?>

                        <div class="card-body d-flex flex-column p-4">
                            <div class="mb-2">
                                <span class="badge badge-categoria rounded-pill px-3">
                                    <?php echo htmlspecialchars($noticia['categoria']); ?>
                                </span>
                            </div>
                            <h4 class="card-title fw-bold texto-ciano mb-2"><?php echo htmlspecialchars($noticia['titulo']); ?></h4>
                            <p class="card-text texto-suave flex-grow-1"><?php echo htmlspecialchars($noticia['resumo']); ?></p>
                            
                            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top border-secondary border-opacity-25">
                                <small class="text-white-50">
                                    <i class="bi bi-calendar3 me-1"></i> <?php echo date('d/m/Y', strtotime($noticia['data_publicacao'])); ?>
                                </small>
                                <a href="noticia.php?id=<?php echo $noticia['id']; ?>" class="btn btn-ciano btn-sm px-3 rounded-pill">
                                    Ler Notícia <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </main>

    <footer class="container-fluid footer-espacial py-4 mt-5">
        <div class="container text-center">
            <p class="mb-1 fw-bold text-white">Astro<span class="texto-ciano">News</span></p>
            <p class="mb-0 text-white-50 small">© 2026 Projeto PAP (1.ª Fase) - Curso Técnico de Gestão e Programação de Sistemas Informáticos</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
