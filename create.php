<?php
include_once 'db.php';
include_once 'produto.php';

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();

    $produto = new Produto($db);
    $produto->nome = $_POST['nome'];
    $produto->preco = $_POST['preco'];
    $produto->quantidade = $_POST['quantidade'];
    $produto->categoria = $_POST['categoria'];

    $classeMensagem = "";

    if ($produto->create()) {
        $mensagem = "PRODUTO CRIADO COM SUCESSO!";
        $classeMensagem = "sucesso";
    } else {
        $mensagem = "ERRO AO CRIAR O PRODUTO";
        $classeMensagem = "erro";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create - Produto</title>
    <style>
        body {
            background-color: rgb(223, 223, 223);
            color: white;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        form {
            background-color: #222;
            padding: 50px 60px;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 500px;
        }

        form h1 {
            margin-bottom: 30px;
            font-size: 28px;
        }

        input, select {
            padding: 12px;
            margin: 10px 0;
            width: 100%;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            box-sizing: border-box;
        }

        button {
            padding: 12px 20px;
            background-color: green;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            margin-top: 15px;
            cursor: pointer;
            transition: background-color 0.3s;
            width: 100%;
        }

        button:hover {
            background-color: darkgreen;
        }

        .mensagem {
            margin-top: 20px;
            font-weight: bold;
            text-align: center;
        }
        .sucesso {
            color: lightgreen;
        }

        .erro {
            color: salmon;
        }
    </style>
</head>

<body>
    <form method="POST" action="">
        <h1>Criar Novo Produto</h1>
        <input type="text" name="nome" placeholder="Nome do Produto" required><br>
        <input type="number" step="0.01" name="preco" placeholder="Preço" required><br>
        <input type="number" name="quantidade" placeholder="Quantidade" required><br>
        <input type="text" name="categoria" placeholder="Categoria" required><br>
        <button type="submit">Criar Produto</button>

        <?php if ($mensagem): ?>
            <p class="mensagem <?= $classeMensagem ?>"><?= $mensagem ?></p>
        <?php endif; ?>

    </form>
</body>
</html>