<?php
include_once 'db.php';
include_once 'produto.php';

$database = new Database();
$db = $database->getConnection();

$produtoEncontrado = false;
$produtoData = array();
$mensagem = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['buscar'])) {
        $id = $_POST['id'];
        $query = "SELECT * FROM produtos WHERE id = :id LIMIT 1";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            $produtoData = $stmt->fetch(PDO::FETCH_ASSOC);
            $produtoEncontrado = true;
        } else {
            $mensagem = "Produto não encontrado.";
        }
    }

    if (isset($_POST['atualizar'])) {
        $produto = new Produto($db);
        $produto->id = $_POST['id'];
        $produto->nome = $_POST['nome'];
        $produto->preco = $_POST['preco'];
        $produto->quantidade = $_POST['quantidade'];
        $produto->categoria = $_POST['categoria'];
        if ($produto->update()) {
            $mensagem = "Produto atualizado com sucesso!";
        } else {
            $mensagem = "Erro ao atualizar o produto.";
        }

        $produtoData = array(
            'id'        => $_POST['id'],
            'nome'      => $_POST['nome'],
            'preco'     => $_POST['preco'],
            'quantidade'=> $_POST['quantidade'],
            'categoria' => $_POST['categoria']
        );
        $produtoEncontrado = true;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update - Produto</title>
    <style>
        body {
            background-color: rgb(223, 223, 223);
            color: white;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #222;
            padding: 40px;
            border-radius: 12px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 0 15px rgba(0,0,0,0.5);
            text-align: center;
        }
        h1 {
            margin-bottom: 30px;
            font-size: 28px;
        }
        form {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 20px;
        }
        input {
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
            background-color: orange;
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
            background-color: darkorange;
        }
        .mensagem {
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Buscar Produto</h1>
        
        <form method="POST" action="">
            <input type="number" name="id" placeholder="Digite o ID do Produto" required>
            <button type="submit" name="buscar">Buscar Produto</button>
        </form>

        <?php if ($produtoEncontrado): ?>
            <h1>Atualizar Produto</h1>
            
            <form method="POST" action="">
                <input type="hidden" name="id" value="<?= htmlspecialchars($produtoData['id']) ?>">
                <input type="text" name="nome" placeholder="Nome do Produto" value="<?= htmlspecialchars($produtoData['nome']) ?>" required>
                <input type="number" step="0.01" name="preco" placeholder="Preço" value="<?= htmlspecialchars($produtoData['preco']) ?>" required>
                <input type="number" name="quantidade" placeholder="Quantidade" value="<?= htmlspecialchars($produtoData['quantidade']) ?>" required>
                <input type="text" name="categoria" placeholder="Categoria" value="<?= htmlspecialchars($produtoData['categoria']) ?>" required>
                <button type="submit" name="atualizar">Atualizar Produto</button>
            </form>
        <?php endif; ?>

        <?php if ($mensagem): ?>
            <p class="mensagem"><?= $mensagem ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
