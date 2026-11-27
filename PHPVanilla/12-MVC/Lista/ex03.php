<?php

declare(strict_types=1);

namespace App\Core;

// Middleware responsável por registrar acessos antes de despachar a rota
final class LogMiddleware
{
    private string $caminhoLog;

    public function __construct(string $caminhoLog = __DIR__ . '/../logs/acessos.log')
    {
        $this->caminhoLog = $caminhoLog;
    }

    // Grava data, hora, IP, método HTTP e URI no arquivo de log
    public function registrar(string $metodo, string $uri): void
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $dataHora = date('Y-m-d H:i:s');
        $linha = sprintf("[%s] IP: %s | %s %s\n", $dataHora, $ip, $metodo, $uri);

        $diretorio = dirname($this->caminhoLog);
        if (!is_dir($diretorio)) {
            mkdir($diretorio, 0775, true);
        }

        file_put_contents($this->caminhoLog, $linha, FILE_APPEND | LOCK_EX);
    }
}