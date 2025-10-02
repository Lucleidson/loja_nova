<?php
if (file_exists('componentes/connection.php')) {
    include 'componentes/connection.php';
} else {
    die('Erro: Arquivo connection.php não encontrado.');
}

try {
    $stmt = $conn->query("DESCRIBE orders");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao obter estrutura da tabela orders: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8" />
    <title>Estrutura da Tabela Orders</title>
</head>
<body>
    <h1>Estrutura da Tabela Orders</h1>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>Campo</th>
                <th>Tipo</th>
                <th>Nulo</th>
                <th>Chave</th>
                <th>Default</th>
                <th>Extra</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($columns as $col): ?>
            <tr>
                <td><?= htmlspecialchars($col['Field']) ?></td>
                <td><?= htmlspecialchars($col['Type']) ?></td>
                <td><?= htmlspecialchars($col['Null']) ?></td>
                <td><?= htmlspecialchars($col['Key']) ?></td>
                <td><?= htmlspecialchars($col['Default']) ?></td>
                <td><?= htmlspecialchars($col['Extra']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
