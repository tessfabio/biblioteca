<?php
require_once 'config/database.php';
require_once 'includes/funcoes.php';
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registro_usuario.php');
    exit;
}

// Sanitiza entradas
$nome              = limparInput($_POST['nome'] ?? '');
$usuario           = limparInput($_POST['usuario'] ?? '');
$senha             = $_POST['senha'] ?? '';
$senha_confirmacao = $_POST['senha_confirmacao'] ?? '';

// Validações básicas
if ($nome === '' || $usuario === '' || $senha === '' || $senha_confirmacao === '') {
    redirecionarComMensagem('registro_usuario.php', 'erro', 'Preencha todos os campos.');
}

if ($senha !== $senha_confirmacao) {
    redirecionarComMensagem('registro_usuario.php', 'erro', 'As senhas não coincidem.');
}

// Regra simples: senha com pelo menos 6 caracteres
if (strlen($senha) < 6) {
    redirecionarComMensagem('registro_usuario.php', 'aviso', 'A senha deve ter pelo menos 6 caracteres.');
}

try {
    $db  = Database::getInstance();
    $pdo = $db->getConnection();

    // Verifica se já existe usuário com esse login
    $sql = "SELECT COUNT(*) FROM usuarios WHERE usuario = :usuario";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':usuario' => $usuario]);
    $jaExiste = $stmt->fetchColumn();

    if ($jaExiste > 0) {
        redirecionarComMensagem('registro_usuario.php', 'erro', 'Já existe um usuário com esse login. Escolha outro.');
    }

    // Gera hash da senha
    $hash = password_hash($senha, PASSWORD_DEFAULT);

    // Insere novo usuário
    $sql = "INSERT INTO usuarios (nome, usuario, senha_hash)
            VALUES (:nome, :usuario, :senha_hash)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nome'       => $nome,
        ':usuario'    => $usuario,
        ':senha_hash' => $hash
    ]);

    // Após cadastrar, manda para o login com mensagem
    redirecionarComMensagem('login.php', 'sucesso', 'Usuário cadastrado com sucesso! Faça login para entrar.');
} catch (Throwable $e) {
    redirecionarComMensagem(
        'registro_usuario.php',
        'erro',
        'Erro ao cadastrar usuário: ' . $e->getMessage()
    );
}
