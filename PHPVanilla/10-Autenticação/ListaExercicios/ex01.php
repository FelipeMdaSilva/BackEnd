<?php

declare(strict_types=1);

/**
 * Valida senha: mínimo 8 chars, maiúscula, minúscula, número e especial.
 */
function senhaValida(string $senha): bool
{
    if (mb_strlen($senha) < 8) {
        return false;
    }

    return preg_match('/[A-Z]/u', $senha) === 1
        && preg_match('/[a-z]/u', $senha) === 1
        && preg_match('/[0-9]/', $senha) === 1
        && preg_match('/[^a-zA-Z0-9]/', $senha) === 1;
}

/**
 * Lê uma linha do terminal sem espaços extras.
 */
function lerLinha(string $rotulo): string
{
    echo $rotulo;
    $linha = fgets(STDIN);

    return $linha === false ? '' : trim($linha);
}

/**
 * Conecta ao PostgreSQL e garante a tabela de colaboradores.
 */
function conectarPostgres(): PDO
{
    $dsn = 'pgsql:host=127.0.0.1;port=5432;dbname=postgres';
    $pdo = new PDO($dsn, 'postgres', 'postgres', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    // Cria a tabela se ainda não existir
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS usuarios (
            id SERIAL PRIMARY KEY,
            nome VARCHAR(120) NOT NULL,
            email VARCHAR(160) UNIQUE NOT NULL,
            senha_hash TEXT NOT NULL
        )'
    );

    return $pdo;
}

/**
 * Executa o cadastro via CLI no PostgreSQL.
 */
function cadastrar(): void
{
    $nome = lerLinha('Nome: ');
    $email = lerLinha('E-mail: ');

    do {
        $senha = lerLinha('Senha: ');
        $ok = senhaValida($senha);
        if (!$ok) {
            echo "Senha fraca (mín. 8, maiúscula, minúscula, número e especial).\n";
        }
    } while (!$ok);

    $pdo = conectarPostgres();
    $hash = password_hash($senha, PASSWORD_ARGON2ID);

    $stmt = $pdo->prepare(
        'INSERT INTO usuarios (nome, email, senha_hash) VALUES (:nome, :email, :hash)'
    );
    $stmt->execute([
        ':nome' => $nome,
        ':email' => $email,
        ':hash' => $hash,
    ]);

    echo "Colaborador cadastrado com sucesso!\n";
}

try {
    cadastrar();
} catch (Throwable $e) {
    fwrite(STDERR, 'Erro: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}