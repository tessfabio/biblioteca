<?php
require_once 'includes/auth.php';
protegerPagina();
require_once 'config/database.php';
require_once 'config/config.php';
require_once 'includes/funcoes.php';



if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: livros.php');
    exit;
}

$titulo       = trim($_POST['titulo'] ?? '');
$autor_id     = (int)($_POST['autor_id'] ?? 0);
$ano          = $_POST['ano_publicacao'] !== '' ? (int)$_POST['ano_publicacao'] : null;
$isbn         = trim($_POST['isbn'] ?? '');
$qtd_total    = (int)($_POST['quantidade_total'] ?? 0);
$qtd_disp     = (int)($_POST['quantidade_disponivel'] ?? 0);
$editora      = trim($_POST['editora'] ?? '');
$numero_paginas  = $_POST['numero_paginas'] !== '' ? (int)$_POST['numero_paginas'] : null;
$categoria    = trim($_POST['categoria'] ?? '');
$localizacao  = trim($_POST['localizacao'] ?? '');

if ($titulo === '' || $autor_id <= 0 || $qtd_total < 0 || $qtd_disp < 0) {
    die('Dados inválidos.');
}

try {
    $db  = Database::getInstance();
    $pdo = $db->getConnection();

    // upload da capa (ou null)
    $capa = uploadCapaLivro($_FILES['capa'] ?? []);

    $sql = "INSERT INTO livros
              (titulo, autor_id, ano_publicacao, isbn, quantidade_total, quantidade_disponivel, editora, numero_paginas, categoria, localizacao, capa)
            VALUES
              (:titulo, :autor_id, :ano, :isbn, :qt, :qd, :editora, :np, :cat, :loc, :capa)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':titulo'   => $titulo,
        ':autor_id' => $autor_id,
        ':ano'      => $ano,
        ':isbn'     => $isbn !== '' ? $isbn : null,
        ':qt'       => $qtd_total,
        ':qd'       => $qtd_disp,
        ':editora'  => $editora !== '' ? $editora : null,
        ':np'       => $numero_paginas,
        ':cat'      => $categoria !== '' ? $categoria : null,
        ':loc'      => $localizacao !== '' ? $localizacao : null,
        ':capa'     => $capa,
    ]);

    header('Location: livros.php?msg=cadastrado');
    exit;
} catch (Throwable $e) {
    die('Erro ao salvar: ' . htmlspecialchars($e->getMessage()));
}
