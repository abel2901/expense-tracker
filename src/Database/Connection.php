<?php

try {
    $pdo = new PDO(
        "sqlsrv:Server=(LocalDb)\MSSQLLocalDB;Database=expenses;TrustServerCertificate=true"
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}