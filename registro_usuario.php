<?php
require_once 'config/database.php';
require_once 'includes/funcoes.php';
require_once 'includes/auth.php';

iniciarSessaoSegura();

// Se já estiver logado, não faz sentido cadastrar de novo
if (!empty($_SESSION['usuario_id'])) {
    header('Location: livros.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuário - Biblioteca</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        .container {
            max-width: 420px;
            margin: 70px auto;
            background: #fff;
            padding: 25px 30px;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            font-weight: bold;
            display:block;
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 8px 10px;
            border-radius: 4px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 4px;
            border: none;
            background: #28a745;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
        }
        .btn:hover {
            background: #1e7e34;
        }
        .mensagens {
            margin-bottom: 15px;
        }
        .link-voltar {
            margin-top: 12px;
            text-align: center;
            font-size: 14px;
        }
        .link-voltar a {
            color: #007bff;
            text-decoration: none;
        }
        .link-voltar a:hover {
            text-decoration: underline;
        }
        .rodape {
            margin-top: 15px;
            font-size: 12px;
            text-align: center;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Criar Conta</h1>

        <div class="mensagens">
            <?php verificarExibirMensagens(); ?>
        </div>

        <form method="POST" action="registro_usuario_processar.php">
            <div class="form-group">
                <label for="nome">Nome completo</label>
                <input type="text" id="nome" name="nome" required>
            </div>

            <div class="form-group">
                <label for="usuario">Usuário (login)</label>
                <input type="text" id="usuario" name="usuario" required>
            </div>

            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" required>
            </div>

            <div class="form-group">
                <label for="senha_confirmacao">Confirmar senha</label>
                <input type="password" id="senha_confirmacao" name="senha_confirmacao" required>
            </div>

            <button type="submit" class="btn">Cadastrar</button>
        </form>

        <div class="link-voltar">
            Já tem cadastro? <a href="login.php">Faça login</a>
        </div>

        <div class="rodape">
            Sistema Biblioteca - Cadastro de Usuário
        </div>
    </div>
</body>
</html>
