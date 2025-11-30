<?php
// Arquivo: dashboard.php

// Força a exibição de erros (para depuração)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 1. INICIA A SESSÃO
session_start();

// 2. INCLUI A CONEXÃO COM O BANCO DE DADOS (DEFINE $pdo e $status_conexao)
// ESTA DEVE SER A PRIMEIRA LINHA APÓS session_start()
require_once 'conexao.php'; 

// ----------------------------------------------------
// PASSO 3: VERIFICAÇÃO DE CONEXÃO
// ----------------------------------------------------

// Verifica se a conexão falhou. Se $pdo for null (porque o try/catch falhou no conexao.php)
if ($pdo === null) { 
    // $status_conexao agora deve conter o erro detalhado ('password authentication failed', etc.)
    die("❌ Erro: Falha na conexão com o banco de dados. Status: " . $status_conexao);
}

// ----------------------------------------------------
// PASSO 4: VERIFICAÇÃO DE LOGIN E INICIALIZAÇÃO
// ----------------------------------------------------

// Variável padrão para o modo de teste (caso não haja sessão)
// $login_usuario = "Visitante"; 

if (!isset($_SESSION['usuario_logado'])) {
    // Se estivesse em produção, o header/exit estaria aqui.
    //header("Location: index.php"); exit; 
    
    // Deixando em modo de teste para ver o conteúdo
    echo "PONTO DE ALERTA: Usuário não logado (Redirecionamento evitado).<br>";
} else {
    $login_usuario = $_SESSION['usuario_logado'];
}
// 🚨 CORREÇÃO CRÍTICA: INICIALIZA A VARIÁVEL COMO UM ARRAY VAZIO
$lista_usuarios = [];
// --------------------------------------------------------------------------
// 5. PREPARAÇÃO E EXECUÇÃO DA CONSULTA SQL (O resto do seu código)
// --------------------------------------------------------------------------
try {
    $sql_consulta = "SELECT id, login, email, data_cadastro FROM usuario ORDER BY id";
    $stmt_consulta = $pdo->prepare($sql_consulta);
    
 // 4. EXECUÇÃO DA CONSULTA (Adicionado)
    $stmt_consulta->execute();
    
    // 5. BUSCA DOS RESULTADOS (Adicionado)
    $lista_usuarios = $stmt_consulta->fetchAll();

} catch (PDOException $e) {
    // Se a consulta falhar, pare e exiba o erro
    die("Erro ao consultar usuários: " . $e->getMessage());
}
// --------------------------------------------------------------------------
// 6. ESTRUTURA E EXIBIÇÃO HTML
// --------------------------------------------------------------------------
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Lista de Usuários</title>
    <style>
        body {
    /* 1. Mantenha o body como contêiner de contexto */
    position: relative; /* Define o contexto para o ::before */
    z-index: 1; /* Garante que o conteúdo fique acima do ::before */
    background-color: #f4f4f9; /* Define uma cor de fundo clara */
}

body::before {
    content: ""; /* Essencial para pseudo-elementos */
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    
    /* 2. Aplica a Imagem e a Suavização AQUI */
    background-image: url('Nina.jpg');
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
    
    /* 3. Aplica a transparência SÓ NA IMAGEM, não no texto */
    opacity: 0.2; 
    filter: grayscale(80%); 
    
    /* 4. Coloca a imagem ATRÁS do conteúdo */
    z-index: -1;
}
        .header {border: double; border-color: black; background-color: #2603eeff; text-decoration: none; color: white; padding: 10px; border-radius: 20px; margin-bottom: 20px; text-align: center; display: block; margin-left: auto; margin-right: auto; max-width: 300px;}
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; } /* Fundo zebrado */
        /*.logout { float: right; text-decoration: none; color: #f1e8e9ff; font-weight: bold; }
        .logout:hover { text-decoration: underline; }*/
        h3 { 
            display: inline-block;
            color: #235303ff; 
            text-decoration: underline;
            margin-top: 0;
            padding: 10px;
        }
        .container-titulo {
            text-align: center;
        }
        p{
            font-size: 18px;
            text-align: center;
            font-weight: bold;
        }
        /* Estilo Básico do Contêiner (opcional, mas centraliza) */
.logout-container {
    text-align: center;
    margin-bottom: 20px;
}

/* Estilo do Botão (o link <a>) */
.btn-logout {
    display: inline-block; /* Faz o <a> se comportar como um bloco para aceitar padding/width */
    padding: 8px 16px;
    background-color: #0b34ebff; /* Azul vibrante */
    color: white;
    text-decoration: none; /* Remove o sublinhado padrão do link */
    border-radius: 5px;
    border: black 2px solid;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    font-size: 16px;
    font-weight: bold;
    transition: background-color 0.3s; /* Suaviza o efeito hover */
}

/* Efeito Hover */
.btn-logout:hover {
    background-color: #c82333; /* Vermelho mais escuro ao passar o mouse */
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
}
    </style>
</head>
<body>

    <div class="header">
        <h2>Bem-vindo, <?php echo htmlspecialchars($login_usuario); ?>!</h2>
    </div>
    <div class="logout-container" style="text-align: center; margin-bottom: 20px;">
        <a href="logout.php" class="btn-logout">Sair</a>
    </div>
    <div class= "container-titulo">
    <h3>Lista de Usuários Cadastrados</h3>
    </div>

    <?php if (count($lista_usuarios) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Login</th>
                <th>E-mail</th>
                <th>Data de Cadastro</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lista_usuarios as $usuario): ?>
            <tr>
                <td><?php echo htmlspecialchars($usuario['id']); ?></td>
                <td><?php echo htmlspecialchars($usuario['login']); ?></td>
                <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                <td><?php echo htmlspecialchars($usuario['data_cadastro']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>Nenhum usuário encontrado no banco de dados.</p>
    <?php endif; ?>

</body>
</html>