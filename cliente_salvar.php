<?php
require_once 'includes/auth.php';
protegerPagina();

require_once 'config/database.php';
require_once 'config/config.php';
require_once 'includes/funcoes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionarComMensagem('cliente_novo.php', 'erro', 'Requisição inválida.');
}

// Receber dados do formulário com sanitização
$nome            = limparInput($_POST['nome'] ?? '');
$email           = limparInput($_POST['email'] ?? '');
$telefone        = limparInput($_POST['telefone'] ?? '');
$cpf             = limparInput($_POST['cpf'] ?? '');
$data_nascimento = $_POST['data_nascimento'] ?? null;
$endereco        = limparInput($_POST['endereco'] ?? '');
$cidade          = limparInput($_POST['cidade'] ?? '');
$estado          = limparInput($_POST['estado'] ?? '');
$cep             = limparInput($_POST['cep'] ?? '');
// Se sua tabela tiver 'observacoes', você pode ler aqui também
// $observacoes     = limparInput($_POST['observacoes'] ?? '');

$erros = [];

// Validações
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
        $cpf = $cpfNumerico; // grava só números
    }
}

// Se houve erros de validação, volta com mensagem
if (!empty($erros)) {
    $mensagem = implode(' ', $erros);
    redirecionarComMensagem('cliente_novo.php', 'erro', $mensagem);
}

try {
    $db  = Database::getInstance();
    $pdo = $db->getConnection();

    // ✅ Verificar se já existe cliente com esse CPF
    $sql = "SELECT id FROM clientes WHERE cpf = :cpf LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':cpf' => $cpf]);
    $jaExiste = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($jaExiste) {
        redirecionarComMensagem('cliente_novo.php', 'erro', 'Já existe um cliente cadastrado com este CPF.');
    }

    // Monta a data de nascimento (ou null se vazia)
    $data_nascimento_db = !empty($data_nascimento) ? $data_nascimento : null;

    // Status padrão (1 = ativo)
    $status = 1;

    // Inserir no banco
    $sql = "INSERT INTO clientes 
                (nome, email, telefone, cpf, data_nascimento, endereco, cidade, estado, cep, status)
            VALUES
                (:nome, :email, :telefone, :cpf, :data_nascimento, :endereco, :cidade, :estado, :cep, :status)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nome'            => $nome,
        ':email'           => $email,
        ':telefone'        => $telefone,
        ':cpf'             => $cpf,
        ':data_nascimento' => $data_nascimento_db,
        ':endereco'        => $endereco !== '' ? $endereco : null,
        ':cidade'          => $cidade !== '' ? $cidade : null,
        ':estado'          => $estado !== '' ? $estado : null,
        ':cep'             => $cep !== '' ? $cep : null,
        ':status'          => $status,
    ]);

    redirecionarComMensagem('clientes.php', 'sucesso', 'Cliente cadastrado com sucesso!');
} catch (PDOException $e) {
    // Se for erro de UNIQUE no CPF
    if ($e->getCode() === '23000') {
        redirecionarComMensagem('cliente_novo.php', 'erro', 'CPF já cadastrado para outro cliente.');
    }

    redirecionarComMensagem('cliente_novo.php', 'erro', 'Erro ao cadastrar cliente: ' . $e->getMessage());
}
