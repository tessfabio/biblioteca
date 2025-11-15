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

// livro
$stmt = $pdo->prepare("SELECT * FROM livros WHERE id = :id");
$stmt->execute([':id' => $id]);
$livro = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$livro) { header('Location: livros.php'); exit; }

// autores
$autores = $pdo->query("SELECT id, nome FROM autores ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container">
    <h1>Editar Livro</h1>

    <form method="POST" action="livro_atualizar.php" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= (int)$livro['id'] ?>">

         <div class="card">
        <h3>📖 Informações Básicas</h3>

        <div class="form-group">
            <label for="titulo">Título do Livro <span style="color:red">*</span></label>
            <input type="text" id="titulo" name="titulo" required maxlength="200"
                   value="<?= htmlspecialchars($livro['titulo']) ?>">
        </div>

        <div class="row">
            <div class="col">
                <div class="form-group">
                    <label for="autor_id">Autor <span style="color:red">*</span></label>
                    <select id="autor_id" name="autor_id" required>
                        <option value="">-- Selecione um autor --</option>
                        <?php foreach ($autores as $autor): ?>
                            <option value="<?= $autor['id'] ?>" 
                                <?= $autor['id'] == $livro['autor_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($autor['nome']) ?>
                                
                            
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="col">
                <div class="form-group">
                    <label for="isbn">ISBN</label>
                    <input type="text" id="isbn" name="isbn" maxlength="20"
                           value="<?= htmlspecialchars($livro['isbn']) ?>">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label for="ano_publicacao">Ano de Publicação</label>
                <input type="number" id="ano_publicacao" name="ano_publicacao"
                       value="<?= htmlspecialchars($livro['ano_publicacao']) ?>">
            </div>
            <div class="col">
                <label for="editora">Editora</label>
                <input type="text" id="editora" name="editora"
                       value="<?= htmlspecialchars($livro['editora']) ?>">
            </div>
            <div class="col">
                <label for="numero_paginas">Número de Páginas</label>
                <input type="number" id="numero_paginas" name="numero_paginas"
                       value="<?= htmlspecialchars($livro['numero_paginas']) ?>">
            </div>
        </div>
    </div>

    <div class="card">
        <h3>🏷️ Classificação</h3>
        <div class="row">
            <div class="col">
                <label for="categoria">Categoria</label>
                <select id="categoria" name="categoria">
                    <?php
                    $categorias = ['Romance','Ficção','Fantasia','Terror','Mistério','Suspense','Biografia','História','Ciência','Autoajuda','Infantil','Técnico','Poesia','Drama','Aventura','Outros'];
                    echo "<option value=''>-- Selecione --</option>";
                    foreach ($categorias as $cat) {
                        $selected = ($livro['categoria'] == $cat) ? 'selected' : '';
                        echo "<option value='$cat' $selected>$cat</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col">
                <label for="localizacao">Localização</label>
                <input type="text" id="localizacao" name="localizacao"
                       value="<?= htmlspecialchars($livro['localizacao']) ?>">
            </div>
        </div>
    </div>

    <div class="card">
        <h3>📊 Quantidades</h3>
        <div class="row">
            <div class="col">
                <label for="quantidade_total">Total</label>
                <input type="number" id="quantidade_total" name="quantidade_total" required
                       value="<?= htmlspecialchars($livro['quantidade_total']) ?>">
            </div>
            <div class="col">
                <label for="quantidade_disponivel">Disponível</label>
                <input type="number" id="quantidade_disponivel" name="quantidade_disponivel" required
                       value="<?= htmlspecialchars($livro['quantidade_disponivel']) ?>">
            </div>
        </div>
    </div>

  


        <?php if (!empty($livro['capa'])): ?>
            <div class="form-group">
                <label>Capa atual</label><br>
                <img src="<?= htmlspecialchars($livro['capa']) ?>" alt="Capa atual"
                     style="max-width:140px;height:auto;border:1px solid #ddd;border-radius:4px;">
            </div>
            <div class="form-group">
                <label><input type="checkbox" name="remover_capa" value="1"> Remover capa</label>
            </div>
        <?php else: ?>
            <p><em>Este livro ainda não possui capa.</em></p>
        <?php endif; ?>

        <div class="form-group">
            <label for="capa">Adicionar/Trocar capa (JPG, PNG ou WEBP, até 2MB)</label>
            <input type="file" id="capa" name="capa" class="form-control" accept="image/jpeg,image/png,image/webp">
        </div>

          <div style="margin-top:30px;">
        <button type="submit" class="btn btn-success">💾 Salvar Alterações</button>
        <a href="livros.php" class="btn btn-warning">❌ Cancelar</a>
    </div>

       
    </form>
</div>
<?php require_once 'includes/footer.php'; ?>
