<?php


$products = [
    ["name" => "Laptop", "price" => 1000, "stock" => 5],
    ["name" => "Mouse", "price" => 20, "stock" => 20],
    ["name" => "Keyboard", "price" => 40, "stock" => 30]
];

foreach ($products as $product) {
    echo $product['name'] . " costs $" . $product['price'] . ", available stock is: " . $product['stock'] . "<br>";
}
