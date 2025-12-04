<?php
include("valida.php");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Página Principal</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f0f2f5;
            font-family: Arial, sans-serif;
        }
        .main-container {
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0px 6px 16px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        h2 {
            margin-bottom: 15px;
            font-size: 1.6rem;
            color: #333;
        }
        p {
            font-size: 1rem;
            color: #555;
            margin-bottom: 20px;
        }
        a {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 8px;
            background: #dc3545;
            color: #fff;
            text-decoration: none;
            font-size: 1rem;
            transition: background 0.3s;
        }
        a:hover {
            background: #a71d2a;
        }
        .footer {
            margin-top: 20px;
            font-size: 0.85rem;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <h2>Olá, <?php echo $_SESSION['nome']; ?>!</h2>
        <p>Bem-vindo ao sistema.</p>
        <a href="logout.php">Sair</a>
    </div>
</body>
</html>
