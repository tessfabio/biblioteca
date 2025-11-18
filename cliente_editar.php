<?php
// Inclui os arquivos necessários
require_once 'includes/auth.php';
protegerPagina();
require_once 'config/database.php';
require_once 'config/config.php';
require_once 'includes/funcoes.php';
require_once 'includes/header.php';

// Obtém a conexão com o banco
$db = Database::getInstance();
$pdo = $db->getConnection();

$cliente_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($cliente_id > 0) {
    try {
        $sql = "SELECT * FROM clientes WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $cliente_id]);
        $cliente = $stmt->fetch();

        if ($cliente) {
?>
            <h1>Editar Cliente</h1>

            <form method="POST" action="cliente_atualizar.php">
                <input type="hidden" name="id" value="<?= htmlspecialchars($cliente['id']) ?>">

                <div style="margin-bottom: 15px;">
                    <label for="nome">Nome Completo:</label><br>
                    <input type="text" id="nome" name="nome"
                           value="<?= htmlspecialchars($cliente['nome']) ?>"
                           required style="width: 100%; padding: 8px;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label for="email">E-mail:</label><br>
                    <input type="email" id="email" name="email"
                           value="<?= htmlspecialchars($cliente['email']) ?>"
                           required style="width: 100%; padding: 8px;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label for="telefone">Telefone:</label><br>
                    <input type="text" id="telefone" name="telefone"
                           value="<?= htmlspecialchars($cliente['telefone']) ?>"
                           required style="width: 100%; padding: 8px;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label for="cpf">CPF:</label><br>
                    <input type="text" id="cpf" name="cpf"
                           value="<?= htmlspecialchars(formatarCPF($cliente['cpf'])) ?>"
                           required style="width: 100%; padding: 8px;"
                           placeholder="000.000.000-00">
                </div>

                <button type="submit" class="btn btn-primary">Atualizar</button>
                <a href="clientes.php" class="btn btn-warning">Cancelar</a>
            </form>

            <script>
            // Máscara simples para CPF na edição
            document.getElementById('cpf').addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');

                if (value.length <= 11) {
                    value = value.replace(/(\d{3})(\d)/, '$1.$2');
                    value = value.replace(/(\d{3})(\d)/, '$1.$2');
                    value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                }

                e.target.value = value;
            });
            </script>
<?php
        } else {
            echo "<p>Cliente não encontrado.</p>";
        }
    } catch (PDOException $e) {
        echo "<p style='color: red;'>Erro: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p>ID inválido.</p>";
}

require_once 'includes/footer.php';
?>
