<?php
// echo '<pre>' . htmlentities(print_r($b, true)) . '</pre>';

session_start();

if (isset($_SESSION['user']))
{
    header('Location: account.php');
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Практика по Сесиям</title>
    <style>
        .login-form {
            max-width: 400px;
            margin: 100px auto;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .login-form h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .login-form form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .login-form input {
            width: 100%;
            height: 45px;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }

         .login-form button {
            height: 45px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .login-form button:hover {
            background-color: #45a049;
        }

        .login-info {
            margin-top: 20px;
            padding: 15px;
            background-color: #f5f5f5;
            border-radius: 5px;
            font-size: 14px;
        }

        .login-info p {
            margin: 5px 0;
            color: #666;
        }
    </style>
</head>
<body>

    <div class="login-form">
        <h2>Вход в магазин</h2>
        <form action="/login.php" method="POST">
            <input
                placeholder="Email"
                type="email"
                name="email"
            >
            <input
                placeholder="Пароль"
                type="password"
                name="password"
            >
            <button type="submit">Войти</button>
        </form>
    </div>
</body>
</html>