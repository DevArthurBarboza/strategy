<?php

namespace Arthur\Strategy\Model\Validator;

class CpfStrategy implements StrategyInterface
{
    public function validate(string $document): bool
    {
        $cpf = preg_replace('/\D/', '', $document);

        if (strlen($cpf) !== 11) {
            return false;
        }

        // Evita CPFs com todos os dígitos iguais
        if (preg_match('/^(\d)\1{10}$/', $cpf)) {
            return false;
        }

        return true;
    }
}
