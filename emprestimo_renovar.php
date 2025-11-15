<?php
// emprestimo_renovar.php
require_once 'includes/auth.php';
protegerPagina();

require_once 'config/database.php';
require_once 'config/config.php';
require_once 'includes/funcoes.php';
// NÃO incluir header.php aqui! Este arquivo não exibe HTML.

$emprestimo_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($emprestimo_id <= 0) {
    redirecionarComMensagem('emprestimos.php', 'erro', 'Empréstimo não informado.');
}

try {
    $db  = Database::getInstance();
    $pdo = $db->getConnection();

    // Buscar dados do empréstimo
    $sql = "SELECT * FROM emprestimos WHERE id = :id AND status = 'Ativo'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $emprestimo_id]);
    $emprestimo = $stmt->fetch();

    if (!$emprestimo) {
        throw new Exception("Empréstimo não encontrado ou já foi devolvido.");
    }

    // Verificar se já está atrasado
    if ($emprestimo['data_devolucao_prevista'] < date('Y-m-d')) {
        throw new Exception("Não é possível renovar empréstimo em atraso. Realize a devolução primeiro.");
    }

    // Renovar empréstimo (adicionar mais dias ao prazo)
    $nova_data = date(
        'Y-m-d',
        strtotime($emprestimo['data_devolucao_prevista'] . ' +' . PRAZO_EMPRESTIMO_DIAS . ' days')
    );

    $sql = "UPDATE emprestimos 
               SET data_devolucao_prevista = :nova_data 
             WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'nova_data' => $nova_data,
        'id'        => $emprestimo_id
    ]);

    $mensagem = "Empréstimo renovado! Nova data de devolução: " . date('d/m/Y', strtotime($nova_data));

    // Redireciona com mensagem bonitinha
    redirecionarComMensagem('emprestimos.php', 'sucesso', $mensagem);

} catch (Exception $e) {
    redirecionarComMensagem('emprestimos.php', 'erro', $e->getMessage());
}
