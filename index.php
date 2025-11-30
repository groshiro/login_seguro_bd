<?php
// Arquivo: index.php

// 1. Inclui o arquivo de conexão. Isso define $pdo e $status_conexao.
require_once 'conexao.php'; 

// FECHA O BLOCO PHP antes de iniciar o HTML
?>
<!DOCTYPE html>
<html LANG="en">
    <head>
        <meta charset="UTF-8">
        <title>Login Seguro</title> 
    </head>
<body>
    
    <p style="font-weight: bold; padding: 10px; border: 1px solid #ccc;"><?php echo $status_conexao; ?></p>

    <h1>Login</h1>
    <form action="validar_login.php" method="POST"> 
        <label for="login">Login:</label>
        <input type="text" id="login" name="login" required><br><br>

        <label for="pswd">Senha:</label>
        <input type="password" id="pswd" name="pswd" required><br><br>

        <button type="submit">Entrar</button>
    </form>
    
    <div id="alerta-erro" style="color: red; margin-top: 10px; font-weight: bold;"></div> 
    
    <script>
        // ... script JavaScript de leitura da URL ...
        const params = new URLSearchParams(window.location.search);
        
        if (params.has('erro')) {
            const codigoErro = params.get('erro');
            let mensagem = "";
            
            // As mensagens de erro serão injetadas na div#alerta-erro
            const alertaDiv = document.getElementById('alerta-erro'); 
            
            if (codigoErro === '1') {
                mensagem = "Erro: Usuário ou senha inválidos.";
            } else if (codigoErro === '3') {
                mensagem = "Erro Crítico: Falha na conexão com o BD."; // Para erro=3
            } else if (codigoErro === '2') {
                mensagem = "Erro: Por favor, preencha todos os campos.";
            }

            // Exibe a mensagem de erro
            alertaDiv.innerHTML = mensagem;
        }
    </script>
</body>
</html>