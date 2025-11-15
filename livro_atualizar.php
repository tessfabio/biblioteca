<?php
require_once 'config/database.php';
require_once 'includes/funcoes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: livros.php');
    exit;
}

$id            = (int)($_POST['id'] ?? 0);
$titulo        = trim($_POST['titulo'] ?? '');
$autor_id      = (int)($_POST['autor_id'] ?? 0);
$ano           = $_POST['ano_publicacao'] !== '' ? (int)$_POST['ano_publicacao'] : null;
$isbn          = trim($_POST['isbn'] ?? '');
$qtd_total     = (int)($_POST['quantidade_total'] ?? 0);
$qtd_disp      = (int)($_POST['quantidade_disponivel'] ?? 0);
$editora       = trim($_POST['editora'] ?? '');
$categoria     = trim($_POST['categoria'] ?? '');
$localizacao   = trim($_POST['localizacao'] ?? '');
$removerCapa   = isset($_POST['remover_capa']) && $_POST['remover_capa'] == '1';

if ($id <= 0 || $titulo === '' || $autor_id <= 0 || $qtd_total < 0 || $qtd_disp < 0) {
    die('Dados inválidos.');
}

try {
    $db  = Database::getInstance();
    $pdo = $db->getConnection();

   
    $stmt = $pdo->prepare("SELECT capa, numero_paginas FROM livros WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        die('Livro não encontrado.');
    }

    $capaAtual      = $row['capa'] ?? null;
    $paginasAtuais  = $row['numero_paginas'];   // valor que já está no banco

   
    if (isset($_POST['numero_paginas']) && $_POST['numero_paginas'] !== '') {
        $numero_paginas = (int)$_POST['numero_paginas'];
    } else {
        $numero_paginas = $paginasAtuais;
    }

    $novaCapa = $capaAtual;

    // Remover capa?
    if ($removerCapa && $capaAtual) {
        $fs = __DIR__ . '/../' . $capaAtual;
        if (is_file($fs)) {
            @unlink($fs);
        }
        $novaCapa = null;
    }

    // Enviou nova capa? (tem prioridade)
    if (!empty($_FILES['capa']['tmp_name']) && $_FILES['capa']['error'] !== UPLOAD_ERR_NO_FILE) {
        $caminhoNovo = uploadCapaLivro($_FILES['capa']);
        if ($caminhoNovo) {
            // apaga antiga
            if ($capaAtual) {
                $fs = __DIR__ . '/../' . $capaAtual;
                if (is_file($fs)) {
                    @unlink($fs);
                }
            }
            $novaCapa = $caminhoNovo;
        }
    }

    $sql = "UPDATE livros
               SET titulo = :titulo,
                   autor_id = :autor_id,
                   ano_publicacao = :ano,
                   isbn = :isbn,
                   quantidade_total = :qt,
                   quantidade_disponivel = :qd,
                   editora = :editora,
                   numero_paginas = :np,
                   categoria = :cat,
                   localizacao = :loc,
                   capa = :capa
             WHERE id = :id";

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
        ':capa'     => $novaCapa,
        ':id'       => $id,
    ]);

    header('Location: livros.php?msg=atualizado');
    exit;
} catch (Throwable $e) {
    die('Erro ao atualizar: ' . htmlspecialchars($e->getMessage()));
}
