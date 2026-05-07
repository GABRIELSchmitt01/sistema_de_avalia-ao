<?php
// arquivo: app/salvar.php
// Script que recebe o POST do formulário e salva no banco usando PDO.

require_once 'conexao.php';

// Valida e obtém os dados enviados pelo formulário.
$nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
$nota = isset($_POST['nota']) ? (int) $_POST['nota'] : 0;
$comentario = isset($_POST['comentario']) ? trim($_POST['comentario']) : '';

// Validações básicas (poderiam ser expandidas).
$erros = [];
if ($nome === '') {
    $erros[] = 'O nome é obrigatório.';
}
if ($nota < 1 || $nota > 5) {
    $erros[] = 'A nota deve ser entre 1 e 5.';
}

if (!empty($erros)) {
    // Armazena mensagens na sessão e redireciona (simplesmente mostra e volta).
    session_start();
    $_SESSION['erros'] = $erros;
    header('Location: index.php');
    exit;
}

try {
    // Insere registro usando prepared statements (protege contra SQL injection).
    $stmt = $pdo->prepare('INSERT INTO satisfacao (nome, nota, comentario) VALUES (:nome, :nota, :comentario)');
    $stmt->execute([
        ':nome' => $nome,
        ':nota' => $nota,
        ':comentario' => $comentario,
    ]);

    // Redireciona de volta para a página principal após salvar.
    header('Location: index.php?sucesso=1');
    exit;
} catch (PDOException $e) {
    echo "Erro ao salvar: " . htmlspecialchars($e->getMessage());
    exit;
}
