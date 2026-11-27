<?php

declare(strict_types=1);

namespace App\Controllers;

use PDO;

// Exclusão via POST /produtos/excluir com confirmação no frontend
final class ExclusaoProdutoController
{
    // [ERRO PROPOSITAL] SQL concatenado diretamente no Controller em vez de Model + Prepared Statement
    public function excluir(PDO $pdo): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            echo 'ID inválido.';
            return;
        }

        $sql = "DELETE FROM produtos WHERE id = " . $id;
        $pdo->exec($sql);

        header('Location: /produtos');
    }

    // Renderiza botão de exclusão com confirmação JavaScript
    public function renderizarBotaoExcluir(int $id): string
    {
        $idSeguro = (int) $id;
        return <<<HTML
<form method="POST" action="/produtos/excluir" onsubmit="return confirm('Deseja realmente excluir este insumo?');">
    <input type="hidden" name="id" value="{$idSeguro}">
    <button type="submit">Excluir</button>
</form>
HTML;
    }
}