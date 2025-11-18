<?php
require_once 'includes/auth.php';
protegerPagina();

require_once 'config/database.php';
require_once 'config/config.php';
require_once 'includes/funcoes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionarComMensagem('clientes.php', 'erro', 'Requisição inválida.');
}

// Receber dados do formulário
$id              = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$nome            = limparInput($_POST['nome'] ?? '');
$email           = limparInput($_POST['email'] ?? '');
$telefone        = limparInput($_POST['telefone'] ?? '');
$cpf             = limparInput($_POST['cpf'] ?? '');
// Se você quiser permitir edição de data e endereço aqui depois, basta adicionar
// $data_nascimento = $_POST['data_nascimento'] ?? null;
// $endereco        = limparInput($_POST['endereco'] ?? '');
// etc.

$erros = [];

if ($id <= 0) {
    $erros[] = "ID inválido para atualização.";
}

if (empty($nome)) {
    $erros[] = "Nome é obrigatório.";
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erros[] = "E-mail inválido.";
}

if (empty($telefone)) {
    $erros[] = "Telefone é obrigatório.";
}

// ✅ CPF obrigatório e com 11 dígitos numéricos
if (empty($cpf)) {
    $erros[] = "CPF é obrigatório.";
} else {
    $cpfNumerico = preg_replace('/\D/', '', $cpf);

    if (strlen($cpfNumerico) !== 11) {
        $erros[] = "CPF deve conter exatamente 11 dígitos.";
    } else {
        $cpf = $cpfNumerico;
    }
}

// Se houve erros de validação, volta com mensagem
if (!empty($erros)) {
    $mensagem = implode(' ', $erros);
    redirecionarComMensagem("cliente_editar.php?id={$id}", 'erro', $mensagem);
}

try {
    $db  = Database::getInstance();
    $pdo = $db->getConnection();

    // ✅ Verificar se já existe OUTRO cliente com o mesmo CPF
    $sql = "SELECT id 
            FROM clientes 
            WHERE cpf = :cpf
              AND id <> :id
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':cpf' => $cpf,
        ':id'  => $id
    ]);
    $jaExiste = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($jaExiste) {
        redirecionarComMensagem(
            "cliente_editar.php?id={$id}",
            'erro',
            'Já existe outro cliente cadastrado com este CPF.'
        );
    }

    // Atualizar dados básicos (nome, email, telefone, cpf)
    $sql = "UPDATE clientes 
               SET nome     = :nome,
                   email    = :email,
                   telefone = :telefone,
                   cpf      = :cpf
             WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nome'     => $nome,
        ':email'    => $email,
        ':telefone' => $telefone,
        ':cpf'      => $cpf,
        ':id'       => $id
    ]);

    redirecionarComMensagem('clientes.php', 'sucesso', 'Cliente atualizado com sucesso!');
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        redirecionarComMensagem(
            "cliente_editar.php?id={$id}",
            'erro',
            'CPF já cadastrado para outro cliente.'
        );
    }

    redirecionarComMensagem(
        "cliente_editar.php?id={$id}",
        'erro',
        'Erro ao atualizar cliente: ' . $e->getMessage()
    );
}
