<?php
// Arquivo: cadastro.php
require_once 'conexao.php'; 

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['pswd'] ?? '';
    
    if (!$pdo) {
        $mensagem = "❌ Erro: Falha na conexão com o BD.";
    } elseif (empty($login) || empty($senha) || empty($email)) {
        $mensagem = "⚠️ Preencha todos os campos.";
    } else {
        // 1. CRIPTOGRAFA A SENHA
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT); 
        
        // 2. INSERÇÃO SEGURA (Assumindo que a tabela é 'usuario' e as colunas são 'login', 'email', 'senha_hash')
        try {
            $sql_insert = "INSERT INTO usuario (login, email, senha_hash) VALUES (:login_ph, :email_ph, :senha_hash_ph)";
            $stmt = $pdo->prepare($sql_insert);

            $stmt->execute([
                'login_ph' => $login,
                'email_ph' => $email,
                'senha_hash_ph' => $senha_hash
            ]);

            $mensagem = "✅ Cadastro de {$login} realizado com sucesso! <a href='index.php'>Fazer Login</a>";
            
        } catch (PDOException $e) {
            // Verifica erro de duplicidade (código 23505 é comum no PostgreSQL)
            if ($e->getCode() === '23505') { 
                $mensagem = "❌ Erro: Login ou Email já cadastrado.";
            } else {
                $mensagem = "❌ Erro grave ao cadastrar: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html LANG="en">
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
    </head>
<body>
    <div style="max-width: 400px; margin: 50px auto; padding: 20px; border: 1px solid #ccc;">
        <h1>Cadastrar Novo Usuário</h1>
        
        <?php if (!empty($mensagem)): ?>
            <p style="color: green; font-weight: bold;"><?php echo $mensagem; ?></p>
        <?php endif; ?>

        <form action="cadastro.php" method="POST">
            <label for="login">Login:</label>
            <input type="text" name="login" required><br><br>
            
            <label for="email">Email:</label>
            <input type="email" name="email" required><br><br>
            
            <label for="pswd">Senha:</label>
            <input type="password" name="pswd" required><br><br>
            
            <button type="submit">Registrar</button>
        </form>
        <p style="text-align: center; margin-top: 20px;"><a href="index.php">Voltar ao Login</a></p>
    </div>
</body>
</html>