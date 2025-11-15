<?php
// Arquivo de autenticação: includes/auth.php

require_once __DIR__ . '/funcoes.php';

/**
 * Garante que a sessão esteja iniciada
 */
function iniciarSessaoSegura() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Protege páginas que exigem login.
 * Se não estiver logado, redireciona para login.php com mensagem.
 */
function protegerPagina() {
    iniciarSessaoSegura();

    if (empty($_SESSION['usuario_id'])) {
        redirecionarComMensagem('login.php', 'aviso', 'Faça login para acessar o sistema.');
    }
}

/**
 * Retorna o nome do usuário logado (ou null se não houver)
 */
function usuarioLogadoNome() {
    iniciarSessaoSegura();
    return $_SESSION['usuario_nome'] ?? null;
}

/**
 * Faz logout: limpa sessão e volta para o login
 */
function fazerLogout() {
    iniciarSessaoSegura();
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}
