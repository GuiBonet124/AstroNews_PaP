<?php
session_start();
include("conexao.php");

if (!isset($_SESSION['admin_logado'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['sair'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = mysqli_real_escape_string($conexao, $_POST['titulo'] ?? "");
    $categoria = mysqli_real_escape_string($conexao, $_POST['categoria'] ?? "");
    $resumo = mysqli_real_escape_string($conexao, $_POST['resumo'] ?? "");
    $conteudo = mysqli_real_escape_string($conexao, $_POST['conteudo'] ?? "");
    $imagem = mysqli_real_escape_string($conexao, $_POST['imagem'] ?? "");

    if ($titulo != "" && $categoria != "" && $resumo != "" && $conteudo != "") {
        mysqli_query($conexao, "INSERT INTO noticias (titulo, categoria, resumo, conteudo, imagem) VALUES ('$titulo', '$categoria', '$resumo', '$conteudo', '$imagem')");
        header("Location: admin.php?msg=adicionada");
        exit();
    }
}

if (isset($_GET['apagar'])) {
    $id = (int)$_GET['apagar'];
    mysqli_query($conexao, "DELETE FROM noticias WHERE id = $id");
    header("Location: admin.php?msg=apagada");
    exit();
}

$noticias = mysqli_query($conexao, "SELECT * FROM noticias ORDER BY id DESC");
$total_noticias = mysqli_num_rows($noticias);
?>
<!doctype html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Backoffice - AstroNews</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="css/estilo.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-dark navbar-espacial py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-planet texto-ciano me-1"></i> Astro<span class="texto-ciano">News</span>
                <span class="badge bg-info text-dark ms-2 fs-6">Backoffice (1.ª Fase)</span>
            </a>
            <div class="d-flex gap-2">
                <a href="index.php" class="btn btn-outline-light btn-sm rounded-pill px-3">Ver Site</a>
                <a href="admin.php?sair=1" class="btn btn-outline-danger btn-sm rounded-pill px-3">Sair</a>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'adicionada') { ?>
            <div class="alert alert-success py-2">Notícia publicada com sucesso!</div>
        <?php } elseif (isset($_GET['msg']) && $_GET['msg'] == 'apagada') { ?>
            <div class="alert alert-warning py-2">Notícia removida com sucesso!</div>
        <?php } ?>

        <div class="caixa-escura p-4 rounded-4 mb-4">
            <h5 class="fw-bold texto-ciano mb-3">
                <i class="bi bi-plus-circle me-1"></i> Publicar Nova Notícia
            </h5>
            <form method="POST" action="admin.php" class="row g-3">
                <div class="col-md-8">
                    <label class="form-label texto-ciano small fw-bold">Título</label>
                    <input type="text" name="titulo" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label texto-ciano small fw-bold">Categoria</label>
                    <select name="categoria" class="form-select" required>
                        <option value="Exploração Espacial">Exploração Espacial</option>
                        <option value="Exoplanetas">Exoplanetas</option>
                        <option value="Tecnologia">Tecnologia</option>
                        <option value="Astronomia">Astronomia</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label texto-ciano small fw-bold">Resumo</label>
                    <input type="text" name="resumo" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label texto-ciano small fw-bold">Imagem (URL ou ficheiro em uploads/)</label>
                    <input type="text" name="imagem" class="form-control" placeholder="ex: jwst.jpg">
                </div>
                <div class="col-12">
                    <label class="form-label texto-ciano small fw-bold">Conteúdo Completo</label>
                    <textarea name="conteudo" rows="4" class="form-control" required></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" name="adicionar" class="btn btn-ciano rounded-pill px-4">
                        Publicar Notícia
                    </button>
                </div>
            </form>
        </div>

        <div class="caixa-escura p-4 rounded-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold texto-ciano mb-0">
                    <i class="bi bi-list-ul me-1"></i> Notícias Publicadas
                </h5>
                <span class="badge badge-categoria px-3 py-2 rounded-pill">
                    Total: <?php echo $total_noticias; ?>
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="texto-ciano small">
                            <th>Título</th>
                            <th>Categoria</th>
                            <th>Data</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($n = mysqli_fetch_assoc($noticias)) { ?>
                            <tr>
                                <td class="fw-semibold"><?php echo htmlspecialchars($n['titulo']); ?></td>
                                <td><span class="badge badge-categoria"><?php echo htmlspecialchars($n['categoria']); ?></span></td>
                                <td class="small text-white-50"><?php echo date('d/m/Y', strtotime($n['data_publicacao'])); ?></td>
                                <td class="text-end">
                                    <a href="noticia.php?id=<?php echo $n['id']; ?>" class="btn btn-outline-info btn-sm">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="admin.php?apagar=<?php echo $n['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apagar esta notícia?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer class="container-fluid footer-espacial py-3 mt-5">
        <p class="text-center mb-0 text-white-50 small">© 2026 AstroNews • Painel de Administração</p>
    </footer>
</body>

</html>
