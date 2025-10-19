<?php
include_once 'db.php';
include_once 'produto.php';

$database = new Database();
$db = $database->getConnection();

$produto = new Produto($db);
$stmt = $produto->read();
$num = $stmt->rowCount();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Read - Produto</title>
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

        .container {
            background-color: #222;
            padding: 40px;
            border-radius: 12px;
            width: 100%;
            max-width: 900px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th, td {
            padding: 12px 15px;
        }

        th {
            background-color: #333;
            color: rgb(54, 131, 233);
        }

        tr:nth-child(even) {
            background-color: #2e2e2e;
        }

        tr:nth-child(odd) {
            background-color: #3a3a3a;
        }

        .mensagem {
            text-align: center;
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Produtos Cadastrados</h1>

        <?php if ($num > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Preço</th>
                        <th>Quantidade</th>
                        <th>Categoria</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['nome'] ?></td>
                            <td>R$ <?= number_format($row['preco'], 2, ',', '.') ?></td>
                            <td><?= $row['quantidade'] ?></td>
                            <td><?= $row['categoria'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="mensagem">Nenhum produto encontrado.</p>
        <?php endif; ?>
    </div>
</body>
</html>