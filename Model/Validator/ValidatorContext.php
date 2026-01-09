<?php

namespace Arthur\Strategy\Model\Validator;

class ValidatorContext
{
    private $strategy;

    public function setStrategy(StrategyInterface $strategy)
    {
        $this->strategy = $strategy;
    }

    public function validate(string $document): bool
    {
        return $this->strategy->validate($document);
    }
}
