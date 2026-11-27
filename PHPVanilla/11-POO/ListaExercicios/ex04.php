<?php

declare(strict_types=1);

class ValorInvalidoException extends Exception {}
class SaldoInsuficienteException extends Exception {}

abstract class ContaBancaria
{
    protected float $saldo = 0.0;

    public function depositar(float $valor): void
    {
        if ($valor <= 0) {
            throw new Exception('Valor de depósito inválido.');
        }

        $this->saldo += $valor;
    }

    public function consultarSaldo(): float
    {
        return $this->saldo;
    }

    // Obriga as classes filhas a implementarem o saque
    abstract public function sacar(float $valor): void;
}

class ContaCorrente extends ContaBancaria
{
    public function sacar(float $valor): void
    {
        if ($valor <= 0) {
            throw new Exception('Valor de saque inválido.');
        }

        if ($valor > $this->saldo) {
            throw new Exception('Saldo insuficiente.');
        }

        $this->saldo -= $valor;
    }
}