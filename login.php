<?php
session_start();
require "conexao.php";
$mensagem = "";
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? "");
    $senha =$_POST ["senha"] ?? "";
 
    //Verifica o usuario e senha no banco de dados
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
 
    //Verifica a senha com o Hash no banco de dados
    if ($usuario && password_verify($senha, $usuario["senha"])) {
        session_regenerate_id(true);
        $_SESSION["usuario_id"] = $usuario["id"];
        $_SESSION["nome"] = $usuario ["nome"];
        header("Location: painel.php");
        exit;
    } else {
        $mensagem = "Email ou senha incorretos.";
    }
}
?>
 
<!DOCTYPE html>
<html lang="pr-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Login</title>
</head>
<body>
    <main class="container">
        <h1>Login</h1>
        <p class="mensagem" role="status"><?= $mensagem ?> </p>
        <form method="post">
            <label>E-mail: <input type="email" name="email" required>
            </label>
            <label>Senha: <input type="password" name="senha" required>
            </label>
            <button>Entrar</button>
        </form>
        <p><a href="cadastro.php"> Criar uma conta </a></p>
    </main>
</body>
</html>
 
 