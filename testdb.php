<?php
$host = 'localhost';
$db   = 'project3_db';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $stmt = $pdo->query('SELECT id, email, username FROM users');
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
