<?php
require_once 'includes/auth.php';
protegerPagina();
require_once 'config/database.php';
require_once 'config/config.php';
require_once 'includes/funcoes.php';
require_once 'includes/header.php';


$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: livros.php'); exit; }

$db  = Database::getInstance();
$pdo = $db->getConnection();

$sql = "SELECT l.*, a.nome AS autor
        FROM livros l
        INNER JOIN autores a ON a.id = l.autor_id
        WHERE l.id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$livro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$livro) { header('Location: livros.php'); exit; }

$capa = !empty($livro['capa']) ? $livro['capa'] : 'assets/images/capas/placeholder.png';
?>
<div class="container">
    <h1>Detalhes do Livro</h1>

    <div style="display:flex;gap:24px;align-items:flex-start;flex-wrap:wrap;">
        <div>
            <img src="<?= htmlspecialchars($capa) ?>"
                 alt="Capa do livro"
                 style="max-width:240px;height:auto;border:1px solid #ddd;border-radius:6px;box-shadow:0 2px 6px rgba(0,0,0,0.1);">
        </div>

        <div style="flex:1;min-width:300px;">
            <p><strong>Título:</strong> <?= htmlspecialchars($livro['titulo']) ?></p>
            <p><strong>Autor:</strong> <?= htmlspecialchars($livro['autor']) ?></p>
            <p><strong>Ano:</strong> <?= htmlspecialchars($livro['ano_publicacao']) ?></p>
            <p><strong>ISBN:</strong> <?= htmlspecialchars($livro['isbn']) ?></p>
            <p><strong>Editora:</strong> <?= htmlspecialchars($livro['editora']) ?></p>
            <p><strong>Nº Páginas:</strong> <?= htmlspecialchars($livro['numero_paginas']) ?></p>
            <p><strong>Categoria:</strong> <?= htmlspecialchars($livro['categoria']) ?></p>
            <p><strong>Localização:</strong> <?= htmlspecialchars($livro['localizacao']) ?></p>
            <p><strong>Disponíveis:</strong> <?= (int)$livro['quantidade_disponivel'] ?> / <?= (int)$livro['quantidade_total'] ?></p>

            <div style="margin-top:16px;">
                <a href="livros.php" class="btn btn-secondary">Voltar</a>
                <a href="livro_editar.php?id=<?= (int)$livro['id'] ?>" class="btn btn-warning">Editar</a>
                <a href="livro_excluir.php?id=<?= (int)$livro['id'] ?>" class="btn btn-danger"
                   onclick="return confirm('Excluir este livro?')">Excluir</a>
            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
