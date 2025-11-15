<?php
require_once 'config/database.php';
require_once 'includes/funcoes.php';
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

iniciarSessaoSegura();

$usuario = trim($_POST['usuario'] ?? '');
$senha   = $_POST['senha'] ?? '';

if ($usuario === '' || $senha === '') {
    redirecionarComMensagem('login.php', 'erro', 'Informe usuário e senha.');
}

try {
    $db  = Database::getInstance();
    $pdo = $db->getConnection();

    $sql = "SELECT id, nome, usuario, senha_hash
            FROM usuarios
            WHERE usuario = :usuario
            LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':usuario' => $usuario]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        redirecionarComMensagem('login.php', 'erro', 'Usuário ou senha inválidos.');
    }

    if (!password_verify($senha, $user['senha_hash'])) {
        redirecionarComMensagem('login.php', 'erro', 'Usuário ou senha inválidos.');
    }

    // Login OK – grava dados na sessão
    $_SESSION['usuario_id']   = $user['id'];
    $_SESSION['usuario_nome'] = $user['nome'];
    $_SESSION['usuario_login'] = $user['usuario'];

    redirecionarComMensagem('livros.php', 'sucesso', 'Login realizado com sucesso!');
} catch (Throwable $e) {
    redirecionarComMensagem('login.php', 'erro', 'Erro ao realizar login: ' . $e->getMessage());
}
