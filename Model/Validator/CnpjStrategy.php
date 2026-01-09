<?php

namespace Arthur\Strategy\Model\Validator;

class CnpjStrategy implements StrategyInterface
{
    private const INVALID_CNPJS = [
        '00000000000000',
        '11111111111111',
        '22222222222222',
        '33333333333333',
        '44444444444444',
        '55555555555555',
        '66666666666666',
        '77777777777777',
        '88888888888888',
        '99999999999999',
    ];

    public function validate(string $document): bool
    {
        $cnpj = preg_replace('/\D/', '', $document);

        if (strlen($cnpj) !== 14) {
            return false;
        }

        if (in_array($cnpj, self::INVALID_CNPJS, true)) {
            return false;
        }

        return true;
    }
}
