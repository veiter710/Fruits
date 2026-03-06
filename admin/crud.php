<?php

class Product
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getProducts()
    {
        $stmt = $this->pdo->query('SELECT * FROM products');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createProducts($title,$price)
    {
        if($title == '' || $price == 0)
            return;


        $sql = "INSERT INTO products (title, price) values (?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$title, $price]);
    }

    public function editProducts($id, $name, $price)
    {
        if ($id == 0 || $name == '' || $price == 0)
            return;

        $sql = "UPDATE products SET title = ?, price = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$name, $price, $id]);
    }

    public function deleteProducts($id)
    {
        if($id == 0)
            return;

        $sql = "DELETE FROM products WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
    }
}




?>