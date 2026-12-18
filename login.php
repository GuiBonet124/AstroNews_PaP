<?php
session_start();
include("conexao.php");

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conexao, $_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";

    $resultado = mysqli_query($conexao, "SELECT * FROM utilizadores WHERE email = '$email' AND tipo = 'admin'");
    $dados = mysqli_fetch_assoc($resultado);

    if ($dados && ($dados['palavra_passe'] === $password || password_verify($password, $dados['palavra_passe']))) {
        $_SESSION['admin_logado'] = true;
        $_SESSION['admin_nome'] = $dados['nome'];
        header("Location: admin.php");
        exit();
    }

    $erro = "Email ou palavra-passe incorretos!";
}
?>
<!doctype html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AstroNews - Iniciar Sessão</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="css/estilo.css" rel="stylesheet">
</head>

<body class="justify-content-between">
    <nav class="navbar navbar-dark navbar-espacial py-3">
        <div class="container justify-content-center">
            <a class="navbar-brand fw-bold fs-3" href="index.php">
                <i class="bi bi-planet texto-ciano me-1"></i> Astro<span class="texto-ciano">News</span>
            </a>
        </div>
    </nav>

    <main class="container my-auto py-4">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="caixa-escura p-4 p-md-5 rounded-4">
                    <div class="text-center mb-4">
                        <i class="bi bi-shield-lock texto-ciano fs-1"></i>
                        <h4 class="fw-bold mt-2">Área Reservada</h4>
                        <p class="texto-suave small">Acesso exclusivo à gestão de notícias</p>
                    </div>

                    <?php if ($erro != "") { ?>
                        <div class="alert alert-danger py-2 small text-center"><?php echo $erro; ?></div>
                    <?php } ?>

                    <form method="POST" action="login.php">
                        <div class="mb-3">
                            <label class="form-label texto-ciano small fw-bold">Email</label>
                            <input type="email" name="email" class="form-control py-2" placeholder="admin@astronews.pt" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label texto-ciano small fw-bold">Palavra-passe</label>
                            <input type="password" name="password" class="form-control py-2" placeholder="123" required>
                        </div>
                        <button type="submit" class="btn btn-ciano w-100 py-2 rounded-pill">
                            Entrar no Painel
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <a href="index.php" class="text-white-50 small text-decoration-none">
                            <i class="bi bi-arrow-left"></i> Voltar ao site
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="container-fluid footer-espacial py-3">
        <p class="text-center mb-0 text-white-50 small">© 2026 AstroNews. Todos os direitos reservados.</p>
    </footer>
</body>

</html>
