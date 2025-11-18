<?php
require_once 'includes/auth.php';
protegerPagina();

require_once 'config/database.php';
require_once 'includes/funcoes.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    redirecionarComMensagem('autores.php', 'erro', 'Autor não informado.');
}

try {
    $db  = Database::getInstance();
    $pdo = $db->getConnection();

    // Verifica se há EMPRÉSTIMO ATIVO de livros deste autor
    $sql = "SELECT COUNT(*)
            FROM emprestimos e
            INNER JOIN livros l ON l.id = e.livro_id
            WHERE l.autor_id = :id
              AND e.status = 'Ativo'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $ativos = (int)$stmt->fetchColumn();

    if ($ativos > 0) {
        redirecionarComMensagem(
            'autores.php',
            'erro',
            'Não é possível excluir este autor porque há livros dele com empréstimos ATIVOS.'
        );
    }

    // (opção A) Só permite excluir se não houver livros desse autor
    $sql = "SELECT COUNT(*) FROM livros WHERE autor_id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $temLivros = (int)$stmt->fetchColumn();

    if ($temLivros > 0) {
        redirecionarComMensagem(
            'autores.php',
            'erro',
            'Não é possível excluir este autor porque ainda existem livros cadastrados para ele.'
        );
    }

    // Se chegou aqui, não há empréstimos ativos nem livros restantes
    $stmt = $pdo->prepare("DELETE FROM autores WHERE id = :id");
    $stmt->execute([':id' => $id]);

    redirecionarComMensagem('autores.php', 'sucesso', 'Autor excluído com sucesso.');
} catch (Throwable $e) {
    redirecionarComMensagem('autores.php', 'erro', 'Erro ao excluir: ' . $e->getMessage());
}
