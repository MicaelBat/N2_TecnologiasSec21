<?php
/**
 * Conexão com o banco de dados (PDO / MySQL).
 * As credenciais ficam em config.local.php (NÃO enviado ao GitHub, veja .gitignore)
 * ou em variáveis de ambiente (DB_HOST, DB_NAME, DB_USER, DB_PASS).
 */
function conectar(): PDO {
    $local = __DIR__ . "/config.local.php";
    $cfg = file_exists($local) ? require $local : [
        "host" => getenv("DB_HOST") ?: "localhost",
        "banco" => getenv("DB_NAME") ?: "tecnologias21",
        "usuario" => getenv("DB_USER") ?: "root",
        "senha" => getenv("DB_PASS") ?: "",
    ];

    $dsn = "mysql:host={$cfg['host']};dbname={$cfg['banco']};charset=utf8mb4";
    return new PDO($dsn, $cfg["usuario"], $cfg["senha"], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
