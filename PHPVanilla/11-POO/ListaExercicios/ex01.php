<?php

declare(strict_types=1);

class OperacaoNaoPermitidaException extends Exception {}
class ValorInvalidoException extends Exception {}

abstract class ContaBancaria
{
    // Mantém o saldo protegido para subclasses sem expor ao escopo externo.
    protected float $saldo = 0.0;

    public function depositar(float $valor): void
    {
        // Bloqueia depósitos zerados ou negativos.
        if ($valor <= 0) {
            throw new Exception('Valor de depósito inválido.');
        }

        $this->saldo += $valor;
    }

    public function consultarSaldo(): float
    {
        // Retorna o saldo atual da conta.
        return $this->saldo;
    }

    public function transferir(float $valor, ContaBancaria $destino): void
    {
        // Realiza transferência padrão entre contas.
        if ($valor <= 0) {
            throw new Exception('Valor de transferência inválido.');
        }

        if ($valor > $this->saldo) {
            throw new OperacaoNaoPermitidaException('Saldo insuficiente para transferência.');
        }

        $this->saldo -= $valor;
        $destino->depositar($valor);
    }
}

class ContaSalario extends ContaBancaria
{
    private int $saquesGratuitosNoMes = 0;

    public function __construct(
        public readonly string $cnpjEmpregador
    ) {}

    public function depositarSalario(float $valor, string $cnpjOrigem): void
    {
        // Permite depósito apenas pelo empregador cadastrado.
        if ($cnpjOrigem !== $this->cnpjEmpregador) {
            throw new OperacaoNaoPermitidaException('Depósito permitido apenas pelo empregador.');
        }

        $this->depositar($valor);
    }

    public function sacar(float $valor): void
    {
        // Garante valor positivo antes de calcular saque e taxa.
        if ($valor <= 0) {
            throw new Exception('Valor de saque inválido.');
        }

        $this->saquesGratuitosNoMes++;
        $taxa = $this->saquesGratuitosNoMes > 2 ? 4.0 : 0.0;
        $totalDebito = $valor + $taxa;

        if ($totalDebito > $this->saldo) {
            $this->saquesGratuitosNoMes--;
            throw new OperacaoNaoPermitidaException('Saldo insuficiente para saque e taxa.');
        }

        $this->saldo -= $totalDebito;
    }

    public function transferir(float $valor, ContaBancaria $destino): void
    {
        // Mantém a mesma assinatura da classe pai e bloqueia transferência para terceiros.
        if ($destino !== $this) {
            throw new OperacaoNaoPermitidaException(
                'Conta Salário não permite transferência para contas de terceiros.'
            );
        }

        parent::transferir($valor, $destino);
    }
}