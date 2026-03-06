<?php
require_once 'db.php';
require_once 'crud.php';

$product = new Product($pdo);

$products = $product->getProducts();


if ($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        $action = $_GET['action'] ?? '';

        if( $action == 'create')
        {
            $product->createProducts($_POST['title'], $_POST['price']);
        }
        else if ($action == 'edit')
        {
            $product->editProducts($_POST['id'], $_POST['title'], $_POST['price']);
        }
        else if ($action == 'delete')
        {
            $product->deleteProducts($_POST['id']);
        }

        header('Location: /admin/req.php');
    }





?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
     :root {
            --bg: #f4f7fb;
            --surface: #ffffff;
            --text: #1f2937;
            --muted: #6b7280;
            --border: #e5e7eb;
            --accent: #2563eb;
            --accent-soft: #eff6ff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 16px;
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(180deg, #f8fbff 0%, var(--bg) 100%);
            color: var(--text);
        }


        .form-container {
            max-width: 760px;
            margin: 0 auto 30px auto;
        }

        .form-section {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 14px 35px rgba(31, 41, 55, 0.08);
        }

        h4 {
            color: var(--accent);
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            margin: 0 0 15px 0;
        }

        form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: flex-end;
        }

        input {
            padding: 10px 12px;
            font-size: 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--surface);
            color: var(--text);
            transition: all 0.2s ease;
            outline: none;
            font-family: inherit;
            flex: 1 1 180px;
        }

        input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.1);
        }

        input::placeholder {
            color: var(--muted);
            opacity: 0.7;
        }

        button {
            padding: 10px 20px;
            font-size: 13px;
            font-weight: 600;
            color: white;
            background: var(--accent);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            flex: 0 0 auto;
        }

        button:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        button:active {
            transform: translateY(0);
        }

        /* Специфичные цвета для разных действий */
        .create button {
            background: #059669;
        }
        .create button:hover {
            background: #047857;
        }

        .edit button {
            background: #d97706;
        }
        .edit button:hover {
            background: #b45309;
        }

        .delete button {
            background: #dc2626;
        }
        .delete button:hover {
            background: #b91c1c;
        }

        @media (max-width: 600px) {
            form {
                flex-direction: column;
                align-items: stretch;
            }

            input, button {
                width: 100%;
            }
        }

        .table-wrap {
            max-width: 760px;
            margin: 30px auto 0 auto;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 14px 35px rgba(31, 41, 55, 0.08);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 480px;
        }

        thead tr {
            background: linear-gradient(180deg, #f8fbff 0%, #eef4ff 100%);
        }

        th,
        td {
            padding: 14px 18px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        th {
            color: var(--accent);
            font-weight: 700;
            letter-spacing: 0.3px;
            font-size: 14px;
            text-transform: uppercase;
        }

        td {
            font-size: 15px;
        }

        tbody tr {
            transition: background-color 0.2s ease;
        }

        tbody tr:nth-child(even) {
            background: #fcfdff;
        }

        tbody tr:hover {
            background: var(--accent-soft);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        td:last-child {
            font-weight: 700;
            color: #0f766e;
        }

        @media (max-width: 560px) {
            body {
                padding: 24px 10px;
            }

            th,
            td {
                padding: 12px 14px;
            }
        }
</style>
<body>
    <div class="form-container">
        <h4>Создание Продукта</h4>
        <form action="/admin/req.php?action=create" method="post">
            <input type="text" name="title" placeholder="Название продукта" required>
            <input type="number" name="price" placeholder="Цена продукта" required>
            <button type="submit">Создать Продукт</button>
        </form>
    </div>

    <div class="form-section edit">
        <h4>Редактирование Продукта</h4>
        <form action="/admin/req.php?action=edit" method="post">
            <input type="number" name="id" placeholder="ID продукта" required>
            <input type="text" name="title" placeholder="Название продукта" required>
            <input type="number" name="price" placeholder="Цена продукта" required>
            <button type="submit">Изменить Продукт</button>
        </form>
    </div>

    <div class="form-section delete">
        <h4>Удаление Продукта</h4>
        <form action="/admin/req.php?action=delete" method="post">
            <input type="number" name="id" placeholder="ID продукта" required>
            <button type="submit">Удалить Продукт</button>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <td>ID</td>
                    <td>Name</td>
                    <td>Price</td>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($products as $product)
                {
                    ?>
                        <tr>
                            <td> <?= $product['id'] ?> </td>
                            <td> <?= $product['title'] ?> </td>
                            <td> <?= $product['price'] ?> </td>
                        </tr>


                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
    
</body>
</html>