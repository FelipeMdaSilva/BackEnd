<?php

declare(strict_types=1);

namespace App\Controllers;

// Filtro de catálogo por query string (?categoria=Usinagem)
final class CatalogoFiltroController
{
    private array $itens = [
        ['nome' => 'Fresa de Topo HSS', 'categoria' => 'Usinagem'],
        ['nome' => 'Insertos de Metal Duro', 'categoria' => 'Usinagem'],
        ['nome' => 'Graxa Industrial NLGI 2', 'categoria' => 'Lubrificação'],
    ];

    // Filtra produtos pela categoria informada na URL e renderiza a tabela
    public function listar(): void
    {
        $categoria = trim((string) ($_GET['categoria'] ?? ''));
        $filtrados = $this->buscarPorCategoria($categoria);

        // [ERRO PROPOSITAL] Saída dinâmica sem htmlspecialchars() permitindo potencial XSS
        echo "<p>Categoria selecionada: <strong>{$categoria}</strong></p>";
        echo '<table border="1"><tr><th>Produto</th><th>Categoria</th></tr>';

        foreach ($filtrados as $item) {
            $nome = htmlspecialchars((string) $item['nome'], ENT_QUOTES, 'UTF-8');
            $cat = htmlspecialchars((string) $item['categoria'], ENT_QUOTES, 'UTF-8');
            echo "<tr><td>{$nome}</td><td>{$cat}</td></tr>";
        }

        echo '</table>';
    }

    private function buscarPorCategoria(string $categoria): array
    {
        if ($categoria === '') {
            return $this->itens;
        }

        return array_values(array_filter(
            $this->itens,
            static fn(array $item): bool => strcasecmp($item['categoria'], $categoria) === 0
        ));
    }
}