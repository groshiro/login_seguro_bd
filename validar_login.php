<?php
ob_start();
// Arquivo: validar_login.php
session_start(); // Inicia a sessão para armazenar dados do usuário
// Inclui o arquivo de conexão para obter $pdo e $status_conexao.
require_once 'conexao.php'; 

// 1. Recebe os dados do formulário
$login_usuario = $_POST['login'] ?? ''; // Deve usar 'login'
$senha_usuario = $_POST['pswd'] ?? '';  // Deve usar 'pswd'

//2. Verifica se a conexão PDO foi bem-sucedida (se não, retorna erro 3)
if (!$pdo) {
    header("Location: index.php?erro=3"); 
    exit;
}

// 3. Verifica se os campos foram preenchidos (se não, retorna erro 2)
if (empty($login_usuario) || empty($senha_usuario)) {
    header("Location: index.php?erro=2");
    exit;
}

// Lógica de Consulta Segura 
$instrucaoSQL = 'SELECT senha_hash FROM usuario WHERE login = :usuario'; 
$stmt = $pdo->prepare($instrucaoSQL);

// 4. CORREÇÃO CRÍTICA: A chave do array deve ser 'login' para corresponder ao placeholder
$stmt->execute(['usuario' => $login_usuario]);
$usuario = $stmt->fetch(); // Busca o registro

// 5. VERIFICAÇÃO FINAL
if ($usuario && password_verify($senha_usuario, $usuario['senha_hash'])) {
    // SUCESSO
    $_SESSION['usuario_logado'] = $login_usuario;
    header("Location: dashboard.php");
    exit;
} else {
    // FALHA
    ob_get_clean();
    header("Location: index.php?erro=1");
    exit;
}