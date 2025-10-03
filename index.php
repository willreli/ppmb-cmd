<?php
include 'Parsedown.php';
$Parsedown = new Parsedown();

// URL base do site
$baseUrl = "/~william";

// Pasta raiz dos .md
$baseDir = __DIR__ . "/pages";

// --- Captura da página via PATH_INFO ou fallback ---
$page = "home";
if (isset($_SERVER['PATH_INFO'])) {
    $page = trim($_SERVER['PATH_INFO'], "/");
}
// Compatibilidade com ?page=...
if (isset($_GET['page'])) {
    $page = $_GET['page'];
}

// Sanitização
$page = str_replace('..', '', $page);

// --- Resolução do arquivo ---
$file = "$baseDir/$page.md";

// Se for diretório, tenta index.md ou default.md
if (is_dir("$baseDir/$page")) {
    if (file_exists("$baseDir/$page/index.md")) {
        $file = "$baseDir/$page/index.md";
    } else {
        $file = "$baseDir/$page/default.md";
    }
}

// --- Carregar conteúdo ---
if (!file_exists($file)) {
    if (is_dir("$baseDir/$page")) {
        // Listagem automática se não tiver index.md ou default.md
        $content = "<h2>Índice de " . ucfirst(basename($page)) . "</h2><ul>";
        foreach (glob("$baseDir/$page/*.md") as $mdFile) {
            $name = basename($mdFile, ".md");
            if (!in_array($name, ["index","default"])) {
                $content .= "<li><a href='$baseUrl/$page/$name'>" . ucfirst($name) . "</a></li>";
            }
        }
        $content .= "</ul>";
    } else {
        $content = "<h2>Página não encontrada</h2><p>O arquivo <code>$page</code> não existe.</p>";
    }
} else {
    $markdown = file_get_contents($file);
    $content = $Parsedown->text($markdown);
}

// --- Função recursiva para montar menu ---
function listarArquivos($dir, $prefix = '', $baseUrl = '') {
    $menu = "";
    foreach (scandir($dir) as $item) {
        if ($item == "." || $item == "..") continue;
        $path = "$dir/$item";

        if (is_dir($path)) {
            // Cria dropdown
            $menu .= "<li class='nav-item dropdown'>
                        <a class='nav-link dropdown-toggle' href='#' role='button' data-bs-toggle='dropdown'>
                          " . ucfirst($item) . "
                        </a>
                        <ul class='dropdown-menu'>";

            // Se existir index.md ou default.md, adiciona "Início"
            if (file_exists("$path/index.md")) {
                $menu .= "<li><a class='dropdown-item fw-bold' href='$baseUrl/$prefix$item/'>Início</a></li>";
            } elseif (file_exists("$path/default.md")) {
                $menu .= "<li><a class='dropdown-item fw-bold' href='$baseUrl/$prefix$item/'>Início</a></li>";
            }

            // Continua listando os arquivos e subpastas
            $menu .= listarArquivos($path, $prefix . $item . '/', $baseUrl);
            $menu .= "</ul></li>";
        } elseif (pathinfo($item, PATHINFO_EXTENSION) === 'md') {
            $name = basename($item, ".md");
            if (!in_array($name, ["default","index"])) {
                $menu .= "<li><a class='dropdown-item' href='$baseUrl/$prefix$name'>" . ucfirst($name) . "</a></li>";
            }
        }
    }
    return $menu;
}

$menu = listarArquivos($baseDir, '', $baseUrl);

// --- Função para gerar breadcrumb ---
function gerarBreadcrumb($page, $baseUrl) {
    $parts = explode('/', $page);
    $breadcrumb = "<nav aria-label='breadcrumb'><ol class='breadcrumb'>";
    $link = "";

    // Primeiro item (Home)
    $breadcrumb .= "<li class='breadcrumb-item'><a href='$baseUrl/'>Home</a></li>";

    foreach ($parts as $i => $part) {
        if ($part === "" || $part === "home") continue;

        $link .= ($link ? "/" : "") . $part;
        $label = ucfirst(str_replace("-", " ", $part));

        if ($i === array_key_last($parts)) {
            $breadcrumb .= "<li class='breadcrumb-item active' aria-current='page'>$label</li>";
        } else {
            $breadcrumb .= "<li class='breadcrumb-item'><a href='$baseUrl/$link'>$label</a></li>";
        }
    }

    $breadcrumb .= "</ol></nav>";
    return $breadcrumb;
}

$breadcrumb = gerarBreadcrumb($page, $baseUrl);
?>
<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="auto">
<head>
    <meta charset="UTF-8">
    <title><?= ucfirst(basename($page)) ?> - William Lima Reiznautt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= $baseUrl ?>/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-dark navbar-dark fixed-top shadow">
      <div class="container">
        <a class="navbar-brand fw-bold" href="<?= $baseUrl ?>/">📖 William Lima Reiznautt</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
          <ul class="navbar-nav ms-auto">
            <?= $menu ?>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Conteúdo -->
    <main class="container my-4">
        <?= $breadcrumb ?>
        <div class="markdown-body bg-white p-4 rounded shadow-sm">
            <?= $content ?>
        </div>
    </main>

    <!-- Rodapé -->
    <footer>
        <p class="mb-0">Todas as informações a partir de /~william ou /william é de responsabilidade de William Lima Reiznautt.</p>
        <p class="mb-0">&copy; <?= date("Y") ?> - Feito com em PHP + (parsedown.org) Markdown + Bootstrap</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

