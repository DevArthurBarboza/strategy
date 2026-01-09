<?php

namespace Arthur\Strategy\Model\Validator;

interface StrategyInterface
{
    public function validate(string $document): bool;
}
