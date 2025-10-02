<?php

include 'componentes/connection.php';

$id = unique_id();

$name = 'Admin';

$email = 'admin@admin.com';

$password = password_hash('admin', PASSWORD_DEFAULT);

$role = 'admin';

try {

    $stmt = $conn->prepare("INSERT INTO users (id, name, email, password, role) VALUES (?, ?, ?, ?, ?)");

    $stmt->execute([$id, $name, $email, $password, $role]);

    echo "Admin user inserted successfully. Email: admin@admin.com, Password: admin";

} catch (PDOException $e) {

    echo "Error inserting admin: " . $e->getMessage();

}

?>
