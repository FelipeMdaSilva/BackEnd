<?php

declare(strict_types=1);

namespace App\Controllers;

// Rota esperada: GET /produtos/{id} -> ProdutoController::detalhar(int $id)
class ProdutoController
{
    private array $produtos = [
        1 => ['id' => 1, 'nome' => 'Fresa de Topo HSS', 'categoria' => 'Usinagem'],
        2 => ['id' => 2, 'nome' => 'Rolamento Rígido 6205', 'categoria' => 'Manutenção'],
    ];

    // Busca o produto pelo ID e retorna 404 caso não exista
    public function detalhar(int $id): void
    {
        if (!isset($this->produtos[$id])) {
            http_response_code(404);
            echo 'Produto não encontrado.';
            return;
        }

        $produto = $this->produtos[$id];
        $nomeSeguro = htmlspecialchars((string) $produto['nome'], ENT_QUOTES, 'UTF-8');
        $categoriaSegura = htmlspecialchars((string) $produto['categoria'], ENT_QUOTES, 'UTF-8');

        echo "<h1>{$nomeSeguro}</h1><p>Categoria: {$categoriaSegura}</p>";
    }
}