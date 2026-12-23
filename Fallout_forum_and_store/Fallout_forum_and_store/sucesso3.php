<?php
$email = $_GET['email'] ?? 'your email';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.min.css">
    <link rel="icon" href="imagens_loja/loja_ico.ico" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="stylesheet" href="css/estilos2.css">
    <link rel="stylesheet" href="css/estilos4.css">
    <link rel="stylesheet" href="css/estilos5.css">
    <link href="https://fonts.googleapis.com/css2?family=Atomic+Age&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
    <title>Atomic Shop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background: url('imagens/login_bg2.webp') no-repeat center center fixed;
            background-size: cover;
            color: white;
            padding: 50px;
        }
        h1 {
            font-size: 60px;
            text-shadow: 2px 2px 5px black;
        }
        p {
            font-size: 24px;
        }
        .container {
            margin-top: 20%;
        }
        .button {
            margin-top: 20px;
            padding: 15px 30px;
            font-size: 20px;
            border: none;
            background-color: #28a745;
            color: white;
            cursor: pointer;
            border-radius: 10px;
        }
        .button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>✅ Success!</h1>
    <p>Newsletter sent successfully to <strong><?php echo htmlspecialchars($email); ?></strong>!</p>
    <a href="loja_index.html"><button class="button">Back to the Home Page</button></a>
</div>
</body>
</html>

