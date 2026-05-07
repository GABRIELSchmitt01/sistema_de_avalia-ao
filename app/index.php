<?php
// arquivo: app/index.php
// Página principal que exibe o formulário e lista de avaliações.

require_once 'conexao.php';

// Busca avaliações para exibir abaixo do formulário.
try {
    $stmt = $pdo->query('SELECT id, nome, nota, comentario, created_at FROM satisfacao ORDER BY created_at DESC LIMIT 100');
    $avaliacoes = $stmt->fetchAll();
} catch (PDOException $e) {
    $avaliacoes = [];
}

// Mensagens de sessão (erros) ou sucesso simples via querystring.
session_start();
$erros = isset($_SESSION['erros']) ? $_SESSION['erros'] : [];
unset($_SESSION['erros']);
$sucesso = isset($_GET['sucesso']);
?>

<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Sistema de Satisfação</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <h1>Sistema de Satisfação</h1>

        <?php if ($sucesso): ?>
            <div class="alert success">Avaliação salva com sucesso.</div>
        <?php endif; ?>

        <?php if (!empty($erros)): ?>
            <div class="alert error">
                <ul>
                    <?php foreach ($erros as $erro): ?>
                        <li><?=htmlspecialchars($erro)?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <section class="card">
            <form action="salvar.php" method="post" class="form">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" maxlength="100" required>

                <label for="nota">Nota (1 - 5)</label>
                <select id="nota" name="nota" required>
                    <option value="">-- Escolha --</option>
                    <option value="5">5 - Excelente</option>
                    <option value="4">4 - Muito bom</option>
                    <option value="3">3 - Bom</option>
                    <option value="2">2 - Regular</option>
                    <option value="1">1 - Ruim</option>
                </select>

                <label for="comentario">Comentário</label>
                <textarea id="comentario" name="comentario" rows="4" maxlength="1000"></textarea>

                <button type="submit" class="btn">Enviar Avaliação</button>
            </form>
        </section>

        <section class="card lista">
            <h2>Últimas avaliações</h2>
            <?php if (empty($avaliacoes)): ?>
                <p>Nenhuma avaliação registrada ainda.</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($avaliacoes as $a): ?>
                        <li>
                            <strong><?=htmlspecialchars($a['nome'])?></strong>
                            <span class="nota"><?=htmlspecialchars($a['nota'])?>/5</span>
                            <div class="comentario"><?=nl2br(htmlspecialchars($a['comentario']))?></div>
                            <small class="data"><?=htmlspecialchars($a['created_at'])?></small>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <footer>
            <p>Aplicação rodando em container. Acesse o phpMyAdmin em <a href="http://localhost:8080">http://localhost:8080</a></p>
        </footer>
    </main>
</body>
</html>
