<?php
// arquivo: app/conexao.php
// Conexão com o banco de dados usando PDO.
// Comentários didáticos explicam cada parte.

// Host do MySQL (quando containerizado, o serviço está disponível como 'mysql').
$host = 'mysql'; // exigido pelo requisito: utilizar mysql como host do banco
$db   = 'sistema_curso';

// As credenciais são lidas das variáveis de ambiente definidas no docker-compose/.env
$user = getenv('MYSQL_USER') ?: 'root';
$pass = getenv('MYSQL_ROOT_PASSWORD') ?: '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Cria a instância PDO que será utilizada nas outras páginas.
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Em caso de erro, exibe mensagem amigável (em produção, logar ao invés de mostrar).
    echo "Erro na conexão com o banco: " . htmlspecialchars($e->getMessage());
    exit;
}
