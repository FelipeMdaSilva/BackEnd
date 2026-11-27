<?php

declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

/**
 * Retorna quantos segundos faltam para acabar o bloqueio de 60s.
 */
function tempoRestanteBloqueio(): int
{
    $ate = (int) ($_SESSION['bloqueio_login_ate'] ?? 0);

    return max(0, $ate - time());
}

/**
 * Valida a senha e aplica bloqueio de 60s após 3 erros seguidos.
 */
function autenticar(string $senha, string $hashCorreto): string
{
    if (tempoRestanteBloqueio() > 0) {
        return 'Aguarde o fim do bloqueio para tentar novamente.';
    }

    if (password_verify($senha, $hashCorreto)) {
        $_SESSION['tentativas_login'] = 0;
        unset($_SESSION['bloqueio_login_ate']);
        session_regenerate_id(true);

        return 'Login ok!';
    }

    // Incrementa falhas e bloqueia por 60s na 3ª tentativa errada
    $_SESSION['tentativas_login'] = (int) ($_SESSION['tentativas_login'] ?? 0) + 1;
    if ($_SESSION['tentativas_login'] >= 3) {
        $_SESSION['bloqueio_login_ate'] = time() + 60;
    }

    return 'Senha incorreta.';
}

// Hash de exemplo para "Senha@123"
$hashDemo = '$argon2id$v=19$m=65536,t=4,p=1$c29tZXNhbHQ$Rdesc6Downs7K39OKSjXg5l6+6r6x+6r6x';
$aviso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aviso = autenticar((string) ($_POST['senha'] ?? ''), $hashDemo);
}

$restante = tempoRestanteBloqueio();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><title>Login</title></head>
<body>
    <?php if ($aviso !== ''): ?>
        <p><?= htmlspecialchars($aviso, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($restante > 0): ?>
        <p>Bloqueado por <span id="seg"><?= $restante ?></span>s</p>
        <script>
            let s = <?= $restante ?>;
            const el = document.getElementById('seg');
            const id = setInterval(() => {
                if (--s <= 0) { clearInterval(id); location.reload(); return; }
                el.textContent = s;
            }, 1000);
        </script>
    <?php else: ?>
        <form method="post">
            <input type="password" name="senha" required placeholder="Digite a senha">
            <button type="submit">Entrar</button>
        </form>
    <?php endif; ?>
</body>
</html>