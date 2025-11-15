<?php
require_once 'includes/auth.php';
protegerPagina();
require_once 'config/database.php';
require_once 'config/config.php';
require_once 'includes/funcoes.php';
require_once 'includes/header.php';


$db  = Database::getInstance();
$pdo = $db->getConnection();

$sql = "SELECT l.id, l.titulo, l.ano_publicacao, l.quantidade_disponivel, l.capa,
               a.nome AS autor
        FROM livros l
        INNER JOIN autores a ON a.id = l.autor_id
        ORDER BY l.titulo";
$livros = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container">
    <div class="header-actions" style="display:flex;justify-content:space-between;align-items:center;">
        <h1>Catálogo de Livros</h1>
        <a href="livro_novo.php" class="btn btn-primary">+ Novo Livro</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($_GET['msg']) ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th style="width:80px;">Capa</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th style="width:120px;">Ano</th>
                    <th style="width:140px;">Disponíveis</th>
                    <th style="width:220px;">Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($livros as $livro): 
                $thumb = !empty($livro['capa']) ? $livro['capa'] : 'assets/images/capas/placeholder.png';
            ?>
                <tr>
                    <td>
                        <img src="<?= htmlspecialchars($thumb) ?>"
                             alt="Capa"
                             style="width:60px;height:auto;border:1px solid #ddd;border-radius:4px;object-fit:cover;">
                    </td>
                    <td><?= htmlspecialchars($livro['titulo']) ?></td>
                    <td><?= htmlspecialchars($livro['autor']) ?></td>
                    <td><?= htmlspecialchars($livro['ano_publicacao']) ?></td>
                    <td><?= (int)$livro['quantidade_disponivel'] ?></td>
                    <td>
                        <a class="btn btn-sm btn-info" href="livro_detalhes.php?id=<?= (int)$livro['id'] ?>">Detalhes</a>
                        <a class="btn btn-sm btn-warning" href="livro_editar.php?id=<?= (int)$livro['id'] ?>">Editar</a>
                        <a class="btn btn-sm btn-danger" href="livro_excluir.php?id=<?= (int)$livro['id'] ?>"
                           onclick="return confirm('Tem certeza que deseja excluir este livro?')">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($livros)): ?>
                <tr><td colspan="6">Nenhum livro cadastrado.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
