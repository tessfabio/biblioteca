<?php
require_once 'includes/auth.php';
protegerPagina();

require_once 'config/database.php';
require_once 'includes/funcoes.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    redirecionarComMensagem('livros.php', 'erro', 'Livro não informado.');
}

try {
    $db  = Database::getInstance();
    $pdo = $db->getConnection();

    // Pega info do livro (capa para apagar depois)
    $stmt = $pdo->prepare("SELECT capa FROM livros WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        redirecionarComMensagem('livros.php', 'erro', 'Livro não encontrado.');
    }

    $capa = $row['capa'] ?? null;

    // Verifica se existe EMPRÉSTIMO ATIVO deste livro
    $sql = "SELECT COUNT(*)
            FROM emprestimos
            WHERE livro_id = :id
              AND status = 'Ativo'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $ativos = (int)$stmt->fetchColumn();

    if ($ativos > 0) {
        redirecionarComMensagem(
            'livros.php',
            'erro',
            'Não é possível excluir este livro porque ele possui empréstimos ATIVOS.'
        );
    }

    // Se não há empréstimos ativos, pode excluir o livro
    $stmt = $pdo->prepare("DELETE FROM livros WHERE id = :id");
    $stmt->execute([':id' => $id]);

    // Remove arquivo da capa, se existir
    if ($capa) {
        $fs = __DIR__ . '/../' . $capa;
        if (is_file($fs)) {
            @unlink($fs);
        }
    }

    redirecionarComMensagem('livros.php', 'sucesso', 'Livro excluído com sucesso.');
} catch (Throwable $e) {
    redirecionarComMensagem('livros.php', 'erro', 'Erro ao excluir: ' . $e->getMessage());
}
