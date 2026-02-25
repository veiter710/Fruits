<?php
session_start();

if($_SERVER["REQUEST_METHOD"] != 'POST'){
    echo 'Страница не найдена';exit();
}

$user = [
    'email' => 'example@mail.ru',
    'password' => '1234',
    'name' => 'Иван',
    'role' => 'Менеджер',
    // [
    //     'email' => 'example1@mail.ru',
    //     'password' => '2345',
    //     'name' => 'Альберт',
    //     'role' => 'Менеджер',
    // ],
];

if(!isset($_POST['email']) || !isset($_POST['password']) ||
    empty($_POST['password']) || empty($_POST['email']))
{
    echo 'Не заполнены обязательные поля';exit();
}

if ($_POST['email'] != $user['email'] || $_POST['password'] != $user['password'])
{
    echo 'Логин или пароль не верны!';exit();
}

$_SESSION['user'] = [
    'name' => $user['name'],
    'role' => $user['role'],
];

header('Location: account.php');
