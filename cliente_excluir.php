<?php
require_once 'includes/auth.php';
protegerPagina();

require_once 'config/database.php';
require_once 'includes/funcoes.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    redirecionarComMensagem('clientes.php', 'erro', 'Cliente não informado.');
}

try {
    $db  = Database::getInstance();
    $pdo = $db->getConnection();

    // 1) Verifica se há EMPRÉSTIMO ATIVO para este cliente
    $sql = "SELECT COUNT(*)
              FROM emprestimos
             WHERE cliente_id = :id
               AND status = 'Ativo'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $emprestimosAtivos = (int)$stmt->fetchColumn();

    if ($emprestimosAtivos > 0) {
        // Se tiver qualquer empréstimo ATIVO, não deixa excluir
        redirecionarComMensagem(
            'clientes.php',
            'erro',
            'Não é possível excluir este cliente porque ele possui empréstimos ATIVOS.'
        );
    }

    // 2) Se não há empréstimo ativo, podemos excluir o cliente e TODOS os empréstimos dele (devolvidos, cancelados, etc.)
    $pdo->beginTransaction();

    // Apaga todos os empréstimos (não ativos, já que ativos == 0)
    $stmt = $pdo->prepare("DELETE FROM emprestimos WHERE cliente_id = :id");
    $stmt->execute([':id' => $id]);

    // Apaga o cliente
    $stmt = $pdo->prepare("DELETE FROM clientes WHERE id = :id");
    $stmt->execute([':id' => $id]);

    $pdo->commit();

    redirecionarComMensagem('clientes.php', 'sucesso', 'Cliente e seus empréstimos foram excluídos com sucesso.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    redirecionarComMensagem('clientes.php', 'erro', 'Erro ao excluir: ' . $e->getMessage());
}
