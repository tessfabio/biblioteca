<?php
require_once 'includes/auth.php';
protegerPagina();
require_once 'config/database.php';
require_once 'config/config.php';
require_once 'includes/funcoes.php';
require_once 'includes/header.php';


// Carrega autores para o <select>
$db  = Database::getInstance();
$pdo = $db->getConnection();
$autores = $pdo->query("SELECT id, nome FROM autores ORDER BY nome")->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container">
    <h1>Novo Livro</h1>

    <form method="POST" action="livro_salvar.php" enctype="multipart/form-data">
        <div class="card">
        <h3>📖 Informações Básicas</h3>
        
        <!-- Título -->
        <div class="form-group">
            <label for="titulo">
                Título do Livro <span style="color: red;">*</span>
            </label>
            <input 
                type="text" 
                id="titulo" 
                name="titulo" 
                required 
                maxlength="200"
                placeholder="Digite o título completo do livro"
                autofocus
            >
            <small style="color: #999;">
                Exemplo: Dom Casmurro, 1984, Harry Potter e a Pedra Filosofal
            </small>
        </div>
        
        <div class="row">
            <!-- Autor -->
            <div class="col">
                <div class="form-group">
                    <label for="autor_id">
                        Autor <span style="color: red;">*</span>
                    </label>
                    <select id="autor_id" name="autor_id" required>
                        <option value="">-- Selecione um autor --</option>
                        <?php foreach ($autores as $autor): ?>
                            <option value="<?= $autor['id'] ?>">
                                <?= htmlspecialchars($autor['nome']) ?>
                                <?php if ($autor['nacionalidade']): ?>
                                    (<?= htmlspecialchars($autor['nacionalidade']) ?>)
                                <?php endif; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small style="color: #999;">
                        Não encontrou o autor? 
                        <a href="autor_novo.php" target="_blank" style="color: #667eea;">
                            Cadastre aqui em nova aba
                        </a>
                    </small>
                </div>
            </div>
            
            <!-- ISBN -->
            <div class="col">
                <div class="form-group">
                    <label for="isbn">ISBN</label>
                    <input 
                        type="text" 
                        id="isbn" 
                        name="isbn" 
                        maxlength="20"
                        placeholder="978-8535911664"
                    >
                    <small style="color: #999;">
                        Código único internacional do livro (opcional)
                    </small>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Ano de Publicação -->
            <div class="col">
                <div class="form-group">
                    <label for="ano_publicacao">Ano de Publicação</label>
                    <input 
                        type="number" 
                        id="ano_publicacao" 
                        name="ano_publicacao" 
                        min="1000" 
                        max="<?= date('Y') ?>"
                        placeholder="<?= date('Y') ?>"
                    >
                    <small style="color: #999;">
                        Entre 1000 e <?= date('Y') ?>
                    </small>
                </div>
            </div>
            
            <!-- Editora -->
            <div class="col">
                <div class="form-group">
                    <label for="editora">Editora</label>
                    <input 
                        type="text" 
                        id="editora" 
                        name="editora" 
                        maxlength="100"
                        placeholder="Nome da editora"
                    >
                    <small style="color: #999;">
                        Exemplo: Companhia das Letras, Rocco
                    </small>
                </div>
            </div>
            
            <!-- Número de Páginas -->
            <div class="col">
                <div class="form-group">
                    <label for="numero_paginas">Número de Páginas</label>
                    <input 
                        type="number" 
                        id="numero_paginas" 
                        name="numero_paginas" 
                        min="1"
                        placeholder="Ex: 350"
                    >
                </div>
            </div>
        </div>
    </div>
    
    <!-- ========================================
         CLASSIFICAÇÃO
         ======================================== -->
    <div class="card">
        <h3>🏷️ Classificação</h3>
        
        <div class="row">
            <!-- Categoria -->
            <div class="col">
                <div class="form-group">
                    <label for="categoria">Categoria/Gênero</label>
                    <select id="categoria" name="categoria">
                        <option value="">-- Selecione uma categoria --</option>
                        <option value="Romance">Romance</option>
                        <option value="Ficção">Ficção</option>
                        <option value="Fantasia">Fantasia</option>
                        <option value="Terror">Terror</option>
                        <option value="Mistério">Mistério</option>
                        <option value="Suspense">Suspense</option>
                        <option value="Biografia">Biografia</option>
                        <option value="História">História</option>
                        <option value="Ciência">Ciência</option>
                        <option value="Autoajuda">Autoajuda</option>
                        <option value="Infantil">Infantil</option>
                        <option value="Técnico">Técnico</option>
                        <option value="Poesia">Poesia</option>
                        <option value="Drama">Drama</option>
                        <option value="Aventura">Aventura</option>
                        <option value="Outros">Outros</option>
                    </select>
                    <small style="color: #999;">
                        Ajuda na organização e busca de livros
                    </small>
                </div>
            </div>
            
            <!-- Localização -->
            <div class="col">
                <div class="form-group">
                    <label for="localizacao">Localização na Biblioteca</label>
                    <input 
                        type="text" 
                        id="localizacao" 
                        name="localizacao" 
                        maxlength="50"
                        placeholder="Ex: Estante A1, Prateleira 3"
                    >
                    <small style="color: #999;">
                        Onde o livro está fisicamente localizado
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- ========================================
         QUANTIDADE DE EXEMPLARES
         ======================================== -->
    <div class="card">
        <h3>📊 Quantidade de Exemplares</h3>
        
        <div class="row">
            <!-- Quantidade Total -->
            <div class="col">
                <div class="form-group">
                    <label for="quantidade_total">
                        Quantidade Total de Exemplares <span style="color: red;">*</span>
                    </label>
                    <input 
                        type="number" 
                        id="quantidade_total" 
                        name="quantidade_total" 
                        required
                        min="1"
                        value="1"
                        placeholder="Quantos exemplares a biblioteca possui?"
                    >
                    <small style="color: #999;">
                        Número total de exemplares deste livro no acervo
                    </small>
                </div>
            </div>
            
            <!-- Quantidade Disponível -->
            <div class="col">
                <div class="form-group">
                    <label for="quantidade_disponivel">
                        Quantidade Disponível <span style="color: red;">*</span>
                    </label>
                    <input 
                        type="number" 
                        id="quantidade_disponivel" 
                        name="quantidade_disponivel" 
                        required
                        min="0"
                        value="1"
                        placeholder="Quantos estão disponíveis agora?"
                    >
                    <small style="color: #999;">
                        Quantidade que está disponível para empréstimo
                    </small>
                </div>
            </div>
        </div>
        
        <!-- Alerta informativo -->
        <div class="alert alert-info" style="margin-top: 15px;">
            <strong>ℹ️ Atenção:</strong> 
            <ul style="margin: 10px 0 0 20px;">
                <li>A quantidade disponível não pode ser maior que a quantidade total</li>
                <li>Ao alterar a quantidade total, a disponível será ajustada automaticamente</li>
                <li>Se todos os exemplares estiverem disponíveis, use o mesmo valor em ambos os campos</li>
            </ul>
        </div>
    </div>
    
    <!-- ========================================
         EXEMPLOS DE PREENCHIMENTO
         ======================================== -->
    <div class="card" style="background: #f9f9f9; border: 2px dashed #ccc;">
        <h3 style="color: #667eea;">💡 Exemplos de Livros Famosos</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
            <div>
                <strong>📚 Brasileiros:</strong>
                <ul style="margin: 10px 0 0 20px; color: #666;">
                    <li>Dom Casmurro - Machado de Assis (1899)</li>
                    <li>Grande Sertão: Veredas - Guimarães Rosa</li>
                    <li>Capitães da Areia - Jorge Amado</li>
                    <li>A Hora da Estrela - Clarice Lispector</li>
                </ul>
            </div>
            <div>
                <strong>🌍 Internacionais:</strong>
                <ul style="margin: 10px 0 0 20px; color: #666;">
                    <li>1984 - George Orwell</li>
                    <li>Cem Anos de Solidão - Gabriel García Márquez</li>
                    <li>O Pequeno Príncipe - Antoine de Saint-Exupéry</li>
                    <li>Harry Potter - J.K. Rowling</li>
                </ul>
            </div>
        </div>
    </div>
    
  


        <div class="form-group">
            <label for="capa">Capa do Livro (JPG, PNG ou WEBP, até 2MB)</label>
            <input type="file" id="capa" name="capa" class="form-control" accept="image/jpeg,image/png,image/webp">
        </div>

        <div style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #e0e0e0;">
        <button type="submit" class="btn btn-success">
            ✅ Cadastrar Livro
        </button>
        
        <button type="reset" class="btn btn-secondary">
            🔄 Limpar Formulário
        </button>
        
        <a href="livros.php" class="btn btn-warning">
            ❌ Cancelar
        </a>
    </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
