<?php
// Configurações do banco de dados
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'memoryscoffe';

// Conexão com o banco de dados
$conn = new mysqli($host, $user, $password, $dbname);

// Verifica se a conexão foi bem-sucedida
if ($conn->connect_error) {
    die("Erro na conexão com o banco de dados.");
}

// Verifica se os dados foram enviados pelo formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['cafe-name']) && !empty($_POST['story'])) {
        // Sanitização básica
        $nome_cafe = htmlspecialchars(trim($_POST['cafe-name']));
        $historia = htmlspecialchars(trim($_POST['story']));

        // Prepared statement
        $stmt = $conn->prepare("INSERT INTO historias (nome_cafe, historia) VALUES (?, ?)");
        $stmt->bind_param("ss", $nome_cafe, $historia);

        if ($stmt->execute()) {
            header("Location: success.php");
            exit();
        } else {
            error_log("Erro ao salvar a história: " . $stmt->error, 3, "logs/erros.log");
            echo "<p style='color: red;'>Erro ao salvar a história. Por favor, tente novamente.</p>";
        }

        $stmt->close();
    } else {
        echo "<p style='color: red;'>Por favor, preencha todos os campos.</p>";
    }
} else {
    echo "Acesse o formulário para enviar sua história.";
}

// Fecha a conexão com o banco de dados
$conn->close();
?>
