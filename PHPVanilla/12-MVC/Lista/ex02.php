<?php

declare(strict_types=1);

namespace App\Controllers;

// Controller base com suporte a resposta JSON para APIs RESTful
class Controller
{
    // [ERRO PROPOSITAL] Método com mais de 20 linhas para testar revisão de tamanho de método
    public function renderizarJson(array $dados, int $status = 200): void
    {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($status);

        $payload = [
            'status' => $status,
            'sucesso' => $status >= 200 && $status < 300,
            'quantidade' => count($dados),
            'dados' => $dados,
        ];

        $json = json_encode($payload, JSON_UNESCAPED_UNICODE);

        if ($json === false) {
            http_response_code(500);
            echo '{"erro":"Falha ao serializar resposta JSON"}';
            return;
        }

        echo $json;
    }
}

final class ApiProdutoController extends Controller
{
    // Rota esperada: GET /api/produtos
    public function index(): void
    {
        $catalogo = [
            ['id' => 1, 'nome' => 'Fresa de Topo HSS', 'categoria' => 'Usinagem'],
            ['id' => 2, 'nome' => 'Rolamento Rígido 6205', 'categoria' => 'Manutenção'],
        ];

        $this->renderizarJson($catalogo, 200);
    }
}