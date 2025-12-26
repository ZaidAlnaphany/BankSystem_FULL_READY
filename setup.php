<?php
$conn = new mysqli("localhost","root","","bank");
if($conn->connect_error) die("DB Error");

$conn->query("CREATE TABLE IF NOT EXISTS accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50),
    balance DECIMAL(10,2) DEFAULT 0
)");

$conn->query("CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    from_account INT,
    to_account INT,
    amount DECIMAL(10,2),
    transaction_date DATETIME
)");

echo "تم إنشاء الجداول بنجاح";
